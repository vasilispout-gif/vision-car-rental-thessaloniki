<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Location;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Database\Seeders\FleetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatsTest extends TestCase
{
    use RefreshDatabase;

    private function make(string $date, int $days, string $status, ?float $amount, string $source = 'website'): void
    {
        $office = Location::where('slug', 'airport')->value('id');
        $from = Carbon::parse($date.' 10:00');
        Booking::create([
            'reference' => Booking::nextReference(), 'customer_id' => Customer::create(['first_name' => 'A', 'last_name' => 'B'.mt_rand(), 'phone' => '1'])->id,
            'vehicle_id' => Vehicle::where('slug', 'wrangler')->value('id'), 'pickup_location_id' => $office, 'return_location_id' => $office,
            'pickup_at' => $from, 'return_at' => $from->copy()->addDays($days), 'days' => $days, 'status' => $status, 'amount' => $amount, 'source' => $source,
        ]);
    }

    public function test_revenue_counts_only_paid_bookings_and_compares_with_last_year(): void
    {
        $this->seed(FleetSeeder::class);
        $admin = User::create(['name' => 'A', 'email' => 'a@v.local', 'password' => 'x', 'role' => 'admin', 'is_active' => true]);
        $y = (int) date('Y');
        $this->make("$y-07-10", 3, 'completed', 300);
        $this->make("$y-07-20", 2, 'paid', 200, 'phone');
        $this->make("$y-08-01", 4, 'payment_sent', 400);
        $this->make("$y-08-05", 1, 'cancelled', 999);
        $this->make(($y - 1).'-07-10', 3, 'completed', 250);

        $res = $this->actingAs($admin)->get('/admin/stats?period=year')->assertOk();
        $res->assertSee('500 €')            // revenue: 300 + 200
            ->assertSee('400 €')            // waiting for payment
            ->assertSee('+100% από πέρσι')  // 500 vs 250
            ->assertSee('Τηλέφωνο');

        $csv = $this->actingAs($admin)->get('/admin/stats/export?period=year')->assertOk()->streamedContent();
        $this->assertSame(5, substr_count($csv, "\n"), 'header + 4 bookings of this year');

        $staff = User::create(['name' => 'S', 'email' => 's@v.local', 'password' => 'x', 'role' => 'staff', 'is_active' => true]);
        $this->actingAs($staff)->get('/admin/stats')->assertForbidden();
    }
}
