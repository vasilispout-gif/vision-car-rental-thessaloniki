<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Location;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\FleetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminBookingFormTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(FleetSeeder::class);
        Mail::fake();
        $this->staff = User::create(['name' => 'Staff', 'email' => 's@v.local', 'password' => 'x', 'role' => 'staff', 'is_active' => true]);
    }

    private function form(array $over = []): array
    {
        $from = now()->addDays(5)->setTime(9, 0);

        return array_merge([
            'first_name' => 'Γιώργος', 'last_name' => 'Τηλέφωνο', 'phone_prefix' => '+30', 'phone' => '694 111 2222',
            'vehicle_id' => Vehicle::where('slug', 'panda')->value('id'),
            'pickup_at' => $from->format('Y-m-d\TH:i'), 'return_at' => $from->copy()->addDays(2)->format('Y-m-d\TH:i'),
            'pickup_location_id' => Location::where('slug', 'airport')->value('id'),
            'return_location_id' => Location::where('slug', 'airport')->value('id'),
            'source' => 'phone', 'amount' => '120',
            'extras' => [],
        ], $over);
    }

    public function test_staff_creates_phone_booking_without_email(): void
    {
        $this->actingAs($this->staff)->get('/admin/bookings/create')->assertOk()->assertSee('Νέα προκράτηση');
        $res = $this->actingAs($this->staff)->post('/admin/bookings', $this->form());
        $b = Booking::firstOrFail();
        $res->assertRedirect(route('admin.bookings.show', $b));
        $this->assertSame('phone', $b->source);
        $this->assertSame(2, $b->days);
        $this->assertEquals(120, $b->amount);
        $this->assertNull($b->customer->email);
        $this->assertSame('created', $b->events->first()->type);
        Mail::assertNothingSent();
    }

    public function test_existing_customer_is_matched_by_phone(): void
    {
        $c = Customer::create(['first_name' => 'Γιώργος', 'last_name' => 'Τ', 'phone_prefix' => '+30', 'phone' => '6941112222']);
        $this->actingAs($this->staff)->post('/admin/bookings', $this->form());
        $this->assertSame(1, Customer::count());
        $this->assertSame($c->id, Booking::first()->customer_id);
    }

    public function test_conflict_is_refused_unless_overridden(): void
    {
        $this->actingAs($this->staff)->post('/admin/bookings', $this->form());
        $this->actingAs($this->staff)->from('/admin/bookings/create')->post('/admin/bookings', $this->form(['phone' => '699 000 0000']))
            ->assertSessionHasErrors('vehicle_id');
        $this->assertSame(1, Booking::count());
        $this->actingAs($this->staff)->post('/admin/bookings', $this->form(['phone' => '699 000 0000', 'override' => 1]));
        $this->assertSame(2, Booking::count());
    }

    public function test_email_sent_when_requested(): void
    {
        $this->actingAs($this->staff)->post('/admin/bookings', $this->form(['email' => 'walkin@example.com', 'send_email' => 1]));
        Mail::assertSent(\App\Mail\BookingReceived::class, fn ($m) => $m->hasTo('walkin@example.com'));
    }

    public function test_edit_moves_dates_and_logs_changes_without_self_conflict(): void
    {
        $this->actingAs($this->staff)->post('/admin/bookings', $this->form());
        $b = Booking::first();
        $this->actingAs($this->staff)->get("/admin/bookings/{$b->id}/edit")->assertOk();

        // Overlaps its own old dates: must not count as a conflict
        $from = now()->addDays(6)->setTime(9, 0);
        $this->actingAs($this->staff)->put("/admin/bookings/{$b->id}", $this->form([
            'pickup_at' => $from->format('Y-m-d\TH:i'), 'return_at' => $from->copy()->addDays(3)->format('Y-m-d\TH:i'),
            'extras' => [\App\Models\Extra::where('slug', 'seat')->value('id') => 1],
        ]))->assertSessionHasNoErrors();

        $b->refresh();
        $this->assertSame(3, $b->days);
        $this->assertCount(1, $b->extras);
        $this->assertStringContainsString('παραλαβή', $b->events()->where('type', 'edited')->value('message'));
    }

    public function test_completed_booking_cannot_be_edited(): void
    {
        $this->actingAs($this->staff)->post('/admin/bookings', $this->form());
        $b = Booking::first();
        $b->update(['status' => 'completed']);
        $this->actingAs($this->staff)->get("/admin/bookings/{$b->id}/edit")->assertForbidden();
    }

    public function test_pay_in_store_marks_paid(): void
    {
        $this->actingAs($this->staff)->post('/admin/bookings', $this->form());
        $b = Booking::first();
        $this->actingAs($this->staff)->post("/admin/bookings/{$b->id}/payments", ['pay_amount' => 120, 'method' => 'cash']);
        $this->assertSame('paid', $b->fresh()->status);
        $this->assertSame('office', $b->payments()->value('provider'));
        $this->assertSame('full', $b->payments()->value('kind'));
    }

    public function test_customer_details_can_be_edited(): void
    {
        $c = Customer::create(['first_name' => 'A', 'last_name' => 'B', 'phone_prefix' => '+30', 'phone' => '6941000001']);
        $this->actingAs($this->staff)->patch("/admin/customers/{$c->id}", ['first_name' => 'Anna', 'last_name' => 'B', 'email' => 'Anna@X.com', 'phone_prefix' => '+30', 'phone' => '6941000001', 'marketing_consent' => 1])
            ->assertSessionHasNoErrors();
        $c->refresh();
        $this->assertSame('anna@x.com', $c->email);
        $this->assertTrue($c->marketing_consent);
    }

    public function test_mobile_number_is_the_customer_id(): void
    {
        $a = Customer::create(['first_name' => 'A', 'last_name' => 'A', 'phone_prefix' => '+30', 'phone' => '694 100 0002', 'email' => 'same@x.gr']);
        $this->assertSame('306941000002', $a->phone_key);
        // Same number written differently = same customer; the database refuses a second one.
        $this->assertSame($a->id, Customer::identify('+30', '0030 6941000002')->id);
        $this->assertSame($a->id, Customer::identify(null, '+306941000002')->id);
        $this->expectException(\Illuminate\Database\UniqueConstraintViolationException::class);
        try {
            // Same email, different mobile = a different customer (email is not the ID).
            $b = Customer::create(['first_name' => 'B', 'last_name' => 'B', 'phone_prefix' => '+30', 'phone' => '6941000003', 'email' => 'same@x.gr']);
            $this->assertNotSame($a->id, $b->id);

            // Editing B to A's mobile is refused, and the mobile cannot be emptied.
            $this->actingAs($this->staff)->patch("/admin/customers/{$b->id}", ['first_name' => 'B', 'last_name' => 'B', 'phone_prefix' => '+30', 'phone' => '6941000002'])
                ->assertSessionHasErrors(['phone' => 'Το κινητό ανήκει ήδη στον πελάτη A A.']);
            $this->actingAs($this->staff)->patch("/admin/customers/{$b->id}", ['first_name' => 'B', 'last_name' => 'B', 'phone' => ''])->assertSessionHasErrors('phone');

            // Office booking for a new customer needs a mobile.
            $this->actingAs($this->staff)->post('/admin/bookings', $this->form(['phone' => '', 'email' => 'x@y.gr']))->assertSessionHasErrors('phone');
        } catch (\Throwable $e) {
            $this->fail($e->getMessage());
        }
        Customer::create(['first_name' => 'C', 'last_name' => 'C', 'phone' => '+30 694 100 0002']);
    }
}
