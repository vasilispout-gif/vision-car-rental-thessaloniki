<?php

namespace App\Support;

use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Imports a customer list (rows from SheetReader) into the customers table.
 * Duplicates are found by email, then by phone; for an existing customer only empty fields are filled in.
 */
class CustomerImporter
{
    /** Database field => label shown in the column matching step. */
    public const FIELDS = [
        'full_name' => 'Ονοματεπώνυμο (σε μία στήλη)',
        'first_name' => 'Όνομα',
        'last_name' => 'Επώνυμο',
        'email' => 'Email',
        'phone' => 'Κινητό / Τηλέφωνο',
        'phone_prefix' => 'Κωδικός χώρας τηλεφώνου',
        'country' => 'Χώρα',
        'address' => 'Διεύθυνση',
        'date_of_birth' => 'Ημερομηνία γέννησης',
        'id_number' => 'Αρ. ταυτότητας / διαβατηρίου',
        'licence_number' => 'Αρ. διπλώματος',
        'licence_country' => 'Χώρα διπλώματος',
        'licence_expires_on' => 'Λήξη διπλώματος',
        'marketing_consent' => 'Δέχεται προσφορές (Ναι/Όχι)',
        'notes' => 'Σημειώσεις',
    ];

    /** Header words that point to each field (lower-case, no accents). */
    private const HINTS = [
        'full_name' => ['ονοματεπωνυμο', 'ονοματεπωνυμια', 'full name', 'fullname', 'name', 'πελατης', 'customer', 'ονομα πελατη'],
        'first_name' => ['ονομα', 'first name', 'firstname', 'first', 'given name', 'όνομα'],
        'last_name' => ['επωνυμο', 'last name', 'lastname', 'surname', 'family name'],
        'email' => ['email', 'e-mail', 'mail', 'ηλεκτρονικο ταχυδρομειο'],
        'phone' => ['κινητο', 'τηλεφωνο', 'τηλ', 'phone', 'mobile', 'tel', 'telephone', 'cell', 'whatsapp'],
        'phone_prefix' => ['κωδικος χωρας', 'prefix', 'country code', 'dial code'],
        'country' => ['χωρα', 'country', 'εθνικοτητα', 'nationality'],
        'address' => ['διευθυνση', 'address', 'οδος'],
        'date_of_birth' => ['ημερομηνια γεννησης', 'γεννηση', 'birth', 'dob', 'birthday'],
        'id_number' => ['ταυτοτητα', 'διαβατηριο', 'αδτ', 'passport', 'id number', 'id'],
        'licence_number' => ['διπλωμα', 'αρ διπλωματος', 'licence', 'license', 'driving'],
        'licence_country' => ['χωρα διπλωματος', 'licence country', 'license country'],
        'licence_expires_on' => ['ληξη διπλωματος', 'ληξη', 'expiry', 'expires', 'expiration'],
        'marketing_consent' => ['προσφορες', 'newsletter', 'marketing', 'συγκαταθεση', 'consent'],
        'notes' => ['σημειωσεις', 'σχολια', 'notes', 'comments', 'remarks', 'παρατηρησεις', 'ξενοδοχειο', 'hotel', 'ενοικιασ', 'rental', 'κρατησ', 'booking', 'τελευταια', 'last'],
    ];

    /** Country calling codes, longest first when matching. */
    private const DIAL = ['1', '7', '20', '27', '30', '31', '32', '33', '34', '36', '39', '40', '41', '43', '44', '45', '46', '47', '48', '49', '51', '52', '53', '54', '55', '56', '57', '58', '60', '61', '62', '63', '64', '65', '66', '81', '82', '84', '86', '90', '91', '92', '93', '94', '95', '98', '211', '212', '213', '216', '218', '230', '234', '254', '255', '256', '260', '263', '297', '298', '299', '350', '351', '352', '353', '354', '355', '356', '357', '358', '359', '370', '371', '372', '373', '374', '375', '376', '377', '378', '380', '381', '382', '383', '385', '386', '387', '389', '420', '421', '423', '500', '501', '502', '503', '504', '505', '506', '507', '509', '591', '593', '595', '598', '852', '853', '855', '880', '886', '960', '961', '962', '963', '964', '965', '966', '967', '968', '970', '971', '972', '973', '974', '975', '976', '977', '992', '993', '994', '995', '996', '998'];

    /** Guess which field each column holds from the header row. @return array<int, string> column => field ('' = ignore) */
    public static function guess(array $headers): array
    {
        $map = [];
        $used = [];
        foreach ($headers as $i => $h) {
            $key = self::plain($h);
            $best = '';
            $bestLen = 0;
            foreach (self::HINTS as $field => $words) {
                if (isset($used[$field]) && $field !== 'notes') {
                    continue;
                }
                foreach ($words as $w) {
                    $w = self::plain($w);
                    $hit = $key === $w || (mb_strlen($w) > 3 && str_contains($key, $w));
                    if ($hit && mb_strlen($w) > $bestLen) {
                        $best = $field;
                        $bestLen = mb_strlen($w);
                    }
                }
            }
            $map[$i] = $best;
            if ($best) {
                $used[$best] = true;
            }
        }
        // "Όνομα" alone together with "Επώνυμο" is a first name, not a full name.
        if (in_array('last_name', $map, true) && ($k = array_search('full_name', $map, true)) !== false && ! in_array('first_name', $map, true)) {
            $map[$k] = 'first_name';
        }

        return $map;
    }

