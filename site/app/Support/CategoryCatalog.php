<?php

namespace App\Support;

/**
 * The vehicle categories, with the same addresses (/c/...) as the old visionrentacar.gr,
 * so the pages keep their place on Google. Texts can later be edited from the admin.
 *
 * slug => [parent, name_el, name_en, h1_el, meta_title_el, meta_description_el, intro_el, vehicles]
 */
class CategoryCatalog
{
    public static function all(): array
    {
        return [
            'cars' => [null, 'Αυτοκίνητα', 'Cars',
                'Ενοικίαση αυτοκινήτων στη Μύκονο',
                'Ενοικίαση Αυτοκινήτων Μύκονος | Μικρά, SUV, Cabrio, 4x4 | Vision',
                'Νοικιάστε αυτοκίνητο στη Μύκονο: μικρά, μεσαία, οικογενειακά, SUV, cabrio, 4x4 και VIP Van. Παράδοση στο αεροδρόμιο, στο λιμάνι και στο ξενοδοχείο σας.',
                "Ο στόλος της Vision στη Μύκονο καλύπτει κάθε ανάγκη: μικρά αυτοκίνητα για τα στενά της Χώρας, μεσαία και οικογενειακά για άνεση στις διαδρομές, crossover και SUV για παρέες, cabrio και πολυτελή για ηλιοβασιλέματα, 4x4 για τους χωματόδρομους προς τις πιο απομονωμένες παραλίες και VIP Van για μεγάλες παρέες.\n\nΣας παραδίδουμε το αυτοκίνητο στο αεροδρόμιο της Μυκόνου, στο νέο λιμάνι, στο ξενοδοχείο ή στη βίλα σας, και το παραλαμβάνουμε από όπου σας βολεύει. Η κράτηση γίνεται online χωρίς πιστωτική κάρτα και το κατάστημά μας στον Ορνό είναι ανοιχτό 24 ώρες το 24ωρο.",
                ['panda', 'picanto', 'aygo', 'fiat500', 'fiat500a', 'mini', 'c3', 'corsa', 'clio', 'tipo', 'p308', 'stonic', 'p2008', 'wrangler', 'rrsport', 'vito', 'vclass']],
            'small' => ['cars', 'Μικρά', 'Small', 'Ενοικίαση μικρού αυτοκινήτου στη Μύκονο',
                'Μικρό Αυτοκίνητο Μύκονος | Fiat Panda, Kia Picanto, Aygo | Vision',
                'Μικρά αυτοκίνητα για ενοικίαση στη Μύκονο: Fiat Panda, Kia Picanto, Toyota Aygo και Fiat 500. Εύκολο παρκάρισμα στη Χώρα, παράδοση όπου βρίσκεστε.',
                "Στη Μύκονο οι δρόμοι είναι στενοί και το παρκάρισμα στη Χώρα και στις δημοφιλείς παραλίες δύσκολο. Ένα μικρό αυτοκίνητο είναι η πιο πρακτική επιλογή για ζευγάρια και μικρές παρέες: χωράει παντού, καταναλώνει λίγο και σας πηγαίνει άνετα από τον Ορνό και τον Πλατύ Γιαλό μέχρι την Άνω Μερά.\n\nΔιαλέξτε ανάμεσα σε Fiat Panda, Kia Picanto, Toyota Aygo και Fiat 500, με χειροκίνητο ή αυτόματο κιβώτιο. Σας φέρνουμε το αυτοκίνητο στο αεροδρόμιο, στο λιμάνι ή στο ξενοδοχείο σας.",
                ['panda', 'picanto', 'aygo', 'fiat500', 'fiat500a']],
            'medium' => ['cars', 'Μεσαία', 'Medium', 'Ενοικίαση μεσαίου αυτοκινήτου στη Μύκονο',
                'Μεσαίο Αυτοκίνητο Μύκονος | Citroën C3, Opel Corsa, Clio | Vision',
                'Μεσαία αυτοκίνητα για ενοικίαση στη Μύκονο: Citroën C3, Opel Corsa και Renault Clio, με 5 θέσεις και χειροκίνητο ή αυτόματο κιβώτιο.',
                "Τα μεσαία αυτοκίνητα συνδυάζουν μικρές διαστάσεις για τα στενά της Μυκόνου με περισσότερο χώρο για επιβάτες και αποσκευές. Με 5 θέσεις και 5 πόρτες είναι ιδανικά για τέσσερα άτομα που θέλουν να γυρίσουν όλο το νησί με άνεση.\n\nΣτον στόλο μας θα βρείτε Citroën C3, Opel Corsa με αυτόματο κιβώτιο και Renault Clio. Παράδοση στο αεροδρόμιο, στο λιμάνι ή στο ξενοδοχείο σας, κράτηση online χωρίς κάρτα.",
                ['c3', 'corsa', 'clio']],
            'large' => ['cars', 'Μεγάλα', 'Large', 'Ενοικίαση οικογενειακού αυτοκινήτου στη Μύκονο',
                'Οικογενειακό Αυτοκίνητο Μύκονος | Fiat Tipo, Peugeot 308 | Vision',
                'Μεγάλα, οικογενειακά αυτοκίνητα για ενοικίαση στη Μύκονο: Fiat Tipo και Peugeot 308 με μεγάλο πορτμπαγκάζ. Παιδικά καθίσματα κατόπιν αιτήματος.',
                "Για οικογένειες και παρέες με βαλίτσες, ένα μεγαλύτερο αυτοκίνητο κάνει τις διακοπές πιο άνετες. Το Fiat Tipo και το Peugeot 308 με αυτόματο κιβώτιο έχουν 5 θέσεις και πορτμπαγκάζ για τρεις βαλίτσες.\n\nΜπορείτε να προσθέσετε παιδικό κάθισμα ή booster και επιπλέον οδηγό στην κράτηση. Παραλαμβάνετε το αυτοκίνητο κατευθείαν στο αεροδρόμιο ή στο λιμάνι, χωρίς να χρειαστεί ταξί.",
                ['tipo', 'p308']],
            'crossover-suv' => ['cars', 'Crossover / SUV', 'Crossover / SUV', 'Ενοικίαση SUV στη Μύκονο',
                'SUV Μύκονος | Kia Stonic, Peugeot 2008 | Ενοικίαση | Vision',
                'Ενοικίαση crossover και SUV στη Μύκονο: Kia Stonic και Peugeot 2008. Ψηλή θέση οδήγησης και χώρος για παρέες, με παράδοση όπου βρίσκεστε.',
                "Τα crossover και SUV προσφέρουν ψηλή θέση οδήγησης, καλή ορατότητα στις στροφές του νησιού και περισσότερο χώρο για την παρέα και τις αποσκευές. Είναι η ισορροπημένη επιλογή για όσους θέλουν άνεση χωρίς το μέγεθος ενός μεγάλου 4x4.\n\nΔιαλέξτε Kia Stonic ή Peugeot 2008 με αυτόματο κιβώτιο. Για πιο απαιτητικές διαδρομές, δείτε και τα 4x4 μας, το Jeep Wrangler και το Range Rover Sport.",
                ['stonic', 'p2008']],
            'luxury-convertible' => ['cars', 'Πολυτελή & Cabrio', 'Luxury / Convertible', 'Ενοικίαση cabrio και πολυτελών αυτοκινήτων στη Μύκονο',
                'Cabrio & Πολυτελή Αυτοκίνητα Μύκονος | Mini, Fiat 500, Range Rover | Vision',
                'Ενοικίαση cabrio και πολυτελών αυτοκινήτων στη Μύκονο: Mini Cooper Cabrio, Fiat 500 Cabrio και Range Rover Sport, για ηλιοβασιλέματα και βραδινές εξόδους.',
                "Η Μύκονος απολαμβάνεται καλύτερα με ανοιχτή οροφή. Το Mini Cooper Cabrio και το Fiat 500 Cabrio σας πάνε από τη Χώρα στον φάρο του Αρμενιστή για το ηλιοβασίλεμα, με θέα το Αιγαίο σε κάθε στροφή.\n\nΓια βραδινές εξόδους, εκδηλώσεις και transfers με στυλ, το μαύρο Range Rover Sport είναι η πιο εντυπωσιακή επιλογή του στόλου μας. Παράδοση στο ξενοδοχείο ή στη βίλα σας, όποια ώρα σας βολεύει.",
                ['fiat500', 'fiat500a', 'mini', 'rrsport']],
            '4x4' => ['cars', '4x4', '4x4', 'Ενοικίαση 4x4 και τζιπ στη Μύκονο',
                'Ενοικίαση 4x4 & Τζιπ Μύκονος | Jeep Wrangler, Range Rover | Vision',
                'Ενοικίαση 4x4 στη Μύκονο: Jeep Wrangler Unlimited με ανοιχτή οροφή και Range Rover Sport. Για χωματόδρομους και απομονωμένες παραλίες.',
                "Πολλές από τις ομορφότερες παραλίες της Μυκόνου, κυρίως στο βόρειο και ανατολικό μέρος του νησιού, φτάνονται από χωματόδρομο. Ένα 4x4 σας δίνει την ελευθερία να τις εξερευνήσετε με ασφάλεια και άνεση.\n\nΤο Jeep Wrangler Unlimited με αφαιρούμενη οροφή είναι το πιο αγαπημένο αυτοκίνητο των επισκεπτών μας, ενώ το Range Rover Sport συνδυάζει 4x4 ικανότητες με πολυτέλεια. Και τα δύο με αυτόματο κιβώτιο και χώρο για πέντε άτομα.",
                ['wrangler', 'rrsport']],
            'vip-van' => ['cars', 'VIP Van', 'VIP Van', 'Ενοικίαση VIP Van στη Μύκονο',
                'VIP Van Μύκονος | Mercedes V-Class, Vito | Με ή χωρίς οδηγό | Vision',
                'Mercedes V-Class και Vito για ενοικίαση στη Μύκονο, με ή χωρίς οδηγό. Για μεγάλες παρέες, οικογένειες και VIP transfers από αεροδρόμιο και λιμάνι.',
                "Για παρέες έως εννέα ατόμων, οικογένειες με πολλές αποσκευές ή VIP μεταφορές, τα Mercedes V-Class και Vito προσφέρουν άνεση, χώρο και στυλ. Μπορείτε να τα νοικιάσετε και να τα οδηγήσετε εσείς ή να τα κλείσετε με επαγγελματία οδηγό.\n\nΑναλαμβάνουμε transfers από το αεροδρόμιο και τα λιμάνια της Μυκόνου προς όλο το νησί, καθώς και μετακινήσεις για βραδινές εξόδους, γάμους και εκδηλώσεις. Επιλέξτε «Οδηγός (σοφέρ)» στα πρόσθετα της κράτησης.",
                ['vito', 'vclass']],
            'atv' => [null, 'ATV', 'ATV', 'Ενοικίαση ATV (γουρούνας) στη Μύκονο',
                'Ενοικίαση ATV Μύκονος | Γουρούνα CFMOTO με κράνη | Vision',
                'Ενοικίαση ATV (γουρούνας) στη Μύκονο: CFMOTO CForce 450 για δύο άτομα, με κράνη και μπαγκαζιέρα. Παράδοση στο ξενοδοχείο σας.',
                "Η γουρούνα (ATV) είναι ο πιο διασκεδαστικός τρόπος να γνωρίσετε τη Μύκονο. Περνά από στενούς δρόμους, παρκάρει εύκολα στις παραλίες και σας πηγαίνει και εκεί όπου ο δρόμος γίνεται χωματόδρομος.\n\nΤο CFMOTO CForce 450 είναι για δύο άτομα, με μπαγκαζιέρα για τα πράγματα της παραλίας. Κράνη δίνονται μαζί, και για τον συνοδηγό. Για την ενοικίαση ATV χρειάζεστε δίπλωμα αυτοκινήτου σε ισχύ.",
                ['atv']],
            'buggies' => [null, 'Buggy', 'Buggies', 'Ενοικίαση buggy στη Μύκονο',
                'Ενοικίαση Buggy Μύκονος | Polaris RZR | Vision',
                'Ενοικίαση buggy στη Μύκονο: Polaris RZR με προστατευτικό κλωβό, για δύο άτομα. Για τους πιο δύσβατους δρόμους και τις κρυφές παραλίες.',
                "Το buggy συνδυάζει την ελευθερία ενός ATV με την ασφάλεια και την άνεση ενός αυτοκινήτου: κάθεστε δίπλα δίπλα, με ζώνες και προστατευτικό κλωβό, και οι αναρτήσεις του απορροφούν τους πιο δύσβατους δρόμους του νησιού.\n\nΤο Polaris RZR είναι για δύο άτομα και δίνεται με κράνη. Ιδανικό για να φτάσετε στις κρυφές παραλίες της Μυκόνου. Για την ενοικίαση buggy χρειάζεστε δίπλωμα αυτοκινήτου σε ισχύ.",
                ['rzr']],
            'scooters' => [null, 'Scooter', 'Scooters', 'Ενοικίαση scooter στη Μύκονο',
                'Ενοικίαση Scooter Μύκονος | Μηχανάκι 125cc | Vision',
                'Ενοικίαση scooter 125cc στη Μύκονο με κράνη. Εύκολο παρκάρισμα στη Χώρα και γρήγορες μετακινήσεις ανάμεσα στις παραλίες.',
                "Με ένα scooter κινείστε γρήγορα και παρκάρετε παντού, ακόμα και τις πιο πολυσύχναστες ώρες στη Χώρα και στις παραλίες του νότου. Είναι η πιο οικονομική και ευέλικτη επιλογή για ένα ή δύο άτομα.\n\nΤο scooter 125cc δίνεται με κράνη για οδηγό και συνοδηγό. Για την ενοικίαση scooter χρειάζεστε δίπλωμα μοτοσικλέτας σε ισχύ.",
                ['scooter']],
        ];
    }

