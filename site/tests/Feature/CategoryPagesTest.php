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
            'cars' => ['Fiat Panda', 'Jeep Wrangler Unlimited', 'Mercedes V-Class'],
            'small' => ['Fiat Panda', 'Kia Picanto', 'Toyota Aygo'],
            'medium' => ['Citroën C3', 'Opel Corsa', 'Renault Clio'],
            'large' => ['Fiat Tipo', 'Peugeot 308'],
            'crossover-suv' => ['Kia Stonic', 'Peugeot 2008', 'Jeep Wrangler Unlimited', 'Range Rover Sport'],
            'luxury-convertible' => ['Mini Cooper Cabrio', 'Range Rover Sport'],
            'vip-van' => ['Mercedes Vito', 'Mercedes V-Class'],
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
        // Small is not medium; the SUV page has no van.
        $this->get('/c/small')->assertDontSee('<h3 class="tile-name">Citroën C3</h3>', false);
        $this->get('/c/crossover-suv')->assertDontSee('<h3 class="tile-name">Mercedes Vito</h3>', false);
        $this->get('/c/unknown')->assertNotFound();
        // The island categories are gone.
        foreach (['4x4', 'atv', 'buggies', 'scooters'] as $slug) {
            $this->get("/c/{$slug}")->assertNotFound();
        }

        // Breadcrumbs and schema on a sub-category.
        $html = $this->get('/c/crossover-suv')->getContent();
        $this->assertStringContainsString('<a href="'.url('/c/cars').'">Αυτοκίνητα</a>', $html);
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $graph = json_decode($m[1], true)['@graph'];
        $this->assertSame(['Αρχική', 'Αυτοκίνητα', 'SUV & 4x4'], array_column($graph[0]['itemListElement'], 'name'));
        $this->assertSame(4, $graph[1]['numberOfItems']);
    }

    public function test_inactive_vehicles_are_hidden_and_links_reach_the_pages(): void
    {
        Vehicle::where('slug', 'wrangler')->update(['is_active' => false]);
        $this->get('/c/crossover-suv')->assertDontSee('Jeep Wrangler Unlimited</h3>', false)->assertSee('Range Rover Sport</h3>', false);

        $home = $this->get('/')->getContent();
        foreach (['small', 'medium', 'large', 'crossover-suv', 'luxury-convertible', 'vip-van'] as $slug) {
            $this->assertStringContainsString('href="'.url("/c/{$slug}").'"', $home);   // footer and text links
        }
        foreach (['4x4', 'atv', 'buggies', 'scooters'] as $slug) {
            $this->assertStringNotContainsString('href="'.url("/c/{$slug}").'"', $home);
        }

        $this->app['env'] = 'production';
        $xml = $this->get('/sitemap.xml')->getContent();
        $this->assertSame(22, substr_count($xml, '<url>'));   // (home + contact + FAQ + 7 categories + terms) × 2 languages; privacy has no text yet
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
        $cat = Category::where('slug', 'crossover-suv')->first();
        $this->actingAs($admin)->get('/admin/categories')->assertOk()->assertSee('/c/crossover-suv');
        $this->actingAs($admin)->put("/admin/categories/{$cat->id}", [
            'name_el' => 'SUV & Τζιπ', 'h1_el' => 'Τζιπ για τη Θεσσαλονίκη', 'meta_title_el' => 'Τζιπ Θεσσαλονίκη', 'meta_description_el' => 'Περιγραφή', 'intro_el' => "Πρώτη.\n\nΔεύτερη.",
        ])->assertRedirect('/admin/categories');
        $this->get('/c/crossover-suv')->assertSee('Τζιπ για τη Θεσσαλονίκη</h1>', false)->assertSee('<title>Τζιπ Θεσσαλονίκη</title>', false)
            ->assertSee('<p class="intro-lead">Πρώτη.</p>', false)->assertSee('<p>Δεύτερη.</p>', false);

        $staff = User::create(['name' => 'S', 'email' => 's@v.local', 'password' => 'x', 'role' => 'staff', 'is_active' => true]);
        $this->actingAs($staff)->get('/admin/categories')->assertForbidden();
    }
}
