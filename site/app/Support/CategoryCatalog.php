<?php

namespace App\Support;

/**
 * The vehicle categories (addresses /c/...). Texts can later be edited from the admin.
 *
 * slug => [parent, name_el, name_en, h1_el, meta_title_el, meta_description_el, intro_el, vehicles]
 */
class CategoryCatalog
{
    public static function all(): array
    {
        return [
            'cars' => [null, 'Αυτοκίνητα', 'Cars',
                'Ενοικίαση αυτοκινήτου στη Θεσσαλονίκη',
                'Ενοικίαση Αυτοκινήτου Θεσσαλονίκη | Αεροδρόμιο, 24/7 | Vision',
                'Ενοικίαση αυτοκινήτου στη Θεσσαλονίκη: μικρά, μεσαία, οικογενειακά και cabrio. Παράδοση στο αεροδρόμιο Μακεδονία και όπου βρίσκεστε, 24/7.',
                "Ο στόλος της Vision στη Θεσσαλονίκη καλύπτει κάθε ανάγκη: μικρά αυτοκίνητα για το κέντρο και την Άνω Πόλη, μεσαία και οικογενειακά για άνεση στις διαδρομές και για εκδρομές στη Χαλκιδική και στον Όλυμπο, και cabrio για βόλτες στη Νέα Παραλία.\n\nΣας παραδίδουμε το αυτοκίνητο στο αεροδρόμιο της Θεσσαλονίκης «Μακεδονία», στον σιδηροδρομικό σταθμό, στο ΚΤΕΛ, στο λιμάνι, στο ξενοδοχείο ή στο σπίτι σας, και το παραλαμβάνουμε από όπου σας βολεύει. Η κράτηση γίνεται online χωρίς πιστωτική κάρτα και είμαστε διαθέσιμοι 24 ώρες το 24ωρο.",
                ['panda', 'picanto', 'aygo', 'fiat500', 'fiat500a', 'c3', 'corsa', 'clio', 'tipo']],
            'small' => ['cars', 'Μικρά', 'Small', 'Ενοικίαση μικρού αυτοκινήτου στη Θεσσαλονίκη',
                'Μικρό Αυτοκίνητο Θεσσαλονίκη | Panda, Picanto, Aygo | Vision',
                'Μικρά αυτοκίνητα για ενοικίαση στη Θεσσαλονίκη: Fiat Panda, Kia Picanto, Toyota Aygo και Fiat 500. Εύκολο παρκάρισμα στο κέντρο της πόλης.',
                "Στο κέντρο της Θεσσαλονίκης η κίνηση είναι πυκνή και το παρκάρισμα δύσκολο, ειδικά γύρω από την Τσιμισκή, την Αριστοτέλους και την Άνω Πόλη. Ένα μικρό αυτοκίνητο είναι η πιο πρακτική επιλογή για ζευγάρια και μικρές παρέες: χωράει παντού, καταναλώνει λίγο και σας πηγαίνει άνετα από τον Λευκό Πύργο μέχρι την Καλαμαριά και το Πανόραμα.\n\nΔιαλέξτε ανάμεσα σε Fiat Panda, Kia Picanto, Toyota Aygo και Fiat 500, με χειροκίνητο ή αυτόματο κιβώτιο. Σας φέρνουμε το αυτοκίνητο στο αεροδρόμιο, στον σταθμό ή στο ξενοδοχείο σας.",
                ['panda', 'picanto', 'aygo', 'fiat500', 'fiat500a']],
            'medium' => ['cars', 'Μεσαία', 'Medium', 'Ενοικίαση μεσαίου αυτοκινήτου στη Θεσσαλονίκη',
                'Μεσαίο Αυτοκίνητο Θεσσαλονίκη | C3, Corsa, Clio | Vision',
                'Μεσαία αυτοκίνητα για ενοικίαση στη Θεσσαλονίκη: Citroën C3, Opel Corsa και Renault Clio, με 5 θέσεις και χειροκίνητο ή αυτόματο κιβώτιο.',
                "Τα μεσαία αυτοκίνητα συνδυάζουν μικρές διαστάσεις για την πόλη με περισσότερο χώρο για επιβάτες και αποσκευές. Με 5 θέσεις και 5 πόρτες είναι ιδανικά για τέσσερα άτομα που θέλουν να κινηθούν άνετα στη Θεσσαλονίκη και να κάνουν μια εκδρομή στη Χαλκιδική ή στη Βεργίνα.\n\nΣτον στόλο μας θα βρείτε Citroën C3, Opel Corsa με αυτόματο κιβώτιο και Renault Clio. Παράδοση στο αεροδρόμιο, στον σταθμό ή στο ξενοδοχείο σας, κράτηση online χωρίς κάρτα.",
                ['c3', 'corsa', 'clio']],
            'large' => ['cars', 'Μεγάλα', 'Large', 'Ενοικίαση οικογενειακού αυτοκινήτου στη Θεσσαλονίκη',
                'Οικογενειακό Αυτοκίνητο Θεσσαλονίκη | Fiat Tipo | Vision',
                'Οικογενειακό αυτοκίνητο για ενοικίαση στη Θεσσαλονίκη: Fiat Tipo με 5 θέσεις και μεγάλο πορτμπαγκάζ. Παιδικά καθίσματα κατόπιν αιτήματος.',
                "Για οικογένειες και παρέες με βαλίτσες, ένα μεγαλύτερο αυτοκίνητο κάνει το ταξίδι πιο άνετο, είτε μένετε στην πόλη είτε κατεβαίνετε για μπάνιο στην Κασσάνδρα και τη Σιθωνία. Το Fiat Tipo έχει 5 θέσεις, 5 πόρτες και πορτμπαγκάζ για τρεις βαλίτσες.\n\nΜπορείτε να προσθέσετε παιδικό κάθισμα ή booster και επιπλέον οδηγό στην κράτηση. Παραλαμβάνετε το αυτοκίνητο κατευθείαν στο αεροδρόμιο Μακεδονία, χωρίς να χρειαστεί ταξί.",
                ['tipo']],
            // Hidden for now (see HIDDEN): no vehicles. Texts kept for when the category comes back.
            'crossover-suv' => ['cars', 'SUV & 4x4', 'SUV & 4x4', 'Ενοικίαση SUV και 4x4 στη Θεσσαλονίκη',
                'Ενοικίαση SUV & 4x4 Θεσσαλονίκη | Stonic, 2008, Wrangler',
                'Ενοικίαση SUV και 4x4 στη Θεσσαλονίκη: Kia Stonic, Peugeot 2008, Jeep Wrangler και Range Rover Sport. Για εκδρομές στη Χαλκιδική και στον Όλυμπο.',
                "Τα SUV προσφέρουν ψηλή θέση οδήγησης, καλή ορατότητα και περισσότερο χώρο για την παρέα και τις αποσκευές. Είναι η ιδανική επιλογή για εκδρομές έξω από την πόλη: στις παραλίες της Χαλκιδικής, στον Όλυμπο και στο Λιτόχωρο, στη Βεργίνα και στην Πέλλα.\n\nΔιαλέξτε Kia Stonic ή Peugeot 2008 για οικονομία και άνεση, ή το Jeep Wrangler Unlimited με ανοιχτή οροφή και κίνηση 4x4 για τους ορεινούς δρόμους. Για ταξίδια με στυλ, το Range Rover Sport συνδυάζει 4x4 ικανότητες με πολυτέλεια.",
                ['stonic', 'p2008', 'wrangler', 'rrsport']],
            // The address stays /c/luxury-convertible; only the name changed (no luxury cars in the fleet now).
            'luxury-convertible' => ['cars', 'Cabrio', 'Convertible', 'Ενοικίαση cabrio αυτοκινήτου στη Θεσσαλονίκη',
                'Ενοικίαση Cabrio Θεσσαλονίκη | Fiat 500 Cabrio | Vision',
                'Ενοικίαση cabrio στη Θεσσαλονίκη: Fiat 500 Cabrio με χειροκίνητο ή αυτόματο κιβώτιο, για βόλτες στη Νέα Παραλία και στη Χαλκιδική.',
                "Η Θεσσαλονίκη απολαμβάνεται καλύτερα με ανοιχτή οροφή. Με το Fiat 500 Cabrio κάνετε βόλτα στη Νέα Παραλία, ανεβαίνετε στα Κάστρα για θέα στον Θερμαϊκό και φτάνετε στις παραλίες της Χαλκιδικής για το ηλιοβασίλεμα.\n\nΤο Fiat 500 Cabrio έχει 4 θέσεις, παρκάρει εύκολα στο κέντρο και το διαλέγετε με χειροκίνητο ή αυτόματο κιβώτιο. Σας το παραδίδουμε στο αεροδρόμιο, στον σταθμό, στο ξενοδοχείο ή στο σπίτι σας, όποια ώρα σας βολεύει.",
                ['fiat500', 'fiat500a']],
            // Hidden for now (see HIDDEN), like crossover-suv.
            'vip-van' => ['cars', 'VIP Van', 'VIP Van', 'Ενοικίαση VIP Van στη Θεσσαλονίκη',
                'VIP Van Θεσσαλονίκη | Mercedes V-Class, Vito | Με ή χωρίς οδηγό',
                'Mercedes V-Class και Vito για ενοικίαση στη Θεσσαλονίκη, με ή χωρίς οδηγό. Για μεγάλες παρέες, οικογένειες και VIP transfers από το αεροδρόμιο.',
                "Για παρέες έως εννέα ατόμων, οικογένειες με πολλές αποσκευές ή VIP μεταφορές, τα Mercedes V-Class και Vito προσφέρουν άνεση, χώρο και στυλ. Μπορείτε να τα νοικιάσετε και να τα οδηγήσετε εσείς ή να τα κλείσετε με επαγγελματία οδηγό.\n\nΑναλαμβάνουμε transfers από το αεροδρόμιο Μακεδονία, τον σιδηροδρομικό σταθμό και το λιμάνι προς όλη τη Θεσσαλονίκη, καθώς και μετακινήσεις για επαγγελματικά ταξίδια, συνέδρια, γάμους και εκδηλώσεις. Επιλέξτε «Οδηγός (σοφέρ)» στα πρόσθετα της κράτησης.",
                ['vito', 'vclass']],
        ];
    }

