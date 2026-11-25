<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Location;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\FleetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanningTest extends TestCase
{
    use RefreshDatabase;

    private function booking(string $slug, $from, $to, string $status = 'paid', string $last = 'Testopoulos'): Booking
    {
        $office = Location::where('slug', 'office')->value('id');

        return Booking::create([
            'reference' => Booking::nextReference(), 'customer_id' => Customer::create(['first_name' => 'T', 'last_name' => $last, 'phone' => '6900000000'])->id,
            'vehicle_id' => Vehicle::where('slug', $slug)->value('id'), 'pickup_location_id' => $office, 'return_location_id' => $office,
            'pickup_at' => $from, 'return_at' => $to, 'days' => 2, 'status' => $status,
        ]);
    }

    public function test_calendar_and_schedule_show_bookings_to_staff(): void
    {
        $this->seed(FleetSeeder::class);
        $staff = User::create(['name' => 'S', 'email' => 's@v.local', 'password' => 'x', 'role' => 'staff', 'is_active' => true]);
        $this->booking('wrangler', today()->setTime(10, 0), today()->addDays(2)->setTime(10, 0), 'paid', 'Pickupson');
        $this->booking('wrangler', today()->addDay()->setTime(9, 0), today()->addDays(3)->setTime(9, 0), 'new', 'Overlapper');
        $this->booking('mini', today()->subDays(3)->setTime(9, 0), today()->setTime(18, 0), 'active', 'Returner');
        $this->booking('panda', today()->setTime(11, 0), today()->addDay()->setTime(11, 0), 'cancelled', 'Cancelled');

        $this->actingAs($staff)->get('/admin/calendar')->assertOk()
            ->assertSee('Pickupson')->assertSee('Overlapper')->assertSee('Returner')->assertDontSee('Cancelled');
        $this->actingAs($staff)->get('/admin/calendar?days=31&start='.today()->addMonth()->toDateString())->assertOk()->assertDontSee('Pickupson');

        $this->actingAs($staff)->get('/admin/schedule')->assertOk()
            ->assertSeeInOrder(['Παραδόσεις', 'Pickupson', 'Επιστροφές', 'Returner'])->assertDontSee('Cancelled');
        $this->actingAs($staff)->get('/admin/schedule?date='.today()->addDay()->toDateString())->assertOk()->assertSee('Overlapper');
    }
}
