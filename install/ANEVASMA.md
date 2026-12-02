# Ανέβασμα του site στο cPanel (μέσω GitHub)

Πώς δουλεύει: κάθε αλλαγή που κάνει το Claude ανεβαίνει στο GitHub. Το GitHub
τρέχει πρώτα τους αυτόματους ελέγχους· αν περάσουν, ανεβάζει τα αρχεία που άλλαξαν
στον server. Μέσα σε 5 λεπτά ο server ολοκληρώνει μόνος του την ενημέρωση
(νέοι πίνακες στη βάση, καθάρισμα cache). Πελάτες, κρατήσεις και τιμές δεν πειράζονται.

Το domain `visionrentacar.gr` (Papaki) δείχνει ακόμα στον παλιό server, άρα το παλιό
site μένει online όσο στήνουμε το νέο. Ανεβάζουμε πρώτα τα πάντα στον νέο server και
**στο τέλος** αλλάζουμε τους name servers στο Papaki (Φάση 6).

Χρόνος: περίπου 30–40 λεπτά, μία φορά.

---

## Φάση 1 · cPanel: χώρος, PHP, βάση

1. **Domains → Create A New Domain**
   - Domain: `visionrentacar.gr`
   - **Ξετσεκάρετε** το «Share document root (/home/…/public_html) with …»
   - Document Root: σβήστε ό,τι συμπληρώσει και γράψτε `vision/public`
     (πρέπει να γίνει `/home/ΛΟΓΑΡΙΑΣΜΟΣ/vision/public`)
   - Αν εμφανιστεί προειδοποίηση ότι το domain δεν δείχνει ακόμα στον server, είναι αναμενόμενο.
2. **MultiPHP Manager** → τικ στο `visionrentacar.gr` → PHP **8.3** → Apply.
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

## Φάση 2 · Λογαριασμός FTP για το GitHub

1. **FTP Accounts → Add FTP Account**
   - Log In: `deploy`
   - Password: δυνατός κωδικός (Password Generator)
   - Directory: `vision` (ακριβώς έτσι: ο φάκελος του site, όχι το public_html)
2. Στη λίστα το Path πρέπει να γράφει `/home/ΛΟΓΑΡΙΑΣΜΟΣ/vision`
   (όχι `…/visionrentacar.gr/vision` και όχι μέσα στο `public_html`).
3. Username: το πλήρες, π.χ. `deploy@visionrentacar.gr`.
   **FTP Server: το όνομα του server του cPanel** (αυτό που φαίνεται στη διεύθυνση του
   cPanel, π.χ. `ns123.ipdns.gr`) και **όχι** `ftp.visionrentacar.gr`, γιατί το domain
   δείχνει ακόμα στον παλιό server.

## Φάση 3 · GitHub: σύνδεση με τον server

Στο github.com → repository **vision-car-rental** → **Settings** →
**Secrets and variables** → **Actions**.

1. Καρτέλα **Secrets** → **New repository secret**, τρία:
   | Name | Value |
   |---|---|
   | `FTP_SERVER` | το όνομα του server, π.χ. `ns123.ipdns.gr` |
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
     /opt/alt/php83/usr/bin/php -d extension=mbstring.so /home/ΛΟΓΑΡΙΑΣΜΟΣ/vision/cron.php >/dev/null 2>&1
     ```
   (Η PHP 8.3 του CloudLinux· σε server χωρίς CloudLinux: /opt/cpanel/ea-php83/root/usr/bin/php.)
   Αυτό ολοκληρώνει κάθε ενημέρωση και στέλνει τις υπενθυμίσεις ΚΤΕΟ/ασφάλειας.
3. Περιμένετε ~10 λεπτά (δύο κύκλοι του cron). Στο File Manager πρέπει να εμφανιστεί
   το `vision/storage/logs/deploy.log` με τη γραμμή «updated to …».

## Φάση 5 · Έλεγχος πριν την αλλαγή

Πείτε στο Claude ότι τελειώσατε· ελέγχει ότι όλα ανέβηκαν σωστά. Το site δεν ανοίγει
ακόμα από το visionrentacar.gr (το domain δείχνει στον παλιό server).

## Φάση 6 · Αλλαγή name servers στο Papaki (το νέο site βγαίνει online)

> **Πριν την αλλαγή:** αν έχετε email με το domain (π.χ. info@visionrentacar.gr) στον
> παλιό server, πείτε το στο Claude· μετά την αλλαγή τα email θα πηγαίνουν στον νέο.

1. Ρωτήστε τον πάροχο του νέου hosting ποιοι είναι οι name servers του (συνήθως δύο,
   π.χ. `ns123.ipdns.gr` και `ns124.ipdns.gr`).
2. Papaki → Τα domain μου → visionrentacar.gr → Name Servers → βάλτε αυτούς → Αποθήκευση.
3. Η αλλαγή χρειάζεται από λίγα λεπτά έως 24 ώρες.
4. cPanel → **SSL/TLS Status** → `visionrentacar.gr` → **Run AutoSSL** (για το https).
5. Στο `.env`: `APP_ENV=production`, ώστε να το βλέπει η Google.
6. `https://visionrentacar.gr/admin` → email `admin@vision.local` με τον προσωρινό
   κωδικό → **αλλάξτε κωδικό και email αμέσως.**

Οι παλιές διευθύνσεις (/c/cars, /c/small … και οι αγγλικές) οδηγούν αυτόματα στις
νέες σελίδες, ώστε να μη χαθούν θέσεις στη Google.

## Αργότερα

Email (SMTP) για τις ειδοποιήσεις κρατήσεων και Viva Wallet για τις πληρωμές, στο `.env`.

## Αν κάτι δεν πάει καλά

- **GitHub → Actions:** κόκκινο ✗ σημαίνει ότι κάποιος έλεγχος απέτυχε και
  **δεν ανέβηκε τίποτα** στον server· το site μένει όπως ήταν.
- **Ιστορικό ενημερώσεων στον server:** File Manager → `vision/storage/logs/deploy.log`.
- **Σφάλματα του site:** `vision/storage/logs/laravel-ΗΜΕΡΟΜΗΝΙΑ.log`.
- Στείλτε στο Claude το μήνυμα σφάλματος (όχι κωδικούς).
