<?php

use App\Models\Category;
use App\Models\Setting;
use App\Support\CategoryCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * December 2026: the Mini Cooper Cabrio, Peugeot 308, Kia Stonic, Peugeot 2008, Jeep Wrangler,
 * Range Rover Sport, Mercedes Vito and Mercedes V-Class leave the fleet.
 *
 * - The vehicles are made inactive, not deleted (old bookings point to them).
 * - The categories "SUV & 4x4" and "VIP Van" have no vehicles left: they are hidden in code
 *   (CategoryCatalog::HIDDEN) and their addresses lead to the cars page; nothing to change in the database.
 * - "Πολυτελή & Cabrio" becomes "Cabrio" (same address). Category texts and FAQ answers that still
 *   advertise the removed cars, SUVs, vans or transfers are replaced.
 *
 * Safe to run again: every step only changes what still needs changing.
 */
return new class extends Migration
{
    private const REMOVED = ['mini', 'p308', 'stonic', 'p2008', 'wrangler', 'rrsport', 'vito', 'vclass'];

    /** A text that mentions something the fleet no longer has. */
    private const OUTDATED = '/(*UCP)\b(SUVs?|4x4s?|Jeep|Wrangler|Range Rover|Vito|V-Class|VIP|vans?|transfers?|Mini|Peugeot|Stonic|πολυτελ\w*|luxury)\b/iu';

    /** FAQ (Ρυθμίσεις → Συχνές ερωτήσεις): old text → new text. Answers edited in the admin are left alone. */
    private const FAQ = [
        'faq_el' => [
            'Τότε τα αυτόματα αυτοκίνητα, τα cabrio, τα SUV και τα VIP Van κλείνουν συνήθως εβδομάδες πριν.'
                => 'Τότε τα αυτόματα αυτοκίνητα και τα cabrio κλείνουν συνήθως εβδομάδες πριν.',
            'Για τα περισσότερα αυτοκίνητα: 23 ετών με δίπλωμα τουλάχιστον 2 ετών. Για πολυτελή αυτοκίνητα, 4x4 και VIP Van: 25 ετών με δίπλωμα τουλάχιστον 3 ετών.'
                => '23 ετών με δίπλωμα τουλάχιστον 2 ετών, για όλα τα αυτοκίνητα του στόλου μας.',
            'Με τα 4x4, ναι, σε βατούς χωματόδρομους. Τα υπόλοιπα αυτοκίνητα κινούνται μόνο σε ασφαλτοστρωμένους δρόμους. Κανένα όχημα δεν επιτρέπεται σε άμμο, παραλίες ή εκτός δρόμου.'
                => 'Όχι. Τα αυτοκίνητά μας κινούνται μόνο σε ασφαλτοστρωμένους δρόμους. Κανένα όχημα δεν επιτρέπεται σε χωματόδρομους, άμμο, παραλίες ή εκτός δρόμου.',
            'Για ζευγάρια και το κέντρο της πόλης, ένα [μικρό αυτοκίνητο](/c/small). Για οικογένειες με βαλίτσες, ένα [οικογενειακό](/c/large). Για εκδρομές στη Χαλκιδική και στον Όλυμπο, ένα [SUV ή 4x4](/c/crossover-suv). Για βόλτες στη Νέα Παραλία, ένα [cabrio](/c/luxury-convertible). Για παρέες έως 9 ατόμων, ένα [VIP Van](/c/vip-van).'
                => 'Για ζευγάρια και το κέντρο της πόλης, ένα [μικρό αυτοκίνητο](/c/small). Για τέσσερα άτομα, ένα [μεσαίο](/c/medium). Για οικογένειες με βαλίτσες και εκδρομές στη Χαλκιδική και στον Όλυμπο, ένα [οικογενειακό](/c/large). Για βόλτες στη Νέα Παραλία, ένα [cabrio](/c/luxury-convertible).',
            'Ναι. Επιλέξτε «Οδηγός (σοφέρ)» στα πρόσθετα της κράτησης ή στείλτε μας μήνυμα. Διαθέτουμε επαγγελματίες οδηγούς με Mercedes V-Class, Mercedes Vito και Range Rover για transfers, βραδινές εξόδους και εκδηλώσεις.'
                => 'Κατόπιν αιτήματος. Επιλέξτε «Οδηγός (σοφέρ)» στα πρόσθετα της κράτησης ή στείλτε μας μήνυμα και θα σας επιβεβαιώσουμε αν υπάρχει διαθέσιμος οδηγός για τις ημερομηνίες σας.',
            // The airport-transfer question goes (it promised the V-Class and the Range Rover).
            "\n\nQ+: Κάνετε transfers από το αεροδρόμιο;\nΝαι. Με Mercedes V-Class ή Range Rover και επαγγελματία οδηγό, από το αεροδρόμιο Μακεδονία, τον σιδηροδρομικό σταθμό και το λιμάνι προς όλη τη Θεσσαλονίκη. Επιλέξτε «Οδηγός (σοφέρ)» στα πρόσθετα ή στείλτε μας μήνυμα στο WhatsApp."
                => '',
        ],
        'faq_en' => [
            'At those times automatic cars, convertibles, SUVs and VIP vans are usually booked up weeks ahead.'
                => 'At those times automatic cars and convertibles are usually booked up weeks ahead.',
            'For most cars: 23, with a licence held for at least 2 years. For luxury cars, 4x4s and VIP vans: 25, with a licence held for at least 3 years.'
                => '23, with a licence held for at least 2 years, for every car in our fleet.',
            'With a 4x4, yes, on passable dirt roads. The other cars may only be driven on paved roads. No vehicle is allowed on sand, beaches or off-road.'
                => 'No. Our cars may only be driven on paved roads. No vehicle is allowed on dirt roads, sand, beaches or off-road.',
            'For couples and the city centre, a [small car](/c/small). For families with luggage, a [family car](/c/large). For day trips to Halkidiki and Mount Olympus, an [SUV or 4x4](/c/crossover-suv). For drives along the seafront, a [convertible](/c/luxury-convertible). For groups of up to 9, a [VIP van](/c/vip-van).'
                => 'For couples and the city centre, a [small car](/c/small). For four people, a [medium car](/c/medium). For families with luggage and day trips to Halkidiki and Mount Olympus, a [family car](/c/large). For drives along the seafront, a [convertible](/c/luxury-convertible).',
            'Yes. Choose "Chauffeur" in the extras of your booking or send us a message. We have professional drivers with Mercedes V-Class, Mercedes Vito and Range Rover for transfers, nights out and events.'
                => 'On request. Choose "Chauffeur" in the extras of your booking or send us a message, and we will confirm whether a driver is available for your dates.',
            "\n\nQ+: Do you do airport transfers?\nYes. With a Mercedes V-Class or Range Rover and a professional driver, from Thessaloniki Airport, the railway station and the port to anywhere in Thessaloniki. Choose \"Chauffeur\" in the extras or send us a WhatsApp message."
                => '',
        ],
    ];

    public function up(): void
    {
        DB::table('vehicles')->whereIn('slug', self::REMOVED)->where('is_active', true)->update(['is_active' => false, 'updated_at' => now()]);

        if (Category::exists()) {
            // Names ("Cabrio"), and the removed vehicles taken out of the categories still shown.
            CategoryCatalog::sync();

            $english = CategoryCatalog::english();
            foreach (CategoryCatalog::all() as $slug => [, , , $h1, $title, $desc, $intro]) {
                if (CategoryCatalog::isHidden($slug) || ! ($c = Category::where('slug', $slug)->first())) {
                    continue;
                }
                $new = ['h1_el' => $h1, 'meta_title_el' => $title, 'meta_description_el' => $desc, 'intro_el' => $intro];
                if (isset($english[$slug])) {
                    $new += array_combine(['h1_en', 'meta_title_en', 'meta_description_en', 'intro_en'], $english[$slug]);
                }
                foreach ($new as $field => $text) {
                    if (blank($c->{$field}) || preg_match(self::OUTDATED, (string) $c->{$field})) {
                        $c->{$field} = $text;
                    }
                }
                $c->save();
            }
        }

        foreach (self::FAQ as $key => $changes) {
            $text = Setting::get($key);
            if (filled($text)) {
                $updated = strtr(str_replace("\r\n", "\n", $text), $changes);
                if ($updated !== str_replace("\r\n", "\n", $text)) {
                    Setting::put($key, $updated);
                }
            }
        }
    }

    public function down(): void
    {
        // Texts are not restored; the vehicles can be made active again in admin → Στόλος.
    }
};