    /** Turn one row into customer attributes (not saved). Returns [attributes, error|null]. */
    public static function normalise(array $row, array $map, bool $surnameFirst = false, array $headers = []): array
    {
        $v = [];
        $noteCols = count(array_keys($map, 'notes', true));
        foreach ($map as $col => $field) {
            if ($field && isset($row[$col]) && trim((string) $row[$col]) !== '') {
                $val = trim(preg_replace('/\s+/u', ' ', (string) $row[$col]));
                if ($field === 'notes') {
                    // Several columns into the notes: keep each column's title ("Ξενοδοχείο: …").
                    if (str_starts_with($val, 'xls-date:')) {
                        $val = ($d = self::date($val)) ? date('d/m/Y', strtotime($d)) : $val;
                    }
                    $title = trim((string) ($headers[$col] ?? ''));
                    $val = $noteCols > 1 && $title !== '' ? $title.': '.$val : $val;
                    $v['notes'] = isset($v['notes']) ? $v['notes'].' · '.$val : $val;
                } else {
                    $v[$field] = $val;
                }
            }
        }

        if (isset($v['full_name']) && empty($v['first_name']) && empty($v['last_name'])) {
            $parts = explode(' ', $v['full_name']);
            if (count($parts) === 1) {
                $v['first_name'] = $parts[0];
            } elseif ($surnameFirst) {
                $v['last_name'] = array_shift($parts);
                $v['first_name'] = implode(' ', $parts);
            } else {
                $v['last_name'] = array_pop($parts);
                $v['first_name'] = implode(' ', $parts);
            }
        }
        unset($v['full_name']);

        $a = [];
        foreach (['first_name' => 80, 'last_name' => 80, 'country' => 80, 'address' => 255, 'id_number' => 40, 'licence_number' => 40, 'licence_country' => 60, 'notes' => 2000] as $f => $max) {
            if (! empty($v[$f])) {
                $a[$f] = Str::limit($v[$f], $max, '');
            }
        }

        if (! empty($v['email'])) {
            $email = mb_strtolower(trim($v['email'], " \t<>;,"));
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $a['email'] = $email;
            } else {
                $a['notes'] = trim(($a['notes'] ?? '').' Email από το αρχείο: '.$v['email']);
            }
        }

        if (! empty($v['phone'])) {
            [$prefix, $number] = self::phone($v['phone'], $v['phone_prefix'] ?? null);
            if ($number !== '') {
                $a['phone'] = $number;
                $a['phone_prefix'] = $prefix;
            }
        }

        foreach (['date_of_birth', 'licence_expires_on'] as $f) {
            if (! empty($v[$f]) && ($d = self::date($v[$f]))) {
                $a[$f] = $d;
            }
        }

        if (isset($v['marketing_consent']) && self::truthy($v['marketing_consent'])) {
            $a['marketing_consent'] = true;
        }

        if (empty($a['first_name']) && empty($a['last_name'])) {
            return [$a, 'Χωρίς όνομα'];
        }
        if (empty($a['email']) && empty($a['phone'])) {
            return [$a, 'Χωρίς email και τηλέφωνο'];
        }
        $a['first_name'] ??= '';
        $a['last_name'] ??= '';

