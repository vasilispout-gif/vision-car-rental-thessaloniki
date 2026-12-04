/*M!999999\- enable the sandbox mode */ 

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `booking_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `type` varchar(30) NOT NULL,
  `message` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `booking_events_booking_id_foreign` (`booking_id`),
  KEY `booking_events_user_id_foreign` (`user_id`),
  CONSTRAINT `booking_events_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `booking_events` WRITE;
/*!40000 ALTER TABLE `booking_events` DISABLE KEYS */;
/*!40000 ALTER TABLE `booking_events` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `booking_extras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking_extras` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `extra_id` bigint(20) unsigned NOT NULL,
  `quantity` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `line_total` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_extras_booking_id_foreign` (`booking_id`),
  KEY `booking_extras_extra_id_foreign` (`extra_id`),
  CONSTRAINT `booking_extras_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_extras_extra_id_foreign` FOREIGN KEY (`extra_id`) REFERENCES `extras` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `booking_extras` WRITE;
/*!40000 ALTER TABLE `booking_extras` DISABLE KEYS */;
/*!40000 ALTER TABLE `booking_extras` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reference` varchar(20) NOT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `vehicle_id` bigint(20) unsigned NOT NULL,
  `pickup_location_id` bigint(20) unsigned NOT NULL,
  `pickup_address` varchar(255) DEFAULT NULL,
  `pickup_place_id` varchar(255) DEFAULT NULL,
  `pickup_lat` decimal(10,7) DEFAULT NULL,
  `pickup_lng` decimal(10,7) DEFAULT NULL,
  `return_location_id` bigint(20) unsigned NOT NULL,
  `return_address` varchar(255) DEFAULT NULL,
  `return_place_id` varchar(255) DEFAULT NULL,
  `return_lat` decimal(10,7) DEFAULT NULL,
  `return_lng` decimal(10,7) DEFAULT NULL,
  `pickup_at` datetime NOT NULL,
  `return_at` datetime NOT NULL,
  `days` smallint(5) unsigned NOT NULL,
  `travel_ref` varchar(60) DEFAULT NULL,
  `customer_notes` text DEFAULT NULL,
  `terms_version_id` bigint(20) unsigned DEFAULT NULL,
  `terms_accepted_at` timestamp NULL DEFAULT NULL,
  `terms_accepted_ip` varchar(45) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'new',
  `estimated_total` decimal(10,2) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `deposit_amount` decimal(10,2) DEFAULT NULL,
  `deposit_requested_at` timestamp NULL DEFAULT NULL,
  `currency` char(3) NOT NULL DEFAULT 'EUR',
  `locale` varchar(5) NOT NULL DEFAULT 'el',
  `source` varchar(20) NOT NULL DEFAULT 'website',
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `contract_sent_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_reference_unique` (`reference`),
  KEY `bookings_customer_id_foreign` (`customer_id`),
  KEY `bookings_pickup_location_id_foreign` (`pickup_location_id`),
  KEY `bookings_return_location_id_foreign` (`return_location_id`),
  KEY `bookings_vehicle_id_pickup_at_return_at_index` (`vehicle_id`,`pickup_at`,`return_at`),
  KEY `bookings_status_pickup_at_index` (`status`,`pickup_at`),
  KEY `bookings_terms_version_id_foreign` (`terms_version_id`),
  CONSTRAINT `bookings_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `bookings_pickup_location_id_foreign` FOREIGN KEY (`pickup_location_id`) REFERENCES `locations` (`id`),
  CONSTRAINT `bookings_return_location_id_foreign` FOREIGN KEY (`return_location_id`) REFERENCES `locations` (`id`),
  CONSTRAINT `bookings_terms_version_id_foreign` FOREIGN KEY (`terms_version_id`) REFERENCES `terms_versions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bookings_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint(20) unsigned DEFAULT NULL,
  `slug` varchar(40) NOT NULL,
  `name_el` varchar(80) NOT NULL,
  `name_en` varchar(80) NOT NULL,
  `h1_el` varchar(120) DEFAULT NULL,
  `meta_title_el` varchar(120) DEFAULT NULL,
  `meta_description_el` varchar(200) DEFAULT NULL,
  `intro_el` text DEFAULT NULL,
  `h1_en` varchar(120) DEFAULT NULL,
  `meta_title_en` varchar(120) DEFAULT NULL,
  `meta_description_en` varchar(200) DEFAULT NULL,
  `intro_en` text DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_parent_id_foreign` (`parent_id`),
  CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,NULL,'cars','Αυτοκίνητα','Cars','Ενοικίαση αυτοκινήτου στη Θεσσαλονίκη','Ενοικίαση Αυτοκινήτου Θεσσαλονίκη | Αεροδρόμιο, 24/7 | Vision','Ενοικίαση αυτοκινήτου στη Θεσσαλονίκη: μικρά, οικογενειακά, SUV, cabrio και VIP Van. Παράδοση στο αεροδρόμιο Μακεδονία και όπου βρίσκεστε, 24/7.','Ο στόλος της Vision στη Θεσσαλονίκη καλύπτει κάθε ανάγκη: μικρά αυτοκίνητα για το κέντρο και την Άνω Πόλη, μεσαία και οικογενειακά για άνεση στις διαδρομές, SUV και 4x4 για εκδρομές στη Χαλκιδική και στον Όλυμπο, cabrio και πολυτελή για βόλτες στη Νέα Παραλία και VIP Van για μεγάλες παρέες.\n\nΣας παραδίδουμε το αυτοκίνητο στο αεροδρόμιο της Θεσσαλονίκης «Μακεδονία», στον σιδηροδρομικό σταθμό, στο ΚΤΕΛ, στο λιμάνι, στο ξενοδοχείο ή στο σπίτι σας, και το παραλαμβάνουμε από όπου σας βολεύει. Η κράτηση γίνεται online χωρίς πιστωτική κάρτα και είμαστε διαθέσιμοι 24 ώρες το 24ωρο.','Car rental in Thessaloniki','Car Rental Thessaloniki | Airport Delivery, 24/7 | Vision','Car rental in Thessaloniki: small and family cars, SUVs, convertibles and VIP vans. Delivered at Thessaloniki Airport (SKG) or wherever you are, 24/7.','The Vision fleet in Thessaloniki covers every need: small cars for the city centre and Ano Poli, medium and family cars for comfortable drives, SUVs and 4x4s for day trips to Halkidiki and Mount Olympus, convertibles and luxury cars for evenings on the seafront and VIP vans for large groups.\n\nWe deliver your car to Thessaloniki Airport \"Macedonia\", the railway station, the KTEL bus station, the port, your hotel or your home, and collect it wherever suits you. You book online with no credit card, and we are available 24 hours a day.',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(2,1,'small','Μικρά','Small','Ενοικίαση μικρού αυτοκινήτου στη Θεσσαλονίκη','Μικρό Αυτοκίνητο Θεσσαλονίκη | Panda, Picanto, Aygo | Vision','Μικρά αυτοκίνητα για ενοικίαση στη Θεσσαλονίκη: Fiat Panda, Kia Picanto, Toyota Aygo και Fiat 500. Εύκολο παρκάρισμα στο κέντρο της πόλης.','Στο κέντρο της Θεσσαλονίκης η κίνηση είναι πυκνή και το παρκάρισμα δύσκολο, ειδικά γύρω από την Τσιμισκή, την Αριστοτέλους και την Άνω Πόλη. Ένα μικρό αυτοκίνητο είναι η πιο πρακτική επιλογή για ζευγάρια και μικρές παρέες: χωράει παντού, καταναλώνει λίγο και σας πηγαίνει άνετα από τον Λευκό Πύργο μέχρι την Καλαμαριά και το Πανόραμα.\n\nΔιαλέξτε ανάμεσα σε Fiat Panda, Kia Picanto, Toyota Aygo και Fiat 500, με χειροκίνητο ή αυτόματο κιβώτιο. Σας φέρνουμε το αυτοκίνητο στο αεροδρόμιο, στον σταθμό ή στο ξενοδοχείο σας.','Small car rental in Thessaloniki','Small Car Rental Thessaloniki | Panda, Picanto, Aygo | Vision','Small cars for rent in Thessaloniki: Fiat Panda, Kia Picanto, Toyota Aygo and Fiat 500. Easy parking in the city centre, delivered where you are.','Traffic in central Thessaloniki is busy and parking is hard, especially around Tsimiski, Aristotelous Square and Ano Poli. A small car is the most practical choice for couples and small groups: it fits everywhere, uses little fuel and takes you easily from the White Tower to Kalamaria and Panorama.\n\nChoose from the Fiat Panda, Kia Picanto, Toyota Aygo and Fiat 500, with manual or automatic gearbox. We bring the car to the airport, the station or your hotel.',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(3,1,'medium','Μεσαία','Medium','Ενοικίαση μεσαίου αυτοκινήτου στη Θεσσαλονίκη','Μεσαίο Αυτοκίνητο Θεσσαλονίκη | C3, Corsa, Clio | Vision','Μεσαία αυτοκίνητα για ενοικίαση στη Θεσσαλονίκη: Citroën C3, Opel Corsa και Renault Clio, με 5 θέσεις και χειροκίνητο ή αυτόματο κιβώτιο.','Τα μεσαία αυτοκίνητα συνδυάζουν μικρές διαστάσεις για την πόλη με περισσότερο χώρο για επιβάτες και αποσκευές. Με 5 θέσεις και 5 πόρτες είναι ιδανικά για τέσσερα άτομα που θέλουν να κινηθούν άνετα στη Θεσσαλονίκη και να κάνουν μια εκδρομή στη Χαλκιδική ή στη Βεργίνα.\n\nΣτον στόλο μας θα βρείτε Citroën C3, Opel Corsa με αυτόματο κιβώτιο και Renault Clio. Παράδοση στο αεροδρόμιο, στον σταθμό ή στο ξενοδοχείο σας, κράτηση online χωρίς κάρτα.','Medium car rental in Thessaloniki','Medium Car Rental Thessaloniki | C3, Corsa, Clio | Vision','Medium cars for rent in Thessaloniki: Citroën C3, Opel Corsa and Renault Clio, with 5 seats and manual or automatic gearbox.','Medium cars combine a compact size for the city with more room for passengers and luggage. With 5 seats and 5 doors they are ideal for four people who want to get around Thessaloniki in comfort and take a day trip to Halkidiki or Vergina.\n\nOur fleet includes the Citroën C3, the Opel Corsa with automatic gearbox and the Renault Clio. Delivery to the airport, the station or your hotel, and online booking with no credit card.',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(4,1,'large','Μεγάλα','Large','Ενοικίαση οικογενειακού αυτοκινήτου στη Θεσσαλονίκη','Οικογενειακό Αυτοκίνητο Θεσσαλονίκη | Tipo, Peugeot 308 | Vision','Οικογενειακά αυτοκίνητα για ενοικίαση στη Θεσσαλονίκη: Fiat Tipo και Peugeot 308 με μεγάλο πορτμπαγκάζ. Παιδικά καθίσματα κατόπιν αιτήματος.','Για οικογένειες και παρέες με βαλίτσες, ένα μεγαλύτερο αυτοκίνητο κάνει το ταξίδι πιο άνετο, είτε μένετε στην πόλη είτε κατεβαίνετε για μπάνιο στην Κασσάνδρα και τη Σιθωνία. Το Fiat Tipo και το Peugeot 308 με αυτόματο κιβώτιο έχουν 5 θέσεις και πορτμπαγκάζ για τρεις βαλίτσες.\n\nΜπορείτε να προσθέσετε παιδικό κάθισμα ή booster και επιπλέον οδηγό στην κράτηση. Παραλαμβάνετε το αυτοκίνητο κατευθείαν στο αεροδρόμιο Μακεδονία, χωρίς να χρειαστεί ταξί.','Family car rental in Thessaloniki','Family Car Rental Thessaloniki | Fiat Tipo, Peugeot 308 | Vision','Family cars for rent in Thessaloniki: Fiat Tipo and Peugeot 308 with a big boot. Child seats on request.','For families and groups with luggage, a bigger car makes the trip easier, whether you stay in the city or head to the beaches of Kassandra and Sithonia. The Fiat Tipo and the automatic Peugeot 308 have 5 seats and boot space for three suitcases.\n\nYou can add a child seat or booster and an additional driver to your booking. Pick up the car right at Thessaloniki Airport, without needing a taxi.',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(5,1,'crossover-suv','SUV & 4x4','SUV & 4x4','Ενοικίαση SUV και 4x4 στη Θεσσαλονίκη','Ενοικίαση SUV & 4x4 Θεσσαλονίκη | Stonic, 2008, Wrangler','Ενοικίαση SUV και 4x4 στη Θεσσαλονίκη: Kia Stonic, Peugeot 2008, Jeep Wrangler και Range Rover Sport. Για εκδρομές στη Χαλκιδική και στον Όλυμπο.','Τα SUV προσφέρουν ψηλή θέση οδήγησης, καλή ορατότητα και περισσότερο χώρο για την παρέα και τις αποσκευές. Είναι η ιδανική επιλογή για εκδρομές έξω από την πόλη: στις παραλίες της Χαλκιδικής, στον Όλυμπο και στο Λιτόχωρο, στη Βεργίνα και στην Πέλλα.\n\nΔιαλέξτε Kia Stonic ή Peugeot 2008 για οικονομία και άνεση, ή το Jeep Wrangler Unlimited με ανοιχτή οροφή και κίνηση 4x4 για τους ορεινούς δρόμους. Για ταξίδια με στυλ, το Range Rover Sport συνδυάζει 4x4 ικανότητες με πολυτέλεια.','SUV and 4x4 rental in Thessaloniki','SUV & 4x4 Rental Thessaloniki | Stonic, 2008, Wrangler | Vision','SUV and 4x4 rental in Thessaloniki: Kia Stonic, Peugeot 2008, Jeep Wrangler and Range Rover Sport. For day trips to Halkidiki and Mount Olympus.','SUVs give you a high driving position, good visibility and more room for your group and luggage. They are the ideal choice for trips out of the city: to the beaches of Halkidiki, Mount Olympus and Litochoro, Vergina and Pella.\n\nChoose the Kia Stonic or the Peugeot 2008 for economy and comfort, or the open-top Jeep Wrangler Unlimited with 4x4 for mountain roads. To travel in style, the Range Rover Sport combines 4x4 ability with luxury.',4,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(6,1,'luxury-convertible','Πολυτελή & Cabrio','Luxury / Convertible','Ενοικίαση cabrio και πολυτελών αυτοκινήτων στη Θεσσαλονίκη','Cabrio & Πολυτελή Αυτοκίνητα Θεσσαλονίκη | Mini, Range Rover','Ενοικίαση cabrio και πολυτελών αυτοκινήτων στη Θεσσαλονίκη: Mini Cooper Cabrio, Fiat 500 Cabrio και Range Rover Sport, για βόλτες και εξόδους.','Η Θεσσαλονίκη απολαμβάνεται καλύτερα με ανοιχτή οροφή. Με το Mini Cooper Cabrio ή το Fiat 500 Cabrio κάνετε βόλτα στη Νέα Παραλία, ανεβαίνετε στα Κάστρα για θέα στον Θερμαϊκό και φτάνετε στις παραλίες της Χαλκιδικής για το ηλιοβασίλεμα.\n\nΓια επαγγελματικές συναντήσεις, εκδηλώσεις και βραδινές εξόδους, το μαύρο Range Rover Sport είναι η πιο εντυπωσιακή επιλογή του στόλου μας. Παράδοση στο ξενοδοχείο ή στο σπίτι σας, όποια ώρα σας βολεύει.','Convertible and luxury car rental in Thessaloniki','Convertible & Luxury Car Rental Thessaloniki | Mini, Range Rover','Rent a convertible or luxury car in Thessaloniki: Mini Cooper Cabrio, Fiat 500 Cabrio and Range Rover Sport, for drives and nights out.','Thessaloniki is best enjoyed with the roof down. In the Mini Cooper Cabrio or the Fiat 500 Cabrio you cruise along the Nea Paralia seafront, drive up to the Castles (Eptapyrgio) for views over the Thermaic Gulf and reach the beaches of Halkidiki for the sunset.\n\nFor business meetings, events and nights out, the black Range Rover Sport is the most impressive car in our fleet. Delivered to your hotel or home, at any time that suits you.',5,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(7,1,'vip-van','VIP Van','VIP Van','Ενοικίαση VIP Van στη Θεσσαλονίκη','VIP Van Θεσσαλονίκη | Mercedes V-Class, Vito | Με ή χωρίς οδηγό','Mercedes V-Class και Vito για ενοικίαση στη Θεσσαλονίκη, με ή χωρίς οδηγό. Για μεγάλες παρέες, οικογένειες και VIP transfers από το αεροδρόμιο.','Για παρέες έως εννέα ατόμων, οικογένειες με πολλές αποσκευές ή VIP μεταφορές, τα Mercedes V-Class και Vito προσφέρουν άνεση, χώρο και στυλ. Μπορείτε να τα νοικιάσετε και να τα οδηγήσετε εσείς ή να τα κλείσετε με επαγγελματία οδηγό.\n\nΑναλαμβάνουμε transfers από το αεροδρόμιο Μακεδονία, τον σιδηροδρομικό σταθμό και το λιμάνι προς όλη τη Θεσσαλονίκη, καθώς και μετακινήσεις για επαγγελματικά ταξίδια, συνέδρια, γάμους και εκδηλώσεις. Επιλέξτε «Οδηγός (σοφέρ)» στα πρόσθετα της κράτησης.','VIP van rental in Thessaloniki','VIP Van Rental Thessaloniki | Mercedes V-Class, Vito | Vision','Mercedes V-Class and Vito for rent in Thessaloniki, with or without a driver. For large groups, families and VIP transfers from the airport.','For groups of up to nine, families with lots of luggage or VIP transfers, the Mercedes V-Class and Vito offer comfort, space and style. You can rent and drive them yourself, or book them with a professional driver.\n\nWe arrange transfers from Thessaloniki Airport, the railway station and the port to anywhere in Thessaloniki, as well as rides for business trips, conferences, weddings and events. Choose \"Chauffeur\" in the extras of your booking.',6,'2026-12-04 10:48:53','2026-12-04 10:48:53');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `category_vehicle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `category_vehicle` (
  `category_id` bigint(20) unsigned NOT NULL,
  `vehicle_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`category_id`,`vehicle_id`),
  KEY `category_vehicle_vehicle_id_foreign` (`vehicle_id`),
  CONSTRAINT `category_vehicle_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `category_vehicle_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `category_vehicle` WRITE;
/*!40000 ALTER TABLE `category_vehicle` DISABLE KEYS */;
INSERT INTO `category_vehicle` VALUES
(1,1),
(1,2),
(1,3),
(1,4),
(1,5),
(1,6),
(1,7),
(1,8),
(1,9),
(1,10),
(1,11),
(1,12),
(1,13),
(1,14),
(1,15),
(1,16),
(1,17),
(2,1),
(2,2),
(2,3),
(2,4),
(2,5),
(3,7),
(3,8),
(3,9),
(4,10),
(4,11),
(5,12),
(5,13),
(5,14),
(5,15),
(6,4),
(6,5),
(6,6),
(6,15),
(7,16),
(7,17);
/*!40000 ALTER TABLE `category_vehicle` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(80) NOT NULL,
  `last_name` varchar(80) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone_prefix` varchar(8) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `phone_key` varchar(20) DEFAULT NULL,
  `country` varchar(80) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `hotel` varchar(150) DEFAULT NULL,
  `last_rental_on` date DEFAULT NULL,
  `previous_rentals` smallint(5) unsigned DEFAULT NULL,
  `id_number` varchar(40) DEFAULT NULL,
  `licence_number` varchar(40) DEFAULT NULL,
  `licence_country` varchar(60) DEFAULT NULL,
  `licence_expires_on` date DEFAULT NULL,
  `locale` varchar(5) NOT NULL DEFAULT 'el',
  `marketing_consent` tinyint(1) NOT NULL DEFAULT 0,
  `marketing_consent_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_phone_key_unique` (`phone_key`),
  KEY `customers_email_index` (`email`),
  KEY `customers_last_rental_on_index` (`last_rental_on`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `extras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `extras` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(40) NOT NULL,
  `name_el` varchar(100) NOT NULL,
  `name_en` varchar(100) NOT NULL,
  `description_el` varchar(255) DEFAULT NULL,
  `description_en` varchar(255) DEFAULT NULL,
  `pricing` varchar(12) NOT NULL DEFAULT 'per_day',
  `price` decimal(8,2) DEFAULT NULL,
  `max_total` decimal(8,2) DEFAULT NULL,
  `max_quantity` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `vehicle_types` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`vehicle_types`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `extras_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `extras` WRITE;
/*!40000 ALTER TABLE `extras` DISABLE KEYS */;
INSERT INTO `extras` VALUES
(1,'chauffeur','Οδηγός (σοφέρ)','Chauffeur','Επαγγελματίας οδηγός για transfer ή για όλη την ενοικίαση','Professional driver for a transfer or the whole rental','on_request',NULL,NULL,1,'[\"car\"]',1,0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(2,'driver','Επιπλέον οδηγός','Additional driver','Δεύτερος ασφαλισμένος οδηγός','A second insured driver','per_day',10.00,100.00,2,'[\"car\"]',1,1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(3,'seat','Παιδικό κάθισμα','Child seat','Για παιδιά 0–4 ετών','For children aged 0–4','per_day',8.00,60.00,3,'[\"car\"]',1,2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(4,'booster','Κάθισμα booster','Booster seat','Για παιδιά 4–12 ετών','For children aged 4–12','per_day',6.00,45.00,3,'[\"car\"]',1,3,'2026-12-04 10:48:53','2026-12-04 10:48:53');
/*!40000 ALTER TABLE `extras` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `locations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(40) NOT NULL,
  `name_el` varchar(100) NOT NULL,
  `name_en` varchar(100) NOT NULL,
  `short_el` varchar(60) DEFAULT NULL,
  `short_en` varchar(60) DEFAULT NULL,
  `note_el` varchar(255) DEFAULT NULL,
  `note_en` varchar(255) DEFAULT NULL,
  `is_custom` tinyint(1) NOT NULL DEFAULT 0,
  `fee` decimal(8,2) NOT NULL DEFAULT 0.00,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `locations_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `locations` WRITE;
/*!40000 ALTER TABLE `locations` DISABLE KEYS */;
INSERT INTO `locations` VALUES
(1,'airport','Αεροδρόμιο Θεσσαλονίκης «Μακεδονία»','Thessaloniki Airport (SKG)','Αεροδρόμιο','Airport','Σας περιμένουμε στις αφίξεις. Μας δίνετε τον αριθμό πτήσης.','We meet you at arrivals. Just give us your flight number.',0,0.00,40.5197000,22.9709000,1,0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(2,'station','Νέος Σιδηροδρομικός Σταθμός Θεσσαλονίκης','Thessaloniki Railway Station','Σιδηροδρομικός σταθμός','Railway station','Σας περιμένουμε έξω από την κεντρική είσοδο του σταθμού.','We meet you outside the main entrance of the new railway station.',0,0.00,40.6441000,22.9292000,1,1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(3,'ktel','ΚΤΕΛ Μακεδονία','KTEL Macedonia bus station','ΚΤΕΛ','KTEL bus station','Σας περιμένουμε στον υπεραστικό σταθμό λεωφορείων ΚΤΕΛ Μακεδονία.','We meet you at the KTEL Macedonia intercity bus station.',0,0.00,40.6560000,22.9031000,1,2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(4,'port','Λιμάνι Θεσσαλονίκης','Thessaloniki Port','Λιμάνι','Port','Παράδοση στον σταθμό επιβατών του λιμανιού.','Delivered at the passenger terminal of the port.',0,0.00,40.6352000,22.9338000,1,3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(5,'custom','Η τοποθεσία σας','Your location','Η τοποθεσία σας','Your location','Ξενοδοχείο, σπίτι ή οποιαδήποτε διεύθυνση στη Θεσσαλονίκη (κέντρο, Καλαμαριά, Πανόραμα, Θέρμη κ.ά.).','Hotel, home or any address in Thessaloniki (city centre, Kalamaria, Panorama, Thermi, etc.).',1,0.00,NULL,NULL,1,4,'2026-12-04 10:48:53','2026-12-04 10:48:53');
/*!40000 ALTER TABLE `locations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_11_25_000001_add_role_to_users_table',1),
(5,'2026_11_25_000002_create_fleet_tables',1),
(6,'2026_11_25_000003_create_booking_tables',1),
(7,'2026_11_26_000001_create_vehicle_units_table',1),
(8,'2026_11_26_000002_create_rate_periods_table',1),
(9,'2026_11_27_000001_add_prebooking_fields',1),
(10,'2026_11_28_000001_update_address_and_add_gtm',1),
(11,'2026_11_28_000002_category_pages',1),
(12,'2026_11_28_000003_terms_acceptance',1),
(13,'2026_11_28_000004_customer_phone_identity',1),
(14,'2026_11_28_000005_customer_history_fields',1),
(15,'2026_11_28_000006_faq_text',1),
(16,'2026_12_01_000001_no_card_proof_of_address',1),
(17,'2026_12_01_000002_contact_phones_and_map',1),
(18,'2026_12_01_000003_english_site',1),
(19,'2026_12_03_000001_page_urls_and_redirects',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `page_urls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `page_urls` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `page` varchar(120) NOT NULL,
  `locale` varchar(2) NOT NULL,
  `path` varchar(80) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_urls_page_locale_unique` (`page`,`locale`),
  UNIQUE KEY `page_urls_locale_path_unique` (`locale`,`path`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `page_urls` WRITE;
/*!40000 ALTER TABLE `page_urls` DISABLE KEYS */;
INSERT INTO `page_urls` VALUES
(1,'faq','el','syxnes-erotiseis','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(2,'faq','en','faq','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(3,'contact','el','epikoinonia','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(4,'contact','en','contact','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(5,'terms','el','oroi-enoikiasis','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(6,'terms','en','rental-terms','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(7,'privacy','el','politiki-aporritou','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(8,'privacy','en','privacy-policy','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(9,'category:cars','el','enoikiasi-autokinitou-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(10,'category:cars','en','car-rental-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(11,'category:small','el','mikra-autokinita-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(12,'category:small','en','small-car-rental-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(13,'category:medium','el','mesaia-autokinita-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(14,'category:medium','en','medium-car-rental-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(15,'category:large','el','oikogeneiaka-autokinita-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(16,'category:large','en','family-car-rental-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(17,'category:crossover-suv','el','enoikiasi-suv-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(18,'category:crossover-suv','en','suv-rental-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(19,'category:luxury-convertible','el','polytela-cabrio-autokinita-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(20,'category:luxury-convertible','en','luxury-convertible-car-rental-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(21,'category:vip-van','el','vip-van-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(22,'category:vip-van','en','vip-van-rental-thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53');
/*!40000 ALTER TABLE `page_urls` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `provider` varchar(20) NOT NULL DEFAULT 'viva',
  `kind` varchar(10) NOT NULL DEFAULT 'deposit',
  `method` varchar(20) DEFAULT NULL,
  `order_code` varchar(40) DEFAULT NULL,
  `transaction_id` varchar(60) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` char(3) NOT NULL DEFAULT 'EUR',
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `checkout_url` varchar(255) DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `note` varchar(190) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_order_code_unique` (`order_code`),
  KEY `payments_booking_id_foreign` (`booking_id`),
  CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `rate_periods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `rate_periods` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `starts_on` date NOT NULL,
  `ends_on` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `rate_periods` WRITE;
/*!40000 ALTER TABLE `rate_periods` DISABLE KEYS */;
/*!40000 ALTER TABLE `rate_periods` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `redirects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `redirects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `from_path` varchar(191) NOT NULL,
  `to_path` varchar(500) NOT NULL,
  `code` smallint(5) unsigned NOT NULL DEFAULT 301,
  `hits` int(10) unsigned NOT NULL DEFAULT 0,
  `last_hit_at` timestamp NULL DEFAULT NULL,
  `note` varchar(120) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `redirects_from_path_unique` (`from_path`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `redirects` WRITE;
/*!40000 ALTER TABLE `redirects` DISABLE KEYS */;
/*!40000 ALTER TABLE `redirects` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `seasonal_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `seasonal_rates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` bigint(20) unsigned NOT NULL,
  `rate_period_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(60) DEFAULT NULL,
  `starts_on` date NOT NULL,
  `ends_on` date NOT NULL,
  `daily_rate` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seasonal_rates_vehicle_id_starts_on_ends_on_index` (`vehicle_id`,`starts_on`,`ends_on`),
  KEY `seasonal_rates_rate_period_id_foreign` (`rate_period_id`),
  CONSTRAINT `seasonal_rates_rate_period_id_foreign` FOREIGN KEY (`rate_period_id`) REFERENCES `rate_periods` (`id`) ON DELETE CASCADE,
  CONSTRAINT `seasonal_rates_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `seasonal_rates` WRITE;
/*!40000 ALTER TABLE `seasonal_rates` DISABLE KEYS */;
/*!40000 ALTER TABLE `seasonal_rates` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `key` varchar(60) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
('address','Θεσσαλονίκη','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('address_en','Thessaloniki, Greece','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('booking_prefix','VTH','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('business_name','Vision Car Rentals Thessaloniki','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('deposit_percent','30','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('email','visionmykonos@gmail.com','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('facebook','https://web.facebook.com/visionrentacars/','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('faq_el','## Κράτηση και πληρωμή\n\nQ+: Πώς κάνω κράτηση;\nΕπιλέγετε όχημα, ημερομηνίες, σημείο παραλαβής και πρόσθετα στη φόρμα της ιστοσελίδας και στέλνετε την κράτηση σε λίγα λεπτά, χωρίς λογαριασμό. Μπορείτε επίσης να κλείσετε τηλεφωνικά στο [ΤΗΛΕΦΩΝΟ] ή με μήνυμα στο WhatsApp.\n\nQ+: Χρειάζομαι πιστωτική κάρτα;\nΌχι. Δεν ζητάμε πιστωτική κάρτα ούτε για την κράτηση ούτε στην παραλαβή, και δεν δεσμεύουμε εγγύηση. Αφού επιβεβαιώσουμε τη διαθεσιμότητα, σας στέλνουμε email για την προκαταβολή, που πληρώνεται με ασφαλές link Viva Wallet (κάρτα, Apple Pay ή Google Pay). Στην παραλαβή χρειάζεστε μόνο δίπλωμα, ταυτότητα ή διαβατήριο και έναν πρόσφατο λογαριασμό ρεύματος, νερού ή τηλεφώνου με τη διεύθυνση μόνιμης κατοικίας σας.\n\nQ: Πότε είναι οριστική η κράτησή μου;\nΜόλις στείλετε την κράτηση, είναι προκράτηση. Γίνεται οριστική όταν επιβεβαιώσουμε γραπτώς τη διαθεσιμότητα και την τελική τιμή και πληρωθεί η προκαταβολή. Τότε σας στέλνουμε και το προσυμβόλαιο.\n\nQ: Πόση είναι η προκαταβολή και πότε πληρώνω το υπόλοιπο;\nΗ προκαταβολή είναι [ΠΡΟΚΑΤΑΒΟΛΗ] του συνόλου και πρέπει να πληρωθεί μέσα στην προθεσμία που γράφει το email. Το υπόλοιπο εξοφλείται κατά την παραλαβή του οχήματος.\n\nQ: Με ποιους τρόπους μπορώ να πληρώσω;\nΤην προκαταβολή με κάρτα, Apple Pay ή Google Pay μέσω Viva Wallet. Το υπόλοιπο στην παραλαβή, με κάρτα ή μετρητά.\n\nQ: Τι περιλαμβάνει η τιμή;\nΦΠΑ, απεριόριστα χιλιόμετρα, την υποχρεωτική ασφάλεια αστικής ευθύνης, ασφάλιση ζημιών με απαλλαγή και οδική βοήθεια 24/7. Δεν περιλαμβάνει καύσιμα και τα πρόσθετα που επιλέγετε, όπως επιπλέον οδηγό ή παιδικό κάθισμα.\n\nQ: Υπάρχουν κρυφές χρεώσεις;\nΌχι. Η τελική τιμή αναγράφεται στο email επιβεβαίωσης. Επιπλέον χρεώσεις υπάρχουν μόνο αν προκύψουν κατά την ενοικίαση, π.χ. καύσιμο που λείπει, καθυστέρηση στην επιστροφή, ζημιές ή πρόστιμα.\n\nQ: Μπορώ να κλείσω για την ίδια μέρα;\nΝαι, εφόσον υπάρχει διαθέσιμο όχημα. Για κράτηση της τελευταίας στιγμής καλέστε μας στο [ΤΗΛΕΦΩΝΟ] ή στείλτε μήνυμα στο WhatsApp για γρηγορότερη εξυπηρέτηση.\n\nQ: Πόσο νωρίτερα να κλείσω;\nΌσο νωρίτερα γίνεται, ειδικά για τον Ιούλιο και τον Αύγουστο, για τις ημέρες της ΔΕΘ τον Σεπτέμβριο και για τις γιορτές. Τότε τα αυτόματα αυτοκίνητα, τα cabrio, τα SUV και τα VIP Van κλείνουν συνήθως εβδομάδες πριν.\n\n## Ακύρωση και αλλαγές\n\nQ+: Μπορώ να ακυρώσω την κράτησή μου;\nΝαι. Ακύρωση έως 48 ώρες πριν από την παραλαβή είναι δωρεάν και η προκαταβολή επιστρέφεται ολόκληρη μέσα σε 14 ημέρες. Για ακύρωση λιγότερο από 48 ώρες πριν ή αν δεν εμφανιστείτε, η προκαταβολή δεν επιστρέφεται. Η ακύρωση γίνεται με email ή μήνυμα WhatsApp.\n\nQ: Μπορώ να αλλάξω ημερομηνίες ή όχημα;\nΝαι, χωρίς χρέωση έως 48 ώρες πριν από την παραλαβή, εφόσον υπάρχει διαθεσιμότητα. Η τιμή προσαρμόζεται στις νέες ημερομηνίες ή στο νέο όχημα.\n\nQ: Τι γίνεται αν καθυστερήσει η πτήση, το τρένο ή το λεωφορείο μου;\nΔώστε μας στην κράτηση τον αριθμό πτήσης ή το δρομολόγιό σας και ενημερώστε μας για την καθυστέρηση. Θα σας περιμένουμε. Αν δεν έχουμε καμία ενημέρωση και δεν εμφανιστείτε μέσα σε 3 ώρες από την ώρα παραλαβής, η κράτηση θεωρείται μη εμφάνιση.\n\nQ: Μπορώ να παρατείνω την ενοικίαση;\nΝαι, αν υπάρχει διαθεσιμότητα. Ενημερώστε μας πριν λήξει η ενοικίαση και θα σας πούμε την τιμή για τις επιπλέον ημέρες.\n\nQ: Αν επιστρέψω το όχημα νωρίτερα, παίρνω πίσω χρήματα;\nΌχι. Οι ημέρες που δεν χρησιμοποιήθηκαν δεν επιστρέφονται.\n\n## Οδηγός και έγγραφα\n\nQ+: Ποια είναι η ελάχιστη ηλικία οδηγού;\nΓια τα περισσότερα αυτοκίνητα: 23 ετών με δίπλωμα τουλάχιστον 2 ετών. Για πολυτελή αυτοκίνητα, 4x4 και VIP Van: 25 ετών με δίπλωμα τουλάχιστον 3 ετών.\n\nQ: Χρειάζομαι Διεθνή Άδεια Οδήγησης;\nΑν το δίπλωμά σας έχει εκδοθεί σε χώρα της Ευρωπαϊκής Ένωσης ή του Ευρωπαϊκού Οικονομικού Χώρου, όχι. Για διπλώματα από άλλες χώρες απαιτείται επιπλέον Διεθνής Άδεια Οδήγησης, όπου το προβλέπει η ελληνική νομοθεσία. Φέρτε και τα δύο έγγραφα.\n\nQ: Τι έγγραφα πρέπει να έχω στην παραλαβή;\nΤο πρωτότυπο δίπλωμα οδήγησης, ταυτότητα ή διαβατήριο και έναν πρόσφατο λογαριασμό ρεύματος, νερού ή τηλεφώνου στο όνομα του κύριου οδηγού, με τη διεύθυνση μόνιμης κατοικίας του. Πιστωτική κάρτα δεν χρειάζεται. Το δίπλωμα και η ταυτότητα πρέπει να είναι πρωτότυπα· ο λογαριασμός γίνεται δεκτός και σε ηλεκτρονική μορφή, π.χ. PDF στο κινητό.\n\nQ: Γιατί ζητάτε λογαριασμό ρεύματος, νερού ή τηλεφώνου;\nΑντί για πιστωτική κάρτα και εγγύηση, ζητάμε απόδειξη της μόνιμης κατοικίας σας. Αρκεί ένας πρόσφατος λογαριασμός ρεύματος, νερού ή τηλεφώνου (σταθερού ή κινητού) στο όνομα του κύριου οδηγού, από τη χώρα όπου μένετε. Μπορείτε να τον δείξετε σε χαρτί ή στο κινητό σας.\n\nQ: Μπορεί να οδηγεί και δεύτερο άτομο;\nΝαι, ως πρόσθετος οδηγός. Τον προσθέτετε στην κράτηση, πρέπει να πληροί τις ίδιες προϋποθέσεις και να είναι παρών στην παραλαβή με το δίπλωμά του. Αν οδηγήσει άτομο που δεν έχει δηλωθεί, η ασφάλεια δεν καλύπτει τις ζημιές.\n\n## Παραλαβή και επιστροφή\n\nQ+: Πού μπορώ να παραλάβω το αυτοκίνητο;\nΌπου βρίσκεστε στη Θεσσαλονίκη: στο αεροδρόμιο Μακεδονία, στον σιδηροδρομικό σταθμό, στο ΚΤΕΛ Μακεδονία, στο λιμάνι ή σε όποια διεύθυνση μας δώσετε, π.χ. ξενοδοχείο ή σπίτι στο κέντρο, στην Καλαμαριά, στο Πανόραμα ή στη Θέρμη. Τη βρίσκετε με αναζήτηση στη φόρμα κράτησης.\n\nQ+: Είστε διαθέσιμοι όλο το 24ωρο;\nΝαι. Παραδίδουμε και παραλαμβάνουμε αυτοκίνητα 24 ώρες το 24ωρο, και για πολύ πρωινές ή βραδινές πτήσεις, και η οδική βοήθεια είναι διαθέσιμη 24/7. Δεν χρειάζεται να έρθετε σε κατάστημα: σας φέρνουμε το αυτοκίνητο εκεί που είστε.\n\nQ: Πώς γίνεται η παραλαβή στο αεροδρόμιο ή στον σταθμό;\nΣας περιμένουμε με το αυτοκίνητο στις αφίξεις του αεροδρομίου, έξω από τον σιδηροδρομικό σταθμό ή στο ΚΤΕΛ. Ελέγχουμε μαζί την κατάστασή του, υπογράφετε το μισθωτήριο και ξεκινάτε. Δεν χρειάζεται να πάρετε ταξί ή να περιμένετε σε γκισέ.\n\nQ: Χρεώνεται η παράδοση σε ξενοδοχείο ή στο αεροδρόμιο;\nΗ τυχόν χρέωση παράδοσης εμφανίζεται στη σύνοψη της κράτησης πριν τη στείλετε, ώστε να ξέρετε από πριν το τελικό κόστος.\n\nQ: Μπορώ να επιστρέψω το όχημα σε άλλο σημείο;\nΝαι. Επιλέγετε σημείο επιστροφής στην κράτηση: αεροδρόμιο, σιδηροδρομικό σταθμό, ΚΤΕΛ, λιμάνι ή την τοποθεσία σας. Έτσι μπορείτε να το αφήσετε λίγο πριν φύγετε από τη Θεσσαλονίκη.\n\nQ: Τι γίνεται αν αργήσω να επιστρέψω το όχημα;\nΈως 1 ώρα καθυστέρηση δεν χρεώνεται. Πέρα από αυτό χρεώνεται επιπλέον ημέρα. Αν βλέπετε ότι θα αργήσετε, ενημερώστε μας.\n\nQ: Πώς ελέγχεται η κατάσταση του οχήματος;\nΚατά την παράδοση ελέγχουμε μαζί το όχημα και καταγράφουμε στο μισθωτήριο, με φωτογραφίες, κάθε ζημιά που υπάρχει. Σας προτείνουμε να το φωτογραφίσετε και εσείς. Στην επιστροφή γίνεται ο ίδιος έλεγχος.\n\n## Ασφάλεια και ζημιές\n\nQ+: Τι ασφάλεια έχουν τα οχήματα;\nΌλα έχουν την υποχρεωτική ασφάλεια αστικής ευθύνης για ζημιές σε τρίτους και ασφάλιση ζημιών του ίδιου του οχήματος με απαλλαγή ([ΑΠΑΛΛΑΓΗ]) ανά συμβάν.\n\nQ: Τι σημαίνει απαλλαγή;\nΕίναι το ανώτερο ποσό που πληρώνετε εσείς για μια ζημιά που καλύπτεται από την ασφάλεια. Ό,τι είναι πάνω από αυτό το ποσό καλύπτεται από την ασφάλεια.\n\nQ: Ζητάτε εγγύηση;\nΌχι. Δεν ζητάμε πιστωτική κάρτα ούτε εγγύηση. Αν προκληθεί ζημιά κατά την ενοικίαση, η χρέωση, έως το ποσό της απαλλαγής, εξοφλείται κατά την επιστροφή του οχήματος.\n\nQ: Τι δεν καλύπτει η ασφάλεια;\nΖημιές σε ελαστικά, ζάντες, κρύσταλλα, καθρέπτες, κάτω μέρος και εσωτερικό του οχήματος, απώλεια κλειδιών και ζημιές από λάθος καύσιμο. Επίσης δεν καλύπτει οδήγηση υπό την επήρεια αλκοόλ, από οδηγό που δεν έχει δηλωθεί, ή σε άμμο, παραλίες και εκτός δρόμου. Τις λεπτομέρειες θα τις βρείτε στους [όρους ενοικίασης](/oroi#oros-6).\n\nQ: Τι κάνω σε περίπτωση ατυχήματος ή ζημιάς;\nΚαλέστε μας αμέσως στο [ΤΗΛΕΦΩΝΟ] και, αν χρειάζεται, την Αστυνομία στο 100. Σε ατύχημα με άλλο όχημα συμπληρώστε δήλωση ατυχήματος, βγάλτε φωτογραφίες και κρατήστε τα στοιχεία του άλλου οδηγού. Μην αναγνωρίσετε ευθύνη και μην κάνετε συμφωνίες με τρίτους χωρίς να μας ενημερώσετε.\n\nQ: Τι γίνεται με τα πρόστιμα και τις κλήσεις;\nΒαρύνουν τον οδηγό, ακόμα κι αν μας κοινοποιηθούν μετά την επιστροφή. Για παράνομη στάθμευση η Τροχαία μπορεί να αφαιρέσει και τις πινακίδες. Σε αυτή την περίπτωση χρεώνονται το πρόστιμο, τα έξοδα και οι ημέρες που το όχημα δεν μπορεί να κυκλοφορήσει. Παρκάρετε μόνο σε επιτρεπόμενα σημεία.\n\n## Καύσιμα, χιλιόμετρα και χρήση\n\nQ: Υπάρχει όριο χιλιομέτρων;\nΌχι. Όλες οι ενοικιάσεις έχουν απεριόριστα χιλιόμετρα.\n\nQ: Με πόσο καύσιμο επιστρέφω το όχημα;\nΜε την ίδια στάθμη που το παραλάβατε. Αν λείπει καύσιμο, χρεώνεται η ποσότητα που λείπει στην τιμή της αντλίας, μαζί με κόστος ανεφοδιασμού.\n\nQ: Μπορώ να πάω με το αυτοκίνητο στη Χαλκιδική ή σε άλλη πόλη;\nΝαι. Μπορείτε να οδηγήσετε σε όλη την ηπειρωτική Ελλάδα, π.χ. στη Χαλκιδική, στον Όλυμπο, στη Βεργίνα ή στην Πέλλα. Για μεταφορά του αυτοκινήτου με πλοίο ή για έξοδο από την Ελλάδα χρειάζεται προηγούμενη γραπτή άδειά μας, αλλιώς η ασφάλεια δεν καλύπτει τις ζημιές.\n\nQ: Μπορώ να οδηγήσω σε χωματόδρομο;\nΜε τα 4x4, ναι, σε βατούς χωματόδρομους. Τα υπόλοιπα αυτοκίνητα κινούνται μόνο σε ασφαλτοστρωμένους δρόμους. Κανένα όχημα δεν επιτρέπεται σε άμμο, παραλίες ή εκτός δρόμου.\n\nQ: Επιτρέπεται το κάπνισμα ή η μεταφορά κατοικίδιων;\nΤο κάπνισμα απαγορεύεται σε όλα τα οχήματα. Κατοικίδια μεταφέρονται μόνο μετά από συνεννόηση και σε κατάλληλο κλουβί.\n\n## Οχήματα και πρόσθετα\n\nQ: Έχετε αυτοκίνητα με αυτόματο κιβώτιο;\nΝαι: [ΑΥΤΟΜΑΤΑ]. Επειδή είναι περιζήτητα το καλοκαίρι, προτείνουμε να τα κλείνετε νωρίς.\n\nQ: Ποιο αυτοκίνητο να διαλέξω για τη Θεσσαλονίκη;\nΓια ζευγάρια και το κέντρο της πόλης, ένα [μικρό αυτοκίνητο](/c/small). Για οικογένειες με βαλίτσες, ένα [οικογενειακό](/c/large). Για εκδρομές στη Χαλκιδική και στον Όλυμπο, ένα [SUV ή 4x4](/c/crossover-suv). Για βόλτες στη Νέα Παραλία, ένα [cabrio](/c/luxury-convertible). Για παρέες έως 9 ατόμων, ένα [VIP Van](/c/vip-van).\n\nQ: Έχετε παιδικά καθίσματα;\nΝαι. Παιδικό κάθισμα για παιδιά 0–4 ετών και booster για παιδιά 4–12 ετών. Τα προσθέτετε στην κράτηση και τα βρίσκετε τοποθετημένα στο αυτοκίνητο.\n\nQ: Μπορώ να νοικιάσω αυτοκίνητο με οδηγό;\nΝαι. Επιλέξτε «Οδηγός (σοφέρ)» στα πρόσθετα της κράτησης ή στείλτε μας μήνυμα. Διαθέτουμε επαγγελματίες οδηγούς με Mercedes V-Class, Mercedes Vito και Range Rover για transfers, βραδινές εξόδους και εκδηλώσεις.\n\nQ+: Κάνετε transfers από το αεροδρόμιο;\nΝαι. Με Mercedes V-Class ή Range Rover και επαγγελματία οδηγό, από το αεροδρόμιο Μακεδονία, τον σιδηροδρομικό σταθμό και το λιμάνι προς όλη τη Θεσσαλονίκη. Επιλέξτε «Οδηγός (σοφέρ)» στα πρόσθετα ή στείλτε μας μήνυμα στο WhatsApp.\n\n## Αεροδρόμιο και άφιξη\n\nQ+: Πόσο απέχει το αεροδρόμιο από το κέντρο της Θεσσαλονίκης;\nΤο αεροδρόμιο Μακεδονία (SKG) απέχει περίπου 15 χιλιόμετρα από το κέντρο, δηλαδή 20 έως 30 λεπτά με αυτοκίνητο ανάλογα με την κίνηση. Με αυτοκίνητο της Vision ξεκινάτε αμέσως μόλις βγείτε από τις αφίξεις, χωρίς ταξί και χωρίς αναμονή.\n\nQ: Πού θα με περιμένετε στο αεροδρόμιο;\nΣτις αφίξεις, μόλις βγείτε από την αίθουσα παραλαβής αποσκευών. Δώστε μας τον αριθμό πτήσης στην κράτηση και θα σας περιμένουμε ακόμη κι αν η πτήση καθυστερήσει.\n\nQ: Μπορώ να αφήσω το αυτοκίνητο στο αεροδρόμιο πριν από την πτήση μου;\nΝαι. Επιλέξτε «Αεροδρόμιο» ως σημείο επιστροφής και πείτε μας την ώρα της πτήσης σας. Υπολογίστε λίγο επιπλέον χρόνο για την κίνηση στην περιφερειακή οδό τις ώρες αιχμής.\n\n## Οδήγηση στη Θεσσαλονίκη\n\nQ: Χρειάζομαι αυτοκίνητο στη Θεσσαλονίκη;\nΤο ιστορικό κέντρο γυρίζεται και με τα πόδια, όμως με δικό σας αυτοκίνητο πηγαίνετε άνετα στην Άνω Πόλη, στην Καλαμαριά και στην Περαία, και κάνετε εκδρομές στη Χαλκιδική, στον Όλυμπο, στη Βεργίνα και στην Πέλλα όποια ώρα θέλετε.\n\nQ: Πού παρκάρω στο κέντρο;\nΣτους κεντρικούς δρόμους η στάθμευση είναι ελεγχόμενη και πληρώνεται σύμφωνα με τις πινακίδες της περιοχής. Πιο εύκολα βρίσκετε θέση στους χώρους στάθμευσης. Μην παρκάρετε σε απαγορευμένα σημεία, σε ράμπες ή σε λεωφορειολωρίδες, γιατί τα πρόστιμα είναι υψηλά.\n\nQ: Υπάρχουν διόδια;\nΝαι, στους αυτοκινητοδρόμους, π.χ. στην Εγνατία Οδό και στον αυτοκινητόδρομο Αθηνών–Θεσσαλονίκης. Τα διόδια πληρώνονται από τον οδηγό στους σταθμούς διοδίων.\n\nQ: Πόσο απέχει η Χαλκιδική;\nΟι πρώτες παραλίες της Κασσάνδρας απέχουν περίπου μία ώρα από τη Θεσσαλονίκη και η Σιθωνία περίπου μιάμιση με δύο ώρες, ανάλογα με την κίνηση. Τα Σαββατοκύριακα του καλοκαιριού ξεκινήστε νωρίς το πρωί.\n\nQ: Τι γίνεται αν το όχημα πάθει βλάβη;\nΚαλέστε μας στο [ΤΗΛΕΦΩΝΟ], 24 ώρες το 24ωρο. Αν η βλάβη δεν οφείλεται σε εσάς, αντικαθιστούμε το όχημα το συντομότερο δυνατόν, χωρίς χρέωση.\n','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('faq_en','## Booking and payment\n\nQ+: How do I book?\nChoose your vehicle, dates, pickup point and extras in the booking form and send your booking in a few minutes, with no account needed. You can also book by phone on [ΤΗΛΕΦΩΝΟ] or with a WhatsApp message.\n\nQ+: Do I need a credit card?\nNo. We don\'t ask for a credit card, either to book or at pickup, and we don\'t hold a deposit. Once we confirm availability, we email you about the deposit, which you pay with a secure Viva Wallet link (card, Apple Pay or Google Pay). At pickup you only need your driving licence, ID card or passport and a recent electricity, water or phone bill showing your permanent address.\n\nQ: When is my booking confirmed?\nWhen you send your booking, it is a pre-booking. It becomes final once we confirm availability and the final price in writing and the deposit is paid. We then also send you the pre-contract.\n\nQ: How much is the deposit and when do I pay the balance?\nThe deposit is [ΠΡΟΚΑΤΑΒΟΛΗ] of the total and must be paid within the deadline given in the email. The balance is paid when you pick up the vehicle.\n\nQ: How can I pay?\nThe deposit by card, Apple Pay or Google Pay via Viva Wallet. The balance at pickup, by card or in cash.\n\nQ: What does the price include?\nVAT, unlimited mileage, compulsory third-party liability insurance, damage insurance with an excess and 24/7 roadside assistance. It does not include fuel or the extras you choose, such as an additional driver or a child seat.\n\nQ: Are there any hidden charges?\nNo. The final price is shown in the confirmation email. Extra charges apply only if they arise during the rental, for example missing fuel, a late return, damage or fines.\n\nQ: Can I book for the same day?\nYes, if a vehicle is available. For last-minute bookings, call us on [ΤΗΛΕΦΩΝΟ] or send us a WhatsApp message for faster service.\n\nQ: How early should I book?\nAs early as possible, especially for July and August, the Thessaloniki International Fair (HELEXPO) in September and the holidays. At those times automatic cars, convertibles, SUVs and VIP vans are usually booked up weeks ahead.\n\n## Cancellation and changes\n\nQ+: Can I cancel my booking?\nYes. Cancellation up to 48 hours before pickup is free and the deposit is refunded in full within 14 days. If you cancel less than 48 hours before or don\'t show up, the deposit is not refunded. Cancel by email or WhatsApp message.\n\nQ: Can I change dates or vehicle?\nYes, free of charge up to 48 hours before pickup, subject to availability. The price is adjusted to the new dates or vehicle.\n\nQ: What if my flight, train or bus is delayed?\nGive us your flight or train/bus number in the booking and let us know about the delay. We will wait for you. If we hear nothing and you don\'t show up within 3 hours of the pickup time, the booking counts as a no-show.\n\nQ: Can I extend my rental?\nYes, if the vehicle is available. Let us know before the rental ends and we\'ll tell you the price for the extra days.\n\nQ: If I return the vehicle early, do I get money back?\nNo. Unused days are not refunded.\n\n## Driver and documents\n\nQ+: What is the minimum driver age?\nFor most cars: 23, with a licence held for at least 2 years. For luxury cars, 4x4s and VIP vans: 25, with a licence held for at least 3 years.\n\nQ: Do I need an International Driving Permit?\nIf your licence was issued in a country of the European Union or the European Economic Area, no. Licences from other countries must be accompanied by an International Driving Permit, where Greek law requires it. Bring both documents.\n\nQ: What documents do I need at pickup?\nYour original driving licence, ID card or passport, and a recent electricity, water or phone bill in the main driver\'s name showing their permanent address. No credit card is needed. The licence and ID must be originals; the bill is also accepted in electronic form, for example as a PDF on your phone.\n\nQ: Why do you ask for an electricity, water or phone bill?\nInstead of a credit card and a deposit, we ask for proof of your permanent address. A recent electricity, water or phone bill (landline or mobile) in the main driver\'s name, from the country where you live, is enough. You can show it on paper or on your phone.\n\nQ: Can someone else drive too?\nYes, as an additional driver. Add them to your booking; they must meet the same requirements and be present at pickup with their licence. If someone who is not named on the agreement drives, the insurance does not cover damage.\n\n## Pickup and return\n\nQ+: Where can I pick up the car?\nWherever you are in Thessaloniki: at Thessaloniki Airport (SKG), the railway station, the KTEL Macedonia bus station, the port or any address you give us, such as your hotel or home in the city centre, Kalamaria, Panorama or Thermi. You can search for it in the booking form.\n\nQ+: Are you available 24 hours a day?\nYes. We deliver and collect cars 24 hours a day, including for very early or late flights, and roadside assistance is available 24/7. There is no need to visit a rental desk: we bring the car to you.\n\nQ: How does pickup work at the airport or the station?\nWe wait for you with the car at airport arrivals, outside the railway station or at the KTEL bus station. We check it together, you sign the rental agreement and off you go. No taxi and no waiting at a desk.\n\nQ: Is there a charge for delivery to my hotel or the airport?\nAny delivery charge is shown in the booking summary before you send your booking, so you know the final cost in advance.\n\nQ: Can I return the vehicle somewhere else?\nYes. Choose a return point in your booking: airport, railway station, KTEL bus station, port or your location. That way you can drop it off just before you leave Thessaloniki.\n\nQ: What if I return the vehicle late?\nUp to 1 hour late is free of charge. After that, an extra day is charged. If you see you will be late, let us know.\n\nQ: How is the condition of the vehicle checked?\nAt delivery we check the vehicle together and record any existing damage on the rental agreement, with photos. We suggest you take photos too. The same check is done on return.\n\n## Insurance and damage\n\nQ+: What insurance do the vehicles have?\nAll have compulsory third-party liability insurance and damage insurance for the vehicle itself with an excess ([ΑΠΑΛΛΑΓΗ]) per incident.\n\nQ: What does excess mean?\nIt is the maximum amount you pay yourself for damage covered by the insurance. Anything above that amount is covered by the insurance.\n\nQ: Do you ask for a deposit?\nNo. We don\'t ask for a credit card or a deposit. If there is damage during the rental, the charge, up to the excess, is paid when you return the vehicle.\n\nQ: What does the insurance not cover?\nDamage to tyres, wheels, glass, mirrors, the underside and the interior of the vehicle, lost keys and damage from wrong fuel. It also does not cover driving under the influence of alcohol, by a driver not named on the agreement, or on sand, beaches and off-road. You will find the details in our [rental terms](/terms#oros-6).\n\nQ: What do I do if there is an accident or damage?\nCall us immediately on [ΤΗΛΕΦΩΝΟ] and, if needed, the Police on 100. In an accident with another vehicle, fill in an accident report, take photos and keep the other driver\'s details. Don\'t admit liability or make agreements with third parties without telling us.\n\nQ: What about fines and tickets?\nThey are paid by the driver, even if we receive them after the return. For illegal parking the traffic police may also remove the number plates. In that case the fine, the costs and the days the vehicle cannot be driven are charged. Only park where parking is allowed.\n\n## Fuel, mileage and use\n\nQ: Is there a mileage limit?\nNo. All rentals have unlimited mileage.\n\nQ: How much fuel should I return the vehicle with?\nThe same level as when you picked it up. If fuel is missing, the missing amount is charged at the pump price, plus a refuelling fee.\n\nQ: Can I drive to Halkidiki or another city?\nYes. You can drive anywhere on the Greek mainland, for example to Halkidiki, Mount Olympus, Vergina or Pella. Taking the car on a ferry or out of Greece needs our prior written permission; otherwise damage is not covered by the insurance.\n\nQ: Can I drive on dirt roads?\nWith a 4x4, yes, on passable dirt roads. The other cars may only be driven on paved roads. No vehicle is allowed on sand, beaches or off-road.\n\nQ: Is smoking or carrying pets allowed?\nSmoking is not allowed in any vehicle. Pets are carried only by prior arrangement and in a suitable carrier.\n\n## Vehicles and extras\n\nQ: Do you have automatic cars?\nYes: [ΑΥΤΟΜΑΤΑ]. As they are in high demand in summer, we recommend booking them early.\n\nQ: Which car should I choose for Thessaloniki?\nFor couples and the city centre, a [small car](/c/small). For families with luggage, a [family car](/c/large). For day trips to Halkidiki and Mount Olympus, an [SUV or 4x4](/c/crossover-suv). For drives along the seafront, a [convertible](/c/luxury-convertible). For groups of up to 9, a [VIP van](/c/vip-van).\n\nQ: Do you have child seats?\nYes. A child seat for children aged 0–4 and a booster for children aged 4–12. Add them to your booking and you\'ll find them fitted in the car.\n\nQ: Can I rent a car with a driver?\nYes. Choose \"Chauffeur\" in the extras of your booking or send us a message. We have professional drivers with Mercedes V-Class, Mercedes Vito and Range Rover for transfers, nights out and events.\n\nQ+: Do you do airport transfers?\nYes. With a Mercedes V-Class or Range Rover and a professional driver, from Thessaloniki Airport, the railway station and the port to anywhere in Thessaloniki. Choose \"Chauffeur\" in the extras or send us a WhatsApp message.\n\n## Airport and arrival\n\nQ+: How far is the airport from Thessaloniki city centre?\nThessaloniki Airport \"Macedonia\" (SKG) is about 15 kilometres from the city centre, 20 to 30 minutes by car depending on traffic. With a Vision car you set off as soon as you leave arrivals, with no taxi and no waiting.\n\nQ: Where will you meet me at the airport?\nAt arrivals, as soon as you come out of the baggage reclaim hall. Give us your flight number in the booking and we will wait for you even if your flight is delayed.\n\nQ: Can I leave the car at the airport before my flight?\nYes. Choose \"Airport\" as the return point and tell us your flight time. Allow a little extra time for traffic on the ring road at rush hour.\n\n## Driving in Thessaloniki\n\nQ: Do I need a car in Thessaloniki?\nThe historic centre is easy to explore on foot, but with your own car you can easily reach Ano Poli, Kalamaria and Peraia, and take day trips to Halkidiki, Mount Olympus, Vergina and Pella whenever you like.\n\nQ: Where do I park in the city centre?\nOn the main streets parking is controlled and must be paid as shown on the local signs. It is easier to find a space in a car park. Don\'t park where it\'s not allowed, on ramps or in bus lanes, as fines are high.\n\nQ: Are there tolls?\nYes, on the motorways, for example the Egnatia Odos and the Athens–Thessaloniki motorway. Tolls are paid by the driver at the toll stations.\n\nQ: How far is Halkidiki?\nThe first beaches of Kassandra are about an hour from Thessaloniki and Sithonia about an hour and a half to two hours, depending on traffic. On summer weekends, set off early in the morning.\n\nQ: What if the vehicle breaks down?\nCall us on [ΤΗΛΕΦΩΝΟ], 24 hours a day. If the breakdown is not your fault, we replace the vehicle as soon as possible, free of charge.\n','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('gtm_id','','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('instagram','https://www.instagram.com/vision_car_rental/','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('map_lat','40.6401','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('map_lng','22.9444','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('notify_email','visionmykonos@gmail.com','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('phone','+30 698 089 8150','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('phone2','+30 698 297 2504','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('terms_el','Οι παρόντες όροι ισχύουν για κάθε ενοικίαση οχήματος από τη Vision Car Rentals, είτε η κράτηση γίνει μέσω της ιστοσελίδας, είτε τηλεφωνικά, με email ή μέσω WhatsApp. Με την αποστολή της κράτησης ο πελάτης δηλώνει ότι διάβασε, κατανόησε και αποδέχεται ανεπιφύλακτα τους όρους αυτούς. Μαζί με το μισθωτήριο συμβόλαιο που υπογράφεται κατά την παραλαβή, αποτελούν τη σύμβαση ενοικίασης.\n\n## 1. Ο εκμισθωτής\n[ΣΤΟΙΧΕΙΑ_ΕΤΑΙΡΕΙΑΣ]\n- Διεύθυνση: [ΔΙΕΥΘΥΝΣΗ]\n- Τηλέφωνο (24/7): [ΤΗΛΕΦΩΝΟ]\n- Email: [EMAIL]\n\nΣτους παρόντες όρους, «εκμισθωτής» ή «εμείς» είναι η Vision Car Rentals και «μισθωτής» ή «πελάτης» το πρόσωπο που κάνει την κράτηση και υπογράφει το μισθωτήριο.\n\n## 2. Προϋποθέσεις οδηγού\n- Αυτοκίνητα: ελάχιστη ηλικία 23 ετών και δίπλωμα οδήγησης κατηγορίας Β σε ισχύ τουλάχιστον 2 ετών.\n- Πολυτελή αυτοκίνητα, 4x4 και VIP Van: ελάχιστη ηλικία 25 ετών και δίπλωμα σε ισχύ τουλάχιστον 3 ετών.\n- Για διπλώματα που έχουν εκδοθεί εκτός Ευρωπαϊκής Ένωσης και Ευρωπαϊκού Οικονομικού Χώρου απαιτείται επιπλέον Διεθνής Άδεια Οδήγησης, όπου το προβλέπει η ελληνική νομοθεσία.\n- Κατά την παραλαβή ο κύριος οδηγός επιδεικνύει το πρωτότυπο δίπλωμα, ταυτότητα ή διαβατήριο και πρόσφατο λογαριασμό ρεύματος, νερού ή τηλεφώνου στο όνομά του, ως απόδειξη της διεύθυνσης μόνιμης κατοικίας του. Ο λογαριασμός γίνεται δεκτός σε χαρτί ή σε ηλεκτρονική μορφή. Το δίπλωμα και η ταυτότητα πρέπει να είναι πρωτότυπα· φωτοτυπίες ή φωτογραφίες τους δεν γίνονται δεκτές.\n- Δεν ζητάμε πιστωτική κάρτα ούτε εγγύηση. Η διεύθυνση μόνιμης κατοικίας του κύριου οδηγού αναγράφεται στο μισθωτήριο.\n- Το όχημα οδηγείται αποκλειστικά από τον κύριο οδηγό και από τους πρόσθετους οδηγούς που αναγράφονται στο μισθωτήριο. Κάθε πρόσθετος οδηγός πρέπει να πληροί τις ίδιες προϋποθέσεις και να είναι παρών στην παραλαβή.\n- Ο πελάτης εγγυάται ότι τα στοιχεία που δίνει είναι αληθή και πλήρη.\n- Αν κατά την παραλαβή δεν πληρούνται οι προϋποθέσεις (π.χ. ηλικία, δίπλωμα, ταυτότητα, λογαριασμός κατοικίας) ή ο οδηγός βρίσκεται υπό την επήρεια αλκοόλ ή ουσιών, έχουμε δικαίωμα να αρνηθούμε την παράδοση. Στην περίπτωση αυτή η κράτηση θεωρείται ακύρωση από τον πελάτη την ημέρα της παραλαβής και ισχύει η ενότητα 4.\n\n## 3. Κράτηση, τιμές και πληρωμή\n- Η κράτηση μέσω της ιστοσελίδας είναι αίτημα (προκράτηση). Γίνεται οριστική μόνο όταν επιβεβαιώσουμε γραπτώς τη διαθεσιμότητα και την τελική τιμή και ο πελάτης καταβάλει την προκαταβολή.\n- Η προκαταβολή είναι [ΠΡΟΚΑΤΑΒΟΛΗ] του συνόλου, εκτός αν αναφέρεται διαφορετικά στο email επιβεβαίωσης, και πρέπει να πληρωθεί μέσα στην προθεσμία που ορίζει το email. Αν δεν πληρωθεί εγκαίρως, η προκράτηση ακυρώνεται χωρίς άλλη ειδοποίηση.\n- Το υπόλοιπο εξοφλείται κατά την παραλαβή του οχήματος.\n- Οι τιμές είναι σε ευρώ και περιλαμβάνουν ΦΠΑ. Ισχύει η τιμή που αναγράφεται στο email επιβεβαίωσης. Πρόσθετα (επιπλέον οδηγός, παιδικά καθίσματα, οδηγός κ.λπ.) χρεώνονται όπως αναγράφονται στην κράτηση.\n- Μία ημέρα ενοικίασης είναι 24 ώρες από την ώρα παραλαβής. Για επιστροφή έως 1 ώρα αργότερα δεν υπάρχει χρέωση. Πέρα από αυτό χρεώνεται επιπλέον ημέρα με την ισχύουσα τιμή.\n- Παράταση της ενοικίασης γίνεται μόνο κατόπιν συνεννόησης και εφόσον υπάρχει διαθεσιμότητα.\n\n## 4. Ακύρωση, αλλαγές και μη εμφάνιση\n- Ακύρωση έως 48 ώρες πριν από την ώρα παραλαβής: η προκαταβολή επιστρέφεται ολόκληρη, με τον ίδιο τρόπο πληρωμής, μέσα σε 14 ημέρες.\n- Ακύρωση λιγότερο από 48 ώρες πριν από την παραλαβή ή μη εμφάνιση: η προκαταβολή δεν επιστρέφεται.\n- Η ακύρωση γίνεται γραπτώς, με email ή μήνυμα WhatsApp. Ως χρόνος ακύρωσης λογίζεται η ώρα λήψης του μηνύματος.\n- Αλλαγή ημερομηνιών ή οχήματος γίνεται χωρίς χρέωση έως 48 ώρες πριν από την παραλαβή, εφόσον υπάρχει διαθεσιμότητα. Η τιμή προσαρμόζεται στις νέες ημερομηνίες.\n- Καθυστέρηση πτήσης, τρένου, λεωφορείου ή πλοίου: ενημερώστε μας το συντομότερο. Αν δεν υπάρξει ενημέρωση και ο πελάτης δεν εμφανιστεί μέσα σε 3 ώρες από την ώρα παραλαβής, η κράτηση θεωρείται μη εμφάνιση.\n- Πρόωρη επιστροφή του οχήματος δεν δίνει δικαίωμα επιστροφής χρημάτων για τις ημέρες που δεν χρησιμοποιήθηκαν.\n- Αν για λόγους που αφορούν εμάς δεν μπορούμε να παραδώσουμε το όχημα που κλείσατε, θα σας προσφέρουμε όχημα ίδιας ή ανώτερης κατηγορίας χωρίς επιπλέον χρέωση ή, αν δεν το δεχτείτε, πλήρη επιστροφή όσων έχετε πληρώσει.\n- Σύμφωνα με την ευρωπαϊκή και την ελληνική νομοθεσία για την προστασία του καταναλωτή, το δικαίωμα υπαναχώρησης 14 ημερών δεν ισχύει για ενοικιάσεις αυτοκινήτων που αφορούν συγκεκριμένες ημερομηνίες.\n\n## 5. Παράδοση, κατάσταση και επιστροφή του οχήματος\n- Το όχημα παραδίδεται και παραλαμβάνεται στο σημείο και την ώρα της κράτησης (αεροδρόμιο, σιδηροδρομικός σταθμός, ΚΤΕΛ, λιμάνι ή τοποθεσία του πελάτη στη Θεσσαλονίκη).\n- Κατά την παράδοση ελέγχουμε μαζί την κατάσταση του οχήματος και καταγράφουμε στο μισθωτήριο τυχόν υπάρχουσες ζημιές, με φωτογραφίες. Ζημιά που δεν έχει καταγραφεί κατά την παράδοση και διαπιστώνεται στην επιστροφή θεωρείται ότι προκλήθηκε κατά την ενοικίαση. Συνιστούμε στον πελάτη να φωτογραφίζει και ο ίδιος το όχημα.\n- Τα χιλιόμετρα είναι απεριόριστα.\n- Καύσιμα: το όχημα επιστρέφεται με την ίδια στάθμη καυσίμου που παραδόθηκε. Αν λείπει καύσιμο, χρεώνεται η ποσότητα που λείπει στην τιμή της αντλίας, μαζί με το κόστος ανεφοδιασμού που αναγράφεται στο μισθωτήριο. Δεν επιστρέφονται χρήματα για καύσιμο πάνω από τη στάθμη παράδοσης.\n- Το όχημα επιστρέφεται σε φυσιολογική κατάσταση καθαριότητας. Για εσωτερικό με πολλή άμμο, λεκέδες, οσμή καπνού ή απορρίμματα χρεώνεται κόστος ειδικού καθαρισμού.\n- Το κάπνισμα απαγορεύεται σε όλα τα οχήματα. Κατοικίδια μεταφέρονται μόνο μετά από συνεννόηση και σε κατάλληλο κλουβί.\n- Απώλεια ή ζημιά κλειδιού, εγγράφων του οχήματος ή εξοπλισμού (π.χ. παιδικά καθίσματα) χρεώνεται με το κόστος αντικατάστασης και τυχόν έξοδα μεταφοράς ανταλλακτικού κλειδιού.\n\n## 6. Ασφάλεια, απαλλαγή και ζημιές\n- Όλα τα οχήματα διαθέτουν την υποχρεωτική ασφάλεια αστικής ευθύνης για ζημιές και τραυματισμούς τρίτων.\n- Για ζημιές στο ίδιο το όχημα ισχύει ασφάλιση με απαλλαγή: ο πελάτης ευθύνεται για κάθε ζημιά που συμβαίνει κατά την ενοικίαση έως το ποσό της απαλλαγής ανά συμβάν ([ΑΠΑΛΛΑΓΗ]).\n- Δεν ζητάμε πιστωτική κάρτα ούτε εγγύηση. Οι ζημιές και οι λοιπές χρεώσεις για τις οποίες ευθύνεται ο πελάτης εξοφλούνται κατά την επιστροφή του οχήματος.\n- Ο πελάτης ευθύνεται για ολόκληρο το κόστος της ζημιάς, ανεξάρτητα από την απαλλαγή, στις εξής περιπτώσεις:\n  - ζημιές σε ελαστικά, ζάντες, κρύσταλλα, καθρέπτες, κάτω μέρος και σασί του οχήματος, καθώς και στο εσωτερικό του·\n  - οδήγηση υπό την επήρεια αλκοόλ, ναρκωτικών ή φαρμάκων που επηρεάζουν την οδήγηση·\n  - οδήγηση από πρόσωπο που δεν αναγράφεται στο μισθωτήριο ή δεν πληροί τις προϋποθέσεις της ενότητας 2·\n  - οδήγηση σε άμμο, παραλίες, μονοπάτια ή εκτός δρόμου, καθώς και οδήγηση αυτοκινήτου που δεν είναι 4x4 σε χωματόδρομους· τα 4x4 επιτρέπεται να κινούνται σε βατούς χωματόδρομους, όχι όμως σε άμμο, παραλίες ή εκτός δρόμου·\n  - ζημιά από λάθος καύσιμο, από υπερφόρτωση ή από μεταφορά περισσότερων ατόμων από όσα προβλέπει η άδεια του οχήματος·\n  - σοβαρή παραβίαση του Κώδικα Οδικής Κυκλοφορίας ή βαριά αμέλεια, όπως όχημα ξεκλείδωτο ή με τα κλειδιά μέσα·\n  - κλοπή του οχήματος, όταν ο πελάτης δεν μπορεί να επιστρέψει τα κλειδιά·\n  - μεταφορά του οχήματος με πλοίο ή έξοδός του από την Ελλάδα χωρίς προηγούμενη γραπτή άδεια, ή χρήση του για αγώνες, ρυμούλκηση ή εκπαίδευση οδηγών.\n- Για ζημιές με υπαιτιότητα του πελάτη χρεώνεται επιπλέον η απώλεια εσόδων για τις ημέρες που το όχημα μένει εκτός κυκλοφορίας για επισκευή, έως 5 ημέρες, με την ημερήσια τιμή της κράτησης.\n- Δεν ευθυνόμαστε για προσωπικά αντικείμενα που χάνονται ή αφήνονται στο όχημα.\n\n## 7. Ατύχημα, ζημιά ή κλοπή\n- Σε κάθε ατύχημα, ζημιά ή κλοπή ο πελάτης ειδοποιεί αμέσως τη Vision στο [ΤΗΛΕΦΩΝΟ] και, όπου απαιτείται, την Αστυνομία (100).\n- Σε ατύχημα με άλλο όχημα συμπληρώνεται δήλωση ατυχήματος (φιλικός διακανονισμός) ή καλείται η Αστυνομία, και καταγράφονται τα στοιχεία, η ασφαλιστική εταιρεία και ο αριθμός κυκλοφορίας του άλλου οχήματος, με φωτογραφίες.\n- Ο πελάτης δεν αναγνωρίζει ευθύνη και δεν κάνει συμφωνίες με τρίτους χωρίς τη σύμφωνη γνώμη μας.\n- Αν ο πελάτης δεν δηλώσει το συμβάν ή δεν προσκομίσει τα απαραίτητα έγγραφα, ευθύνεται για ολόκληρο το κόστος της ζημιάς.\n\n## 8. Χρήση του οχήματος\n- Απαγορεύεται η υπενοικίαση, η μεταφορά επιβατών ή εμπορευμάτων επί πληρωμή και κάθε παράνομη χρήση.\n- Ο πελάτης τηρεί τον Κώδικα Οδικής Κυκλοφορίας, χρησιμοποιεί ζώνες ασφαλείας και, για παιδιά, κατάλληλο παιδικό κάθισμα.\n- Πρόστιμα, κλήσεις, διόδια και έξοδα που προκύπτουν κατά την ενοικίαση βαρύνουν τον πελάτη, ακόμη κι αν βεβαιωθούν μετά την επιστροφή. Τα στοιχεία του πελάτη γνωστοποιούνται στις αρμόδιες αρχές όπως προβλέπει ο νόμος.\n- Αν οι αρχές αφαιρέσουν τις πινακίδες ή την άδεια του οχήματος λόγω παράβασης του πελάτη, ο πελάτης πληρώνει το πρόστιμο, τα έξοδα επανέκδοσης και την απώλεια εσόδων για τις ημέρες που το όχημα δεν μπορεί να κυκλοφορήσει.\n- Το όχημα σταθμεύει μόνο σε επιτρεπόμενα σημεία και πάντα κλειδωμένο.\n\n## 9. Ταξίδια εκτός Θεσσαλονίκης, διόδια και στάθμευση\n- Το όχημα μπορεί να κινείται στη Θεσσαλονίκη και σε όλη την ηπειρωτική Ελλάδα, π.χ. για εκδρομές στη Χαλκιδική, στον Όλυμπο, στη Βεργίνα και στην Πέλλα.\n- Η μεταφορά του οχήματος με πλοίο (π.χ. σε νησί) και η έξοδός του από την Ελλάδα επιτρέπονται μόνο με προηγούμενη γραπτή άδειά μας.\n- Τα διόδια των αυτοκινητοδρόμων (π.χ. Εγνατία Οδός, Αθηνών–Θεσσαλονίκης) πληρώνονται από τον πελάτη.\n- Στο κέντρο της Θεσσαλονίκης ισχύει ελεγχόμενη στάθμευση. Ο πελάτης σταθμεύει μόνο σε επιτρεπόμενα σημεία ή σε χώρους στάθμευσης και πληρώνει το αντίστοιχο τέλος. Τα πρόστιμα στάθμευσης βαρύνουν τον πελάτη, σύμφωνα με την ενότητα 8.\n- Σε βλάβη ή ατύχημα μακριά από τη Θεσσαλονίκη ισχύουν οι ενότητες 7 και 10.\n\n## 10. Βλάβες και οδική βοήθεια\n- Οδική βοήθεια είναι διαθέσιμη 24 ώρες το 24ωρο στο [ΤΗΛΕΦΩΝΟ].\n- Σε μηχανική βλάβη που δεν οφείλεται στον πελάτη, αντικαθιστούμε το όχημα με ίδιας ή παρόμοιας κατηγορίας το συντομότερο δυνατόν, χωρίς χρέωση. Αν αυτό δεν είναι εφικτό, επιστρέφουμε το αντίτιμο για τις ημέρες που δεν χρησιμοποιήθηκαν.\n- Βλάβες που οφείλονται στον πελάτη, όπως άδεια μπαταρία από αναμμένα φώτα, λάθος καύσιμο, κλειδιά κλειδωμένα μέσα, σκασμένο ελαστικό ή αμέλεια, χρεώνονται με το κόστος επισκευής και μετάβασης.\n- Επισκευές ή ρυμούλκηση από τρίτους γίνονται μόνο με την έγκρισή μας. Διαφορετικά δεν αποζημιώνονται.\n\n## 11. Ευθύνη της Vision\n- Φροντίζουμε τα οχήματα να παραδίδονται καθαρά, συντηρημένα και σε καλή λειτουργική κατάσταση.\n- Δεν ευθυνόμαστε για έμμεσες ζημιές, όπως χαμένες πτήσεις, πλοία, κρατήσεις ή εκδρομές, που οφείλονται σε βλάβη, ατύχημα ή καθυστέρηση, εκτός αν οφείλονται σε δόλο ή βαριά αμέλεια δική μας. Σε κάθε περίπτωση η ευθύνη μας δεν υπερβαίνει το συνολικό κόστος της ενοικίασης.\n\n## 12. Προσωπικά δεδομένα, εφαρμοστέο δίκαιο και αλλαγές\n- Τα προσωπικά δεδομένα του πελάτη χρησιμοποιούνται για την εκτέλεση της ενοικίασης και την εκπλήρωση των νόμιμων υποχρεώσεών μας, όπως περιγράφεται στην πολιτική απορρήτου.\n- Για τυχόν διαφορές ισχύει το ελληνικό δίκαιο. Αρμόδια είναι τα δικαστήρια της Θεσσαλονίκης, με την επιφύλαξη των δικαιωμάτων που δίνει ο νόμος στους καταναλωτές. Ο καταναλωτής μπορεί επίσης να απευθυνθεί στον Συνήγορο του Καταναλωτή για εξωδικαστική επίλυση.\n- Αν κάποιος όρος κριθεί άκυρος, οι υπόλοιποι όροι εξακολουθούν να ισχύουν.\n- Μπορούμε να τροποποιούμε τους όρους. Για κάθε κράτηση ισχύει η έκδοση που αποδέχτηκε ο πελάτης κατά την κράτηση.\n- Οι όροι συντάσσονται στα ελληνικά. Σε περίπτωση μετάφρασης, το ελληνικό κείμενο υπερισχύει.\n','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('terms_en','These terms apply to every vehicle rental from Vision Car Rentals, whether the booking is made on the website, by phone, by email or on WhatsApp. By sending a booking, the customer confirms that they have read, understood and fully accept these terms. Together with the rental agreement signed at pickup, they form the rental contract.\n\n## 1. The rental company\n[ΣΤΟΙΧΕΙΑ_ΕΤΑΙΡΕΙΑΣ]\n- Address: [ΔΙΕΥΘΥΝΣΗ]\n- Phone (24/7): [ΤΗΛΕΦΩΝΟ]\n- Email: [EMAIL]\n\nIn these terms, \"the rental company\" or \"we\" means Vision Car Rentals, and \"the renter\" or \"the customer\" means the person who makes the booking and signs the rental agreement.\n\n## 2. Driver requirements\n- Cars: minimum age 23, with a valid category B driving licence held for at least 2 years.\n- Luxury cars, 4x4s and VIP vans: minimum age 25, with a licence held for at least 3 years.\n- Licences issued outside the European Union and the European Economic Area must be accompanied by an International Driving Permit, where Greek law requires it.\n- At pickup the main driver shows the original driving licence, ID card or passport, and a recent electricity, water or phone bill in their name as proof of their permanent address. The bill is accepted on paper or in electronic form. The licence and the ID must be originals; photocopies or photos of them are not accepted.\n- We do not ask for a credit card or a deposit. The permanent address of the main driver is written on the rental agreement.\n- The vehicle may only be driven by the main driver and the additional drivers named on the rental agreement. Every additional driver must meet the same requirements and be present at pickup.\n- The customer guarantees that the details they give are true and complete.\n- If the requirements are not met at pickup (for example age, licence, ID, proof of address), or the driver is under the influence of alcohol or drugs, we have the right to refuse to hand over the vehicle. In that case the booking counts as a cancellation by the customer on the day of pickup, and section 4 applies.\n\n## 3. Booking, prices and payment\n- A booking made on the website is a request (pre-booking). It becomes final only when we confirm availability and the final price in writing and the customer pays the deposit.\n- The deposit is [ΠΡΟΚΑΤΑΒΟΛΗ] of the total, unless stated otherwise in the confirmation email, and must be paid within the deadline given in that email. If it is not paid in time, the pre-booking is cancelled without further notice.\n- The balance is paid when the vehicle is picked up.\n- Prices are in euros and include VAT. The price in the confirmation email applies. Extras (additional driver, child seats, chauffeur etc.) are charged as shown in the booking.\n- One rental day is 24 hours from the pickup time. Returning up to 1 hour late is free of charge. After that, an extra day is charged at the current rate.\n- The rental can be extended only by arrangement and if the vehicle is available.\n\n## 4. Cancellation, changes and no-show\n- Cancellation up to 48 hours before the pickup time: the deposit is refunded in full, by the same payment method, within 14 days.\n- Cancellation less than 48 hours before pickup, or no-show: the deposit is not refunded.\n- Cancellations must be made in writing, by email or WhatsApp message. The time of cancellation is the time the message is received.\n- Dates or vehicle can be changed free of charge up to 48 hours before pickup, subject to availability. The price is adjusted to the new dates.\n- Flight, train, bus or ferry delay: let us know as soon as possible. If we receive no notice and the customer does not show up within 3 hours of the pickup time, the booking counts as a no-show.\n- Returning the vehicle early does not entitle the customer to a refund for unused days.\n- If, for reasons on our side, we cannot provide the vehicle you booked, we will offer a vehicle of the same or a higher category at no extra cost or, if you do not accept it, a full refund of what you have paid.\n- Under European and Greek consumer protection law, the 14-day right of withdrawal does not apply to car rentals for specific dates.\n\n## 5. Delivery, condition and return of the vehicle\n- The vehicle is delivered and collected at the place and time of the booking (airport, railway station, KTEL bus station, port or the customer\'s location in Thessaloniki).\n- At delivery we check the vehicle together and record any existing damage on the rental agreement, with photos. Damage not recorded at delivery and found on return is considered to have happened during the rental. We recommend that the customer also takes photos of the vehicle.\n- Mileage is unlimited.\n- Fuel: the vehicle is returned with the same fuel level as at delivery. If fuel is missing, the missing amount is charged at the pump price, plus the refuelling fee stated on the rental agreement. Fuel above the delivery level is not refunded.\n- The vehicle is returned in a normally clean condition. A special cleaning fee is charged for an interior with a lot of sand, stains, smoke smell or rubbish.\n- Smoking is not allowed in any vehicle. Pets are carried only by prior arrangement and in a suitable carrier.\n- Loss of or damage to the key, the vehicle documents or equipment (e.g. child seats) is charged at the replacement cost, plus any cost of bringing a spare key.\n\n## 6. Insurance, excess and damage\n- All vehicles have the compulsory third-party liability insurance for damage to and injury of third parties.\n- Damage to the vehicle itself is covered with an excess: the customer is liable for any damage that happens during the rental up to the excess per incident ([ΑΠΑΛΛΑΓΗ]).\n- We do not ask for a credit card or a deposit. Damage and other charges the customer is liable for are paid when the vehicle is returned.\n- The customer is liable for the full cost of the damage, regardless of the excess, in the following cases:\n  - damage to tyres, wheels, glass, mirrors, the underside and chassis of the vehicle, and its interior;\n  - driving under the influence of alcohol, drugs or medication that affects driving;\n  - driving by a person not named on the rental agreement or not meeting the requirements of section 2;\n  - driving on sand, beaches, footpaths or off-road, and driving a car that is not a 4x4 on dirt roads; 4x4s may be driven on passable dirt roads, but not on sand, beaches or off-road;\n  - damage caused by wrong fuel, overloading or carrying more people than the vehicle is licensed for;\n  - serious breach of the Highway Code or gross negligence, such as leaving the vehicle unlocked or with the keys inside;\n  - theft of the vehicle when the customer cannot return the keys;\n  - taking the vehicle on a ferry or out of Greece without our prior written permission, or using it for racing, towing or driving lessons.\n- For damage caused by the customer, loss of income is also charged for the days the vehicle is off the road for repair, up to 5 days, at the daily rate of the booking.\n- We are not responsible for personal belongings lost or left in the vehicle.\n\n## 7. Accident, damage or theft\n- In case of any accident, damage or theft, the customer immediately notifies Vision on [ΤΗΛΕΦΩΝΟ] and, where required, the Police (100).\n- In an accident with another vehicle, an accident report (European accident statement) is completed or the Police are called, and the details, insurance company and registration number of the other vehicle are recorded, with photos.\n- The customer does not admit liability or make agreements with third parties without our consent.\n- If the customer does not report the incident or does not provide the required documents, they are liable for the full cost of the damage.\n\n## 8. Use of the vehicle\n- Subletting, carrying passengers or goods for payment and any illegal use are not allowed.\n- The customer follows the Highway Code, uses seat belts and, for children, a suitable child seat.\n- Fines, tickets, tolls and costs arising during the rental are paid by the customer, even if they are issued after the return. The customer\'s details are passed to the authorities as required by law.\n- If the authorities remove the number plates or the registration of the vehicle because of the customer\'s offence, the customer pays the fine, the reissue costs and the loss of income for the days the vehicle cannot be driven.\n- The vehicle is parked only where parking is allowed, and always locked.\n\n## 9. Trips outside Thessaloniki, tolls and parking\n- The vehicle may be driven in Thessaloniki and anywhere on the Greek mainland, for example on day trips to Halkidiki, Mount Olympus, Vergina and Pella.\n- Taking the vehicle on a ferry (for example to an island) or out of Greece is allowed only with our prior written permission.\n- Motorway tolls (for example on the Egnatia Odos and the Athens–Thessaloniki motorway) are paid by the customer.\n- Parking in central Thessaloniki is controlled. The customer parks only where parking is allowed or in car parks and pays the parking fee. Parking fines are paid by the customer, as set out in section 8.\n- For a breakdown or accident far from Thessaloniki, sections 7 and 10 apply.\n\n## 10. Breakdowns and roadside assistance\n- Roadside assistance is available 24 hours a day on [ΤΗΛΕΦΩΝΟ].\n- For a mechanical breakdown not caused by the customer, we replace the vehicle with one of the same or a similar category as soon as possible, free of charge. If this is not possible, we refund the unused days.\n- Breakdowns caused by the customer, such as a flat battery from lights left on, wrong fuel, keys locked inside, a flat tyre or negligence, are charged at the cost of the repair and call-out.\n- Repairs or towing by third parties are made only with our approval. Otherwise they are not reimbursed.\n\n## 11. Vision\'s liability\n- We make sure the vehicles are delivered clean, serviced and in good working order.\n- We are not liable for indirect losses, such as missed flights, ferries, bookings or excursions, caused by a breakdown, accident or delay, unless they result from our intent or gross negligence. In any case our liability does not exceed the total cost of the rental.\n\n## 12. Personal data, governing law and changes\n- The customer\'s personal data are used to carry out the rental and to meet our legal obligations, as described in the privacy policy.\n- Any dispute is governed by Greek law. The courts of Thessaloniki have jurisdiction, without prejudice to the rights the law gives consumers. Consumers may also turn to the Greek Consumer Ombudsman for out-of-court resolution.\n- If any term is found invalid, the other terms remain in force.\n- We may change these terms. Each booking is governed by the version the customer accepted when booking.\n- These terms are written in Greek. In case of translation, the Greek text prevails.\n','2026-12-04 10:48:53','2026-12-04 10:48:53'),
('whatsapp','306982972504','2026-12-04 10:48:53','2026-12-04 10:48:53');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `terms_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `terms_versions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hash` char(64) NOT NULL,
  `body` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `terms_versions_hash_unique` (`hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `terms_versions` WRITE;
/*!40000 ALTER TABLE `terms_versions` DISABLE KEYS */;
/*!40000 ALTER TABLE `terms_versions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'staff',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Vision Admin','admin@vision.local',NULL,'$2y$12$Y30e735/yEQkUqaF63ZllOUqm8DeMyt9bgNSl3oo0RTtz52l9iKai','admin',1,NULL,NULL,'2026-12-04 10:48:53','2026-12-04 10:48:53');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `vehicle_blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicle_blocks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` bigint(20) unsigned NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vehicle_blocks_vehicle_id_foreign` (`vehicle_id`),
  CONSTRAINT `vehicle_blocks_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `vehicle_blocks` WRITE;
/*!40000 ALTER TABLE `vehicle_blocks` DISABLE KEYS */;
/*!40000 ALTER TABLE `vehicle_blocks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `vehicle_photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicle_photos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` bigint(20) unsigned NOT NULL,
  `path` varchar(255) NOT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vehicle_photos_vehicle_id_foreign` (`vehicle_id`),
  CONSTRAINT `vehicle_photos_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `vehicle_photos` WRITE;
/*!40000 ALTER TABLE `vehicle_photos` DISABLE KEYS */;
INSERT INTO `vehicle_photos` VALUES
(1,1,'images/fleet/panda-1.webp','Fiat Panda',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(2,1,'images/fleet/panda-2.webp','Fiat Panda',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(3,1,'images/fleet/panda-3.webp','Fiat Panda',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(4,2,'images/fleet/picanto-1.webp','Kia Picanto',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(5,2,'images/fleet/picanto-2.webp','Kia Picanto',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(6,2,'images/fleet/picanto-3.webp','Kia Picanto',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(7,3,'images/fleet/aygo-1.webp','Toyota Aygo',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(8,3,'images/fleet/aygo-2.webp','Toyota Aygo',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(9,3,'images/fleet/aygo-3.webp','Toyota Aygo',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(10,3,'images/fleet/aygo-4.webp','Toyota Aygo',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(11,4,'images/fleet/fiat500-1.webp','Fiat 500 Cabrio',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(12,4,'images/fleet/fiat500-2.webp','Fiat 500 Cabrio',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(13,4,'images/fleet/fiat500-3.webp','Fiat 500 Cabrio',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(14,4,'images/fleet/fiat500-4.webp','Fiat 500 Cabrio',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(15,5,'images/fleet/fiat500-1.webp','Fiat 500 Cabrio',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(16,5,'images/fleet/fiat500-2.webp','Fiat 500 Cabrio',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(17,5,'images/fleet/fiat500-3.webp','Fiat 500 Cabrio',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(18,5,'images/fleet/fiat500-4.webp','Fiat 500 Cabrio',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(19,6,'images/fleet/mini-1.webp','Mini Cooper Cabrio',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(20,6,'images/fleet/mini-2.webp','Mini Cooper Cabrio',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(21,6,'images/fleet/mini-3.webp','Mini Cooper Cabrio',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(22,6,'images/fleet/mini-4.webp','Mini Cooper Cabrio',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(23,6,'images/fleet/mini-5.webp','Mini Cooper Cabrio',4,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(24,7,'images/fleet/c3-1.webp','Citroën C3',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(25,7,'images/fleet/c3-2.webp','Citroën C3',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(26,7,'images/fleet/c3-3.webp','Citroën C3',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(27,8,'images/fleet/corsa-1.webp','Opel Corsa',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(28,8,'images/fleet/corsa-2.webp','Opel Corsa',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(29,8,'images/fleet/corsa-3.webp','Opel Corsa',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(30,9,'images/fleet/clio-1.webp','Renault Clio',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(31,9,'images/fleet/clio-2.webp','Renault Clio',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(32,9,'images/fleet/clio-3.webp','Renault Clio',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(33,9,'images/fleet/clio-4.webp','Renault Clio',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(34,10,'images/fleet/tipo-1.webp','Fiat Tipo',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(35,10,'images/fleet/tipo-2.webp','Fiat Tipo',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(36,10,'images/fleet/tipo-3.webp','Fiat Tipo',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(37,10,'images/fleet/tipo-4.webp','Fiat Tipo',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(38,11,'images/fleet/p308-1.webp','Peugeot 308',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(39,11,'images/fleet/p308-2.webp','Peugeot 308',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(40,11,'images/fleet/p308-3.webp','Peugeot 308',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(41,11,'images/fleet/p308-4.webp','Peugeot 308',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(42,12,'images/fleet/stonic-1.webp','Kia Stonic',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(43,12,'images/fleet/stonic-2.webp','Kia Stonic',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(44,12,'images/fleet/stonic-3.webp','Kia Stonic',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(45,12,'images/fleet/stonic-4.webp','Kia Stonic',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(46,13,'images/fleet/p2008-1.webp','Peugeot 2008',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(47,13,'images/fleet/p2008-2.webp','Peugeot 2008',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(48,13,'images/fleet/p2008-3.webp','Peugeot 2008',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(49,13,'images/fleet/p2008-4.webp','Peugeot 2008',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(50,14,'images/fleet/wrangler-1.webp','Jeep Wrangler Unlimited',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(51,14,'images/fleet/wrangler-2.webp','Jeep Wrangler Unlimited',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(52,14,'images/fleet/wrangler-3.webp','Jeep Wrangler Unlimited',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(53,14,'images/fleet/wrangler-4.webp','Jeep Wrangler Unlimited',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(54,14,'images/fleet/wrangler-5.webp','Jeep Wrangler Unlimited',4,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(55,14,'images/fleet/wrangler-6.webp','Jeep Wrangler Unlimited',5,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(56,14,'images/fleet/wrangler-7.webp','Jeep Wrangler Unlimited',6,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(57,14,'images/fleet/wrangler-8.webp','Jeep Wrangler Unlimited',7,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(58,14,'images/fleet/wrangler-9.webp','Jeep Wrangler Unlimited',8,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(59,14,'images/fleet/wrangler-10.webp','Jeep Wrangler Unlimited',9,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(60,15,'images/fleet/rrsport-1.webp','Range Rover Sport',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(61,15,'images/fleet/rrsport-2.webp','Range Rover Sport',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(62,15,'images/fleet/rrsport-3.webp','Range Rover Sport',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(63,15,'images/fleet/rrsport-4.webp','Range Rover Sport',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(64,15,'images/fleet/rrsport-5.webp','Range Rover Sport',4,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(65,15,'images/fleet/rrsport-6.webp','Range Rover Sport',5,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(66,15,'images/fleet/rrsport-7.webp','Range Rover Sport',6,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(67,15,'images/fleet/rrsport-8.webp','Range Rover Sport',7,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(68,15,'images/fleet/rrsport-9.webp','Range Rover Sport',8,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(69,16,'images/fleet/vito-1.webp','Mercedes Vito',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(70,16,'images/fleet/vito-2.webp','Mercedes Vito',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(71,16,'images/fleet/vito-3.webp','Mercedes Vito',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(72,16,'images/fleet/vito-4.webp','Mercedes Vito',3,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(73,16,'images/fleet/vito-5.webp','Mercedes Vito',4,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(74,16,'images/fleet/vito-6.webp','Mercedes Vito',5,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(75,17,'images/fleet/vclass-1.webp','Mercedes V-Class',0,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(76,17,'images/fleet/vclass-2.webp','Mercedes V-Class',1,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(77,17,'images/fleet/vclass-3.webp','Mercedes V-Class',2,'2026-12-04 10:48:53','2026-12-04 10:48:53'),
(78,17,'images/fleet/vclass-4.webp','Mercedes V-Class',3,'2026-12-04 10:48:53','2026-12-04 10:48:53');
/*!40000 ALTER TABLE `vehicle_photos` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `vehicle_units`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicle_units` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` bigint(20) unsigned NOT NULL,
  `plate` varchar(15) DEFAULT NULL,
  `year` smallint(5) unsigned DEFAULT NULL,
  `color` varchar(40) DEFAULT NULL,
  `vin` varchar(30) DEFAULT NULL,
  `mileage` int(10) unsigned DEFAULT NULL,
  `kteo_until` date DEFAULT NULL,
  `insurance_until` date DEFAULT NULL,
  `insurance_company` varchar(80) DEFAULT NULL,
  `service_due_on` date DEFAULT NULL,
  `service_due_km` int(10) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vehicle_units_vehicle_id_foreign` (`vehicle_id`),
  CONSTRAINT `vehicle_units_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `vehicle_units` WRITE;
/*!40000 ALTER TABLE `vehicle_units` DISABLE KEYS */;
/*!40000 ALTER TABLE `vehicle_units` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(60) NOT NULL,
  `type` varchar(10) NOT NULL,
  `name` varchar(120) NOT NULL,
  `label_el` varchar(80) DEFAULT NULL,
  `label_en` varchar(80) DEFAULT NULL,
  `seats` tinyint(3) unsigned NOT NULL DEFAULT 4,
  `doors` tinyint(3) unsigned DEFAULT NULL,
  `bags` tinyint(3) unsigned DEFAULT NULL,
  `transmission` char(1) DEFAULT NULL,
  `fuel` varchar(30) DEFAULT NULL,
  `licence` varchar(10) DEFAULT NULL,
  `description_el` text DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `daily_rate` decimal(8,2) DEFAULT NULL,
  `units` smallint(5) unsigned NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `photo_position` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vehicles_slug_unique` (`slug`),
  KEY `vehicles_is_active_sort_order_index` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `vehicles` WRITE;
/*!40000 ALTER TABLE `vehicles` DISABLE KEYS */;
INSERT INTO `vehicles` VALUES
(1,'panda','car','Fiat Panda','Μικρό','Small',4,5,1,'M',NULL,'B',NULL,NULL,NULL,1,1,10,'50% 62%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(2,'picanto','car','Kia Picanto','Μικρό','Small',4,5,1,'M',NULL,'B',NULL,NULL,NULL,1,1,20,'50% 55%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(3,'aygo','car','Toyota Aygo','Μικρό','Small',4,5,1,'M',NULL,'B',NULL,NULL,NULL,1,1,30,'50% 60%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(4,'fiat500','car','Fiat 500 Cabrio','Cabrio · χειροκίνητο','Convertible · manual',4,2,1,'M',NULL,'B','Ανοιγόμενη οροφή, για βόλτες στην παραλία της πόλης και εύκολο παρκάρισμα στο κέντρο.','Open top for drives along the seafront and easy parking in the city centre.',NULL,1,1,40,'50% 60%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(5,'fiat500a','car','Fiat 500 Cabrio','Cabrio · αυτόματο','Convertible · automatic',4,2,1,'A',NULL,'B','Ανοιγόμενη οροφή και αυτόματο κιβώτιο, για άνετη οδήγηση στην κίνηση της Θεσσαλονίκης και βόλτες στη Νέα Παραλία.','Open top and automatic gearbox, for easy driving in Thessaloniki traffic and drives along the seafront.',NULL,1,1,50,'50% 60%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(6,'mini','car','Mini Cooper Cabrio','Cabrio','Convertible',4,2,1,'A',NULL,'B','Κατεβάστε την οροφή και ανεβείτε στην Άνω Πόλη με θέα την πόλη και τον Θερμαϊκό.','Drop the roof and drive up to Ano Poli for views over the city and the Thermaic Gulf.',NULL,1,1,60,'50% 60%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(7,'c3','car','Citroën C3','Μεσαίο','Medium',5,5,2,'M',NULL,'B',NULL,NULL,NULL,1,1,70,'50% 55%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(8,'corsa','car','Opel Corsa','Μεσαίο','Medium',5,5,2,'A',NULL,'B',NULL,NULL,NULL,1,1,80,'50% 55%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(9,'clio','car','Renault Clio','Μεσαίο','Medium',5,5,2,'M',NULL,'B',NULL,NULL,NULL,1,1,90,'50% 60%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(10,'tipo','car','Fiat Tipo','Οικογενειακό','Family',5,5,3,'M',NULL,'B',NULL,NULL,NULL,1,1,100,'50% 60%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(11,'p308','car','Peugeot 308','Οικογενειακό','Family',5,5,3,'A',NULL,'B',NULL,NULL,NULL,1,1,110,'50% 55%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(12,'stonic','car','Kia Stonic','Compact SUV','Compact SUV',5,5,3,'M',NULL,'B',NULL,NULL,NULL,1,1,120,'50% 60%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(13,'p2008','car','Peugeot 2008','Compact SUV','Compact SUV',5,5,3,'A',NULL,'B',NULL,NULL,NULL,1,1,130,'50% 60%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(14,'wrangler','car','Jeep Wrangler Unlimited','4x4 · ανοιχτή οροφή','4x4 · open top',5,5,3,'A',NULL,'B','Ανοιχτή οροφή, ψηλή θέση οδήγησης και 4x4 για εκδρομές στη Χαλκιδική και στους ορεινούς δρόμους του Ολύμπου.','Open top, high driving position and 4x4 for day trips to Halkidiki and the mountain roads of Mount Olympus.',NULL,1,1,140,'50% 60%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(15,'rrsport','car','Range Rover Sport','Πολυτελές SUV','Luxury SUV',5,5,4,'A',NULL,'B','Το μαύρο Range Rover Sport για επαγγελματικές συναντήσεις, βραδινές εξόδους και transfers με στυλ.','The black Range Rover Sport for business meetings, nights out and transfers in style.',NULL,1,1,150,'50% 60%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(16,'vito','car','Mercedes Vito','VIP Van · 9 θέσεις','VIP Van · 9 seats',9,5,6,'A',NULL,'B','Μαύρο Mercedes Vito με premium μάσκα και ηλιοπροστασία στα πίσω τζάμια. Ιδανικό για μεγάλες παρέες και VIP transfers, με ή χωρίς οδηγό.','Black Mercedes Vito with premium grille and tinted rear windows. Ideal for large groups and VIP transfers, with or without a driver.',NULL,1,1,160,'50% 60%','2026-12-04 10:48:53','2026-12-04 10:48:53'),
(17,'vclass','car','Mercedes V-Class','VIP Van · 7 θέσεις','VIP Van · 7 seats',7,5,6,'A',NULL,'B','Για παρέες, οικογένειες και VIP transfers από το αεροδρόμιο, τον σταθμό και το λιμάνι, με ή χωρίς οδηγό.','For groups, families and VIP transfers from Thessaloniki Airport, the station and the port, with or without a driver.',NULL,1,1,170,'50% 74%','2026-12-04 10:48:53','2026-12-04 10:48:53');
/*!40000 ALTER TABLE `vehicles` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

