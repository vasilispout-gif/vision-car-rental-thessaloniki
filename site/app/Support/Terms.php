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
    public static function template(?string $locale = null): string
    {
        $locale ??= Locale::current();
        $file = resource_path("legal/terms_{$locale}.md");

        return (string) (Setting::get("terms_{$locale}") ?: (is_file($file) ? file_get_contents($file) : self::template('el')));
    }

    /** Privacy policy: the admin text, or the default file, with the placeholders filled in ('' if neither exists). */
    public static function privacy(?string $locale = null): string
    {
        $locale ??= Locale::current();
        $file = resource_path("legal/privacy_{$locale}.md");
        $text = (string) (Setting::get("privacy_{$locale}") ?: (is_file($file) ? file_get_contents($file) : ''));

        return $text === '' ? '' : self::fill($text, $locale);
    }

    /** The text with the placeholders filled in, as the customer reads it today. */
    public static function current(?string $locale = null): string
    {
        return self::fill(self::template($locale), $locale);
    }

    /** Fill [ΑΠΑΛΛΑΓΗ], [ΕΓΓΥΗΣΗ], [ΤΗΛΕΦΩΝΟ] … from the settings (also used by the FAQ). */
    public static function fill(string $text, ?string $locale = null): string
    {
        $en = ($locale ?? Locale::current()) === 'en';
        $s = Setting::pluck('value', 'key');
        $company = collect([
            ! empty($s['company_legal_name']) ? ($en ? 'Company: ' : 'Επωνυμία: ').$s['company_legal_name'] : 'Vision Car Rentals',
            ! empty($s['company_vat']) ? ($en ? 'VAT no.: ' : 'ΑΦΜ: ').$s['company_vat'] : null,
            ! empty($s['company_gemi']) ? ($en ? 'GEMI no.: ' : 'Αρ. ΓΕΜΗ: ').$s['company_gemi'] : null,
            ! empty($s['company_mhte']) ? ($en ? 'GNTO licence (MHTE): ' : 'Αρ. ΜΗΤΕ / Ειδικού Σήματος ΕΟΤ: ').$s['company_mhte'] : null,
        ])->filter()->implode(' · ');
        $onContract = $en ? 'as stated in the rental agreement for each vehicle' : 'όπως αναγράφεται στο μισθωτήριο για κάθε όχημα';
        $address = $en ? (($s['address_en'] ?? null) ?: 'Thessaloniki, Greece') : (($s['address'] ?? null) ?: 'Θεσσαλονίκη');

        return strtr($text, [
            '[ΣΤΟΙΧΕΙΑ_ΕΤΑΙΡΕΙΑΣ]' => $company,
            '[ΔΙΕΥΘΥΝΣΗ]' => $address,
            '[ΤΗΛΕΦΩΝΟ]' => $s['phone'] ?? '',
            '[EMAIL]' => $s['email'] ?? '',
            '[ΠΡΟΚΑΤΑΒΟΛΗ]' => ($s['deposit_percent'] ?? '30').'%',
            '[ΑΠΑΛΛΑΓΗ]' => trim((string) ($s['insurance_excess'] ?? '')) ?: $onContract,
            '[ΕΓΓΥΗΣΗ]' => trim((string) ($s['security_deposit'] ?? '')) ?: $onContract,
        ]);
    }

    /** The version a new booking accepts (stored once per distinct text). */
    public static function currentVersion(?string $locale = null): TermsVersion
    {
        $body = self::current($locale);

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
