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
            'crossover-suv' => ['Kia Stonic', 'Peugeot 2008'],
            'luxury-convertible' => ['Mini Cooper Cabrio', 'Range Rover Sport'],
            '4x4' => ['Jeep Wrangler Unlimited', 'Range Rover Sport'],
            'vip-van' => ['Mercedes Vito', 'Mercedes V-Class'],
            'atv' => ['CFMOTO CForce 450'],
            'buggies' => ['Polaris RZR'],
            'scooters' => ['Scooter 125cc'],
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
        // Small is not medium; ATV page has no buggy.
        $this->get('/c/small')->assertDontSee('<h3 class="tile-name">Citroën C3</h3>', false);
        $this->get('/c/atv')->assertDontSee('<h3 class="tile-name">Polaris RZR</h3>', false);
        $this->get('/c/unknown')->assertNotFound();

        // Breadcrumbs and schema on a sub-category.
        $html = $this->get('/c/4x4')->getContent();
        $this->assertStringContainsString('<a href="'.url('/c/cars').'">Αυτοκίνητα</a>', $html);
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $graph = json_decode($m[1], true)['@graph'];
        $this->assertSame(['Αρχική', 'Αυτοκίνητα', '4x4'], array_column($graph[0]['itemListElement'], 'name'));
        $this->assertSame(2, $graph[1]['numberOfItems']);
    }

    public function test_inactive_vehicles_are_hidden_and_links_reach_the_pages(): void
    {
        Vehicle::where('slug', 'wrangler')->update(['is_active' => false]);
        $this->get('/c/4x4')->assertDontSee('Jeep Wrangler Unlimited</h3>', false)->assertSee('Range Rover Sport</h3>', false);

        $home = $this->get('/')->getContent();
        foreach (['small', '4x4', 'atv', 'buggies', 'scooters', 'vip-van'] as $slug) {
            $this->assertStringContainsString('href="'.url("/c/{$slug}").'"', $home);   // footer and text links
        }

        $this->app['env'] = 'production';
        $xml = $this->get('/sitemap.xml')->getContent();
        $this->assertSame(30, substr_count($xml, '<url>'));   // (home + contact + FAQ + 11 categories + terms) × 2 languages; privacy has no text yet
        $this->assertStringContainsString('<loc>'.url('/c/luxury-convertible').'</loc>', $xml);
    }

    public function test_old_site_addresses_redirect(): void
    {
        $this->get('/vehicles')->assertStatus(301)->assertRedirect('/c/cars');
        $this->get('/car-rental-terms')->assertStatus(301)->assertRedirect('/oroi');
        $this->get('/privacy')->assertStatus(301)->assertRedirect('/aporrito');
        $this->get('/el')->assertStatus(301)->assertRedirect('/');
        $this->get('/transfer-mykonos')->assertStatus(302)->assertRedirect('/c/vip-van');   // until the transfers page exists
        $this->get('/blog/little-venice')->assertStatus(302)->assertRedirect('/');
    }

    public function test_database_from_before_the_change_is_converted(): void
    {
        // The categories as they were in install/vision.sql before (flat, other slugs).
        Category::query()->delete();
        $old = [];
        foreach (['car' => 'Αυτοκίνητα', 'atv' => 'ATV & Buggy', 'moto' => 'Scooter', 'suv' => 'SUV & 4x4', 'cabrio' => 'Cabrio', 'small' => 'Μικρά', 'van' => 'VIP Van'] as $slug => $name) {
            $old[$slug] = Category::create(['slug' => $slug, 'name_el' => $name, 'name_en' => $name]);
        }
        $old['atv']->vehicles()->attach(Vehicle::whereIn('slug', ['atv', 'rzr'])->pluck('id'));
        $old['small']->vehicles()->attach(Vehicle::whereIn('slug', ['panda', 'c3'])->pluck('id'));
        Vehicle::where('slug', 'c3')->update(['label_el' => 'Μικρό']);
        $old['cabrio']->update(['h1_el' => 'Δικός μας τίτλος']);

        CategoryCatalog::sync();

        $this->assertSame(['cars', 'small', 'medium', 'large', 'crossover-suv', 'luxury-convertible', '4x4', 'vip-van', 'atv', 'buggies', 'scooters'],
            Category::orderBy('sort_order')->pluck('slug')->all());
        $this->assertSame(['CFMOTO CForce 450'], Category::where('slug', 'atv')->first()->vehicles->pluck('name')->all());
        $this->assertNotContains('Citroën C3', Category::where('slug', 'small')->first()->vehicles->pluck('name'));
        $this->assertSame('Μεσαίο', Vehicle::where('slug', 'c3')->value('label_el'));
        $this->assertSame('Δικός μας τίτλος', Category::where('slug', 'luxury-convertible')->value('h1_el'));  // admin edits are kept
        $this->assertSame('cars', Category::where('slug', '4x4')->first()->parent->slug);
    }

    public function test_admin_edits_category_texts(): void
    {
        $admin = User::where('role', 'admin')->first();
        $cat = Category::where('slug', '4x4')->first();
        $this->actingAs($admin)->get('/admin/categories')->assertOk()->assertSee('/c/4x4');
        $this->actingAs($admin)->put("/admin/categories/{$cat->id}", [
            'name_el' => '4x4 & Τζιπ', 'h1_el' => 'Τζιπ για τη Μύκονο', 'meta_title_el' => 'Τζιπ Μύκονος', 'meta_description_el' => 'Περιγραφή', 'intro_el' => "Πρώτη.\n\nΔεύτερη.",
        ])->assertRedirect('/admin/categories');
        $this->get('/c/4x4')->assertSee('Τζιπ για τη Μύκονο</h1>', false)->assertSee('<title>Τζιπ Μύκονος</title>', false)
            ->assertSee('<p class="intro-lead">Πρώτη.</p>', false)->assertSee('<p>Δεύτερη.</p>', false);

        $staff = User::create(['name' => 'S', 'email' => 's@v.local', 'password' => 'x', 'role' => 'staff', 'is_active' => true]);
        $this->actingAs($staff)->get('/admin/categories')->assertForbidden();
    }
}