        return [$a, null];
    }

    /**
     * Save all rows. Returns counts and the skipped rows (line number + reason).
     * @return array{created:int, updated:int, unchanged:int, skipped:array<int, array{line:int, reason:string, name:string}>}
     */
    public static function import(array $rows, array $map, bool $surnameFirst = false, bool $hasHeader = true, array $headers = []): array
    {
        $result = ['created' => 0, 'updated' => 0, 'unchanged' => 0, 'skipped' => []];
        $seenInFile = [];

        DB::transaction(function () use ($rows, $map, $surnameFirst, $hasHeader, $headers, &$result, &$seenInFile) {
            foreach ($rows as $i => $row) {
                $line = $i + 1 + ($hasHeader ? 1 : 0);
                [$a, $error] = self::normalise($row, $map, $surnameFirst, $headers);
                $name = trim(($a['first_name'] ?? '').' '.($a['last_name'] ?? ''));
                if ($error) {
                    $result['skipped'][] = ['line' => $line, 'reason' => $error, 'name' => $name ?: ($a['email'] ?? $a['phone'] ?? '—')];

                    continue;
                }

                $key = $a['email'] ?? 'tel:'.self::phoneKey($a['phone']);
                if (isset($seenInFile[$key])) {
                    $result['skipped'][] = ['line' => $line, 'reason' => 'Διπλή εγγραφή στο αρχείο (ίδια με τη γραμμή '.$seenInFile[$key].')', 'name' => $name];

                    continue;
                }
                $seenInFile[$key] = $line;

                $existing = self::findExisting($a);
                if (! $existing) {
                    if (! empty($a['marketing_consent'])) {
                        $a['marketing_consent_at'] = now();
                    }
                    Customer::create($a);
                    $result['created']++;

                    continue;
                }

                // Fill in only what is missing; never overwrite what the office already has.
                $fill = [];
                foreach ($a as $f => $val) {
                    if ($f === 'notes') {
                        if ($val && ! str_contains((string) $existing->notes, $val)) {
                            $fill['notes'] = trim(($existing->notes ? $existing->notes."\n" : '').$val);
                        }
                    } elseif ($f === 'marketing_consent') {
                        continue; // consent changes only from the customer's page
                    } elseif (($existing->{$f} === null || $existing->{$f} === '') && $val !== '') {
                        if ($f === 'email' && Customer::where('email', $val)->exists()) {
                            continue;
                        }
                        $fill[$f] = $val;
                    }
                }
                if ($fill) {
                    $existing->update($fill);
                    $result['updated']++;
                } else {
                    $result['unchanged']++;
                }
            }
        });

        return $result;
    }

    private static function findExisting(array $a): ?Customer
    {
        if (! empty($a['email']) && ($c = Customer::where('email', $a['email'])->first())) {
            return $c;
        }
        if (! empty($a['phone'])) {
            $key = self::phoneKey($a['phone']);
            if (strlen($key) >= 7) {
                return Customer::whereNotNull('phone')
                    ->where('phone', 'like', '%'.substr($key, -4))
                    ->get()
                    ->first(fn ($c) => self::phoneKey((string) $c->phone) === $key);
            }
        }

        return null;
    }

    /** Last 9 digits: the same number written with or without the country code. */
    private static function phoneKey(string $phone): string
    {
        return substr(preg_replace('/\D/', '', $phone), -9);
    }

    /** "+30 694 123 4567", "0030...", "6941234567" → ['+30', '6941234567']. */
    public static function phone(string $raw, ?string $prefix = null): array
    {
        $prefix = $prefix ? '+'.ltrim(preg_replace('/[^\d]/', '', $prefix), '0') : null;
        $prefix = $prefix === '+' ? null : $prefix;
        $s = preg_replace('/[^\d+]/', '', $raw);
        if (str_starts_with($s, '00')) {
            $s = '+'.substr($s, 2);
        }
        if (str_starts_with($s, '+')) {
            $digits = substr($s, 1);
            foreach ([3, 2, 1] as $len) {
                if (in_array(substr($digits, 0, $len), self::DIAL, true)) {
                    return ['+'.substr($digits, 0, $len), substr($digits, $len)];
                }
            }

            return [$prefix, $digits];
        }
        $s = ltrim($s, '+');
        if (! $prefix && strlen($s) === 10 && preg_match('/^(69|2)/', $s)) {
            $prefix = '+30';
        }
        if (! $prefix && strlen($s) === 12 && str_starts_with($s, '30')) {
            return ['+30', substr($s, 2)];
        }

        return [$prefix, Str::limit($s, 30, '')];
    }

    public static function date(string $raw): ?string
    {
        $raw = trim($raw);
        try {
            if (str_starts_with($raw, 'xls-date:')) {
                return Carbon::create(1899, 12, 30)->addDays((int) substr($raw, 9))->toDateString();
            }
            foreach (['d/m/Y', 'd-m-Y', 'd.m.Y', 'Y-m-d', 'd/m/y', 'd.m.y', 'Y/m/d'] as $fmt) {
                $d = \DateTime::createFromFormat('!'.$fmt, $raw);
                $err = \DateTime::getLastErrors();
                if ($d && (! $err || ($err['warning_count'] === 0 && $err['error_count'] === 0))) {
                    $y = (int) $d->format('Y');
                    if ($y > 1900 && $y < 2100) {
                        return $d->format('Y-m-d');
                    }
                }
            }
        } catch (\Throwable) {
        }

        return null;
    }

    private static function truthy(string $v): bool
    {
        return in_array(self::plain($v), ['ναι', 'ν', 'yes', 'y', '1', 'true', 'x', '✓', '✔', 'οκ', 'ok'], true);
    }

    private static function plain(string $s): string
    {
        $s = mb_strtolower(trim($s));
        $s = strtr($s, ['ά' => 'α', 'έ' => 'ε', 'ή' => 'η', 'ί' => 'ι', 'ϊ' => 'ι', 'ΐ' => 'ι', 'ό' => 'ο', 'ύ' => 'υ', 'ϋ' => 'υ', 'ΰ' => 'υ', 'ώ' => 'ω', 'ς' => 'σ']);

        return trim(preg_replace('/[^\p{L}\p{N}✓✔]+/u', ' ', $s));
    }
}
