<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        putenv('SEED_ADMIN_PASSWORD=Test-12345');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_contact_page_has_the_one_phone_address_map_and_contact_person(): void
    {
        Setting::put('google_maps_url', '');   // without a Google profile link: directions by address
        $html = $this->get('/contact')->assertOk()
            ->assertSee('<h1 class="disp section-title">Επικοινωνία</h1>', false)
            ->getContent();

        // One number for calls and WhatsApp; the old Mykonos numbers are nowhere.
        $this->assertStringContainsString('href="tel:+306986809371"', $html);
        $this->assertStringContainsString('https://api.whatsapp.com/send?phone=306986809371', $html);
        $this->assertStringNotContainsString('698 089 8150', $html);
        $this->assertStringNotContainsString('698 297 2504', $html);
        $this->assertStringContainsString('Τηλέφωνο και WhatsApp · 24/7', $html);
        $this->assertStringContainsString('<b>Κασσάνδρου 60, 546 33 Θεσσαλονίκη</b>', $html);
        $this->assertStringContainsString('Δίπλα στην εκκλησία του «Αγίου Δημητρίου»', $html);
        $this->assertStringContainsString('Υπεύθυνος επικοινωνίας: Γιώργος', $html);
        $this->assertStringContainsString('maps.google.com/maps?q='.rawurlencode('Κασσάνδρου 60, 546 33 Θεσσαλονίκη'), $html);
        $this->assertStringContainsString('google.com/maps/search/?api=1&amp;query='.rawurlencode('Κασσάνδρου 60, 546 33 Θεσσαλονίκη'), $html);

        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $graph = json_decode($m[1], true)['@graph'];
        $this->assertSame('ContactPage', $graph[0]['@type']);
        $this->assertSame(['+30 698 680 9371'], array_column($graph[1]['contactPoint'], 'telephone'));
        $this->assertSame(['Κασσάνδρου 60', '546 33'], [$graph[1]['address']['streetAddress'], $graph[1]['address']['postalCode']]);

        // Header and footer everywhere.
        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('<a href="'.route('contact').'">Επικοινωνία</a>', $home);
        $this->assertStringContainsString('<b>+30 698 680 9371</b>', $home);
        $this->assertStringContainsString('Υπεύθυνος επικοινωνίας: Γιώργος', $home);
        $this->assertStringNotContainsString('698 297 2504', $home);

        // English site.
        $en = $this->get('/en/contact')->getContent();
        $this->assertStringContainsString('Kassandrou 60, 546 33 Thessaloniki, Greece', $en);
        $this->assertStringContainsString('Contact person: Giorgos', $en);
        $this->assertStringContainsString('Next to the church of «Agios Dimitrios»', $en);

        // Map coordinates (schema) and Google Maps link come from Ρυθμίσεις; the embedded map follows the address.
        Setting::put('map_lat', '40.6500');
        Setting::put('google_maps_url', 'https://maps.app.goo.gl/abc');
        $this->get('/contact')->assertSee('"latitude":40.65', false)->assertSee('href="https://maps.app.goo.gl/abc"', false);
    }

    public function test_contact_migration_replaces_the_old_numbers(): void
    {
        Setting::put('phone', '+30 698 089 8150');
        Setting::put('phone2', '+30 698 297 2504');
        Setting::put('whatsapp', '306982972504');
        Setting::put('address', 'Θεσσαλονίκη');
        $migration = require database_path('migrations/2026_12_04_000004_contact_details_thessaloniki.php');
        $migration->up();
        $migration->up();
        // Later migration (as on the server): the office moved from Kassandrou 91 to 60.
        (require database_path('migrations/2026_12_17_000001_address_kassandrou_60.php'))->up();

        $html = $this->get('/contact')->getContent();
        $this->assertStringNotContainsString('698 297 2504', $html);
        $this->assertStringNotContainsString('698 089 8150', $html);
        $this->assertStringNotContainsString('Δεύτερο τηλέφωνο', $html);

        Setting::put('email', 'visionmykonos@gmail.com');
        (require database_path('migrations/2026_12_04_000005_contact_email_thessaloniki.php'))->up();
        $this->get('/contact')->assertSee('mailto:visioncarsrental@gmail.com', false)->assertDontSee('visionmykonos');
        $this->assertSame('visioncarsrental@gmail.com', Setting::get('notify_email'));
        $this->assertStringContainsString('<b>Κασσάνδρου 60, 546 33 Θεσσαλονίκη</b>', $html);
    }

    public function test_contact_form_emails_the_office_and_blocks_bots(): void
    {
        Mail::fake();
        $this->withoutMiddleware([ValidateCsrfToken::class, ThrottleRequests::class]);

        $this->post('/contact', ['name' => 'Anna', 'phone' => '', 'message' => ''])->assertSessionHasErrors(['phone', 'message']);

        $this->post('/contact', ['name' => 'Anna Test', 'phone' => '+49 151 0000000', 'email' => 'anna@example.com', 'message' => 'Θέλω τιμή για 2 εβδομάδες τον Ιούλιο.'])
            ->assertRedirect('/contact')->assertSessionHas('status');
        Mail::assertSent(ContactMessage::class, fn ($m) => $m->hasTo('visioncarsrental@gmail.com') && $m->hasReplyTo('anna@example.com') && str_contains($m->render(), 'Θέλω τιμή για 2 εβδομάδες'));

        // Hidden field filled = bot: looks fine to it, nothing is sent.
        Mail::fake();
        $this->post('/contact', ['name' => 'Bot', 'phone' => '123456789', 'message' => 'spam spam', 'website' => 'http://spam'])->assertRedirect('/contact');
        Mail::assertNothingSent();
    }
}
