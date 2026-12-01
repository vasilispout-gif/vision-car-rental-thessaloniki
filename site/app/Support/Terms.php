<?php

namespace App\Support;

use App\Models\Setting;
use App\Models\TermsVersion;
use Illuminate\Support\Str;

/**
 * The rental terms ("Όροι και προϋποθέσεις ενοικίασης").
 * Text lives in Ρυθμίσεις (key terms_el) with a simple format:
 *   "## Τίτλος" heading · "- " bullet · "  - " sub-bullet · empty line = new paragraph.
 * Placeholders such as [ΑΠΑΛΛΑΓΗ] are filled from the settings, so amounts are changed in one place.
 * Every booking keeps the exact version the customer accepted (terms_versions).
 */
class Terms
{
    public static function template(): string
    {
        return (string) (Setting::get('terms_el') ?: file_get_contents(resource_path('legal/terms_el.md')));
    }

    /** The text with the placeholders filled in, as the customer reads it today. */
    public static function current(): string
    {
        return self::fill(self::template());
    }

    /** Fill [ΑΠΑΛΛΑΓΗ], [ΕΓΓΥΗΣΗ], [ΤΗΛΕΦΩΝΟ] … from the settings (also used by the FAQ). */
    public static function fill(string $text): string
    {
        $s = Setting::pluck('value', 'key');
        $company = collect([
            $s['company_legal_name'] ?? null ? 'Επωνυμία: '.$s['company_legal_name'] : 'Vision Car Rentals',
            ! empty($s['company_vat']) ? 'ΑΦΜ: '.$s['company_vat'] : null,
            ! empty($s['company_gemi']) ? 'Αρ. ΓΕΜΗ: '.$s['company_gemi'] : null,
            ! empty($s['company_mhte']) ? 'Αρ. ΜΗΤΕ / Ειδικού Σήματος ΕΟΤ: '.$s['company_mhte'] : null,
        ])->filter()->implode(' · ');
        $onContract = 'όπως αναγράφεται στο μισθωτήριο για κάθε όχημα';

        return strtr($text, [
            '[ΣΤΟΙΧΕΙΑ_ΕΤΑΙΡΕΙΑΣ]' => $company,
            '[ΔΙΕΥΘΥΝΣΗ]' => $s['address'] ?? 'Ορνός, 84600 Μύκονος',
            '[ΤΗΛΕΦΩΝΟ]' => $s['phone'] ?? '',
            '[EMAIL]' => $s['email'] ?? '',
            '[ΠΡΟΚΑΤΑΒΟΛΗ]' => ($s['deposit_percent'] ?? '30').'%',
            '[ΑΠΑΛΛΑΓΗ]' => trim((string) ($s['insurance_excess'] ?? '')) ?: $onContract,
            '[ΕΓΓΥΗΣΗ]' => trim((string) ($s['security_deposit'] ?? '')) ?: $onContract,
        ]);
    }

    /** The version a new booking accepts (stored once per distinct text). */
    public static function currentVersion(): TermsVersion
    {
        $body = self::current();

        return TermsVersion::firstOrCreate(['hash' => hash('sha256', $body)], ['body' => $body]);
    }

    /** @return array<int, array{id: string, title: string}> */
    public static function toc(string $text): array
    {
        preg_match_all('/^## (.+)$/mu', $text, $m);

        return array_map(fn ($t) => ['id' => self::anchor($t), 'title' => trim($t)], $m[1]);
    }

    public static function html(string $text): string
    {
        $out = '';
        $para = [];
        $level = 0;  // 0 = no list, 1 = list, 2 = sub-list
        $flushPara = function () use (&$para, &$out) {
            if ($para) {
                $out .= '<p>'.implode(' ', $para).'</p>';
                $para = [];
            }
        };
        $setLevel = function (int $to) use (&$level, &$out) {
            while ($level < $to) {
                $out .= '<ul>';
                $level++;
            }
            while ($level > $to) {
                $out .= '</ul>';
                $level--;
            }
        };
        foreach (preg_split('/\R/u', $text) as $line) {
            $inline = fn ($s) => preg_replace('/\*\*(.+?)\*\*/u', '<b>$1</b>', e(trim($s)));
            if (preg_match('/^## (.+)$/u', $line, $m)) {
                $flushPara();
                $setLevel(0);
                $out .= '<h2 id="'.self::anchor($m[1]).'">'.e(trim($m[1])).'</h2>';
            } elseif (preg_match('/^( {2,}|\t)- (.+)$/u', $line, $m)) {
                $flushPara();
                $setLevel(2);
                $out .= '<li>'.$inline($m[2]).'</li>';
            } elseif (preg_match('/^- (.+)$/u', $line, $m)) {
                $flushPara();
                $setLevel(1);
                $out .= '<li>'.$inline($m[1]).'</li>';
            } elseif (trim($line) === '') {
                $flushPara();
                $setLevel(0);
            } else {
                $setLevel(0);
                $para[] = $inline($line);
            }
        }
        $flushPara();
        $setLevel(0);

        return $out;
    }

    private static function anchor(string $title): string
    {
        return 'oros-'.(preg_match('/^(\d+)/', trim($title), $m) ? $m[1] : Str::slug($title));
    }
}
