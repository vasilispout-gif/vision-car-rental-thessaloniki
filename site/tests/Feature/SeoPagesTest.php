<?php

namespace Tests\Feature;

use App\Support\PageUrls;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** December 2026 SEO work: the airport page, the longer category texts and the new cabrio address. */
class SeoPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        putenv('SEED_ADMIN_PASSWORD=Test-12345');
        $this->seed(DatabaseSeeder::class);
        // The live site's addresses (as in PageUrlsTest).
        $wanted = [];
        foreach (PageUrls::RECOMMENDED as $page => [$el, $en]) {
            $wanted[$page] = ['el' => $el, 'en' => $en];
        }
        PageUrls::saveAll($wanted);
    }

    public function test_airport_page_in_both_languages(): void
    {
        $html = $this->get('/enoikiasi-autokinitou-aerodromio-thessalonikis')->assertOk()->getContent();
        $this->assertStringContainsString('<h1 class="disp section-title">Ενοικίαση αυτοκινήτου στο αεροδρόμιο Θεσσαλονίκης</h1>', $html);
        $this->assertStringContainsString('<title>Ενοικίαση Αυτοκινήτου Αεροδρόμιο Θεσσαλονίκης | 24/7 | Vision</title>', $html);
        $this->assertStringContainsString('"@type":"FAQPage"', $html);
        $this->assertStringContainsString('"iataCode":"SKG"', $html);
        $this->assertStringContainsString('<h3 class="tile-name">Fiat Tipo</h3>', $html);
        $this->assertStringContainsString('hreflang="en" href="'.url('/en/thessaloniki-airport-car-rental').'"', $html);

        $this->get('/en/thessaloniki-airport-car-rental')->assertOk()->assertSee('<h1 class="disp section-title">Car rental at Thessaloniki Airport</h1>', false);
        $this->get('/aerodromio')->assertStatus(301)->assertRedirect(url('/enoikiasi-autokinitou-aerodromio-thessalonikis'));
        $this->get('/en/airport')->assertStatus(301)->assertRedirect(url('/en/thessaloniki-airport-car-rental'));

        // Linked from every page (footer) and listed in the sitemap.
        $this->assertStringContainsString('href="'.url('/enoikiasi-autokinitou-aerodromio-thessalonikis').'"', $this->get('/')->getContent());
        $xml = $this->get('/sitemap.xml')->getContent();
        $this->assertStringContainsString('<loc>'.url('/enoikiasi-autokinitou-aerodromio-thessalonikis').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.url('/en/thessaloniki-airport-car-rental').'</loc>', $xml);
    }

    public function test_category_pages_have_the_longer_texts(): void
    {
        foreach (['enoikiasi-autokinitou-thessaloniki', 'mikra-autokinita-thessaloniki', 'mesaia-autokinita-thessaloniki',
            'oikogeneiaka-autokinita-thessaloniki', 'enoikiasi-cabrio-thessaloniki'] as $path) {
            $html = $this->get('/'.$path)->assertOk()->getContent();
            $this->assertStringContainsString('class="section seo-more"', $html, $path);
            $this->assertStringContainsString('href="'.url('/enoikiasi-autokinitou-aerodromio-thessalonikis').'"', $html, $path);
        }
        $this->get('/en/convertible-car-rental-thessaloniki')->assertOk()->assertSee('Convertible rental in Thessaloniki with automatic gearbox');
    }

    public function test_migration_moves_the_live_cabrio_address_and_keeps_the_old_one(): void
    {
        // The live site before: the old recommended cabrio address, no airport address.
        DB::table('page_urls')->whereIn('page', ['airport', 'category:luxury-convertible'])->delete();
        DB::table('redirects')->truncate();
        PageUrls::flush();
        PageUrls::saveAll(['category:luxury-convertible' => ['el' => 'polytela-cabrio-autokinita-thessaloniki', 'en' => 'luxury-convertible-car-rental-thessaloniki']]);
        $this->get('/polytela-cabrio-autokinita-thessaloniki')->assertOk();

        $migration = require database_path('migrations/2026_12_04_000006_seo_airport_page_and_cabrio_address.php');
        $migration->up();
        $migration->up();   // safe to run again
        PageUrls::flush();

        $this->get('/enoikiasi-cabrio-thessaloniki')->assertOk();
        $this->get('/polytela-cabrio-autokinita-thessaloniki')->assertStatus(301)->assertRedirect(url('/enoikiasi-cabrio-thessaloniki'));
        $this->get('/en/luxury-convertible-car-rental-thessaloniki')->assertStatus(301)->assertRedirect(url('/en/convertible-car-rental-thessaloniki'));
        $this->get('/enoikiasi-autokinitou-aerodromio-thessalonikis')->assertOk();
    }
}
