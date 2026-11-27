<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

/**
 * Reads the first sheet of an Excel (.xlsx) file or a CSV file into rows of strings.
 * No extra libraries: .xlsx is a zip of XML files, read with ZipArchive + SimpleXML.
 * CSV: separator (; , tab) and encoding (UTF-8 or Greek Windows-1253 / ISO-8859-7) are detected.
 */
class SheetReader
{
    public const MAX_ROWS = 20000;

    /** @return array<int, array<int, string>> */
    public static function read(string $path, string $extension): array
    {
        $rows = match (strtolower($extension)) {
            'xlsx' => self::xlsx($path),
            'csv', 'txt' => self::csv($path),
            default => throw new RuntimeException('Ανεβάστε αρχείο Excel (.xlsx) ή CSV.'),
        };

        // Drop fully empty rows and trailing empty cells.
        $rows = array_values(array_filter(array_map(function ($r) {
            $r = array_map(fn ($v) => trim((string) $v), $r);
            while ($r && end($r) === '') {
                array_pop($r);
            }

            return $r;
        }, $rows), fn ($r) => count($r) > 0));

        if (count($rows) > self::MAX_ROWS + 1) {
            throw new RuntimeException('Το αρχείο έχει πάνω από '.self::MAX_ROWS.' γραμμές. Χωρίστε το σε μικρότερα.');
        }

        return $rows;
    }

    private static function csv(string $path): array
    {
        $text = (string) file_get_contents($path);
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
        if (! mb_check_encoding($text, 'UTF-8')) {
            $text = @iconv('Windows-1253', 'UTF-8//IGNORE', $text) ?: mb_convert_encoding($text, 'UTF-8', 'ISO-8859-7');
        }

        $first = strtok($text, "\n") ?: '';
        $counts = [';' => substr_count($first, ';'), ',' => substr_count($first, ','), "\t" => substr_count($first, "\t")];
        arsort($counts);
        $sep = array_key_first($counts);

        $fh = fopen('php://temp', 'r+');
        fwrite($fh, $text);
        rewind($fh);
        $rows = [];
        while (($r = fgetcsv($fh, 0, $sep, '"', '')) !== false) {
            $rows[] = $r;
        }
        fclose($fh);

        return $rows;
    }

    private static function xlsx(string $path): array
    {
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            throw new RuntimeException('Δεν διαβάζεται το αρχείο Excel. Αποθηκεύστε το ξανά ως .xlsx ή ως CSV.');
        }

        $shared = [];
        if (($xml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $sst = simplexml_load_string($xml);
            foreach ($sst->si as $si) {
                if (isset($si->t)) {
                    $shared[] = (string) $si->t;
                } else { // rich text: several runs
                    $shared[] = implode('', array_map(fn ($r) => (string) $r->t, iterator_to_array($si->r, false)));
                }
            }
        }

        $sheetPath = self::firstSheetPath($zip);
        $xml = $zip->getFromName($sheetPath);
        $zip->close();
        if ($xml === false) {
            throw new RuntimeException('Το αρχείο Excel δεν έχει φύλλο με δεδομένα.');
        }

        $sheet = simplexml_load_string($xml);
        $rows = [];
        foreach ($sheet->sheetData->row as $row) {
            $cells = [];
            foreach ($row->c as $c) {
                $col = self::colIndex(preg_replace('/\d+/', '', (string) $c['r']));
                $type = (string) $c['t'];
                $v = match ($type) {
                    's' => $shared[(int) $c->v] ?? '',
                    'inlineStr' => (string) ($c->is->t ?? ''),
                    'b' => ((string) $c->v) === '1' ? 'TRUE' : 'FALSE',
                    default => (string) $c->v,
                };
                // Excel stores dates as day numbers; mark them so the importer can convert.
                if ($type === '' && is_numeric($v) && self::isDateStyle((int) $c['s'])) {
                    $v = 'xls-date:'.$v;
                }
                $cells[$col] = $v;
            }
            if ($cells) {
                $max = max(array_keys($cells));
                $rows[] = array_map(fn ($i) => $cells[$i] ?? '', range(0, $max));
            }
            if (count($rows) > self::MAX_ROWS + 1) {
                break;
            }
        }

        return $rows;
    }

    /** Style ids that Excel uses for dates are only known from styles.xml; set while reading. */
    private static array $dateStyles = [];

    private static function isDateStyle(int $s): bool
    {
        return in_array($s, self::$dateStyles, true);
    }

    private static function firstSheetPath(ZipArchive $zip): string
    {
        // Date formats: built-in ids 14–22 and 45–47, plus custom formats containing d/m/y.
        self::$dateStyles = [];
        if (($styles = $zip->getFromName('xl/styles.xml')) !== false) {
            $st = simplexml_load_string($styles);
            $custom = [];
            foreach ($st->numFmts->numFmt ?? [] as $f) {
                $code = strtolower(preg_replace('/"[^"]*"|\[[^\]]*\]/', '', (string) $f['formatCode']));
                if (preg_match('/[dy]/', $code) && ! preg_match('/^[#0.,%\s]+$/', $code)) {
                    $custom[] = (int) $f['numFmtId'];
                }
            }
            $i = 0;
            foreach ($st->cellXfs->xf ?? [] as $xf) {
                $id = (int) $xf['numFmtId'];
                if (($id >= 14 && $id <= 22) || ($id >= 45 && $id <= 47) || in_array($id, $custom, true)) {
                    self::$dateStyles[] = $i;
                }
                $i++;
            }
        }

        $wb = $zip->getFromName('xl/workbook.xml');
        $rels = $zip->getFromName('xl/_rels/workbook.xml.rels');
        if ($wb !== false && $rels !== false) {
            $wbx = simplexml_load_string($wb);
            $wbx->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
            $first = $wbx->sheets->sheet[0] ?? null;
            if ($first) {
                $rid = (string) $first->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
                foreach (simplexml_load_string($rels)->Relationship as $rel) {
                    if ((string) $rel['Id'] === $rid) {
                        $target = ltrim((string) $rel['Target'], '/');

                        return str_starts_with($target, 'xl/') ? $target : 'xl/'.$target;
                    }
                }
            }
        }

        return 'xl/worksheets/sheet1.xml';
    }

    private static function colIndex(string $letters): int
    {
        $n = 0;
        foreach (str_split(strtoupper($letters)) as $ch) {
            $n = $n * 26 + (ord($ch) - 64);
        }

        return max(0, $n - 1);
    }
}
