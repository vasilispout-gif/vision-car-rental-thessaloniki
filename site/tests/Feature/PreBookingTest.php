<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmed;
use App\Mail\DepositRequest;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Location;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\FleetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PreBookingTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;

    private Booking $b;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(FleetSeeder::class);
        Mail::fake();
        Setting::put('deposit_percent', '30');
        Setting::put('terms_el', "1. Ελάχιστη ηλικία οδηγού 21 ετών.\n2. Επιστροφή με το ίδιο καύσιμο.");
        $this->staff = User::create(['name' => 'Staff', 'email' => 's@v.local', 'password' => 'x', 'role' => 'staff', 'is_active' => true]);
        $office = Location::where('slug', 'airport')->value('id');
        $c = Customer::create(['first_name' => 'Anna', 'last_name' => 'Schmidt', 'email' => 'anna@example.com', 'phone_prefix' => '+49', 'phone' => '151000', 'id_number' => 'C01X00T47']);
        $from = now()->addDays(3)->setTime(10, 0);
        $this->b = Booking::create([
            'reference' => 'VSN-24001', 'customer_id' => $c->id, 'vehicle_id' => Vehicle::where('slug', 'wrangler')->value('id'),
            'pickup_location_id' => $office, 'return_location_id' => $office, 'pickup_at' => $from, 'return_at' => $from->copy()->addDays(4),
            'days' => 4, 'estimated_total' => 400,
        ]);
    }

    public function test_site_bookings_land_in_prebookings_not_bookings(): void
    {
        $this->actingAs($this->staff)->get('/admin')->assertOk()->assertSee('Προκρατήσεις')->assertSee('VSN-24001');
        $this->actingAs($this->staff)->get('/admin/bookings')->assertOk()->assertDontSee('VSN-24001');
        $this->actingAs($this->staff)->get("/admin/bookings/{$this->b->id}")->assertOk()
            ->assertSee('Αίτημα προκαταβολής')->assertSee('value="120"', false); // 30% of 400 suggested
    }

    public function test_full_flow_deposit_request_payment_contract_balance(): void
    {
        $id = $this->b->id;
        $this->actingAs($this->staff)->post("/admin/bookings/$id/deposit-request", ['amount' => 420, 'deposit_amount' => 120])->assertSessionHasNoErrors();
        $b = $this->b->fresh();
        $this->assertSame('payment_sent', $b->status);
        Mail::assertSent(DepositRequest::class, fn ($m) => $m->hasTo('anna@example.com'));
        $this->assertStringContainsString('120,00 €', (new DepositRequest($b))->render());

        // A smaller payment does not confirm yet
        $this->actingAs($this->staff)->post("/admin/bookings/$id/payments", ['pay_amount' => 50, 'method' => 'bank', 'send_contract' => 1]);
        $this->assertSame('payment_sent', $b->fresh()->status);
        Mail::assertNotSent(BookingConfirmed::class);

        // Reaching the deposit confirms and sends the pre-contract with the PDF
        $this->actingAs($this->staff)->post("/admin/bookings/$id/payments", ['pay_amount' => 70, 'method' => 'viva', 'send_contract' => 1]);
        $b = $b->fresh(['payments']);
        $this->assertSame('paid', $b->status);
        $this->assertNotNull($b->confirmed_at);
        $this->assertNotNull($b->contract_sent_at);
        $this->assertEquals(300, $b->balance());
        Mail::assertSent(BookingConfirmed::class, function ($m) {
            $att = $m->attachments();

            return $m->hasTo('anna@example.com') && count($att) === 1 && str_starts_with(($att[0]->as), 'Vision-VSN-24001');
        });
        $this->actingAs($this->staff)->get('/admin/bookings')->assertSee('VSN-24001');
        $this->actingAs($this->staff)->get('/admin')->assertDontSee('VSN-24001');

        // Balance at pickup
        $this->actingAs($this->staff)->post("/admin/bookings/$id/payments", ['pay_amount' => 300, 'method' => 'card']);
        $b = $b->fresh(['payments']);
        $this->assertEquals(0, $b->balance());
        $this->assertSame('balance', $b->payments->last()->kind);
        $this->actingAs($this->staff)->post("/admin/bookings/$id/status", ['action' => 'handover']);
        $this->assertSame('active', $b->fresh()->status);
    }

    public function test_pre_contract_page_and_pdf(): void
    {
        $this->b->update(['amount' => 400, 'deposit_amount' => 120]);
        $this->b->payments()->create(['provider' => 'office', 'kind' => 'deposit', 'method' => 'cash', 'amount' => 120, 'status' => 'paid', 'paid_at' => now()]);
        $this->actingAs($this->staff)->get("/admin/bookings/{$this->b->id}/contract")->assertOk()
            ->assertSee('ΠΡΟΣΥΜΒΟΛΑΙΟ ΕΝΟΙΚΙΑΣΗΣ')->assertSee('Anna Schmidt')->assertSee('C01X00T47')
            ->assertSee('280,00 €')->assertSee('Ελάχιστη ηλικία οδηγού 21 ετών');
        $pdf = $this->actingAs($this->staff)->get("/admin/bookings/{$this->b->id}/contract.pdf");
        $pdf->assertOk();
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->assertStringContainsString('attachment', $pdf->headers->get('content-disposition'));
    }

    public function test_deposit_request_needs_email_and_valid_amounts(): void
    {
        $this->actingAs($this->staff)->post("/admin/bookings/{$this->b->id}/deposit-request", ['amount' => 100, 'deposit_amount' => 150])
            ->assertSessionHasErrors('deposit_amount');
        $this->b->customer->update(['email' => null]);
        $this->actingAs($this->staff)->post("/admin/bookings/{$this->b->id}/deposit-request", ['amount' => 400, 'deposit_amount' => 120])
            ->assertSessionHasErrors('deposit_amount');
        $this->assertSame('new', $this->b->fresh()->status);
    }

    public function test_cancelled_prebooking_frees_vehicle_and_schedule_shows_balance(): void
    {
        $this->b->update(['amount' => 400, 'deposit_amount' => 120, 'status' => 'paid', 'pickup_at' => today()->setTime(18, 0)]);
        $this->b->payments()->create(['provider' => 'office', 'kind' => 'deposit', 'method' => 'cash', 'amount' => 120, 'status' => 'paid', 'paid_at' => now()]);
        $this->actingAs($this->staff)->get('/admin/schedule')->assertSee('Είσπραξη υπολοίπου: 280,00 €');

        $this->b->update(['status' => 'new']);
        $this->actingAs($this->staff)->post("/admin/bookings/{$this->b->id}/status", ['action' => 'cancel']);
        $this->assertSame('cancelled', $this->b->fresh()->status);
        $this->assertFalse(Vehicle::where('slug', 'wrangler')->first()->isBookedBetween($this->b->pickup_at, $this->b->return_at));
    }
}