    /** English texts: slug => [h1, meta title, meta description, intro]. */
    public static function english(): array
    {
        return [
            'cars' => ['Car rental in Mykonos',
                'Car Rental Mykonos | Small, SUV, Convertible, 4x4 | Vision',
                'Rent a car in Mykonos: small, medium and family cars, SUVs, convertibles, 4x4 and VIP vans. Delivery to the airport, the port and your hotel.',
                "The Vision fleet in Mykonos covers every need: small cars for the narrow streets of Mykonos Town, medium and family cars for comfortable drives, crossovers and SUVs for groups, convertibles and luxury cars for sunsets, 4x4s for the dirt roads to the most secluded beaches and VIP vans for large groups.\n\nWe deliver your car to Mykonos airport, the new port, your hotel or villa, and collect it wherever suits you. You book online with no credit card, and our store in Ornos is open 24 hours a day."],
            'small' => ['Small car rental in Mykonos',
                'Small Car Rental Mykonos | Fiat Panda, Kia Picanto, Aygo | Vision',
                'Small cars for rent in Mykonos: Fiat Panda, Kia Picanto, Toyota Aygo and Fiat 500. Easy parking in Mykonos Town, delivered where you are.',
                "Roads in Mykonos are narrow and parking in town and at the popular beaches is hard. A small car is the most practical choice for couples and small groups: it fits everywhere, uses little fuel and takes you easily from Ornos and Platis Gialos up to Ano Mera.\n\nChoose from the Fiat Panda, Kia Picanto, Toyota Aygo and Fiat 500, with manual or automatic gearbox. We bring the car to the airport, the port or your hotel."],
            'medium' => ['Medium car rental in Mykonos',
                'Medium Car Rental Mykonos | Citroën C3, Opel Corsa, Clio | Vision',
                'Medium cars for rent in Mykonos: Citroën C3, Opel Corsa and Renault Clio, with 5 seats and manual or automatic gearbox.',
                "Medium cars combine compact size for the narrow roads of Mykonos with more room for passengers and luggage. With 5 seats and 5 doors they are ideal for four people who want to explore the whole island in comfort.\n\nOur fleet includes the Citroën C3, the Opel Corsa with automatic gearbox and the Renault Clio. Delivery to the airport, the port or your hotel, and online booking with no credit card."],
            'large' => ['Family car rental in Mykonos',
                'Family Car Rental Mykonos | Fiat Tipo, Peugeot 308 | Vision',
                'Large family cars for rent in Mykonos: Fiat Tipo and Peugeot 308 with a big boot. Child seats on request.',
                "For families and groups with luggage, a bigger car makes the holiday easier. The Fiat Tipo and the automatic Peugeot 308 have 5 seats and boot space for three suitcases.\n\nYou can add a child seat or booster and an additional driver to your booking. Pick up the car right at the airport or the port, without needing a taxi."],
            'crossover-suv' => ['SUV rental in Mykonos',
                'SUV Rental Mykonos | Kia Stonic, Peugeot 2008 | Vision',
                'Crossover and SUV rental in Mykonos: Kia Stonic and Peugeot 2008. High driving position and room for groups, delivered where you are.',
                "Crossovers and SUVs give you a high driving position, good visibility on the island's bends and more room for your group and luggage. They are the balanced choice if you want comfort without the size of a large 4x4.\n\nChoose the Kia Stonic or the automatic Peugeot 2008. For rougher roads, see our 4x4s too: the Jeep Wrangler and the Range Rover Sport."],
            'luxury-convertible' => ['Convertible and luxury car rental in Mykonos',
                'Convertible & Luxury Car Rental Mykonos | Mini, Fiat 500, Range Rover | Vision',
                'Rent a convertible or luxury car in Mykonos: Mini Cooper Cabrio, Fiat 500 Cabrio and Range Rover Sport, for sunsets and nights out.',
                "Mykonos is best enjoyed with the roof down. The Mini Cooper Cabrio and the Fiat 500 Cabrio take you from Mykonos Town to Armenistis lighthouse for the sunset, with views of the Aegean at every bend.\n\nFor nights out, events and transfers in style, the black Range Rover Sport is the most impressive car in our fleet. Delivered to your hotel or villa, at any time that suits you."],
            '4x4' => ['4x4 and jeep rental in Mykonos',
                '4x4 & Jeep Rental Mykonos | Jeep Wrangler, Range Rover | Vision',
                '4x4 rental in Mykonos: open-top Jeep Wrangler Unlimited and Range Rover Sport. For dirt roads and secluded beaches.',
                "Many of the most beautiful beaches in Mykonos, especially in the north and east of the island, are reached by dirt road. A 4x4 gives you the freedom to explore them safely and comfortably.\n\nThe Jeep Wrangler Unlimited with removable roof is our guests' favourite car, while the Range Rover Sport combines 4x4 ability with luxury. Both are automatic and seat five."],
            'vip-van' => ['VIP van rental in Mykonos',
                'VIP Van Mykonos | Mercedes V-Class, Vito | With or without driver | Vision',
                'Mercedes V-Class and Vito for rent in Mykonos, with or without a driver. For large groups, families and VIP transfers from the airport and port.',
                "For groups of up to nine, families with lots of luggage or VIP transfers, the Mercedes V-Class and Vito offer comfort, space and style. You can rent and drive them yourself, or book them with a professional driver.\n\nWe arrange transfers from Mykonos airport and ports to the whole island, as well as rides for nights out, weddings and events. Choose \"Chauffeur\" in the extras of your booking."],
            'atv' => ['ATV (quad) rental in Mykonos',
                'ATV Rental Mykonos | CFMOTO quad with helmets | Vision',
                'ATV (quad bike) rental in Mykonos: CFMOTO CForce 450 for two, with helmets and a top box. Delivered to your hotel.',
                "An ATV (quad) is the most fun way to discover Mykonos. It handles narrow roads, parks easily at the beaches and takes you where the road turns to dirt.\n\nThe CFMOTO CForce 450 seats two and has a top box for your beach things. Helmets are included, for the passenger too. To rent an ATV you need a valid car driving licence."],
            'buggies' => ['Buggy rental in Mykonos',
                'Buggy Rental Mykonos | Polaris RZR | Vision',
                'Buggy rental in Mykonos: Polaris RZR with a roll cage, for two people. For the roughest roads and hidden beaches.',
                "A buggy combines the freedom of an ATV with the safety and comfort of a car: you sit side by side, with seat belts and a roll cage, and its suspension soaks up the roughest roads on the island.\n\nThe Polaris RZR seats two and comes with helmets. Ideal for reaching the hidden beaches of Mykonos. To rent a buggy you need a valid car driving licence."],
            'scooters' => ['Scooter rental in Mykonos',
                'Scooter Rental Mykonos | 125cc with helmets | Vision',
                'Rent a 125cc scooter in Mykonos with helmets. Easy parking in Mykonos Town and quick trips between the beaches.',
                "With a scooter you get around fast and park anywhere, even at the busiest times in town and at the beaches of the south coast. It is the most affordable and flexible choice for one or two people.\n\nThe 125cc scooter comes with helmets for rider and passenger. To rent a scooter you need a valid motorcycle licence."],
        ];
    }

