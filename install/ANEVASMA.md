# Ανέβασμα του site στο cPanel (μέσω GitHub)

Πώς δουλεύει: κάθε αλλαγή που κάνει το Claude ανεβαίνει στο GitHub. Το GitHub
τρέχει πρώτα τους αυτόματους ελέγχους· αν περάσουν, ανεβάζει τα αρχεία που άλλαξαν
στον server. Μέσα σε 5 λεπτά ο server ολοκληρώνει μόνος του την ενημέρωση
(νέοι πίνακες στη βάση, καθάρισμα cache). Πελάτες, κρατήσεις και τιμές δεν πειράζονται.

Ξεκινάμε σε **υπο-διεύθυνση δοκιμής** (π.χ. `new.visionrentacar.gr`), ώστε το παλιό
site να συνεχίσει να δουλεύει μέχρι να είναι όλα έτοιμα. Η Google δεν βλέπει τη δοκιμαστική.

Χρόνος: περίπου 30–40 λεπτά, μία φορά.

---

## Φάση 1 · cPanel: χώρος, PHP, βάση

1. **Subdomains** (ή **Domains → Create a New Domain**)
   - Domain: `new.visionrentacar.gr`
   - Document Root: `vision/public`  ← σημαντικό, με το `/public` στο τέλος
2. **MultiPHP Manager** → τικ στο `new.visionrentacar.gr` → PHP **8.3** → Apply.
3. **Select PHP Version → Extensions** (αν υπάρχει): να είναι ενεργά
   `gd`, `intl`, `mbstring`, `pdo_mysql`, `zip`, `fileinfo`.
4. **MySQL Databases**
   - Create New Database: `vision`
   - Add New User: `vision` + δυνατός κωδικός (κρατήστε τον, θα μπει στο `.env`)
   - Add User To Database → **ALL PRIVILEGES**
5. **phpMyAdmin** → αριστερά η νέα βάση → **Import** → το αρχείο
   **`vision-data.sql`** (σας το στέλνει το Claude ξεχωριστά· έχει τους πελάτες,
   τον στόλο και τις τιμές) → Import. Πρέπει να δείτε 26 πίνακες.
   > Το `vision-data.sql` έχει προσωπικά δεδομένα πελατών: μην το ανεβάζετε αλλού
   > και σβήστε το από τον υπολογιστή σας μετά το import.
6. **SSL/TLS Status** → `new.visionrentacar.gr` → **Run AutoSSL** (για το https).

## Φάση 2 · Λογαριασμός FTP για το GitHub

1. **FTP Accounts → Add FTP Account**
   - Log In: `deploy`
   - Password: δυνατός κωδικός (Password Generator)
   - Directory: `vision` (ακριβώς έτσι: ο φάκελος του site, όχι το public_html)
2. Στην ίδια σελίδα, **Configure FTP Client** δίπλα στον λογαριασμό: σημειώστε
   τον **FTP Server** (π.χ. `ftp.visionrentacar.gr`) και το πλήρες username
   (π.χ. `deploy@visionrentacar.gr`).

## Φάση 3 · GitHub: σύνδεση με τον server

Στο github.com → repository **vision-car-rental** → **Settings** →
**Secrets and variables** → **Actions**.

1. Καρτέλα **Secrets** → **New repository secret**, τρία:
   | Name | Value |
   |---|---|
   | `FTP_SERVER` | ο FTP Server, π.χ. `ftp.visionrentacar.gr` |
   | `FTP_USERNAME` | π.χ. `deploy@visionrentacar.gr` |
   | `FTP_PASSWORD` | ο κωδικός του FTP |
2. Καρτέλα **Variables** → **New repository variable**, δύο:
   | Name | Value |
   |---|---|
   | `FTP_DIR` | `/` |
   | `DEPLOY_ENABLED` | `true` |
3. **Actions** (πάνω μενού) → **Test and deploy** → **Run workflow** → Run.
   Το πρώτο ανέβασμα παίρνει 10–20 λεπτά (ανεβαίνουν όλα τα αρχεία).
   Όταν τελειώσει, δείχνει πράσινο ✓. Τα επόμενα ανεβάσματα είναι γρήγορα.

> Οι κωδικοί μπαίνουν μόνο στο GitHub, σε κρυφά πεδία. Δεν τους στέλνετε στο Claude.

## Φάση 4 · Ρυθμίσεις και αυτόματη ενημέρωση

1. **File Manager** → φάκελος `vision` → **+ File** → όνομα `.env` → δεξί κλικ **Edit**
   → επικολλήστε το περιεχόμενο του **`env-server.txt`** και συμπληρώστε:
   `APP_URL`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` → Save.
   (Το `APP_KEY` μένει κενό· δημιουργείται μόνο του.)
   > Αν δεν βλέπετε αρχεία που αρχίζουν με τελεία: Settings (πάνω δεξιά) → Show Hidden Files.
2. **Cron Jobs** → Add New Cron Job:
   - Common Settings: **Once Per Five Minutes** (`*/5 * * * *`)
   - Command (αλλάξτε το `ΛΟΓΑΡΙΑΣΜΟΣ` με το όνομα χρήστη του cPanel):
     ```
     /opt/cpanel/ea-php83/root/usr/bin/php /home/ΛΟΓΑΡΙΑΣΜΟΣ/vision/artisan schedule:run >/dev/null 2>&1
     ```
   (Είναι η PHP 8.3 του cPanel. Το σκέτο `php` μπορεί να είναι παλιότερη έκδοση.)
   Αυτό ολοκληρώνει κάθε ενημέρωση και στέλνει τις υπενθυμίσεις ΚΤΕΟ/ασφάλειας.
3. Περιμένετε ~10 λεπτά (δύο κύκλοι του cron) και ανοίξτε `https://new.visionrentacar.gr`.

## Φάση 5 · Πρώτη είσοδος

- `https://new.visionrentacar.gr/admin`
- Email `admin@vision.local`, με τον προσωρινό κωδικό που σας δόθηκε.
- **Λογαριασμός → αλλάξτε κωδικό και email αμέσως.**

---

## Αργότερα: κανονική λειτουργία στο visionrentacar.gr

Όταν το site είναι έτοιμο:
1. Στο `.env`: `APP_ENV=production` και `APP_URL=https://visionrentacar.gr`.
2. Το κύριο domain δείχνει στο `vision/public` (το κάνουμε μαζί· ο παλιός
   φάκελος `public_html` κρατιέται ως αντίγραφο).
3. Email (SMTP) και Viva Wallet στο `.env`.

## Αν κάτι δεν πάει καλά

- **GitHub → Actions:** κόκκινο ✗ σημαίνει ότι κάποιος έλεγχος απέτυχε και
  **δεν ανέβηκε τίποτα** στον server· το site μένει όπως ήταν.
- **Ιστορικό ενημερώσεων στον server:** File Manager → `vision/storage/logs/deploy.log`.
- **Σφάλματα του site:** `vision/storage/logs/laravel-ΗΜΕΡΟΜΗΝΙΑ.log`.
- Στείλτε στο Claude το μήνυμα σφάλματος (όχι κωδικούς).
