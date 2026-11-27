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
        $this->assertStringContainsString('Ενοικίαση αυτοκινήτων στη Μύκονο</h1>', $html);
        $this->assertStringContainsString('<title>Ενοικίαση Αυτοκινήτων Μύκονος | Vision Car Rentals</title>', $html);
        $this->assertStringContainsString('<meta property="og:image" content="'.asset('images/site/og.jpg').'">', $html);
        $this->assertStringContainsString('<meta name="robots" content="index,follow,max-image-preview:large">', $html);
        // Fleet and locations are in the HTML, not only built by the script.
        $this->assertStringContainsString('<h3 class="tile-name">Jeep Wrangler Unlimited</h3>', $html);
        $this->assertStringContainsString('<h3>Αεροδρόμιο Μυκόνου</h3>', $html);

        // Blade must not treat "@context" as one of its own commands (it did in an earlier version).
        $this->assertStringContainsString('<script type="application/ld+json">{"@context":"https://schema.org"', $html);
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $graph = json_decode($m[1], true)['@graph'];
        $business = $graph[0];
        $this->assertSame('AutoRental', $business['@type']);
        $this->assertSame(['streetAddress' => 'Ορνός', 'addressLocality' => 'Μύκονος', 'postalCode' => '84600'], array_intersect_key($business['address'], array_flip(['streetAddress', 'addressLocality', 'postalCode'])));
        $this->assertSame(['00:00', '23:59'], [$business['openingHoursSpecification'][0]['opens'], $business['openingHoursSpecification'][0]['closes']]);
        $this->assertCount(7, $business['openingHoursSpecification'][0]['dayOfWeek']);
        $faq = collect($graph)->firstWhere('@type', 'FAQPage');
        $this->assertGreaterThanOrEqual(5, count($faq['mainEntity']));
        // Every FAQ answer in the schema is also visible on the page.
        foreach ($faq['mainEntity'] as $q) {
            $this->assertStringContainsString('<summary>'.e($q['name']).'</summary>', $html);
        }
        $this->assertStringContainsString('Ορνός, 84600 Μύκονος', $html);
    }

    public function test_tag_manager_only_on_the_live_site_with_consent_defaults(): void
    {
        $html = $this->get('/')->getContent();
        $this->assertStringNotContainsString('googletagmanager.com', $html);   // local / preview
        $this->assertStringContainsString("gtag('consent','default'", $html);
        $this->assertStringContainsString('data-consent="all"', $html);

        $this->app['env'] = 'production';
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString("'dataLayer','GTM-NK8WZSWF'", $html);
        $this->assertLessThan(strpos($html, 'gtm.js?id='), strpos($html, "gtag('consent','default'"));  // consent first

        Setting::put('gtm_id', 'bad"><script>');
        $this->assertStringNotContainsString('googletagmanager.com', $this->get('/')->getContent());
    }

    public function test_robots_and_sitemap(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee("Disallow: /\n", false);   // test copies stay out of Google

        $this->app['env'] = 'production';
        $this->get('/robots.txt')->assertSee('Disallow: /admin')->assertSee('Sitemap: '.route('sitemap'));

        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();
        $this->assertStringContainsString('<loc>'.route('home').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.route('terms').'</loc>', $xml);
        $this->assertStringNotContainsString('/aporrito', $xml);   // no text yet → not listed
        $this->get('/aporrito')->assertSee('<meta name="robots" content="noindex,follow">', false);

        Setting::put('privacy_el', 'Απόρρητο…');
        $this->assertStringContainsString('<loc>'.route('privacy').'</loc>', $this->get('/sitemap.xml')->getContent());
        $this->get('/aporrito')->assertSee('<meta name="robots" content="index,follow,max-image-preview:large">', false);
    }
}
