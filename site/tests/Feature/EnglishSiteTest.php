<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EnglishSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        putenv('SEED_ADMIN_PASSWORD=Test-12345');
        $this->seed(DatabaseSeeder::class);
        $this->withoutMiddleware([ValidateCsrfToken::class, ThrottleRequests::class]);
    }

    /** Visible text of a page, without scripts, styles and the "ΕΛ" language link. */
    private function greekWords(string $html): array
    {
        $text = strip_tags(preg_replace('#<(script|style)\b.*?</\1>#s', '', $html));
        preg_match_all('/\S*[\x{0386}\x{0388}-\x{03CE}\x{1F00}-\x{1FFF}]\S*/u', html_entity_decode($text), $m);

        return array_values(array_filter($m[0], fn ($w) => ! str_starts_with($w, 'ΕΛ')));
    }

    public function test_english_pages_have_no_greek_text(): void
    {
        foreach (['/en', '/en/faqs', '/en/contact', '/en/terms', '/en/privacy', '/en/c/cars', '/en/c/large', '/en/c/luxury-convertible'] as $url) {
            $html = $this->get($url)->assertOk()->assertSee('<html lang="en">', false)->getContent();
            $this->assertSame([], $this->greekWords($html), $url);
        }
    }

    public function test_hreflang_links_both_languages(): void
    {
        $this->get('/faqs')->assertOk()
            ->assertSee('hreflang="en" href="'.url('/en/faqs').'"', false)
            ->assertSee('hreflang="x-default" href="'.url('/faqs').'"', false);
        $this->get('/en/terms')->assertOk()
            ->assertSee('hreflang="el" href="'.url('/oroi').'"', false)
            ->assertSee('<link rel="canonical" href="'.url('/en/terms').'">', false);
    }

    public function test_english_home_loads_the_js_dictionary_only_on_en(): void
    {
        $this->get('/en')->assertSee('js/i18n/en.js', false)->assertSee('"lang":"en"', false);
        $this->get('/')->assertDontSee('js/i18n/en.js', false);
    }

    public function test_every_js_text_has_an_english_translation(): void
    {
        $js = file_get_contents(public_path('js/site.js'));
        preg_match_all("/__\('((?:[^'\\\\]|\\\\.)*)'/u", $js, $m);
        $dict = file_get_contents(public_path('js/i18n/en.js'));
        $dict = json_decode(trim(preg_replace('/^.*?window\.VISION_EN = /s', '', $dict), "; \n"), true);
        $this->assertNotEmpty($m[1]);
        foreach (array_unique($m[1]) as $key) {
            $this->assertArrayHasKey(stripslashes($key), $dict, $key);
        }
    }

    public function test_sitemap_lists_both_languages(): void
    {
        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('<loc>'.url('/en/contact').'</loc>', false)
            ->assertSee('hreflang="en" href="'.url('/en/c/cars').'"', false);
    }

    public function test_english_booking_stores_locale_terms_and_answers_in_english(): void
    {
        Mail::fake();
        $from = now()->addDays(10)->setTime(10, 0);
        $payload = [
            'vehicle' => 'clio', 'pickup_location' => 'airport', 'return_location' => 'airport',
            'pickup_at' => $from->format('Y-m-d H:i'), 'return_at' => $from->copy()->addDays(3)->format('Y-m-d H:i'),
            'first_name' => 'John', 'last_name' => 'Smith', 'email' => 'john@example.com',
            'phone_prefix' => '+44', 'phone' => '7700 900123', 'country' => 'United Kingdom',
            'licence' => true, 'terms' => false, 'lang' => 'en',
        ];
        $this->postJson('/booking', $payload)->assertStatus(422)
            ->assertJsonPath('message', 'To send your booking, please accept the rental terms and conditions.');

        $this->postJson('/booking', ['terms' => true] + $payload)->assertCreated();
        $b = Booking::with('customer', 'termsVersion')->first();
        $this->assertSame('en', $b->locale);
        $this->assertSame('en', $b->customer->locale);
        $this->assertStringContainsString('Driver requirements', $b->termsVersion->body);   // the English text was accepted
    }

    public function test_english_settings_override_greek_ones(): void
    {
        Setting::put('address_en', 'Kalamaria, 55132 Thessaloniki, Greece');
        $this->get('/en/contact')->assertSee('Kalamaria, 55132 Thessaloniki, Greece');
        $this->get('/contact')->assertSee('<b>Κασσάνδρου 91, 546 33 Θεσσαλονίκη</b>', false)->assertDontSee('Kalamaria');
    }
}
