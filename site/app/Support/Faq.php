<?php

namespace App\Support;

use App\Models\Setting;
use App\Models\Vehicle;
use Illuminate\Support\Str;

/**
 * Frequently asked questions (page /faqs and the short list on the home page).
 * Text lives in Ρυθμίσεις (key faq_el):
 *   "## Ενότητα" = group · "Q: Ερώτηση" = question · "Q+: Ερώτηση" = also on the home page ·
 *   the lines after a question are its answer · [κείμενο](/διεύθυνση) = link.
 * Placeholders ([ΑΠΑΛΛΑΓΗ], [ΤΗΛΕΦΩΝΟ] …) are filled like in the terms; [ΑΥΤΟΜΑΤΑ] lists the automatic cars.
 */
class Faq
{
    public static function template(?string $locale = null): string
    {
        $locale ??= Locale::current();
        $file = resource_path("legal/faq_{$locale}.md");

        return (string) (Setting::get("faq_{$locale}") ?: (is_file($file) ? file_get_contents($file) : self::template('el')));
    }

    /** @return array<int, array{id: string, title: string, items: array<int, array{q: string, a: string, home: bool}>}> */
    public static function groups(?string $locale = null): array
    {
        $locale ??= Locale::current();
        $automatic = Vehicle::active()->where('transmission', 'A')->orderBy('sort_order')->pluck('name')->unique()->implode(', ');
        $none = $locale === 'en' ? 'ask us about availability' : 'ρωτήστε μας για τη διαθεσιμότητα';
        $text = Terms::fill(strtr(self::template($locale), ['[ΑΥΤΟΜΑΤΑ]' => $automatic ?: $none]), $locale);

        $groups = [];
        $g = null;
        $q = null;
        foreach (preg_split('/\R/u', $text) as $line) {
            $line = rtrim($line);
            if (preg_match('/^## (.+)$/u', $line, $m)) {
                $groups[] = ['id' => 'faq-'.Str::slug($m[1]), 'title' => trim($m[1]), 'items' => []];
                $g = count($groups) - 1;
                $q = null;
            } elseif (preg_match('/^Q(\+?):\s*(.+)$/u', $line, $m)) {
                if ($g === null) {
                    $groups[] = ['id' => 'faq-genika', 'title' => 'Γενικά', 'items' => []];
                    $g = 0;
                }
                $groups[$g]['items'][] = ['q' => trim($m[2]), 'a' => '', 'home' => $m[1] === '+'];
                $q = count($groups[$g]['items']) - 1;
            } elseif ($q !== null && trim($line) !== '') {
                $a = &$groups[$g]['items'][$q]['a'];
                $a = trim($a.' '.trim($line));
                unset($a);
            }
        }

        return array_values(array_filter($groups, fn ($x) => $x['items']));
    }

    /** Questions marked "Q+" (shown on the home page). */
    public static function home(): array
    {
        return array_values(array_filter(array_merge(...array_column(self::groups(), 'items')), fn ($i) => $i['home']));
    }

    /** Answer as HTML: escaped, with [text](/link) turned into links (site links only). */
    public static function html(string $answer): string
    {
        // Site links follow the language shown and the page's current address: "/c/4x4" becomes
        // "/en/c/4x4" on the English site, or the address set in "Links σελίδων".
        return preg_replace_callback('/\[([^\]]+)\]\((\/[^)\s]*)\)/u', fn ($m) => '<a href="'.e(PageUrls::siteUrl(html_entity_decode($m[2]))).'">'.$m[1].'</a>', e($answer));
    }

    /** Answer as plain text (for the schema.org data). */
    public static function plain(string $answer): string
    {
        return preg_replace('/\[([^\]]+)\]\((\/[^)\s]*)\)/u', '$1', $answer);
    }
}
