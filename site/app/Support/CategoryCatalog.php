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