    /** English texts: slug => [h1, meta title, meta description, intro]. */
    public static function english(): array
    {
        return [
            'cars' => ['Car rental in Thessaloniki',
                'Car Rental Thessaloniki | Airport Delivery, 24/7 | Vision',
                'Car rental in Thessaloniki: small, medium and family cars and convertibles. Delivered at Thessaloniki Airport (SKG) or wherever you are, 24/7.',
                "The Vision fleet in Thessaloniki covers every need: small cars for the city centre and Ano Poli, medium and family cars for comfortable drives and day trips to Halkidiki and Mount Olympus, and convertibles for drives along the seafront.\n\nWe deliver your car to Thessaloniki Airport \"Macedonia\", the railway station, the KTEL bus station, the port, your hotel or your home, and collect it wherever suits you. You book online with no credit card, and we are available 24 hours a day."],
            'small' => ['Small car rental in Thessaloniki',
                'Small Car Rental Thessaloniki | Panda, Picanto, Aygo | Vision',
                'Small cars for rent in Thessaloniki: Fiat Panda, Kia Picanto, Toyota Aygo and Fiat 500. Easy parking in the city centre, delivered where you are.',
                "Traffic in central Thessaloniki is busy and parking is hard, especially around Tsimiski, Aristotelous Square and Ano Poli. A small car is the most practical choice for couples and small groups: it fits everywhere, uses little fuel and takes you easily from the White Tower to Kalamaria and Panorama.\n\nChoose from the Fiat Panda, Kia Picanto, Toyota Aygo and Fiat 500, with manual or automatic gearbox. We bring the car to the airport, the station or your hotel."],
            'medium' => ['Medium car rental in Thessaloniki',
                'Medium Car Rental Thessaloniki | C3, Corsa, Clio | Vision',
                'Medium cars for rent in Thessaloniki: Citroën C3, Opel Corsa and Renault Clio, with 5 seats and manual or automatic gearbox.',
                "Medium cars combine a compact size for the city with more room for passengers and luggage. With 5 seats and 5 doors they are ideal for four people who want to get around Thessaloniki in comfort and take a day trip to Halkidiki or Vergina.\n\nOur fleet includes the Citroën C3, the Opel Corsa with automatic gearbox and the Renault Clio. Delivery to the airport, the station or your hotel, and online booking with no credit card."],
            'large' => ['Family car rental in Thessaloniki',
                'Family Car Rental Thessaloniki | Fiat Tipo | Vision',
                'Family car for rent in Thessaloniki: the Fiat Tipo with 5 seats and a big boot. Child seats on request.',
                "For families and groups with luggage, a bigger car makes the trip easier, whether you stay in the city or head to the beaches of Kassandra and Sithonia. The Fiat Tipo has 5 seats, 5 doors and boot space for three suitcases.\n\nYou can add a child seat or booster and an additional driver to your booking. Pick up the car right at Thessaloniki Airport, without needing a taxi."],
            'crossover-suv' => ['SUV and 4x4 rental in Thessaloniki',
                'SUV & 4x4 Rental Thessaloniki | Stonic, 2008, Wrangler | Vision',
                'SUV and 4x4 rental in Thessaloniki: Kia Stonic, Peugeot 2008, Jeep Wrangler and Range Rover Sport. For day trips to Halkidiki and Mount Olympus.',
                "SUVs give you a high driving position, good visibility and more room for your group and luggage. They are the ideal choice for trips out of the city: to the beaches of Halkidiki, Mount Olympus and Litochoro, Vergina and Pella.\n\nChoose the Kia Stonic or the Peugeot 2008 for economy and comfort, or the open-top Jeep Wrangler Unlimited with 4x4 for mountain roads. To travel in style, the Range Rover Sport combines 4x4 ability with luxury."],
            'luxury-convertible' => ['Convertible car rental in Thessaloniki',
                'Convertible Car Rental Thessaloniki | Fiat 500 Cabrio | Vision',
                'Rent a convertible in Thessaloniki: the Fiat 500 Cabrio with manual or automatic gearbox, for drives along the seafront and to Halkidiki.',
                "Thessaloniki is best enjoyed with the roof down. In the Fiat 500 Cabrio you cruise along the Nea Paralia seafront, drive up to the Castles (Eptapyrgio) for views over the Thermaic Gulf and reach the beaches of Halkidiki for the sunset.\n\nThe Fiat 500 Cabrio has 4 seats, parks easily in the city centre and comes with a manual or automatic gearbox. We deliver it to the airport, the station, your hotel or your home, at any time that suits you."],
            'vip-van' => ['VIP van rental in Thessaloniki',
                'VIP Van Rental Thessaloniki | Mercedes V-Class, Vito | Vision',
                'Mercedes V-Class and Vito for rent in Thessaloniki, with or without a driver. For large groups, families and VIP transfers from the airport.',
                "For groups of up to nine, families with lots of luggage or VIP transfers, the Mercedes V-Class and Vito offer comfort, space and style. You can rent and drive them yourself, or book them with a professional driver.\n\nWe arrange transfers from Thessaloniki Airport, the railway station and the port to anywhere in Thessaloniki, as well as rides for business trips, conferences, weddings and events. Choose \"Chauffeur\" in the extras of your booking."],
        ];
    }

