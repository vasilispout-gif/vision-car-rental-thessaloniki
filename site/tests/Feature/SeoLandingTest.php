<?php

namespace Tests\Feature;

use App\Support\PageUrls;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** December 2026 SEO: the "no credit card" and "Halkidiki" pages. */
class SeoLandingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        putenv('SEED_ADMIN_PASSWORD=Test-12345');
        $this->seed(DatabaseSeeder::class);
        $wanted = [];
        foreach (PageUrls::RECOMMENDED as $page => [$el, $en]) {
            $wanted[$page] = ['el' => $el, 'en' => $en];
        }
        PageUrls::saveAll($wanted);
    }

    public static function pages(): array
    {
        return [
            'no card' => ['xoris-karta', 'enoikiasi-autokinitou-xoris-pistotiki-karta-thessaloniki', 'no-credit-card', 'car-rental-thessaloniki-no-credit-card', 'λογαριασμό ρεύματος'],
            'halkidiki' => ['chalkidiki', 'enoikiasi-autokinitou-chalkidiki', 'halkidiki', 'halkidiki-car-rental', 'Σιθωνία'],
        ];
    }

    /** @dataProvider pages */
    public function test_page_in_both_languages(string $oldEl, string $el, string $oldEn, string $en, string $text): void
    {
        $html = $this->get('/'.$el)->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertStringContainsString($text, $html);
        $this->assertStringContainsString('"@type":"FAQPage"', $html);
        $this->assertStringContainsString('"@type":"BreadcrumbList"', $html);
        $this->assertStringContainsString('<link rel="canonical" href="'.url('/'.$el).'"', $html);
        $this->assertStringContainsString('hreflang="en" href="'.url('/en/'.$en).'"', $html);
        $this->assertStringContainsString('<h3 class="tile-name">Fiat Tipo</h3>', $html);

        $this->get('/en/'.$en)->assertOk()->assertDontSee('λογαριασμό ρεύματος');
        $this->get('/'.$oldEl)->assertStatus(301)->assertRedirect(url('/'.$el));
        $this->get('/en/'.$oldEn)->assertStatus(301)->assertRedirect(url('/en/'.$en));

        $this->assertStringContainsString('href="'.url('/'.$el).'"', $this->get('/')->getContent());
        $xml = $this->get('/sitemap.xml')->getContent();
        $this->assertStringContainsString('<loc>'.url('/'.$el).'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.url('/en/'.$en).'</loc>', $xml);
    }

    public function test_migration_saves_the_addresses(): void
    {
        DB::table('page_urls')->whereIn('page', ['nocard', 'chalkidiki'])->delete();
        PageUrls::flush();
        (require database_path('migrations/2026_12_11_000001_seo_nocard_and_chalkidiki_pages.php'))->up();
        $this->get('/enoikiasi-autokinitou-chalkidiki')->assertOk();
        $this->get('/en/car-rental-thessaloniki-no-credit-card')->assertOk();
    }

    public function test_home_schema_has_price_range(): void
    {
        $this->assertMatchesRegularExpression('/"priceRange":"\d+–\d+ € \+ ΦΠΑ \/ ημέρα"/u', $this->get('/')->getContent());
    }

    public function test_google_business_profile_link(): void
    {
        \App\Models\Setting::put('google_maps_url', '');
        $this->assertStringNotContainsString('"hasMap"', $this->get('/')->getContent());
        (require database_path('migrations/2026_12_11_000002_google_business_profile_link.php'))->up();
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('"hasMap":"https://share.google/3weYuYsowPLOy4ACf"', $html);
        $this->assertStringContainsString('"https://share.google/3weYuYsowPLOy4ACf"]', $html);   // last in sameAs
        $this->assertStringContainsString('href="https://share.google/3weYuYsowPLOy4ACf"', $html); // footer
    }
}
