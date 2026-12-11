<?php

namespace App\Support;

use App\Models\Vehicle;

/**
 * Landing pages for searches that the category pages do not answer on their own:
 * "car rental with no credit card" and "car rental for Halkidiki".
 *
 * Every fact here repeats the rental terms and the FAQ (no card or deposit, proof of address,
 * 30% prepayment via Viva Wallet, driving anywhere on the mainland, 150 km a day).
 * If those change, change this text too.
 */
class Landing
{
    public static function get(string $key, bool $en): array
    {
        $from = Vehicle::active()->whereNotNull('daily_rate')->min('daily_rate');
        $price = $from ? ($en ? 'from €'.(int) $from.' + VAT a day' : 'από '.(int) $from.' € + ΦΠΑ την ημέρα') : null;

        return match ($key) {
            'nocard' => $en ? [
                'h1' => 'Car rental in Thessaloniki with no credit card',
                'title' => 'Car Rental Thessaloniki No Credit Card, No Deposit | Vision',
                'description' => 'Rent a car in Thessaloniki with no credit card and no deposit. Your licence, ID and a recent utility bill are enough. Airport delivery 24/7'.($price ? ', '.$price : '').'.',
                'crumb' => 'No credit card',
                'eyebrow' => 'Vision Thessaloniki · No credit card',
                'lead' => 'No credit card, no deposit and no amount held on your card. You show your driving licence, your ID or passport and a recent utility bill in your name, and drive away. We bring the car to Thessaloniki Airport, the station or your hotel, 24/7.',
                'faq_title' => 'Questions about renting without a credit card',
                'faq' => [
                    ['Do I need a credit card to rent a car in Thessaloniki with Vision?', 'No. We do not ask for a credit card, neither when you book nor when you collect the car, and we do not hold a deposit.'],
                    ['What do I need instead of a credit card?', 'Your original driving licence, your ID card or passport and a recent electricity, water or phone bill in the main driver\'s name showing your home address. The bill can be on paper or on your phone.'],
                    ['How do I pay?', 'Once we confirm availability we email you a secure Viva Wallet link for the 30% prepayment (card, Apple Pay or Google Pay). You pay the rest when you collect the car, by card or in cash.'],
                    ['What happens if the car is damaged?', 'The car is insured with an excess. Any charge you are responsible for, up to the excess, is paid when you return the car. Nothing is blocked on a card in advance.'],
                    ['What is the minimum age?', '23 years old, with a category B licence held for at least 2 years.'],
                ],
                'fleet_title' => 'Cars you can rent without a credit card',
                'cta' => 'No card. No deposit. Just drive.',
                'cta_img' => 'images/fleet/c3-wt1.webp',
            ] : [
                'h1' => 'Ενοικίαση αυτοκινήτου χωρίς πιστωτική κάρτα στη Θεσσαλονίκη',
                'title' => 'Ενοικίαση Αυτοκινήτου Χωρίς Πιστωτική Κάρτα Θεσσαλονίκη | Vision',
                'description' => 'Ενοικίαση αυτοκινήτου στη Θεσσαλονίκη χωρίς πιστωτική κάρτα και χωρίς εγγύηση. Αρκούν δίπλωμα, ταυτότητα και λογαριασμός ΔΕΚΟ'.($price ? '. '.\Illuminate\Support\Str::ucfirst($price) : '').', 24/7.',
                'crumb' => 'Χωρίς πιστωτική κάρτα',
                'eyebrow' => 'Vision Thessaloniki · Χωρίς κάρτα',
                'lead' => 'Χωρίς πιστωτική κάρτα, χωρίς εγγύηση και χωρίς δέσμευση ποσού στην κάρτα σας. Δείχνετε δίπλωμα, ταυτότητα ή διαβατήριο και έναν πρόσφατο λογαριασμό στο όνομά σας, και ξεκινάτε. Σας φέρνουμε το αυτοκίνητο στο αεροδρόμιο, στον σταθμό ή στο ξενοδοχείο σας, 24 ώρες το 24ωρο.',
                'faq_title' => 'Ερωτήσεις για την ενοικίαση χωρίς πιστωτική κάρτα',
                'faq' => [
                    ['Χρειάζομαι πιστωτική κάρτα για να νοικιάσω αυτοκίνητο στη Θεσσαλονίκη;', 'Όχι. Στη Vision δεν ζητάμε πιστωτική κάρτα ούτε στην κράτηση ούτε στην παραλαβή, και δεν δεσμεύουμε εγγύηση.'],
                    ['Τι χρειάζομαι αντί για πιστωτική κάρτα;', 'Το πρωτότυπο δίπλωμα οδήγησης, ταυτότητα ή διαβατήριο και έναν πρόσφατο λογαριασμό ρεύματος, νερού ή τηλεφώνου στο όνομα του κύριου οδηγού, με τη διεύθυνση μόνιμης κατοικίας του. Ο λογαριασμός γίνεται δεκτός σε χαρτί ή στο κινητό.'],
                    ['Πώς πληρώνω;', 'Αφού επιβεβαιώσουμε τη διαθεσιμότητα, σας στέλνουμε με email ασφαλές link Viva Wallet για την προκαταβολή 30% (κάρτα, Apple Pay ή Google Pay). Το υπόλοιπο το πληρώνετε στην παραλαβή, με κάρτα ή μετρητά.'],
                    ['Τι γίνεται αν προκληθεί ζημιά;', 'Το αυτοκίνητο είναι ασφαλισμένο με απαλλαγή. Η χρέωση για την οποία ευθύνεστε, έως το ποσό της απαλλαγής, εξοφλείται κατά την επιστροφή του αυτοκινήτου. Τίποτα δεν δεσμεύεται από πριν σε κάρτα.'],
                    ['Ποια είναι η ελάχιστη ηλικία;', '23 ετών, με δίπλωμα κατηγορίας Β σε ισχύ τουλάχιστον 2 ετών.'],
                ],
                'fleet_title' => 'Αυτοκίνητα που νοικιάζετε χωρίς πιστωτική κάρτα',
                'cta' => 'Χωρίς κάρτα. Χωρίς εγγύηση.',
                'cta_img' => 'images/fleet/c3-wt1.webp',
            ],
            'chalkidiki' => $en ? [
                'h1' => 'Car rental for Halkidiki, from Thessaloniki',
                'title' => 'Car Rental for Halkidiki from Thessaloniki & Airport | Vision',
                'description' => 'Rent a car in Thessaloniki or at the airport and drive to Kassandra and Sithonia. No credit card, no deposit, 24/7 roadside assistance'.($price ? ', '.$price : '').'.',
                'crumb' => 'Halkidiki',
                'eyebrow' => 'Vision Thessaloniki · Halkidiki',
                'lead' => 'Collect your car at Thessaloniki Airport, which is on the way to Halkidiki, or anywhere in the city, and reach the beaches of Kassandra in about an hour. No transfers, no bus timetables, no credit card.',
                'faq_title' => 'Questions about driving to Halkidiki',
                'faq' => [
                    ['Can I drive the rental car to Halkidiki?', 'Yes. You can drive anywhere on the Greek mainland, including Halkidiki, Mount Olympus, Vergina and Pella. Taking the car on a ferry or out of Greece needs our written permission first.'],
                    ['How far is Halkidiki from Thessaloniki?', 'The first beaches of Kassandra are about an hour from the city and Sithonia about one and a half to two hours, depending on traffic.'],
                    ['Where do I collect the car?', 'At Thessaloniki Airport "Macedonia" in arrivals, at the railway station, the bus station (KTEL), the port, or your hotel or home in Thessaloniki, 24/7.'],
                    ['How many kilometres are included?', 'Up to 150 km a day. If you are planning longer trips, for example around Sithonia, tell us your plans when you book.'],
                    ['Which car is best for Halkidiki?', 'For a family with luggage, the Fiat Tipo. For four people, the Citroën C3 or Renault Clio. For a couple, a small car or the Fiat 500 Cabrio for the coastal roads.'],
                ],
                'fleet_title' => 'Cars for your trip to Halkidiki',
                'cta' => 'The beaches are an hour away.',
                'cta_img' => 'images/fleet/tipo-wt2.webp',
            ] : [
                'h1' => 'Ενοικίαση αυτοκινήτου για Χαλκιδική, από τη Θεσσαλονίκη',
                'title' => 'Ενοικίαση Αυτοκινήτου για Χαλκιδική από Θεσσαλονίκη | Vision',
                'description' => 'Νοικιάστε αυτοκίνητο στη Θεσσαλονίκη ή στο αεροδρόμιο και πηγαίνετε σε Κασσάνδρα και Σιθωνία. Χωρίς πιστωτική κάρτα, οδική βοήθεια 24/7'.($price ? ', '.$price : '').'.',
                'crumb' => 'Χαλκιδική',
                'eyebrow' => 'Vision Thessaloniki · Χαλκιδική',
                'lead' => 'Παραλαμβάνετε το αυτοκίνητο στο αεροδρόμιο Θεσσαλονίκης, που βρίσκεται στον δρόμο για τη Χαλκιδική, ή οπουδήποτε στην πόλη, και φτάνετε στις παραλίες της Κασσάνδρας σε περίπου μία ώρα. Χωρίς μεταφορές, χωρίς ωράρια λεωφορείων, χωρίς πιστωτική κάρτα.',
                'faq_title' => 'Ερωτήσεις για τη Χαλκιδική',
                'faq' => [
                    ['Μπορώ να πάω με το αυτοκίνητο στη Χαλκιδική;', 'Ναι. Μπορείτε να οδηγήσετε σε όλη την ηπειρωτική Ελλάδα, π.χ. στη Χαλκιδική, στον Όλυμπο, στη Βεργίνα και στην Πέλλα. Για μεταφορά του αυτοκινήτου με πλοίο ή για έξοδο από την Ελλάδα χρειάζεται πρώτα γραπτή άδειά μας.'],
                    ['Πόσο απέχει η Χαλκιδική από τη Θεσσαλονίκη;', 'Οι πρώτες παραλίες της Κασσάνδρας απέχουν περίπου μία ώρα από την πόλη και η Σιθωνία μιάμιση με δύο ώρες, ανάλογα με την κίνηση.'],
                    ['Πού παραλαμβάνω το αυτοκίνητο;', 'Στις αφίξεις του αεροδρομίου «Μακεδονία», στον σιδηροδρομικό σταθμό, στο ΚΤΕΛ, στο λιμάνι ή στο ξενοδοχείο και στο σπίτι σας στη Θεσσαλονίκη, 24 ώρες το 24ωρο.'],
                    ['Πόσα χιλιόμετρα περιλαμβάνονται;', 'Έως 150 χιλιόμετρα την ημέρα. Αν σχεδιάζετε μεγαλύτερες διαδρομές, π.χ. τον γύρο της Σιθωνίας, πείτε μας το πρόγραμμά σας στην κράτηση.'],
                    ['Ποιο αυτοκίνητο να διαλέξω για τη Χαλκιδική;', 'Για οικογένεια με αποσκευές, το Fiat Tipo. Για τέσσερα άτομα, το Citroën C3 ή το Renault Clio. Για ζευγάρι, ένα μικρό αυτοκίνητο ή το Fiat 500 Cabrio για τους παραλιακούς δρόμους.'],
                ],
                'fleet_title' => 'Αυτοκίνητα για τη Χαλκιδική',
                'cta' => 'Οι παραλίες είναι μία ώρα μακριά.',
                'cta_img' => 'images/fleet/tipo-wt2.webp',
            ],
        };
    }
}
