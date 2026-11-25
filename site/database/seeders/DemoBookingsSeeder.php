<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Extra;
use App\Models\Location;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

/**
 * Example bookings for trying out the admin locally.
 * Not part of install/vision.sql. Run with: php artisan db:seed --class=DemoBookingsSeeder
 */
class DemoBookingsSeeder extends Seeder
{
    public function run(): void
    {
        $loc = Location::pluck('id', 'slug');
        $veh = Vehicle::pluck('id', 'slug');
        $rows = [
            ['Sophie', 'Martin', 'sophie.m@example.com', '+33', '600000001', 'Γαλλία', true, 'rrsport', 'airport', null, 'airport', 0, '10:30', 5, 'paid', 1650, 'AF 1832'],
            ['Jake', 'Turner', 'jake.t@example.com', '+44', '7700000002', 'Ηνωμένο Βασίλειο', false, 'atv', 'custom', 'Βίλα στον Άγιο Ιωάννη', 'custom', 0, '11:00', 3, 'payment_sent', 240, null],
            ['Giulia', 'Romano', 'giulia.r@example.com', '+39', '3200000003', 'Ιταλία', true, 'wrangler', 'newport', null, 'newport', 2, '09:00', 4, 'new', null, 'Seajets'],
            ['Νίκος', 'Παπαδάκης', 'nikos.p@example.com', '+30', '6900000004', 'Ελλάδα', false, 'corsa', 'office', null, 'office', -3, '09:00', 3, 'active', 180, null],
            ['Emma', 'Wilson', 'emma.w@example.com', '+1', '2120000005', 'ΗΠΑ', true, 'vito', 'airport', null, 'airport', 9, '14:20', 1, 'new', null, 'DL 1997'],
            ['Lukas', 'Hofmann', 'lukas.h@example.com', '+41', '790000006', 'Ελβετία', true, 'scooter', 'office', null, 'office', -10, '11:00', 6, 'completed', 150, null],
            ['Anna', 'Schmidt', 'anna.s@example.com', '+49', '15100000007', 'Γερμανία', false, 'fiat500', 'custom', 'Ψαρού', 'office', 5, '12:00', 7, 'new', null, null],
        ];

        foreach ($rows as [$fn, $ln, $email, $pre, $phone, $country, $mkt, $car, $pl, $paddr, $rl, $dayOffset, $time, $days, $status, $amount, $travel]) {
            $customer = Customer::firstOrCreate(['email' => $email], [
                'first_name' => $fn, 'last_name' => $ln, 'phone_prefix' => $pre, 'phone' => $phone, 'country' => $country,
                'marketing_consent' => $mkt, 'marketing_consent_at' => $mkt ? now() : null,
            ]);
            $pickup = today()->addDays($dayOffset)->setTimeFromTimeString($time);
            $booking = Booking::create([
                'reference' => Booking::nextReference(),
                'customer_id' => $customer->id,
                'vehicle_id' => $veh[$car],
                'pickup_location_id' => $loc[$pl], 'pickup_address' => $paddr,
                'return_location_id' => $loc[$rl], 'return_address' => $rl === 'custom' ? $paddr : null,
                'pickup_at' => $pickup, 'return_at' => $pickup->copy()->addDays($days),
                'days' => $days, 'travel_ref' => $travel, 'status' => $status, 'amount' => $amount,
                'estimated_total' => $amount,
            ]);
            $booking->log('created', 'Νέα προκράτηση από το site');
            if ($car === 'atv') {
                $booking->extras()->create(['extra_id' => Extra::where('slug', 'helmet')->value('id'), 'quantity' => 1, 'line_total' => 0]);
            }
            if (in_array($status, ['payment_sent', 'paid', 'active', 'completed'])) {
                $deposit = round($amount * 0.3);
                $booking->update(['deposit_amount' => $deposit, 'deposit_requested_at' => now()->subDays(2)]);
                $booking->log('deposit_request', 'Αίτημα προκαταβολής '.$deposit.' €');
            }
            if (in_array($status, ['paid', 'active', 'completed'])) {
                $booking->payments()->create(['provider' => 'viva', 'kind' => 'deposit', 'method' => 'viva', 'amount' => $deposit, 'status' => 'paid', 'paid_at' => now()->subDay()]);
                $booking->update(['confirmed_at' => now()->subDay(), 'contract_sent_at' => now()->subDay()]);
                $booking->log('confirmed', 'Η προκράτηση έγινε κράτηση');
            }
            if (in_array($status, ['active', 'completed'])) {
                $booking->payments()->create(['provider' => 'office', 'kind' => 'balance', 'method' => 'card', 'amount' => $amount - $deposit, 'status' => 'paid', 'paid_at' => $pickup]);
            }
        }
    }
}
