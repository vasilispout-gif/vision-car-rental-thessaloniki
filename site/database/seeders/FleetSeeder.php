<?php

namespace Database\Seeders;

use App\Models\Extra;
use App\Models\Location;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class FleetSeeder extends Seeder
{
    public function run(): void
    {
        // Ordered smallest to largest.
        // [slug, type, name, label_el, label_en, seats, doors, bags, transmission, photos, (unused), description_el]
        // Categories come from App\Support\CategoryCatalog (same addresses as the old site).
        // Cars in CategoryCatalog::REMOVED_VEHICLES left the fleet (December 2026): kept, but inactive.
        $fleet = [
            ['panda', 'car', 'Fiat Panda', 'Μικρό', 'Small', 4, 5, 1, 'M', 3, ['car', 'small'], null],
            ['picanto', 'car', 'Kia Picanto', 'Μικρό', 'Small', 4, 5, 1, 'M', 3, ['car', 'small'], null],
            ['aygo', 'car', 'Toyota Aygo', 'Μικρό', 'Small', 4, 5, 1, 'M', 4, ['car', 'small'], null],
            ['fiat500', 'car', 'Fiat 500 Cabrio', 'Cabrio · χειροκίνητο', 'Convertible · manual', 4, 2, 1, 'M', 4, ['car', 'cabrio', 'small'],
                'Ανοιγόμενη οροφή, για βόλτες στην παραλία της πόλης και εύκολο παρκάρισμα στο κέντρο.'],
            ['fiat500a', 'car', 'Fiat 500 Cabrio', 'Cabrio · αυτόματο', 'Convertible · automatic', 4, 2, 1, 'A', 4, ['car', 'cabrio', 'small'],
                'Ανοιγόμενη οροφή και αυτόματο κιβώτιο, για άνετη οδήγηση στην κίνηση της Θεσσαλονίκης και βόλτες στη Νέα Παραλία.'],
            ['mini', 'car', 'Mini Cooper Cabrio', 'Cabrio', 'Convertible', 4, 2, 1, 'A', 5, ['car', 'cabrio'],
                'Κατεβάστε την οροφή και ανεβείτε στην Άνω Πόλη με θέα την πόλη και τον Θερμαϊκό.'],
            ['c3', 'car', 'Citroën C3', 'Μεσαίο', 'Medium', 5, 5, 2, 'M', 3, ['car', 'small'], null],
            ['corsa', 'car', 'Opel Corsa', 'Μεσαίο', 'Medium', 5, 5, 2, 'A', 3, ['car', 'small'], null],
            ['clio', 'car', 'Renault Clio', 'Μεσαίο', 'Medium', 5, 5, 2, 'M', 4, ['car', 'small'], null],
            ['tipo', 'car', 'Fiat Tipo', 'Οικογενειακό', 'Family', 5, 5, 3, 'M', 4, ['car'], null],
            ['p308', 'car', 'Peugeot 308', 'Οικογενειακό', 'Family', 5, 5, 3, 'A', 4, ['car'], null],
            ['stonic', 'car', 'Kia Stonic', 'Compact SUV', 'Compact SUV', 5, 5, 3, 'M', 4, ['car', 'suv'], null],
            ['p2008', 'car', 'Peugeot 2008', 'Compact SUV', 'Compact SUV', 5, 5, 3, 'A', 4, ['car', 'suv'], null],
            ['wrangler', 'car', 'Jeep Wrangler Unlimited', '4x4 · ανοιχτή οροφή', '4x4 · open top', 5, 5, 3, 'A', 10, ['car', 'suv'],
                'Ανοιχτή οροφή, ψηλή θέση οδήγησης και 4x4 για εκδρομές στη Χαλκιδική και στους ορεινούς δρόμους του Ολύμπου.'],
            ['rrsport', 'car', 'Range Rover Sport', 'Πολυτελές SUV', 'Luxury SUV', 5, 5, 4, 'A', 9, ['car', 'suv'],
                'Το μαύρο Range Rover Sport για επαγγελματικές συναντήσεις, βραδινές εξόδους και transfers με στυλ.'],
            ['vito', 'car', 'Mercedes Vito', 'VIP Van · 9 θέσεις', 'VIP Van · 9 seats', 9, 5, 6, 'A', 6, ['car', 'van'],
                'Μαύρο Mercedes Vito με premium μάσκα και ηλιοπροστασία στα πίσω τζάμια. Ιδανικό για μεγάλες παρέες και VIP transfers, με ή χωρίς οδηγό.'],
            ['vclass', 'car', 'Mercedes V-Class', 'VIP Van · 7 θέσεις', 'VIP Van · 7 seats', 7, 5, 6, 'A', 4, ['car', 'van'],
                'Για παρέες, οικογένειες και VIP transfers από το αεροδρόμιο, τον σταθμό και το λιμάνι, με ή χωρίς οδηγό.'],
        ];

        // Versions of the same car share one set of photos.
        $photoSlug = ['fiat500a' => 'fiat500'];
        $rates = (require database_path('migrations/2026_12_04_000007_small_car_prices_plus_vat.php'))::RATES
            + (require database_path('migrations/2026_12_04_000008_medium_and_family_car_prices.php'))::RATES;
        $thessaloniki = (require database_path('migrations/2026_12_04_000002_fleet_photos_white_tower.php'))::PHOTOS;
        // How the main photo is cropped on cards (CSS object-position).
        $crop = ['vclass' => '50% 74%', 'panda' => '50% 62%',
            'p308' => '50% 55%', 'corsa' => '50% 55%', 'c3' => '50% 55%', 'picanto' => '50% 55%'];

        foreach ($fleet as $i => [$slug, $type, $name, $labelEl, $labelEn, $seats, $doors, $bags, $trans, $photos, $cats, $desc]) {
            $vehicle = Vehicle::updateOrCreate(['slug' => $slug], [
                'type' => $type,
                'name' => $name,
                'label_el' => $labelEl,
                'label_en' => $labelEn,
                'seats' => $seats,
                'doors' => $doors,
                'bags' => $bags,
                'transmission' => $trans,
                'licence' => 'B',
                'description_el' => $desc,
                // Small cars 30 €, medium and family 40 € a day + VAT (see the migrations); the rest on request until set in the admin.
                'daily_rate' => $rates[$slug] ?? null,
                'units' => 1,
                'is_active' => ! in_array($slug, \App\Support\CategoryCatalog::REMOVED_VEHICLES, true),
                'sort_order' => ($i + 1) * 10,
                'photo_position' => $crop[$slug] ?? '50% 60%',
            ]);

            $vehicle->photos()->delete();
            // Thessaloniki photos (White Tower) where they exist; otherwise the original set.
            $files = $thessaloniki[$slug] ?? array_map(fn ($p) => ($photoSlug[$slug] ?? $slug)."-{$p}", range(1, $photos));
            foreach ($files as $p => $file) {
                $vehicle->photos()->create([
                    'path' => "images/fleet/{$file}.webp",
                    'alt' => $name,
                    'sort_order' => $p,
                ]);
            }
            if (isset($thessaloniki[$slug])) {
                $vehicle->update(['photo_position' => '50% 65%']);
            }
        }

        // Vehicles, extras and places of the old island site that Thessaloniki does not use: hidden, not deleted (old bookings may point to them).
        Vehicle::whereIn('slug', ['scooter', 'atv', 'rzr'])->update(['is_active' => false]);
        Extra::where('slug', 'helmet')->update(['is_active' => false]);
        Location::whereIn('slug', ['office', 'newport', 'oldport'])->update(['is_active' => false]);

        \App\Support\CategoryCatalog::sync();

        // [slug, name_el, name_en, description_el, pricing, price, max_total, max_qty, vehicle types]
        $extras = [
            ['chauffeur', 'Οδηγός (σοφέρ)', 'Chauffeur', 'Επαγγελματίας οδηγός για transfer ή για όλη την ενοικίαση', 'on_request', null, null, 1, ['car']],
            ['driver', 'Επιπλέον οδηγός', 'Additional driver', 'Δεύτερος ασφαλισμένος οδηγός', 'per_day', 10, 100, 2, ['car']],
            ['seat', 'Παιδικό κάθισμα', 'Child seat', 'Για παιδιά 0–4 ετών', 'per_day', 8, 60, 3, ['car']],
            ['booster', 'Κάθισμα booster', 'Booster seat', 'Για παιδιά 4–12 ετών', 'per_day', 6, 45, 3, ['car']],
        ];
        foreach ($extras as $i => [$slug, $el, $en, $descEl, $pricing, $price, $max, $qty, $types]) {
            Extra::updateOrCreate(['slug' => $slug], [
                'name_el' => $el, 'name_en' => $en, 'description_el' => $descEl,
                'pricing' => $pricing, 'price' => $price, 'max_total' => $max,
                'max_quantity' => $qty, 'vehicle_types' => $types, 'is_active' => true, 'sort_order' => $i,
            ]);
        }

        // [slug, name_el, name_en, short_el, note_el, is_custom, lat, lng]
        $locations = [
            ['airport', 'Αεροδρόμιο Θεσσαλονίκης «Μακεδονία»', 'Thessaloniki Airport (SKG)', 'Αεροδρόμιο',
                'Σας περιμένουμε στις αφίξεις. Μας δίνετε τον αριθμό πτήσης.', false, 40.5197, 22.9709],
            ['station', 'Νέος Σιδηροδρομικός Σταθμός Θεσσαλονίκης', 'Thessaloniki Railway Station', 'Σιδηροδρομικός σταθμός',
                'Σας περιμένουμε έξω από την κεντρική είσοδο του σταθμού.', false, 40.6441, 22.9292],
            ['ktel', 'ΚΤΕΛ Μακεδονία', 'KTEL Macedonia bus station', 'ΚΤΕΛ',
                'Σας περιμένουμε στον υπεραστικό σταθμό λεωφορείων ΚΤΕΛ Μακεδονία.', false, 40.6560, 22.9031],
            ['port', 'Λιμάνι Θεσσαλονίκης', 'Thessaloniki Port', 'Λιμάνι',
                'Παράδοση στον σταθμό επιβατών του λιμανιού.', false, 40.6352, 22.9338],
            ['custom', 'Η τοποθεσία σας', 'Your location', 'Η τοποθεσία σας',
                'Ξενοδοχείο, σπίτι ή οποιαδήποτε διεύθυνση στη Θεσσαλονίκη (κέντρο, Καλαμαριά, Πανόραμα, Θέρμη κ.ά.).', true, null, null],
        ];
        foreach ($locations as $i => [$slug, $el, $en, $short, $note, $custom, $lat, $lng]) {
            Location::updateOrCreate(['slug' => $slug], [
                'name_el' => $el, 'name_en' => $en, 'short_el' => $short, 'short_en' => $en,
                'note_el' => $note, 'is_custom' => $custom, 'lat' => $lat, 'lng' => $lng,
                'fee' => 0, 'is_active' => true, 'sort_order' => $i,
            ]);
        }
    }
}
