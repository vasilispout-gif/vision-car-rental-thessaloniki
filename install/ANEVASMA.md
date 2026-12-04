# Ανέβασμα του site Θεσσαλονίκης στο cPanel (μέσω GitHub)

Domain: **enoikiaseis-autokiniton-thessaloniki.gr** · Repository: **vision-car-rental-thessaloniki**

Πώς δουλεύει: κάθε αλλαγή που κάνει το Claude ανεβαίνει στο GitHub. Το GitHub τρέχει
πρώτα τους αυτόματους ελέγχους· αν περάσουν, ανεβάζει τα αρχεία στον server. Μέσα σε
5 λεπτά ο server ολοκληρώνει μόνος του την ενημέρωση. Η Μύκονος δεν επηρεάζεται: έχει
δικό της φάκελο, δική της βάση και δικό της repository.

Χρόνος: περίπου 30 λεπτά, μία φορά.

---

## Φάση 1 · cPanel: domain, PHP, βάση

1. **Domains → Create A New Domain**
   - Domain: `enoikiaseis-autokiniton-thessaloniki.gr`
   - **Ξετσεκάρετε** το «Share document root (/home/…/public_html) with …»
   - Document Root: σβήστε ό,τι συμπληρώσει και γράψτε `thessaloniki/public`
     (πρέπει να γίνει `/home/ΛΟΓΑΡΙΑΣΜΟΣ/thessaloniki/public`)
   - Submit.
2. **MultiPHP Manager** → τικ στο `enoikiaseis-autokiniton-thessaloniki.gr` → PHP **8.3** → Apply
   (ίδια ρύθμιση με τη Μύκονο).
3. **MySQL Databases**
   - Create New Database: `thess`
   - Add New User: `thess` + δυνατός κωδικός (Password Generator· κρατήστε τον, μπαίνει στο `.env`)
   - Add User To Database → χρήστης `…_thess`, βάση `…_thess` → **ALL PRIVILEGES** → Make Changes
4. **phpMyAdmin** → αριστερά η βάση **`…_thess`** (προσοχή: **όχι** αυτή της Μυκόνου) →
   **Import** → το αρχείο **`install/vision.sql`** αυτού του repository → Import.
   Πρέπει να δείτε **28 πίνακες**. Έχει τον στόλο, τις κατηγορίες, τα σημεία παραλαβής
   της Θεσσαλονίκης και τον πρώτο χρήστη του admin. Πελάτες και κρατήσεις: κανένας.
   > Το αρχείο: github.com → vision-car-rental-thessaloniki → φάκελος `install` →
   > `vision.sql` → κουμπί λήψης (Download raw file).

## Φάση 2 · Λογαριασμός FTP για το GitHub

1. **FTP Accounts → Add FTP Account**
   - Log In: `deploythess`
   - Domain: `enoikiaseis-autokiniton-thessaloniki.gr`
   - Password: δυνατός κωδικός (Password Generator)
   - Directory: `thessaloniki` (ακριβώς έτσι: ο φάκελος του site, όχι το public_html)
2. Στη λίστα το Path πρέπει να γράφει `/home/ΛΟΓΑΡΙΑΣΜΟΣ/thessaloniki`.
3. Username: το πλήρες, π.χ. `deploythess@enoikiaseis-autokiniton-thessaloniki.gr`.
   FTP Server: **το ίδιο όνομα server που βάλατε και για τη Μύκονο** (π.χ. `ns123.ipdns.gr`).

## Φάση 3 · GitHub: σύνδεση με τον server

github.com → repository **vision-car-rental-thessaloniki** (όχι της Μυκόνου!) → **Settings** →
**Secrets and variables** → **Actions**.

1. Καρτέλα **Secrets** → **New repository secret**, τρία:
   | Name | Value |
   |---|---|
   | `FTP_SERVER` | το όνομα του server, π.χ. `ns123.ipdns.gr` |
   | `FTP_USERNAME` | `deploythess@enoikiaseis-autokiniton-thessaloniki.gr` |
   | `FTP_PASSWORD` | ο κωδικός του FTP της Φάσης 2 |