    /** Vehicle slugs whose card label changes with the new categories. */
    public const LABELS = ['c3' => ['Μεσαίο', 'Medium'], 'corsa' => ['Μεσαίο', 'Medium'], 'clio' => ['Μεσαίο', 'Medium']];

    /** Old category slug => new one (for databases installed before this change). */
    public const RENAMED = ['car' => 'cars', 'moto' => 'scooters', 'suv' => 'crossover-suv', 'cabrio' => 'luxury-convertible', 'van' => 'vip-van'];

    /** Create or update every category and put the known vehicles in them. */
    public static function sync(): void
    {
        foreach (self::RENAMED as $old => $new) {
            if (! \App\Models\Category::where('slug', $new)->exists()) {
                \App\Models\Category::where('slug', $old)->update(['slug' => $new]);
            }
        }
        \App\Models\Category::whereIn('slug', array_keys(self::RENAMED))->delete();

        $ids = [];
        $i = 0;
        foreach (self::all() as $slug => [$parent, $el, $en, $h1, $metaTitle, $metaDesc, $intro, $vehicles]) {
            $cat = \App\Models\Category::updateOrCreate(['slug' => $slug], [
                'name_el' => $el, 'name_en' => $en, 'sort_order' => $i++,
                'parent_id' => $parent ? $ids[$parent] : null,
            ]);
            // Texts: only fill in what is empty, never overwrite edits made in the admin.
            foreach (['h1_el' => $h1, 'meta_title_el' => $metaTitle, 'meta_description_el' => $metaDesc, 'intro_el' => $intro] as $f => $v) {
                if (blank($cat->{$f})) {
                    $cat->{$f} = $v;
                }
            }
            $cat->save();
            $ids[$slug] = $cat->id;
            $known = \App\Models\Vehicle::whereIn('slug', $vehicles)->pluck('id');
            $cat->vehicles()->syncWithoutDetaching($known);
            // Known vehicles that no longer belong here (e.g. C3 is now "medium", not "small").
            $cat->vehicles()->detach(\App\Models\Vehicle::whereIn('slug', self::knownSlugs())->whereNotIn('slug', $vehicles)->pluck('id'));
        }
        foreach (self::LABELS as $slug => [$el, $en]) {
            \App\Models\Vehicle::where('slug', $slug)->where('label_el', 'Μικρό')->update(['label_el' => $el, 'label_en' => $en]);
        }
    }

    private static function knownSlugs(): array
    {
        return array_values(array_unique(array_merge(...array_column(self::all(), 7))));
    }
}
