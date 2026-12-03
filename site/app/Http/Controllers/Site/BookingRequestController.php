<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Extra;
use App\Models\Location;
use App\Models\Vehicle;
use App\Support\BookingMailer;
use App\Support\Quote;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/** Booking requests from the public site. No payment here: the office confirms and sends a Viva Wallet link. */
class BookingRequestController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // Bots fill the hidden "website" field. Pretend success, store nothing.
        if (filled($request->input('website'))) {
            return response()->json(['reference' => \App\Models\Booking::prefix().'-'.random_int(30000, 99999)], 201);
        }

        // The language the customer booked in: their messages and emails follow it.
        $lang = $request->input('lang') === 'en' ? 'en' : 'el';
        app()->setLocale($lang);

        $messages = [
            'licence.accepted' => __('Η ενοικίαση απαιτεί οδηγό με δίπλωμα σε ισχύ.'),
            'terms.accepted' => __('Για να σταλεί η κράτηση, αποδεχτείτε τους όρους και προϋποθέσεις ενοικίασης.'),
            'email.email' => __('Ελέγξτε το email σας.'),
            'phone.regex' => __('Ελέγξτε τον αριθμό του κινητού σας.'),
        ];
        $v = Validator::make($request->all(), [
            'vehicle' => ['required', 'string', 'max:60'],
            'pickup_location' => ['required', 'string', 'max:40'],
            'return_location' => ['required', 'string', 'max:40'],
            'pickup_address' => ['nullable', 'string', 'max:255'],
            'return_address' => ['nullable', 'string', 'max:255'],
            'pickup_at' => ['required', 'date_format:Y-m-d H:i'],
            'return_at' => ['required', 'date_format:Y-m-d H:i'],
            'extras' => ['nullable', 'array'],
            'extras.*' => ['integer', 'min:0', 'max:10'],
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:190'],
            'phone_prefix' => ['required', 'string', 'max:6', 'regex:/^\+\d{1,4}$/'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[\d\s().-]{6,}$/'],
            'country' => ['nullable', 'string', 'max:80'],
            'travel_ref' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'licence' => ['accepted'],
            'terms' => ['accepted'],
            'marketing' => ['boolean'],
        ], $messages);
        if ($v->fails()) {
            $first = $v->errors()->first();

            return $this->fail(in_array($first, $messages, true) ? $first : __('Ελέγξτε τα στοιχεία της κράτησης και δοκιμάστε ξανά.'), 422, $v->errors()->toArray());
        }
        $data = $v->validated();

        $vehicle = Vehicle::active()->where('slug', $data['vehicle'])->with('seasonalRates')->first();
        $pickup = Location::where('is_active', true)->where('slug', $data['pickup_location'])->first();
        $return = Location::where('is_active', true)->where('slug', $data['return_location'])->first();
        if (! $vehicle || ! $pickup || ! $return) {
            return $this->fail(__('Το όχημα ή η τοποθεσία δεν είναι πλέον διαθέσιμα. Ανανεώστε τη σελίδα και δοκιμάστε ξανά.'), 422);
        }
        if ($pickup->is_custom && blank($data['pickup_address'] ?? null)) {
            return $this->fail(__('Γράψτε την τοποθεσία παραλαβής, π.χ. το ξενοδοχείο ή τη διεύθυνσή σας.'), 422);
        }
        if ($return->is_custom && blank($data['return_address'] ?? null)) {
            return $this->fail(__('Γράψτε την τοποθεσία επιστροφής.'), 422);
        }

        $tz = config('app.timezone');
        $from = Carbon::createFromFormat('Y-m-d H:i', $data['pickup_at'], $tz);
        $to = Carbon::createFromFormat('Y-m-d H:i', $data['return_at'], $tz);
        if ($from->lt(now($tz)->subMinutes(5))) {
            return $this->fail(__('Η παραλαβή πρέπει να είναι μελλοντική ημερομηνία.'), 422);
        }
        if ($from->diffInMinutes($to, false) < 240) {
            return $this->fail(__('Η επιστροφή πρέπει να είναι τουλάχιστον 4 ώρες μετά την παραλαβή.'), 422);
        }
        if ($from->gt(now($tz)->addMonths(18))) {
            return $this->fail(__('Δεχόμαστε κρατήσεις έως 18 μήνες νωρίτερα.'), 422);
        }

        // Extras that apply to this vehicle, capped at their maximum quantity.
        $extras = Extra::where('is_active', true)->get()
            ->filter(fn (Extra $x) => in_array($vehicle->type, $x->vehicle_types ?? [], true))
            ->map(fn (Extra $x) => ['extra' => $x, 'quantity' => min((int) ($data['extras'][$x->slug] ?? 0), $x->max_quantity)])
            ->filter(fn ($row) => $row['quantity'] > 0)
            ->values();

        $quote = Quote::make($vehicle, $from, $to, $pickup, $return, $extras);

        try {
            $booking = DB::transaction(function () use ($data, $vehicle, $pickup, $return, $from, $to, $quote, $extras, $request, $lang) {
                // Lock the vehicle row so two customers cannot take the last unit at the same moment.
                Vehicle::whereKey($vehicle->id)->lockForUpdate()->first();
                if ($vehicle->isBookedBetween($from, $to)) {
                    return null;
                }

                $email = mb_strtolower(trim($data['email']));
                // The mobile number is the customer's ID: same number = same customer.
                $customer = Customer::identify($data['phone_prefix'], $data['phone'], $email) ?? new Customer;
                $customer->fill([
                    'first_name' => trim($data['first_name']),
                    'last_name' => trim($data['last_name']),
                    'email' => $email,
                    'phone_prefix' => $data['phone_prefix'],
                    'phone' => trim($data['phone']),
                    'country' => $data['country'] ?? $customer->country,
                    'locale' => $lang,
                ]);
                // Consent is only ever added here; withdrawing it is done by the office on request.
                if ($request->boolean('marketing') && ! $customer->marketing_consent) {
                    $customer->marketing_consent = true;
                    $customer->marketing_consent_at = now();
                }
                $customer->save();

                $booking = null;
                for ($attempt = 0; $attempt < 3 && ! $booking; $attempt++) {
                    try {
                        $booking = Booking::create([
                            'reference' => Booking::nextReference(),
                            'customer_id' => $customer->id,
                            'vehicle_id' => $vehicle->id,
                            'pickup_location_id' => $pickup->id,
                            'pickup_address' => $pickup->is_custom ? trim($data['pickup_address']) : null,
                            'return_location_id' => $return->id,
                            'return_address' => $return->is_custom ? trim($data['return_address']) : null,
                            'pickup_at' => $from,
                            'return_at' => $to,
                            'days' => $quote['days'],
                            'travel_ref' => $data['travel_ref'] ?? null,
                            'customer_notes' => $data['notes'] ?? null,
                            // Proof of acceptance: which terms text, when, from where.
                            'terms_version_id' => \App\Support\Terms::currentVersion($lang)->id,
                            'terms_accepted_at' => now(),
                            'terms_accepted_ip' => $request->ip(),
                            'estimated_total' => $quote['total'],
                            'locale' => $lang,
                            'source' => 'website',
                        ]);
                    } catch (QueryException $e) {
                        if ($attempt === 2 || ! str_contains($e->getMessage(), 'Duplicate')) {
                            throw $e;
                        }
                    }
                }

                foreach ($extras as ['extra' => $extra, 'quantity' => $qty]) {
                    $booking->extras()->create([
                        'extra_id' => $extra->id,
                        'quantity' => $qty,
                        'line_total' => $extra->totalFor($quote['days'], $qty),
                    ]);
                }
                $booking->log('created', 'Νέα προκράτηση από το site');

                return $booking;
            });
        } catch (\Throwable $e) {
            report($e);

            return $this->fail(__('Δεν ήταν δυνατή η καταχώρηση. Δοκιμάστε ξανά σε λίγο ή καλέστε μας.'), 500);
        }

        if (! $booking) {
            return $this->fail(__('Το :vehicle μόλις κλείστηκε για αυτές τις ημερομηνίες. Επιλέξτε άλλο όχημα ή άλλες ημερομηνίες.', ['vehicle' => $vehicle->name]), 409);
        }

        BookingMailer::newBooking($booking);

        return response()->json([
            'reference' => $booking->reference,
            'days' => $quote['days'],
            'estimated_total' => $quote['total'],
        ], 201);
    }

    private function fail(string $message, int $status, array $errors = []): JsonResponse
    {
        return response()->json(['message' => $message, 'errors' => (object) $errors], $status);
    }
}