    /** Vehicle slugs whose card label changes with the new categories. */
    public const LABELS = ['c3' => ['Μεσαίο', 'Medium'], 'corsa' => ['Μεσαίο', 'Medium'], 'clio' => ['Μεσαίο', 'Medium']];

    /** Old category slug => new one (for databases installed before this change). */
    public const RENAMED = ['car' => 'cars', 'suv' => 'crossover-suv', 'cabrio' => 'luxury-convertible', 'van' => 'vip-van'];

    /** Categories of the old island site that Thessaloniki does not offer (no ATVs, buggies or scooters). */
    public const REMOVED = ['4x4', 'atv', 'buggies', 'scooters', 'moto'];

    /**
     * Categories without vehicles at the moment (the SUVs, the Jeep, the Range Rover and the vans left the
     * fleet in December 2026). Unlike REMOVED they stay in the database with their texts and addresses,
     * but are not shown anywhere: menus, home page, footer, sitemap, admin "Links σελίδων". Their old
     * addresses (/c/vip-van, /vip-van-thessaloniki, /en/...) answer with a 301 to the cars page.
     * To bring one back: remove it from this list and make its vehicles active again (admin → Στόλος).
     */
    public const HIDDEN = ['crossover-suv', 'vip-van'];

    /** Vehicles that left the fleet: kept inactive (old bookings point to them) and taken out of the visible categories. */
    public const REMOVED_VEHICLES = ['mini', 'p308', 'stonic', 'p2008', 'wrangler', 'rrsport', 'vito', 'vclass'];

    public static function isHidden(?string $slug): bool
    {
        return in_array($slug, self::HIDDEN, true);
    }

    /** Create or update every category and put the known vehicles in them. */
    public static function sync(): void
    {
        foreach (self::RENAMED as $old => $new) {
            if (! \App\Models\Category::where('slug', $new)->exists()) {
                \App\Models\Category::where('slug', $old)->update(['slug' => $new]);
            }
        }
        \App\Models\Category::whereIn('slug', [...array_keys(self::RENAMED), ...self::REMOVED])->delete();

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
        return array_values(array_unique(array_merge(self::REMOVED_VEHICLES, ...array_column(self::all(), 7))));
    }
}
