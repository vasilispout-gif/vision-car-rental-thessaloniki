<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Setting;
use App\Models\TermsVersion;
use App\Models\User;
use App\Support\PreContract;
use App\Support\Terms;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Tests\TestCase;

class TermsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        putenv('SEED_ADMIN_PASSWORD=Test-12345');
        $this->seed(DatabaseSeeder::class);
        $this->withoutMiddleware([ValidateCsrfToken::class, ThrottleRequests::class]);
    }

    private int $n = 0;

    private function book(): Booking
    {
        $from = now()->addDays(10 + 5 * $this->n++)->setTime(10, 0);
        $this->postJson('/booking', [
            'vehicle' => 'panda', 'pickup_location' => 'airport', 'return_location' => 'airport',
            'pickup_at' => $from->format('Y-m-d H:i'), 'return_at' => $from->copy()->addDays(3)->format('Y-m-d H:i'),
            'first_name' => 'Anna', 'last_name' => 'Test', 'email' => 'anna'.uniqid().'@example.com',
            'phone_prefix' => '+49', 'phone' => '151 0000 0000', 'licence' => true, 'terms' => true,
        ], ['REMOTE_ADDR' => '203.0.113.7'])->assertCreated();

        return Booking::latest('id')->first();
    }

    public function test_terms_page_has_sections_and_filled_in_amounts(): void
    {
        Setting::put('insurance_excess', '800 €');
        Setting::put('company_legal_name', 'ΒΙΖΙΟΝ ΜΟΝΟΠΡΟΣΩΠΗ ΙΚΕ');
        Setting::put('company_vat', '999999999');

        $html = $this->get('/oroi')->assertOk()
            ->assertSee('<h1 class="disp">Όροι και προϋποθέσεις ενοικίασης</h1>', false)
            ->assertSee('<meta name="robots" content="index,follow,max-image-preview:large">', false)
            ->getContent();

        $this->assertSame(12, substr_count($html, '<h2 id="oros-'));
        $this->assertStringContainsString('<a href="#oros-4">Ακύρωση, αλλαγές και μη εμφάνιση</a>', $html);   // table of contents
        $this->assertStringContainsString('έως το ποσό της απαλλαγής ανά συμβάν (800 €)', $html);
        // No credit card, no deposit: proof of permanent address with a utility bill instead.
        $this->assertStringContainsString('Δεν ζητάμε πιστωτική κάρτα ούτε εγγύηση.', $html);
        $this->assertStringContainsString('πρόσφατο λογαριασμό ρεύματος, νερού ή τηλεφώνου στο όνομά του', $html);
        $this->assertStringNotContainsString('δεσμεύεται εγγύηση', $html);
        $this->assertStringContainsString('Ακύρωση έως 48 ώρες πριν', $html);
        $this->assertStringContainsString('ελάχιστη ηλικία 23 ετών', $html);
        $this->assertStringContainsString('Επωνυμία: ΒΙΖΙΟΝ ΜΟΝΟΠΡΟΣΩΠΗ ΙΚΕ · ΑΦΜ: 999999999', $html);
        $this->assertStringContainsString('ΑΦΜ 999999999', $html);   // footer
        $this->assertStringNotContainsString('[ΑΠΑΛΛΑΓΗ]', $html);
        $this->assertStringContainsString('<ul><li>ζημιές σε ελαστικά', $html);   // sub-list
        $this->assertStringContainsString('Όροι και προϋποθέσεις</a>', $this->get('/')->getContent());   // footer link
    }

    public function test_booking_keeps_the_accepted_version_even_after_the_terms_change(): void
    {
        Setting::put('insurance_excess', '800 €');
        $b = $this->book();

        $this->assertNotNull($b->terms_accepted_at);
        $this->assertSame('203.0.113.7', $b->terms_accepted_ip);
        $this->assertStringContainsString('800 €', $b->termsVersion->body);

        // Same text → same version for the next customer.
        $this->assertSame($b->terms_version_id, $this->book()->terms_version_id);

        // The office raises the excess: new bookings get the new text, the old booking keeps its own.
        Setting::put('insurance_excess', '1.200 €');
        $later = $this->book();
        $this->assertNotSame($b->terms_version_id, $later->terms_version_id);
        $this->assertSame(2, TermsVersion::count());

        $old = PreContract::data($b->fresh())['terms'];
        $this->assertStringContainsString('800 €', $old);
        $this->assertStringNotContainsString('1.200 €', $old);
        $this->assertStringContainsString('1.200 €', PreContract::data($later)['terms']);

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin)->get("/admin/bookings/{$b->id}")->assertSee('Αποδέχτηκε')->assertSee('203.0.113.7');
        $this->actingAs($admin)->get("/admin/bookings/{$b->id}/contract")->assertOk()
            ->assertSee('Ο μισθωτής αποδέχτηκε ηλεκτρονικά')->assertSee('800 €');
    }

    public function test_terms_render_format(): void
    {
        $html = Terms::html("Εισαγωγή\nσυνέχεια.\n\n## 2. Τίτλος\n- ένα **σημαντικό**\n  - υπο\n- δύο <script>\n\nΤέλος.");
        $this->assertSame('<p>Εισαγωγή συνέχεια.</p><h2 id="oros-2">2. Τίτλος</h2><ul><li>ένα <b>σημαντικό</b></li><ul><li>υπο</li></ul><li>δύο &lt;script&gt;</li></ul><p>Τέλος.</p>', $html);
    }

    public function test_existing_texts_are_updated_without_losing_admin_edits(): void
    {
        // A database from before the change, with an extra sentence added in the admin.
        $old = "- Κατά την παραλαβή δεσμεύεται εγγύηση ([ΕΓΓΥΗΣΗ]) σε πιστωτική κάρτα στο όνομα του κύριου οδηγού. Η εγγύηση αποδεσμεύεται μετά την επιστροφή του οχήματος χωρίς ζημιές και χωρίς εκκρεμείς χρεώσεις. Η ημερομηνία που θα εμφανιστεί η αποδέσμευση στον λογαριασμό εξαρτάται από την τράπεζα του πελάτη.";
        Setting::put('terms_el', "## 6. Ασφάλεια, απαλλαγή και εγγύηση\n{$old}\n- Δική μας πρόταση.");
        Setting::put('security_deposit', '300 €');
        (require database_path('migrations/2026_12_01_000001_no_card_proof_of_address.php'))->up();

        $text = Setting::get('terms_el');
        $this->assertStringContainsString('## 6. Ασφάλεια, απαλλαγή και ζημιές', $text);
        $this->assertStringContainsString('- Δεν ζητάμε πιστωτική κάρτα ούτε εγγύηση. Οι ζημιές', $text);
        $this->assertStringContainsString('- Δική μας πρόταση.', $text);
        $this->assertNull(Setting::get('security_deposit'));

        // The pre-contract lists the documents for pickup.
        $this->assertStringContainsString('λογαριασμός ρεύματος, νερού ή τηλεφώνου', file_get_contents(resource_path('views/contracts/pre-contract.blade.php')));
    }
}
