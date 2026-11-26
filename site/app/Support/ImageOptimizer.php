<?php

namespace App\Support;

use RuntimeException;

/**
 * Turns a photo into web-ready WebP files with PHP's GD (available on cPanel):
 *   name.webp     – large version (longest side ≤ $max), for galleries and quick view
 *   name-sm.webp  – small version ($smWidth wide), for cards and thumbnails
 * Phone photos of 4000px and 5 MB become ~150 KB + ~25 KB.
 */
class ImageOptimizer
{
    public const QUALITY = 78;

    /** Returns the path of the large .webp (same folder, same base name). */
    public static function toWebp(string $source, int $max = 1400, ?int $smWidth = 560, bool $deleteSource = true): string
    {
        $img = self::load($source);
        $base = preg_replace('/\.[a-z0-9]+$/i', '', $source);
        $target = $base.'.webp';

        self::save(self::fit($img, $max), $target);
        if ($smWidth) {
            self::save(self::width($img, $smWidth), $base.'-sm.webp');
        }
        imagedestroy($img);

        if ($deleteSource && realpath($source) !== realpath($target) && is_file($source)) {
            @unlink($source);
        }

        return $target;
    }

    /** Small-version path for a stored photo path ("images/fleet/x.webp" → "images/fleet/x-sm.webp"). */
    public static function small(string $path): string
    {
        $sm = preg_replace('/\.webp$/i', '-sm.webp', $path);

        return ($sm !== $path && is_file(public_path($sm))) ? $sm : $path;
    }

    private static function load(string $file)
    {
        $info = @getimagesize($file);
        if (! $info) {
            throw new RuntimeException('Not an image: '.basename($file));
        }
        $img = match ($info[2]) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($file),
            IMAGETYPE_PNG => imagecreatefrompng($file),
            IMAGETYPE_WEBP => imagecreatefromwebp($file),
            default => throw new RuntimeException('Unsupported image type: '.basename($file)),
        };

        // Phone photos are often stored sideways with an EXIF flag.
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $o = (int) (@exif_read_data($file)['Orientation'] ?? 1);
            $angle = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
            if ($angle) {
                $img = imagerotate($img, $angle, 0);
            }
        }
        imagepalettetotruecolor($img);
        imagealphablending($img, true);
        imagesavealpha($img, true);

        return $img;
    }

    private static function fit($img, int $max)
    {
        $w = imagesx($img);
        $h = imagesy($img);
        $scale = min(1, $max / max($w, $h));

        return self::resize($img, (int) round($w * $scale), (int) round($h * $scale));
    }

    private static function width($img, int $width)
    {
        $w = imagesx($img);
        $width = min($w, $width);

        return self::resize($img, $width, (int) round(imagesy($img) * $width / $w));
    }

    private static function resize($img, int $w, int $h)
    {
        if ($w === imagesx($img) && $h === imagesy($img)) {
            return $img;
        }
        $out = imagecreatetruecolor($w, $h);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        imagecopyresampled($out, $img, 0, 0, 0, 0, $w, $h, imagesx($img), imagesy($img));

        return $out;
    }

    private static function save($img, string $target): void
    {
        if (! imagewebp($img, $target, self::QUALITY)) {
            throw new RuntimeException('Could not write '.basename($target));
        }
    }
}
