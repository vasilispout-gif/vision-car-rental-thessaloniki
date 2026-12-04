<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\Vehicle;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** December 2026: small cars at 30 € a day + VAT, up to 150 km a day. */
class SmallCarPricesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        putenv('SEED_ADMIN_PASSWORD=Test-12345');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_small_cars_show_30_euro_plus_vat(): void
    {
        $this->assertSame(['aygo' => '30.00', 'c3' => '40.00', 'clio' => '40.00', 'panda' => '30.00', 'picanto' => '30.00', 'tipo' => '40.00'],
            Vehicle::whereNotNull('daily_rate')->orderBy('slug')->pluck('daily_rate', 'slug')->all());
        $html = $this->get('/c/small')->assertOk()->getContent();
        $this->assertSame(3, substr_count($html, '30 €</b>την ημέρα <span class="vat">/ + ΦΠΑ</span>'));
        $this->assertStringContainsString('"plusVat":true', $this->get('/')->getContent());
        $this->assertStringContainsString('"kmPerDay":150', $this->get('/')->getContent());
        $this->assertStringContainsString('40 €</b>την ημέρα', $this->get('/c/medium')->getContent());
        $this->get('/faqs')->assertSee('Έως 150 χιλιόμετρα την ημέρα')->assertDontSee('απεριόριστα χιλιόμετρα');
        $this->get('/oroi')->assertSee('έως 150 χιλιόμετρα την ημέρα')->assertSee('δεν περιλαμβάνουν ΦΠΑ');
    }

    public function test_migration_updates_a_live_database(): void
    {
        Vehicle::query()->update(['daily_rate' => null]);
        foreach (['terms_el', 'terms_en', 'faq_el', 'faq_en'] as $key) {
            $migration = require database_path('migrations/2026_12_04_000007_small_car_prices_plus_vat.php');
            Setting::put($key, str_replace("\n", "\r\n", strtr(Setting::get($key), array_flip($migration::TEXTS[$key]))));
        }
        Setting::put('prices_plus_vat', '');
        $migration->up();
        $migration->up();

        $this->assertSame(3, Vehicle::where('daily_rate', 30)->count());
        $this->assertSame('1', Setting::get('prices_plus_vat'));
        $this->assertStringContainsString('έως 150 χιλιόμετρα την ημέρα', Setting::get('terms_el'));
        $this->assertStringNotContainsString('απεριόριστα', Setting::get('faq_el'));
        $this->assertStringNotContainsString('unlimited', Setting::get('faq_en'));
        $this->assertStringContainsString('do not include VAT', Setting::get('terms_en'));
    }
}
