<?php

namespace Tests\Feature;

use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        putenv('SEED_ADMIN_PASSWORD=Test-12345');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_has_heading_text_fleet_and_tags_without_javascript(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString('Ενοικίαση αυτοκινήτου στη Θεσσαλονίκη</h1>', $html);
        $this->assertStringContainsString('<title>Ενοικίαση Αυτοκινήτου Θεσσαλονίκη | Vision Car Rentals</title>', $html);
        $this->assertStringContainsString('<meta property="og:image" content="'.asset('images/site/og.jpg').'">', $html);
        $this->assertStringContainsString('<meta name="robots" content="index,follow,max-image-preview:large">', $html);
        // Fleet and locations are in the HTML, not only built by the script.
        $this->assertStringContainsString('<h3 class="tile-name">Renault Clio</h3>', $html);
        $this->assertStringContainsString('<h3>Αεροδρόμιο Θεσσαλονίκης «Μακεδονία»</h3>', $html);

        // Blade must not treat "@context" as one of its own commands (it did in an earlier version).
        $this->assertStringContainsString('<script type="application/ld+json">{"@context":"https://schema.org"', $html);
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $graph = json_decode($m[1], true)['@graph'];
        $business = $graph[0];
        $this->assertSame('AutoRental', $business['@type']);
        // No store yet: the city and region, no street or postcode.
        $this->assertSame(['streetAddress' => 'Κασσάνδρου 91', 'postalCode' => '546 33', 'addressLocality' => 'Θεσσαλονίκη', 'addressRegion' => 'Κεντρική Μακεδονία', 'addressCountry' => 'GR'], array_intersect_key($business['address'], array_flip(['streetAddress', 'addressLocality', 'addressRegion', 'addressCountry', 'postalCode'])));
        $this->assertSame([40.6406, 22.9479], [(float) $business['geo']['latitude'], (float) $business['geo']['longitude']]);
        $this->assertSame(['00:00', '23:59'], [$business['openingHoursSpecification'][0]['opens'], $business['openingHoursSpecification'][0]['closes']]);
        $this->assertCount(7, $business['openingHoursSpecification'][0]['dayOfWeek']);
        // The main questions are on the home page; the full list (with its schema) is on /faqs.
        foreach (\App\Support\Faq::home() as $q) {
            $this->assertStringContainsString('<summary>'.e($q['q']).'</summary>', $html);
        }
        $this->assertStringContainsString('href="'.route('faq').'">Όλες οι ερωτήσεις</a>', $html);
        $this->assertStringContainsString('<li>Κασσάνδρου 91, 546 33 Θεσσαλονίκη<br>', $html);   // footer address
    }

    public function test_tag_manager_only_on_the_live_site_with_consent_defaults(): void
    {
        $html = $this->get('/')->getContent();
        $this->assertStringNotContainsString('googletagmanager.com', $html);   // local / preview
        $this->assertStringContainsString("gtag('consent','default'", $html);
        $this->assertStringContainsString('data-consent="all"', $html);

        // No container id yet: nothing loads, even on the live site.
        $this->app['env'] = 'production';
        $this->assertStringNotContainsString('googletagmanager.com', $this->get('/')->getContent());

        Setting::put('gtm_id', 'GTM-ABC1234');
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString("'dataLayer','GTM-ABC1234'", $html);
        $this->assertLessThan(strpos($html, 'gtm.js?id='), strpos($html, "gtag('consent','default'"));  // consent first

        Setting::put('gtm_id', 'bad"><script>');
        $this->assertStringNotContainsString('googletagmanager.com', $this->get('/')->getContent());
    }

    public function test_meta_pixel_loads_only_on_the_live_site_and_after_consent(): void
    {
        // The migration sets the shared Vision pixel.
        $this->assertSame('843105239848423', Setting::get('meta_pixel_id'));

        // Local / preview: no pixel.
        $this->assertStringNotContainsString('fbevents.js', $this->get('/')->getContent());

        $this->app['env'] = 'production';
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString("var id='843105239848423'", $html);
        $this->assertStringContainsString('fbevents.js', $html);
        // The pixel is switched on only by the stored choice "all" or by the "Accept" button.
        $this->assertStringContainsString("localStorage.getItem('vision-consent')==='all')load()", $html);
        $this->assertStringContainsString("t.dataset.consent==='all')load()", $html);
        $this->assertLessThan(strpos($html, 'fbevents.js'), strpos($html, "gtag('consent','default'"));

        // Empty or invalid id: nothing loads.
        Setting::put('meta_pixel_id', '');
        $this->assertStringNotContainsString('fbevents.js', $this->get('/')->getContent());
        Setting::put('meta_pixel_id', "1';alert(1);//");
        $this->assertStringNotContainsString('fbevents.js', $this->get('/')->getContent());
    }

    public function test_search_console_verification_tag(): void
    {
        $this->assertStringNotContainsString('google-site-verification', $this->get('/')->getContent());

        // The whole tag pasted from Search Console works, as does just the code.
        Setting::put('google_site_verification', '<meta name="google-site-verification" content="AbC_123-xyzVerifyCode" />');
        $this->get('/')->assertSee('<meta name="google-site-verification" content="AbC_123-xyzVerifyCode">', false);
        Setting::put('google_site_verification', 'AbC_123-xyzVerifyCode');
        $this->get('/en')->assertSee('content="AbC_123-xyzVerifyCode"', false);

        Setting::put('google_site_verification', '"><script>alert(1)</script>');
        $this->assertStringNotContainsString('google-site-verification', $this->get('/')->getContent());
    }

    public function test_search_console_verification_file(): void
    {
        $this->get('/google1a2b3c4d5e6f7a8b.html')->assertNotFound();
        Setting::put('google_site_verification', 'google1a2b3c4d5e6f7a8b.html');
        $this->get('/google1a2b3c4d5e6f7a8b.html')->assertOk()->assertSeeText('google-site-verification: google1a2b3c4d5e6f7a8b.html');
        $this->get('/google0000000000000000.html')->assertNotFound();
        $this->assertStringNotContainsString('<meta name="google-site-verification"', $this->get('/')->getContent());
    }

    public function test_robots_and_sitemap(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee("Disallow: /\n", false);   // test copies stay out of Google

        $this->app['env'] = 'production';
        $this->get('/robots.txt')->assertSee('Disallow: /admin')->assertSee('Sitemap: '.route('sitemap'));

        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();
        $this->assertStringContainsString('<loc>'.route('home').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.route('terms').'</loc>', $xml);
        // The privacy policy has a default text (resources/legal/privacy_*.md): listed and indexable.
        $this->assertStringContainsString('<loc>'.route('privacy').'</loc>', $xml);
        $this->get('/aporrito')->assertSee('<meta name="robots" content="index,follow,max-image-preview:large">', false)
            ->assertSee('Υπεύθυνος επεξεργασίας')->assertDontSee('[EMAIL]', false);

        Setting::put('privacy_el', 'Απόρρητο…');   // text from the admin replaces the default
        $this->get('/aporrito')->assertSee('Απόρρητο…')->assertDontSee('Υπεύθυνος επεξεργασίας');
    }
}
