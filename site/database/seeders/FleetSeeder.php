<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Extra;
use App\Models\Location;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class FleetSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['car', 'Αυτοκίνητα', 'Cars'],
            ['atv', 'ATV & Buggy', 'ATV & Buggy'],
            ['moto', 'Scooter', 'Scooters'],
            ['suv', 'SUV & 4x4', 'SUV & 4x4'],
            ['cabrio', 'Cabrio', 'Convertibles'],
            ['small', 'Μικρά', 'Small cars'],
            ['van', 'VIP Van', 'VIP vans'],
        ];
        foreach ($categories as $i => [$slug, $el, $en]) {
            Category::updateOrCreate(['slug' => $slug], ['name_el' => $el, 'name_en' => $en, 'sort_order' => $i]);
        }

        // Ordered smallest to largest, then ATV/buggy and scooter.
        // [slug, type, name, label_el, label_en, seats, doors, bags, transmission, photos, categories, description_el]
        $fleet = [
            ['panda', 'car', 'Fiat Panda', 'Μικρό', 'Small', 4, 5, 1, 'M', 3, ['car', 'small'], null],
            ['picanto', 'car', 'Kia Picanto', 'Μικρό', 'Small', 4, 5, 1, 'M', 3, ['car', 'small'], null],
            ['aygo', 'car', 'Toyota Aygo', 'Μικρό', 'Small', 4, 5, 1, 'M', 4, ['car', 'small'], null],
            ['fiat500', 'car', 'Fiat 500 Cabrio', 'Cabrio · χειροκίνητο', 'Convertible · manual', 4, 2, 1, 'M', 4, ['car', 'cabrio', 'small'],
                'Ανοιγόμενη οροφή, για βόλτες προς τις παραλίες και άνετο παρκάρισμα στα στενά της Χώρας.'],
            ['fiat500a', 'car', 'Fiat 500 Cabrio', 'Cabrio · αυτόματο', 'Convertible · automatic', 4, 2, 1, 'A', 4, ['car', 'cabrio', 'small'],
                'Ανοιγόμενη οροφή και αυτόματο κιβώτιο, για άνετη οδήγηση στα στενά της Χώρας και βόλτες προς τις παραλίες.'],
            ['mini', 'car', 'Mini Cooper Cabrio', 'Cabrio', 'Convertible', 4, 2, 1, 'A', 5, ['car', 'cabrio'],
                'Κατεβάστε την οροφή και ανεβείτε προς την Άνω Μερά με θέα το Αιγαίο.'],
            ['c3', 'car', 'Citroën C3', 'Μικρό', 'Small', 5, 5, 2, 'M', 3, ['car', 'small'], null],
            ['corsa', 'car', 'Opel Corsa', 'Μικρό', 'Small', 5, 5, 2, 'A', 3, ['car', 'small'], null],
            ['clio', 'car', 'Renault Clio', 'Μικρό', 'Small', 5, 5, 2, 'M', 4, ['car', 'small'], null],
            ['tipo', 'car', 'Fiat Tipo', 'Οικογενειακό', 'Family', 5, 5, 3, 'M', 4, ['car'], null],
            ['p308', 'car', 'Peugeot 308', 'Οικογενειακό', 'Family', 5, 5, 3, 'A', 4, ['car'], null],
            ['stonic', 'car', 'Kia Stonic', 'Compact SUV', 'Compact SUV', 5, 5, 3, 'M', 4, ['car', 'suv'], null],
            ['p2008', 'car', 'Peugeot 2008', 'Compact SUV', 'Compact SUV', 5, 5, 3, 'A', 4, ['car', 'suv'], null],
            ['wrangler', 'car', 'Jeep Wrangler Unlimited', '4x4 · ανοιχτή οροφή', '4x4 · open top', 5, 5, 3, 'A', 10, ['car', 'suv'],
                'Ανοιχτή οροφή, ψηλή θέση οδήγησης και 4x4 για τους χωματόδρομους προς τις πιο απομονωμένες παραλίες.'],
            ['rrsport', 'car', 'Range Rover Sport', 'Πολυτελές SUV', 'Luxury SUV', 5, 5, 4, 'A', 9, ['car', 'suv'],
                'Το μαύρο Range Rover Sport για βραδινές εξόδους, ηλιοβασιλέματα στον Αρμενιστή και transfers με στυλ.'],
            ['vito', 'car', 'Mercedes Vito', 'VIP Van · 9 θέσεις', 'VIP Van · 9 seats', 9, 5, 6, 'A', 6, ['car', 'van'],
                'Μαύρο Mercedes Vito με premium μάσκα και ηλιοπροστασία στα πίσω τζάμια. Ιδανικό για μεγάλες παρέες και VIP transfers, με ή χωρίς οδηγό.'],
            ['vclass', 'car', 'Mercedes V-Class', 'VIP Van · 7 θέσεις', 'VIP Van · 7 seats', 7, 5, 6, 'A', 4, ['car', 'van'],
                'Για παρέες, οικογένειες και VIP transfers από το αεροδρόμιο και τα λιμάνια, με ή χωρίς οδηγό.'],
            ['scooter', 'moto', 'Scooter 125cc', 'Scooter', 'Scooter', 2, null, null, null, 1, ['moto'],
                'Εύκολο παρκάρισμα στη Χώρα και γρήγορες μετακινήσεις ανάμεσα στις παραλίες.'],
            ['atv', 'atv', 'CFMOTO CForce 450', 'ATV (γουρούνα)', 'ATV (quad)', 2, null, null, null, 1, ['atv'],
                'Η πιο διασκεδαστική επιλογή για τη Μύκονο. Για δύο άτομα, με μπαγκαζιέρα και κράνη.'],
            ['rzr', 'atv', 'Polaris RZR', 'Buggy', 'Buggy', 2, null, null, null, 1, ['atv'],
                'Buggy με προστατευτικό κλωβό και αναρτήσεις για τους πιο δύσβατους δρόμους του νησιού.'],
        ];

        // Versions of the same car share one set of photos.
        $photoSlug = ['fiat500a' => 'fiat500'];
        // How the main photo is cropped on cards (CSS object-position).
        $crop = ['vclass' => '50% 74%', 'panda' => '50% 62%', 'rzr' => '50% 62%', 'atv' => '50% 74%', 'scooter' => '50% 72%',
            'p308' => '50% 55%', 'corsa' => '50% 55%', 'c3' => '50% 55%', 'picanto' => '50% 55%'];

        $catIds = Category::pluck('id', 'slug');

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
                'licence' => $type === 'moto' ? 'A1' : 'B',
                'description_el' => $desc,
                'daily_rate' => null, // price on request until set in the admin
                'units' => 1,
                'is_active' => true,
                'sort_order' => ($i + 1) * 10,
                'photo_position' => $crop[$slug] ?? '50% 60%',
            ]);

            $vehicle->categories()->sync($cats ? collect($cats)->map(fn ($c) => $catIds[$c])->all() : []);

            $vehicle->photos()->delete();
            for ($p = 1; $p <= $photos; $p++) {
                $vehicle->photos()->create([
                    'path' => "images/fleet/".($photoSlug[$slug] ?? $slug)."-{$p}.webp",
                    'alt' => $name,
                    'sort_order' => $p - 1,
                ]);
            }
        }

        // [slug, name_el, name_en, description_el, pricing, price, max_total, max_qty, vehicle types]
        $extras = [
            ['helmet', 'Κράνος συνοδηγού', 'Passenger helmet', 'Δεύτερο κράνος στο σωστό μέγεθος', 'free', null, null, 1, ['atv', 'moto']],
            ['chauffeur', 'Οδηγός (σοφέρ)', 'Chauffeur', 'Επαγγελματίας οδηγός για transfer ή για όλη την ενοικίαση', 'on_request', null, null, 1, ['car']],
            ['driver', 'Επιπλέον οδηγός', 'Additional driver', 'Δεύτερος ασφαλισμένος οδηγός', 'per_day', 10, 100, 2, ['car', 'atv']],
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
            ['office', 'Κατάστημα Vision Ορνός', 'Vision store, Ornos', 'Ορνός',
                'Παραλαβή από το κατάστημά μας στον Ορνό.', false, 37.4251, 25.3189],
            ['airport', 'Αεροδρόμιο Μυκόνου', 'Mykonos Airport', 'Αεροδρόμιο',
                'Σας περιμένουμε στις αφίξεις. Μας δίνετε τον αριθμό πτήσης.', false, 37.4351, 25.3481],
            ['newport', 'Νέο λιμάνι Μυκόνου', 'Mykonos New Port', 'Νέο λιμάνι',
                'Παράδοση στην έξοδο του πλοίου ή του κρουαζιερόπλοιου.', false, 37.4614, 25.3279],
            ['custom', 'Η τοποθεσία σας', 'Your location', 'Η τοποθεσία σας',
                'Ξενοδοχείο, βίλα, παραλία ή οποιαδήποτε διεύθυνση στη Μύκονο.', true, null, null],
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
