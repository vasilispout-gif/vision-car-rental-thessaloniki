<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * December 2026: the small cars (Fiat Panda, Kia Picanto, Toyota Aygo) cost 30 € a day + VAT.
 * - Prices on the site are shown without VAT ("+ ΦΠΑ"): setting prices_plus_vat.
 * - The daily price includes up to 150 km a day: setting km_per_day.
 * - Terms and FAQ say the same (only the sentences that still say otherwise are replaced).
 */
return new class extends Migration
{
    public const RATES = ['panda' => 30, 'picanto' => 30, 'aygo' => 30];

    public const TEXTS = [
        'terms_el' => [
            '- Οι τιμές είναι σε ευρώ και περιλαμβάνουν ΦΠΑ.'
                => '- Οι τιμές είναι σε ευρώ και δεν περιλαμβάνουν ΦΠΑ, ο οποίος προστίθεται στο σύνολο (+ ΦΠΑ).',
            '- Τα χιλιόμετρα είναι απεριόριστα.'
                => '- Η ημερήσια τιμή ενοικίασης περιλαμβάνει έως 150 χιλιόμετρα την ημέρα. Για περισσότερα χιλιόμετρα ενημερώστε μας πριν από την κράτηση, για να σας πούμε την τιμή.',
        ],
        'terms_en' => [
            '- Prices are in euros and include VAT.'
                => '- Prices are in euros and do not include VAT, which is added to the total (+ VAT).',
            '- Mileage is unlimited.'
                => '- The daily rental price includes up to 150 km a day. If you need more, tell us before booking and we will give you the price.',
        ],
        'faq_el' => [
            'ΦΠΑ, απεριόριστα χιλιόμετρα, την υποχρεωτική ασφάλεια αστικής ευθύνης,'
                => 'Έως 150 χιλιόμετρα την ημέρα, την υποχρεωτική ασφάλεια αστικής ευθύνης,',
            'Δεν περιλαμβάνει καύσιμα και τα πρόσθετα που επιλέγετε, όπως επιπλέον οδηγό ή παιδικό κάθισμα.'
                => 'Δεν περιλαμβάνει ΦΠΑ (οι τιμές αναγράφονται + ΦΠΑ), καύσιμα και τα πρόσθετα που επιλέγετε, όπως επιπλέον οδηγό ή παιδικό κάθισμα.',
            "Q: Υπάρχει όριο χιλιομέτρων;\nΌχι. Όλες οι ενοικιάσεις έχουν απεριόριστα χιλιόμετρα."
                => "Q: Υπάρχει όριο χιλιομέτρων;\nΝαι. Η ημερήσια τιμή περιλαμβάνει έως 150 χιλιόμετρα την ημέρα. Αν σκοπεύετε να οδηγήσετε περισσότερο, π.χ. για εκδρομές μακριά από τη Θεσσαλονίκη, πείτε μας πριν από την κράτηση για να σας δώσουμε τιμή.",
        ],
        'faq_en' => [
            'VAT, unlimited mileage, compulsory third-party liability insurance,'
                => 'Up to 150 km a day, compulsory third-party liability insurance,',
            'It does not include fuel or the extras you choose, such as an additional driver or a child seat.'
                => 'It does not include VAT (prices are shown + VAT), fuel or the extras you choose, such as an additional driver or a child seat.',
            "Q: Is there a mileage limit?\nNo. All rentals have unlimited mileage."
                => "Q: Is there a mileage limit?\nYes. The daily price includes up to 150 km a day. If you plan to drive more, for example on trips far from Thessaloniki, tell us before booking and we will give you a price.",
        ],
    ];

    public function up(): void
    {
        foreach (self::RATES as $slug => $rate) {
            DB::table('vehicles')->where('slug', $slug)->update(['daily_rate' => $rate, 'updated_at' => now()]);
        }
        Setting::put('prices_plus_vat', '1');
        Setting::put('km_per_day', '150');

        foreach (self::TEXTS as $key => $changes) {
            $text = Setting::get($key);
            if (filled($text)) {
                $new = strtr(str_replace("\r\n", "\n", $text), $changes);
                if ($new !== str_replace("\r\n", "\n", $text)) {
                    Setting::put($key, $new);
                }
            }
        }
    }

    public function down(): void
    {
        // Prices and texts can be changed in the admin.
    }
};
