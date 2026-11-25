<?php

namespace Tests\Feature;

use App\Mail\FleetReminders;
use App\Models\RatePeriod;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleUnit;
use Database\Seeders\FleetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FleetAdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(FleetSeeder::class);
        $this->admin = User::create(['name' => 'A', 'email' => 'a@v.local', 'password' => 'x', 'role' => 'admin', 'is_active' => true]);
    }

    public function test_units_set_vehicle_count_and_show_reminders(): void
    {
        $v = Vehicle::where('slug', 'wrangler')->first();
        $this->actingAs($this->admin)->post("/admin/fleet/{$v->id}/units", ['plate' => 'emx-1234', 'kteo_until' => today()->addDays(5)->toDateString(), 'is_active' => 1])->assertSessionHasNoErrors();
        $this->actingAs($this->admin)->post("/admin/fleet/{$v->id}/units", ['plate' => 'EMX-5678', 'mileage' => 59500, 'service_due_km' => 60000, 'is_active' => 1]);
        $this->assertSame(2, $v->fresh()->units);
        $this->assertSame('EMX-1234', VehicleUnit::first()->plate);

        $due = VehicleUnit::allDue();
        $this->assertCount(2, $due);
        $this->actingAs($this->admin)->get('/admin/fleet')->assertOk()->assertSee('Υπενθυμίσεις')->assertSee('EMX-1234');
        $this->actingAs($this->admin)->get("/admin/fleet/{$v->id}/edit")->assertOk()->assertSee('EMX-5678');

        $unit = VehicleUnit::first();
        $this->actingAs($this->admin)->put("/admin/fleet/{$v->id}/units/{$unit->id}", ['plate' => 'EMX-1234', 'is_active' => 0]);
        $this->assertSame(1, $v->fresh()->units, 'inactive cars do not count');
    }

    public function test_reminder_email_command(): void
    {
        Mail::fake();
        Setting::put('notify_email', 'office@example.com');
        $v = Vehicle::first();
        $v->unitsList()->create(['plate' => 'AAA-1111', 'insurance_until' => today()->addDays(7)]);
        $this->artisan('vision:reminders')->assertSuccessful();
        Mail::assertSent(FleetReminders::class, fn ($m) => $m->hasTo('office@example.com') && $m->items->count() === 1);
        $this->assertStringContainsString('AAA-1111', (new FleetReminders(VehicleUnit::allDue()))->render());
    }

    public function test_price_list_periods_and_shortest_period_wins(): void
    {
        $v = Vehicle::where('slug', 'wrangler')->first();
        $this->actingAs($this->admin)->get('/admin/pricing')->assertOk();
        $this->actingAs($this->admin)->put('/admin/pricing', ['base' => [$v->id => 100]]);
        $this->assertEquals(100, $v->fresh()->daily_rate);

        $y = (int) date('Y') + 1;
        $this->actingAs($this->admin)->post('/admin/pricing/periods', ['name' => 'Υψηλή', 'starts_on' => "$y-07-01", 'ends_on' => "$y-08-31", 'percent' => 50])->assertSessionHasNoErrors();
        $high = RatePeriod::first();
        $this->assertEquals(150, $v->fresh()->rateOn(\Carbon\Carbon::parse("$y-07-15")));

        $this->actingAs($this->admin)->post('/admin/pricing/periods', ['name' => '15Αύγουστος', 'starts_on' => "$y-08-10", 'ends_on' => "$y-08-20"]);
        $aug = RatePeriod::where('name', '15Αύγουστος')->first();
        $this->actingAs($this->admin)->put('/admin/pricing', ['rates' => [$v->id => [$aug->id => 220, $high->id => 160]]]);

        $v = $v->fresh();
        $this->assertEquals(220, $v->rateOn(\Carbon\Carbon::parse("$y-08-15")));
        $this->assertEquals(160, $v->rateOn(\Carbon\Carbon::parse("$y-08-25")));
        $this->assertEquals(160, $v->rateOn(\Carbon\Carbon::parse("$y-08-31 18:00")), 'last day of period');
        $this->assertEquals(100, $v->rateOn(\Carbon\Carbon::parse("$y-09-01")));

        $this->actingAs($this->admin)->get("/admin/pricing?year=$y&date=$y-08-15")->assertOk()->assertSee('220 €')->assertSee('κοινές μέρες');

        // Moving the period moves its prices; +10% adjusts them
        $this->actingAs($this->admin)->put("/admin/pricing/periods/{$high->id}", ['name' => 'Υψηλή', 'starts_on' => "$y-06-15", 'ends_on' => "$y-08-31", 'adjust' => 10]);
        $this->assertEquals(176, $v->fresh()->rateOn(\Carbon\Carbon::parse("$y-06-20")));

        // Clearing a cell removes the price; deleting a period removes its prices
        $this->actingAs($this->admin)->put('/admin/pricing', ['rates' => [$v->id => [$aug->id => '']]]);
        $this->assertEquals(176, $v->fresh()->rateOn(\Carbon\Carbon::parse("$y-08-15")));
        $this->actingAs($this->admin)->delete("/admin/pricing/periods/{$high->id}");
        $this->assertEquals(100, $v->fresh()->rateOn(\Carbon\Carbon::parse("$y-07-15")));
    }

    public function test_site_uses_period_prices(): void
    {
        $v = Vehicle::where('slug', 'wrangler')->first();
        $v->update(['daily_rate' => 100]);
        $this->actingAs($this->admin)->post('/admin/pricing/periods', ['name' => 'Τώρα', 'starts_on' => today()->toDateString(), 'ends_on' => today()->addDays(60)->toDateString(), 'percent' => 20]);
        $this->get('/')->assertOk()->assertSee('"rate":100', false)->assertSee('"from":100', false)->assertSee('"seasons":[{"from"', false);
    }

    public function test_photo_order_is_saved_and_used_on_site(): void
    {
        $v = Vehicle::where('slug', 'wrangler')->first();
        $ids = $v->photos()->pluck('id')->all();          // 10 photos
        $new = array_reverse($ids);
        $this->actingAs($this->admin)->get("/admin/fleet/{$v->id}/edit")->assertOk()->assertSee('Αποθήκευση σειράς');
        $this->actingAs($this->admin)->put("/admin/fleet/{$v->id}/photos/order", ['order' => $new])->assertSessionHasNoErrors();
        $this->assertSame($new, $v->photos()->pluck('id')->all());
        $first = $v->photos()->first()->path;
        $this->get('/')->assertSee('"imgs":["'.asset($first), false);

        // A list that does not match the vehicle's photos is refused
        $this->actingAs($this->admin)->put("/admin/fleet/{$v->id}/photos/order", ['order' => array_slice($new, 1)])->assertStatus(422);
        $other = Vehicle::where('slug', 'panda')->first()->photos()->value('id');
        $this->actingAs($this->admin)->put("/admin/fleet/{$v->id}/photos/order", ['order' => [...array_slice($new, 1), $other]])->assertStatus(422);
    }

    public function test_staff_cannot_open_price_list(): void
    {
        $staff = User::create(['name' => 'S', 'email' => 's@v.local', 'password' => 'x', 'role' => 'staff', 'is_active' => true]);
        $this->actingAs($staff)->get('/admin/pricing')->assertForbidden();
    }
}
