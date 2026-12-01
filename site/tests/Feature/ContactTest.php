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

    public function test_contact_page_has_both_phones_map_and_details(): void
    {
        $html = $this->get('/contact')->assertOk()
            ->assertSee('<h1 class="disp section-title">Επικοινωνία</h1>', false)
            ->getContent();

        // Mykonos number first and everywhere as the main phone; the old number second.
        $this->assertStringContainsString('href="tel:+306980898150"', $html);
        $this->assertStringContainsString('href="tel:+306982972504"', $html);
        $this->assertLessThan(strpos($html, '+30 698 297 2504'), strpos($html, '+30 698 089 8150'));
        $this->assertStringContainsString('Τηλέφωνο Μυκόνου · 24/7', $html);
        $this->assertStringContainsString('openstreetmap.org/export/embed.html', $html);
        $this->assertStringContainsString('marker=37.4245,25.3216', $html);
        $this->assertStringContainsString('google.com/maps/dir/?api=1&amp;destination=37.4245,25.3216', $html);
        $this->assertStringContainsString('Ορνός, 84600 Μύκονος', $html);

        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $graph = json_decode($m[1], true)['@graph'];
        $this->assertSame('ContactPage', $graph[0]['@type']);
        $this->assertSame(['+30 698 089 8150', '+30 698 297 2504'], array_column($graph[1]['contactPoint'], 'telephone'));

        // Menu and footer everywhere; the home page header shows the Mykonos number.
        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('<a href="'.route('contact').'">Επικοινωνία</a>', $home);
        $this->assertStringContainsString('<b>+30 698 089 8150</b>', $home);
        $this->assertStringContainsString('+30 698 297 2504', $home);   // footer, second phone

        // Map position comes from Ρυθμίσεις.
        Setting::put('map_lat', '37.4300');
        Setting::put('google_maps_url', 'https://maps.app.goo.gl/abc');
        $this->get('/contact')->assertSee('marker=37.43,25.3216', false)->assertSee('href="https://maps.app.goo.gl/abc"', false);
    }

    public function test_contact_form_emails_the_office_and_blocks_bots(): void
    {
        Mail::fake();
        $this->withoutMiddleware([ValidateCsrfToken::class, ThrottleRequests::class]);

        $this->post('/contact', ['name' => 'Anna', 'phone' => '', 'message' => ''])->assertSessionHasErrors(['phone', 'message']);

        $this->post('/contact', ['name' => 'Anna Test', 'phone' => '+49 151 0000000', 'email' => 'anna@example.com', 'message' => 'Θέλω τιμή για 2 εβδομάδες τον Ιούλιο.'])
            ->assertRedirect('/contact')->assertSessionHas('status');
        Mail::assertSent(ContactMessage::class, fn ($m) => $m->hasTo('visionmykonos@gmail.com') && $m->hasReplyTo('anna@example.com') && str_contains($m->render(), 'Θέλω τιμή για 2 εβδομάδες'));

        // Hidden field filled = bot: looks fine to it, nothing is sent.
        Mail::fake();
        $this->post('/contact', ['name' => 'Bot', 'phone' => '123456789', 'message' => 'spam spam', 'website' => 'http://spam'])->assertRedirect('/contact');
        Mail::assertNothingSent();
    }
}
