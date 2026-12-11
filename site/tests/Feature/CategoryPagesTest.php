<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use App\Models\Vehicle;
use App\Support\CategoryCatalog;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        putenv('SEED_ADMIN_PASSWORD=Test-12345');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_every_old_category_address_has_a_page_with_its_vehicles(): void
    {
        $expect = [
            'cars' => ['Fiat Panda', 'Fiat 500 Cabrio', 'Renault Clio', 'Fiat Tipo'],
            'small' => ['Fiat Panda', 'Kia Picanto', 'Toyota Aygo'],
            'medium' => ['Citroën C3', 'Renault Clio'],
            'large' => ['Fiat Tipo'],
            'luxury-convertible' => ['Fiat 500 Cabrio'],
        ];
        foreach ($expect as $slug => $names) {
            $html = $this->get("/c/{$slug}")->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, '<h1'), $slug);
            $cat = Category::where('slug', $slug)->first();
            $this->assertStringContainsString(e($cat->h1_el).'</h1>', $html);
            $this->assertStringContainsString('<title>'.e($cat->meta_title_el).'</title>', $html);
            $this->assertStringContainsString('<link rel="canonical" href="'.url("/c/{$slug}").'">', $html);
            foreach ($names as $n) {
                $this->assertStringContainsString('<h3 class="tile-name">'.e($n).'</h3>', $html, "{$slug}: {$n}");
            }
        }
        // Small is not medium; cars that left the fleet are on no page.
        $this->get('/c/small')->assertDontSee('<h3 class="tile-name">Citroën C3</h3>', false);
        $this->get('/c/large')->assertDontSee('Peugeot 308', false);
        $this->get('/c/luxury-convertible')->assertDontSee('Mini Cooper', false)->assertDontSee('Range Rover', false);
        $this->get('/c/unknown')->assertNotFound();
        // The island categories are gone.
        foreach (['4x4', 'atv', 'buggies', 'scooters'] as $slug) {
            $this->get("/c/{$slug}")->assertNotFound();
        }

        // Breadcrumbs and schema on a sub-category.
        $html = $this->get('/c/luxury-convertible')->getContent();
        $this->assertStringContainsString('<a href="'.url('/c/cars').'">Αυτοκίνητα</a>', $html);
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $graph = json_decode($m[1], true)['@graph'];
        $this->assertSame(['Αρχική', 'Αυτοκίνητα', 'Cabrio'], array_column($graph[0]['itemListElement'], 'name'));
        $this->assertSame(1, $graph[1]['numberOfItems']);   // Fiat 500 Cabrio, automatic
    }

    public function test_inactive_vehicles_are_hidden_and_links_reach_the_pages(): void
    {
        Vehicle::where('slug', 'clio')->update(['is_active' => false]);
        $this->get('/c/medium')->assertDontSee('Renault Clio</h3>', false)->assertSee('Citroën C3</h3>', false);

        $home = $this->get('/')->getContent();
        foreach (['small', 'medium', 'large', 'luxury-convertible'] as $slug) {
            $this->assertStringContainsString('href="'.url("/c/{$slug}").'"', $home);   // footer and text links
        }
        foreach (['crossover-suv', 'vip-van', '4x4', 'atv', 'buggies', 'scooters'] as $slug) {
            $this->assertStringNotContainsString('href="'.url("/c/{$slug}").'"', $home);
        }

        $this->app['env'] = 'production';
        $xml = $this->get('/sitemap.xml')->getContent();
        $this->assertSame(24, substr_count($xml, '<url>'));   // (home + airport + no-card + Halkidiki + contact + FAQ + 5 categories + terms) × 2 languages; privacy has no text yet; SUV & VIP Van hidden
        $this->assertStringNotContainsString('crossover-suv', $xml);
        $this->assertStringNotContainsString('vip-van', $xml);
        $this->assertStringContainsString('<loc>'.url('/c/luxury-convertible').'</loc>', $xml);
    }

    public function test_mykonos_site_addresses_are_not_carried_over(): void
    {
        // The Thessaloniki site starts with no redirects from the Mykonos site.
        $this->assertSame(0, \Illuminate\Support\Facades\DB::table('redirects')->count());
        foreach (['/vehicles', '/car-rental-terms', '/el', '/transfer-mykonos', '/blog/little-venice', '/en/blog/little-venice'] as $path) {
            $this->get($path)->assertNotFound();
        }
    }

    public function test_database_from_before_the_change_is_converted(): void
    {
        // The categories as they were in install/vision.sql before (flat, other slugs).
        Category::query()->delete();
        $old = [];
        foreach (['car' => 'Αυτοκίνητα', 'atv' => 'ATV & Buggy', 'moto' => 'Scooter', 'suv' => 'SUV & 4x4', 'cabrio' => 'Cabrio', 'small' => 'Μικρά', 'van' => 'VIP Van'] as $slug => $name) {
            $old[$slug] = Category::create(['slug' => $slug, 'name_el' => $name, 'name_en' => $name]);
        }
        $old['suv']->vehicles()->attach(Vehicle::whereIn('slug', ['wrangler', 'rrsport'])->pluck('id'));
        $old['small']->vehicles()->attach(Vehicle::whereIn('slug', ['panda', 'c3'])->pluck('id'));
        Vehicle::where('slug', 'c3')->update(['label_el' => 'Μικρό']);
        $old['cabrio']->update(['h1_el' => 'Δικός μας τίτλος']);

        CategoryCatalog::sync();

        $this->assertSame(['cars', 'small', 'medium', 'large', 'crossover-suv', 'luxury-convertible', 'vip-van'],
            Category::orderBy('sort_order')->pluck('slug')->all());
        foreach (['atv', 'moto', 'suv', '4x4', 'buggies', 'scooters'] as $gone) {
            $this->assertFalse(Category::where('slug', $gone)->exists(), $gone);
        }
        $this->assertContains('Jeep Wrangler Unlimited', Category::where('slug', 'crossover-suv')->first()->vehicles->pluck('name'));
        $this->assertNotContains('Citroën C3', Category::where('slug', 'small')->first()->vehicles->pluck('name'));
        $this->assertSame('Μεσαίο', Vehicle::where('slug', 'c3')->value('label_el'));
        $this->assertSame('Δικός μας τίτλος', Category::where('slug', 'luxury-convertible')->value('h1_el'));  // admin edits are kept
        $this->assertSame('cars', Category::where('slug', 'crossover-suv')->first()->parent->slug);
    }

    public function test_admin_edits_category_texts(): void
    {
        $admin = User::where('role', 'admin')->first();
        $cat = Category::where('slug', 'large')->first();
        $this->actingAs($admin)->get('/admin/categories')->assertOk()->assertSee('/c/large')->assertSee('κρυφή στο site');
        $this->actingAs($admin)->put("/admin/categories/{$cat->id}", [
            'name_el' => 'Οικογενειακά', 'h1_el' => 'Οικογενειακό για τη Θεσσαλονίκη', 'meta_title_el' => 'Οικογενειακό Θεσσαλονίκη', 'meta_description_el' => 'Περιγραφή', 'intro_el' => "Πρώτη.\n\nΔεύτερη.",
        ])->assertRedirect('/admin/categories');
        $this->get('/c/large')->assertSee('Οικογενειακό για τη Θεσσαλονίκη</h1>', false)->assertSee('<title>Οικογενειακό Θεσσαλονίκη</title>', false)
            ->assertSee('<p class="intro-lead">Πρώτη.</p>', false)->assertSee('<p>Δεύτερη.</p>', false);

        $staff = User::create(['name' => 'S', 'email' => 's@v.local', 'password' => 'x', 'role' => 'staff', 'is_active' => true]);
        $this->actingAs($staff)->get('/admin/categories')->assertForbidden();
    }
}
