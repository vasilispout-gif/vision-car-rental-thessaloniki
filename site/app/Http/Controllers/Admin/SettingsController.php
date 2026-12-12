<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extra;
use App\Models\Location;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public const FIELDS = [
        'business_name' => 'Επωνυμία',
        'phone' => 'Τηλέφωνο · 24/7 (κύριο)',
        'phone2' => 'Δεύτερο τηλέφωνο (κενό = μόνο ένα)',
        'whatsapp' => 'WhatsApp (αριθμός χωρίς +)',
        'email' => 'Email επικοινωνίας',
        'notify_email' => 'Email για ειδοποιήσεις νέων κρατήσεων',
        'deposit_percent' => 'Προκαταβολή (% του συνόλου)',
        'prices_plus_vat' => 'Τιμές χωρίς ΦΠΑ, με την ένδειξη «+ ΦΠΑ» (1 = ναι, κενό = οι τιμές περιλαμβάνουν ΦΠΑ)',
        'km_per_day' => 'Χιλιόμετρα την ημέρα που περιλαμβάνει η τιμή (κενό = απεριόριστα)',
        'address' => 'Διεύθυνση',
        'address_en' => 'Διεύθυνση στα αγγλικά (για την αγγλική έκδοση)',
        'address_note' => 'Πώς θα μας βρείτε (π.χ. δίπλα στην εκκλησία του «Αγίου Δημητρίου»)',
        'address_note_en' => 'Πώς θα μας βρείτε, στα αγγλικά',
        'contact_person' => 'Υπεύθυνος επικοινωνίας',
        'contact_person_en' => 'Υπεύθυνος επικοινωνίας, στα αγγλικά (π.χ. Giorgos)',
        'map_lat' => 'Χάρτης: γεωγραφικό πλάτος (π.χ. 40.6401)',
        'map_lng' => 'Χάρτης: γεωγραφικό μήκος (π.χ. 22.9444)',
        'google_maps_url' => 'Χάρτης: link στο Google Maps (για τις οδηγίες)',
        'instagram' => 'Instagram (link)',
        'facebook' => 'Facebook (link)',
        'gtm_id' => 'Google Tag Manager (κωδικός GTM-…)',
        'meta_pixel_id' => 'Meta Pixel / Facebook (αριθμός ID, κενό = ανενεργό)',
        'google_site_verification' => 'Google Search Console: κωδικός επαλήθευσης (ολόκληρη η ετικέτα <meta>, ή το όνομα του αρχείου google….html)',
        'company_legal_name' => 'Επωνυμία εταιρείας (όπως στην εφορία)',
        'company_vat' => 'ΑΦΜ',
        'company_gemi' => 'Αρ. ΓΕΜΗ',
        'company_mhte' => 'Αρ. ΜΗΤΕ / Ειδικού Σήματος ΕΟΤ',
        'insurance_excess' => 'Απαλλαγή ασφάλειας ανά ζημιά (π.χ. 800 € ή «500–1.500 € ανάλογα με το όχημα»)',
    ];

    /** Long texts shown on their own pages of the site. */
    public const TEXTS = [
        'terms_el' => 'Όροι και προϋποθέσεις ενοικίασης',
        'faq_el' => 'Συχνές ερωτήσεις',
        'terms_en' => 'Όροι ενοικίασης στα αγγλικά (Terms and conditions)',
        'faq_en' => 'Συχνές ερωτήσεις στα αγγλικά (FAQ)',
        'privacy_en' => 'Πολιτική απορρήτου στα αγγλικά (Privacy policy)',
        'privacy_el' => 'Πολιτική απορρήτου',
        'deposit_instructions' => 'Οδηγίες πληρωμής προκαταβολής (μπαίνουν στο email αιτήματος)',
    ];

    public function index()
    {
        return view('admin.settings', [
            'values' => Setting::whereIn('key', [...array_keys(self::FIELDS), ...array_keys(self::TEXTS)])->pluck('value', 'key'),
            'extras' => Extra::orderBy('sort_order')->get(),
            'locations' => Location::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $rules = array_fill_keys(array_keys(self::FIELDS), ['nullable', 'string', 'max:190']);
        $rules['email'] = ['nullable', 'email', 'max:190'];
        $rules['notify_email'] = ['nullable', 'email', 'max:190'];
        $rules['deposit_percent'] = ['nullable', 'integer', 'min:0', 'max:100'];
        $rules['meta_pixel_id'] = ['nullable', 'regex:/^\d{10,20}$/'];
        foreach ($request->validate($rules) as $key => $value) {
            Setting::put($key, $value);
        }

        return back()->with('status', 'Οι ρυθμίσεις αποθηκεύτηκαν.');
    }

    public function updateTexts(Request $request)
    {
        $rules = array_fill_keys(array_keys(self::TEXTS), ['nullable', 'string', 'max:60000']);
        foreach ($request->validate($rules) as $key => $value) {
            Setting::put($key, $value);
        }

        return back()->with('status', 'Τα κείμενα αποθηκεύτηκαν.');
    }

    public function updateExtra(Request $request, Extra $extra)
    {
        $data = $request->validate([
            'name_el' => ['required', 'string', 'max:100'],
            'name_en' => ['required', 'string', 'max:100'],
            'pricing' => ['required', 'in:per_day,flat,free,on_request'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:5000'],
            'max_total' => ['nullable', 'numeric', 'min:0', 'max:50000'],
            'max_quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $extra->update($data);

        return back()->with('status', "Το πρόσθετο «{$extra->name_el}» αποθηκεύτηκε.");
    }

    public function updateLocation(Request $request, Location $location)
    {
        $data = $request->validate([
            'name_el' => ['required', 'string', 'max:100'],
            'name_en' => ['required', 'string', 'max:100'],
            'note_el' => ['nullable', 'string', 'max:190'],
            'fee' => ['required', 'numeric', 'min:0', 'max:1000'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $location->update($data);

        return back()->with('status', "Το σημείο «{$location->name_el}» αποθηκεύτηκε.");
    }
}
