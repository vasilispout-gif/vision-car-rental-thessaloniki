<?php

namespace Tests\Feature;

use App\Mail\BookingReceived;
use App\Mail\NewBookingAlert;
use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;
use App\Models\Customer;
use App\Models\SeasonalRate;
use App\Models\Vehicle;
use Database\Seeders\FleetSeeder;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Tests\TestCase;

class BookingRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(FleetSeeder::class);
        $this->withoutMiddleware([ValidateCsrfToken::class, ThrottleRequests::class]);
    }

    private function payload(array $over = []): array
    {
        $from = now()->addDays(10)->setTime(10, 0);

        return array_merge([
            'vehicle' => 'clio',
            'pickup_location' => 'airport', 'return_location' => 'airport',
            'pickup_at' => $from->format('Y-m-d H:i'), 'return_at' => $from->copy()->addDays(3)->format('Y-m-d H:i'),
            'extras' => ['driver' => 1, 'seat' => 2],
            'first_name' => 'Anna', 'last_name' => 'Test', 'email' => 'Anna@Example.com',
            'phone_prefix' => '+49', 'phone' => '151 0000 0000', 'country' => 'Γερμανία',
            'licence' => true, 'terms' => true, 'marketing' => true,
        ], $over);
    }

    public function test_home_page_shows_fleet_from_database(): void
    {
        $this->get('/')->assertOk()->assertSee('window.VISION', false)->assertSee('Renault Clio');
    }

    public function test_booking_is_stored_with_customer_extras_and_estimate(): void
    {
        $car = Vehicle::where('slug', 'clio')->first();
        $car->update(['daily_rate' => 90]);

        $res = $this->postJson('/booking', $this->payload())->assertCreated();

        // 3 days × 90 + driver min(10×3,100) + 2 seats × min(8×3,60)
        $this->assertEquals(270 + 30 + 48, $res->json('estimated_total'));
        $b = Booking::firstOrFail();
        $this->assertSame('VTH-24001', $b->reference);
        $this->assertSame('new', $b->status);
        $this->assertSame(3, $b->days);
        $this->assertCount(2, $b->extras);
        $this->assertSame('anna@example.com', $b->customer->email);
        $this->assertTrue($b->customer->marketing_consent);
        $this->assertSame('created', $b->events->last()->type);   // the first thing in the booking's history
    }

    public function test_emails_go_to_customer_and_office(): void
    {
        Mail::fake();
        Setting::put('notify_email', 'office@example.com');

        $this->postJson('/booking', $this->payload())->assertCreated();

        Mail::assertSent(BookingReceived::class, fn ($m) => $m->hasTo('anna@example.com'));
        Mail::assertSent(NewBookingAlert::class, fn ($m) => $m->hasTo('office@example.com') && $m->hasReplyTo('anna@example.com')
            && str_starts_with($m->envelope()->subject, '[ΘΕΣΣΑΛΟΝΙΚΗ] Νέα προκράτηση'));
        $this->assertTrue(Booking::first()->events->contains('type', 'email'));
    }

    public function test_email_templates_render(): void
    {
        $this->postJson('/booking', $this->payload(['pickup_location' => 'custom', 'pickup_address' => 'Hotel Makedonia Palace', 'notes' => 'Late flight']))->assertCreated();
        $b = Booking::first();
        $this->assertStringContainsString('VTH-24001', (new BookingReceived($b))->render());
        $html = (new NewBookingAlert($b))->render();
        $this->assertStringContainsString('Hotel Makedonia Palace', $html);
        $this->assertStringContainsString('Late flight', $html);
    }

    public function test_booking_survives_a_mail_failure(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));
        $this->postJson('/booking', $this->payload())->assertCreated();
        $this->assertTrue(Booking::first()->events->contains('type', 'email_failed'));
    }

    public function test_seasonal_rate_applies_including_its_last_day(): void
    {
        $car = Vehicle::where('slug', 'clio')->first();
        $car->update(['daily_rate' => 90]);
        $from = now()->addDays(10)->setTime(10, 0);
        SeasonalRate::create(['vehicle_id' => $car->id, 'name' => 'High', 'starts_on' => $from->copy()->subDays(5)->toDateString(), 'ends_on' => $from->toDateString(), 'daily_rate' => 150]);

        $res = $this->postJson('/booking', $this->payload(['extras' => []]))->assertCreated();
        $this->assertEquals(450, $res->json('estimated_total'));
    }

    public function test_price_on_request_leaves_estimate_empty(): void
    {
        Vehicle::where('slug', 'clio')->update(['daily_rate' => null]);
        $this->postJson('/booking', $this->payload())->assertCreated()->assertJsonPath('estimated_total', null);
    }

    public function test_same_vehicle_cannot_be_double_booked(): void
    {
        $this->postJson('/booking', $this->payload())->assertCreated();
        $this->postJson('/booking', $this->payload(['email' => 'other@example.com']))->assertStatus(409);
        $this->assertSame(1, Booking::count());

        $this->getJson('/availability?from='.urlencode($this->payload()['pickup_at']).'&to='.urlencode($this->payload()['return_at']))
            ->assertOk()->assertJsonPath('unavailable', ['clio']);
    }

    public function test_cancelled_booking_frees_the_vehicle(): void
    {
        $this->postJson('/booking', $this->payload())->assertCreated();
        Booking::first()->update(['status' => 'cancelled']);
        $this->postJson('/booking', $this->payload(['email' => 'other@example.com']))->assertCreated();
    }

    public function test_returning_customer_is_reused(): void
    {
        $this->postJson('/booking', $this->payload())->assertCreated();
        $from = now()->addDays(30)->setTime(9, 0);
        $this->postJson('/booking', $this->payload(['email' => 'anna@example.com', 'marketing' => false,
            'pickup_at' => $from->format('Y-m-d H:i'), 'return_at' => $from->copy()->addDay()->format('Y-m-d H:i')]))->assertCreated();
        $this->assertSame(1, Customer::count());
        $this->assertTrue(Customer::first()->marketing_consent, 'consent is not silently withdrawn');
        $this->assertSame('VTH-24002', Booking::latest('id')->first()->reference);
    }

    public function test_extras_for_other_vehicle_types_and_over_max_are_ignored(): void
    {
        // An extra that belongs to another vehicle type (none in the fleet today) is ignored; over the max is capped.
        \App\Models\Extra::create(['slug' => 'roofbox', 'name_el' => 'Μπαγκαζιέρα', 'name_en' => 'Roof box', 'pricing' => 'per_day', 'price' => 5,
            'max_quantity' => 1, 'vehicle_types' => ['van'], 'is_active' => true, 'sort_order' => 9]);
        $this->postJson('/booking', $this->payload(['vehicle' => 'fiat500a', 'extras' => ['seat' => 5, 'roofbox' => 1]]))->assertCreated();
        $extras = Booking::first()->extras()->with('extra')->get();
        $this->assertSame(['seat' => 3], $extras->mapWithKeys(fn ($e) => [$e->extra->slug => $e->quantity])->all());
    }

    public function test_validation_rules(): void
    {
        $this->postJson('/booking', $this->payload(['terms' => false]))->assertStatus(422)->assertJsonPath('message', 'Για να σταλεί η κράτηση, αποδεχτείτε τους όρους και προϋποθέσεις ενοικίασης.');
        $this->postJson('/booking', $this->payload(['email' => 'nope']))->assertStatus(422);
        $this->postJson('/booking', $this->payload(['pickup_location' => 'custom']))->assertStatus(422);
        $past = now()->subDay();
        $this->postJson('/booking', $this->payload(['pickup_at' => $past->format('Y-m-d H:i'), 'return_at' => $past->copy()->addDays(2)->format('Y-m-d H:i')]))->assertStatus(422);
        $this->postJson('/booking', $this->payload(['return_at' => now()->addDays(10)->setTime(12, 0)->format('Y-m-d H:i')]))->assertStatus(422);
        $this->postJson('/booking', $this->payload(['vehicle' => 'does-not-exist']))->assertStatus(422);
        Vehicle::where('slug', 'clio')->update(['is_active' => false]);
        $this->postJson('/booking', $this->payload())->assertStatus(422);
        $this->assertSame(0, Booking::count());
    }

    public function test_custom_location_keeps_the_address(): void
    {
        $this->postJson('/booking', $this->payload(['pickup_location' => 'custom', 'pickup_address' => 'Hotel Makedonia Palace', 'return_location' => 'station']))->assertCreated();
        $b = Booking::first();
        $this->assertSame('Hotel Makedonia Palace', $b->pickup_address);
        $this->assertNull($b->return_address);
    }

    public function test_honeypot_stores_nothing(): void
    {
        $this->postJson('/booking', $this->payload(['website' => 'http://spam']))->assertCreated();
        $this->assertSame(0, Booking::count());
    }

    public function test_rate_limit_stops_floods(): void
    {
        $this->app->forgetInstance(ThrottleRequests::class);
        for ($i = 0; $i < 8; $i++) {
            $this->postJson('/booking', $this->payload(['terms' => false]))->assertStatus(422);
        }
        $this->postJson('/booking', $this->payload(['terms' => false]))->assertStatus(429);
    }

    public function test_blocked_days_make_vehicle_unavailable(): void
    {
        $car = Vehicle::where('slug', 'clio')->first();
        $car->blocks()->create(['starts_at' => now()->addDays(11), 'ends_at' => now()->addDays(12), 'reason' => 'Service']);
        $this->postJson('/booking', $this->payload())->assertStatus(409);
    }

    public function test_returning_customer_is_found_by_mobile_not_email(): void
    {
        $this->postJson('/booking', $this->payload())->assertCreated();
        $later = now()->addDays(30)->setTime(10, 0);
        // Same mobile written with 00 instead of +, new email → same customer, email updated.
        $this->postJson('/booking', $this->payload([
            'email' => 'anna.new@example.com', 'phone_prefix' => '+49', 'phone' => '1510000 0000',
            'pickup_at' => $later->format('Y-m-d H:i'), 'return_at' => $later->copy()->addDays(2)->format('Y-m-d H:i'),
        ]))->assertCreated();
        $this->assertSame(1, \App\Models\Customer::count());
        $this->assertSame('anna.new@example.com', \App\Models\Customer::first()->email);
        $this->assertSame(2, \App\Models\Customer::first()->bookings()->count());

        // Different mobile with the old email → a different customer.
        $later2 = now()->addDays(40)->setTime(10, 0);
        $this->postJson('/booking', $this->payload([
            'phone' => '152 1111 1111', 'pickup_at' => $later2->format('Y-m-d H:i'), 'return_at' => $later2->copy()->addDays(2)->format('Y-m-d H:i'),
        ]))->assertCreated();
        $this->assertSame(2, \App\Models\Customer::count());
    }

    public function test_all_stores_send_to_one_inbox(): void
    {
        $this->assertSame('visionmykonos@gmail.com', \App\Models\Setting::get('notify_email'));
    }
}
