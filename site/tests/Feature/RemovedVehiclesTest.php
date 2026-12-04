<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vehicle;
use App\Support\CategoryCatalog;
use App\Support\PageUrls;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** December 2026: the SUVs, the Jeep, the Range Rover, the vans, the Mini, the Peugeot 308, the Opel Corsa and the manual Fiat 500 left the fleet. */
class RemovedVehiclesTest extends TestCase
{
    use RefreshDatabase;

    private const NAMES = ['Mini Cooper', 'Peugeot 308', 'Kia Stonic', 'Peugeot 2008', 'Wrangler', 'Range Rover', 'Mercedes Vito', 'V-Class', 'Opel Corsa'];

    private const MIGRATION = '2026_12_04_000001_fleet_without_suvs_and_vans.php';

    protected function setUp(): void
    {
        parent::setUp();
        putenv('SEED_ADMIN_PASSWORD=Test-12345');
        $this->seed(DatabaseSeeder::class);
    }

    private function seoAddresses(): void
    {
        $wanted = [];
        foreach (PageUrls::RECOMMENDED as $page => [$el, $en]) {
            $wanted[$page] = ['el' => $el, 'en' => $en];
        }
        PageUrls::saveAll($wanted);
    }

    public function test_removed_cars_are_kept_inactive_and_listed_nowhere(): void
    {
        $this->assertSame(10, Vehicle::whereIn('slug', CategoryCatalog::REMOVED_VEHICLES)->where('is_active', false)->count());
        $this->assertSame(['panda', 'picanto', 'aygo', 'fiat500a', 'c3', 'clio', 'tipo'],
            Vehicle::active()->orderBy('sort_order')->pluck('slug')->all());

        foreach (['/', '/en', '/c/cars', '/en/c/cars', '/c/large', '/c/luxury-convertible', '/faqs', '/en/faqs'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            foreach (self::NAMES as $name) {
                $this->assertStringNotContainsString($name, $html, "{$url}: {$name}");
            }
        }
    }

    public function test_hidden_categories_lead_to_the_cars_page(): void
    {
        $this->get('/c/crossover-suv')->assertStatus(301)->assertRedirect(url('/c/cars'));
        $this->get('/c/vip-van')->assertStatus(301)->assertRedirect(url('/c/cars'));
        $this->get('/en/c/vip-van')->assertStatus(301)->assertRedirect(url('/en/c/cars'));

        // With the SEO addresses of the live site: every old address, built-in or custom, one hop to the cars page.
        $this->seoAddresses();
        $redirects = [
            '/c/crossover-suv' => '/enoikiasi-autokinitou-thessaloniki',
            '/c/vip-van' => '/enoikiasi-autokinitou-thessaloniki',
            '/enoikiasi-suv-thessaloniki' => '/enoikiasi-autokinitou-thessaloniki',
            '/vip-van-thessaloniki' => '/enoikiasi-autokinitou-thessaloniki',
            '/en/c/crossover-suv' => '/en/car-rental-thessaloniki',
            '/en/suv-rental-thessaloniki' => '/en/car-rental-thessaloniki',
            '/en/vip-van-rental-thessaloniki' => '/en/car-rental-thessaloniki',
        ];
        foreach ($redirects as $from => $to) {
            $this->get($from)->assertStatus(301)->assertRedirect(url($to));
        }
        $this->get('/enoikiasi-autokinitou-thessaloniki')->assertOk();
        $this->get('/en/car-rental-thessaloniki')->assertOk();

        // Their addresses stay reserved until the categories come back, and they are not in "Links σελίδων".
        $this->assertArrayNotHasKey('category:vip-van', PageUrls::pages());
        $this->assertArrayNotHasKey('category:crossover-suv', PageUrls::pages());
        $this->assertNotNull(PageUrls::problem('category:small', 'el', 'vip-van-thessaloniki'));
        $this->actingAs(User::where('role', 'admin')->first())->get('/admin/urls')->assertOk()
            ->assertDontSee('vip-van-thessaloniki')->assertDontSee('enoikiasi-suv-thessaloniki');
    }

    public function test_home_menus_footer_and_sitemap_have_no_hidden_category(): void
    {
        $this->seoAddresses();
        foreach (['/', '/en', '/enoikiasi-autokinitou-thessaloniki', '/syxnes-erotiseis'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            foreach (['crossover-suv', 'vip-van', 'enoikiasi-suv-thessaloniki', 'suv-rental-thessaloniki', 'VIP Van', 'SUV', '4x4'] as $gone) {
                $this->assertStringNotContainsString($gone, $html, "{$url}: {$gone}");
            }
        }
        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('data-cat="large"', $home);
        $this->assertStringContainsString('data-cat="luxury-convertible"', $home);
        $this->assertStringNotContainsString('Transfers', $home);

        $xml = $this->get('/sitemap.xml')->getContent();
        $this->assertStringNotContainsString('suv', $xml);
        $this->assertStringNotContainsString('vip-van', $xml);
    }

    public function test_bringing_a_category_back_is_one_line(): void
    {
        // The hidden categories keep their row, texts and vehicles in the database.
        foreach (CategoryCatalog::HIDDEN as $slug) {
            $c = Category::where('slug', $slug)->first();
            $this->assertNotNull($c, $slug);
            $this->assertNotEmpty($c->h1_el);
            $this->assertTrue($c->isHidden());
        }
        $this->assertContains('Jeep Wrangler Unlimited', Category::where('slug', 'crossover-suv')->first()->vehicles->pluck('name'));
        $this->assertSame(['Fiat Tipo'], Category::where('slug', 'large')->first()->vehicles->pluck('name')->all());
    }

    public function test_migration_updates_a_live_database(): void
    {
        // The live site before the change: all cars active, old names and texts, old FAQ.
        Vehicle::whereIn('slug', array_diff(CategoryCatalog::REMOVED_VEHICLES, ['corsa', 'fiat500']))->update(['is_active' => true]);   // the first migration's cars
        $lux = Category::where('slug', 'luxury-convertible')->first();
        $lux->update([
            'name_el' => 'Πολυτελή & Cabrio', 'name_en' => 'Luxury / Convertible',
            'meta_title_el' => 'Cabrio & Πολυτελή Αυτοκίνητα Θεσσαλονίκη | Mini, Range Rover',
            'intro_en' => 'For nights out, the black Range Rover Sport is the most impressive car in our fleet.',
        ]);
        $lux->vehicles()->attach(Vehicle::whereIn('slug', ['mini', 'rrsport'])->pluck('id'));
        Category::where('slug', 'large')->update(['meta_title_el' => 'Οικογενειακό Αυτοκίνητο Θεσσαλονίκη | Tipo, Peugeot 308 | Vision']);
        Category::where('slug', 'medium')->update(['intro_el' => 'Δικό μας κείμενο για τα μεσαία.']);   // admin edit, nothing outdated

        $migration = require database_path('migrations/'.self::MIGRATION);
        $faq = (new \ReflectionClass($migration))->getConstant('FAQ');
        $old = $new = [];
        foreach ($faq as $key => $changes) {
            $old[$key] = "## Ομάδα\n\nQ: Πρώτη;\n".implode("\n\nQ: Επόμενη;\n", array_filter(array_keys($changes), fn ($k) => ! str_starts_with($k, "\n")))
                .implode('', array_filter(array_keys($changes), fn ($k) => str_starts_with($k, "\n")))."\n\n## Τέλος\n\nQ: Τελευταία;\nΝαι.";
            $new[$key] = strtr($old[$key], $changes);
            Setting::put($key, $old[$key]);
        }

        $migration->up();
        $migration->up();   // safe to run again

        $this->assertSame(0, Vehicle::whereIn('slug', array_diff(CategoryCatalog::REMOVED_VEHICLES, ['corsa', 'fiat500']))->where('is_active', true)->count());
        $lux->refresh();
        $this->assertSame(['Cabrio', 'Convertible'], [$lux->name_el, $lux->name_en]);
        $this->assertSame(CategoryCatalog::all()['luxury-convertible'][4], $lux->meta_title_el);
        $this->assertSame(CategoryCatalog::english()['luxury-convertible'][3], $lux->intro_en);
        $this->assertSame(['fiat500a'], $lux->vehicles()->orderBy('sort_order')->pluck('slug')->all());
        $this->assertSame('Οικογενειακό Αυτοκίνητο Θεσσαλονίκη | Fiat Tipo | Vision', Category::where('slug', 'large')->value('meta_title_el'));
        $this->assertSame('Δικό μας κείμενο για τα μεσαία.', Category::where('slug', 'medium')->value('intro_el'));
        $this->assertSame(['tipo'], Category::where('slug', 'large')->first()->vehicles->pluck('slug')->all());
        foreach ($faq as $key => $changes) {
            $this->assertSame($new[$key], Setting::get($key));
            $this->assertDoesNotMatchRegularExpression('/V-Class|Range Rover|VIP|SUV|4x4|transfer/i', Setting::get($key));
        }

        // The FAQ files used for new installs say the same as the migrated text.
        foreach (['faq_el', 'faq_en'] as $key) {
            $file = file_get_contents(resource_path("legal/{$key}.md"));
            foreach ($faq[$key] as $from => $to) {
                $this->assertStringNotContainsString($from, $file);
                if ($to !== '') {
                    $this->assertStringContainsString($to, $file);
                }
            }
        }
    }

    public function test_second_migration_removes_the_corsa_and_the_manual_fiat500(): void
    {
        // The live site before: both cars active and in their categories, old texts.
        Vehicle::whereIn('slug', ['corsa', 'fiat500'])->update(['is_active' => true]);
        $medium = Category::where('slug', 'medium')->first();
        $medium->vehicles()->attach(Vehicle::where('slug', 'corsa')->pluck('id'));
        $medium->update([
            'meta_title_el' => 'Μεσαίο Αυτοκίνητο Θεσσαλονίκη | C3, Corsa, Clio | Vision',
            'intro_en' => 'Our fleet includes the Citroën C3, the Opel Corsa with automatic gearbox and the Renault Clio.',
            'h1_el' => 'Δικός μας τίτλος',   // admin edit, nothing outdated
        ]);
        $lux = Category::where('slug', 'luxury-convertible')->first();
        $lux->vehicles()->attach(Vehicle::where('slug', 'fiat500')->pluck('id'));
        $lux->update(['meta_description_el' => 'Fiat 500 Cabrio με χειροκίνητο ή αυτόματο κιβώτιο.']);

        $migration = require database_path('migrations/2026_12_04_000003_fleet_without_corsa_and_manual_fiat500.php');
        $migration->up();
        $migration->up();   // safe to run again

        $this->assertSame(0, Vehicle::whereIn('slug', ['corsa', 'fiat500'])->where('is_active', true)->count());
        $this->assertTrue(Vehicle::where('slug', 'fiat500a')->value('is_active'));
        $medium->refresh();
        $lux->refresh();
        $this->assertSame(['c3', 'clio'], $medium->vehicles()->orderBy('sort_order')->pluck('slug')->all());
        $this->assertSame(['fiat500a'], $lux->vehicles()->pluck('slug')->all());
        $this->assertSame(CategoryCatalog::all()['medium'][4], $medium->meta_title_el);
        $this->assertSame(CategoryCatalog::english()['medium'][3], $medium->intro_en);
        $this->assertSame('Δικός μας τίτλος', $medium->h1_el);
        $this->assertSame(CategoryCatalog::all()['luxury-convertible'][5], $lux->meta_description_el);

        $html = $this->get('/c/cars')->assertOk()->getContent();
        $this->assertStringNotContainsString('Corsa', $html);
        $this->assertStringNotContainsString('χειροκίνητο ή αυτόματο κιβώτιο', $this->get('/c/luxury-convertible')->getContent());
    }
}