2. Καρτέλα **Variables** → **New repository variable**, δύο:
   | Name | Value |
   |---|---|
   | `FTP_DIR` | `/` |
   | `DEPLOY_ENABLED` | `true` |
3. **Actions** (πάνω μενού) → **Test and deploy** → **Run workflow** → Run.
   Το πρώτο ανέβασμα παίρνει 10–20 λεπτά. Όταν τελειώσει, δείχνει πράσινο ✓.

> Οι κωδικοί μπαίνουν μόνο στο GitHub, σε κρυφά πεδία. Δεν τους στέλνετε στο Claude.

## Φάση 4 · Ρυθμίσεις και αυτόματη ενημέρωση

1. **File Manager** → φάκελος `thessaloniki` → **+ File** → όνομα `.env` → δεξί κλικ **Edit**
   → επικολλήστε όλο το **`install/env-server.txt`** και συμπληρώστε:
   `DB_DATABASE`, `DB_USERNAME` (π.χ. `ΛΟΓΑΡΙΑΣΜΟΣ_thess`) και `DB_PASSWORD` → Save.
   Το `APP_KEY` μένει κενό· δημιουργείται μόνο του.
   > Αν δεν βλέπετε αρχεία που αρχίζουν με τελεία: Settings (πάνω δεξιά) → Show Hidden Files.
2. **Cron Jobs** → Add New Cron Job (δεύτερο, δίπλα σε αυτό της Μυκόνου):
   - Common Settings: **Once Per Five Minutes** (`*/5 * * * *`)
   - Command: ίδια με της Μυκόνου, αλλά με `thessaloniki` στη θέση του `vision`:
     ```
     /opt/alt/php83/usr/bin/php -d extension=mbstring.so /home/ΛΟΓΑΡΙΑΣΜΟΣ/thessaloniki/cron.php >/dev/null 2>&1
     ```
3. Περιμένετε ~10 λεπτά. Στο File Manager πρέπει να εμφανιστεί το
   `thessaloniki/storage/logs/deploy.log` με τη γραμμή «updated to …».

## Φάση 5 · Το domain να δείχνει στον server

1. Εκεί που αγοράσατε το domain → Name Servers → βάλτε **τους ίδιους name servers με το
   visionrentacar.gr** (το domain της Μυκόνου τους έχει ήδη).
2. Η αλλαγή χρειάζεται από λίγα λεπτά έως 24 ώρες.
3. cPanel → **SSL/TLS Status** → `enoikiaseis-autokiniton-thessaloniki.gr` → **Run AutoSSL** (για το https).

## Φάση 6 · Έλεγχος και άνοιγμα στη Google

1. Πείτε στο Claude ότι τελειώσατε· ελέγχει ότι όλα λειτουργούν.
2. `https://enoikiaseis-autokiniton-thessaloniki.gr/admin` → email `admin@vision.local` με τον
   προσωρινό κωδικό → **αλλάξτε κωδικό και email αμέσως** («Ο λογαριασμός μου»).
3. Admin → **Ρυθμίσεις**: τηλέφωνα, email και (αν υπάρχει) διεύθυνση της Θεσσαλονίκης.
4. Στο `.env`: `APP_ENV=production`, ώστε να το βλέπει η Google.

## Αν κάτι δεν πάει καλά

- **GitHub → Actions:** κόκκινο ✗ σημαίνει ότι κάποιος έλεγχος απέτυχε και **δεν ανέβηκε
  τίποτα** στον server.
- **Ιστορικό ενημερώσεων:** File Manager → `thessaloniki/storage/logs/deploy.log`.
- **Σφάλματα του site:** `thessaloniki/storage/logs/laravel-ΗΜΕΡΟΜΗΝΙΑ.log`.
- Στείλτε στο Claude το μήνυμα σφάλματος (όχι κωδικούς).
