<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BookingReceived;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Extra;
use App\Models\Location;
use App\Models\Vehicle;
use App\Support\Quote;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/** Bookings entered or changed by the office (phone, WhatsApp, walk-ins). */
class BookingFormController extends Controller
{
    public function create(Request $request)
    {
        $booking = new Booking([
            'source' => 'phone',
            'pickup_location_id' => Location::where('slug', 'office')->value('id'),
            'return_location_id' => Location::where('slug', 'office')->value('id'),
            'vehicle_id' => $request->integer('vehicle') ?: null,
        ]);
        if ($request->filled('date')) {
            $d = Carbon::parse($request->query('date'))->setTime(10, 0);
            $booking->pickup_at = $d;
            $booking->return_at = $d->copy()->addDays(3);
        }

        return view('admin.bookings.form', $this->formData($booking, Customer::find($request->integer('customer'))));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null);
        $customer = $this->findOrCreateCustomer($request, $data);

        $booking = DB::transaction(function () use ($data, $customer, $request) {
            $booking = Booking::create($data['booking'] + [
                'reference' => Booking::nextReference(),
                'customer_id' => $customer->id,
                'locale' => 'el',
            ]);
            $this->syncExtras($booking, $data['extras'], $data['booking']['days']);
            $booking->log('created', 'Προκράτηση από το γραφείο ('.Booking::SOURCES[$booking->source].')'.($data['override'] ? ' · χωρίς έλεγχο διαθεσιμότητας' : ''), $request->user()->id);

            return $booking;
        });

        if ($request->boolean('send_email') && $customer->email) {
            try {
                Mail::to($customer->email)->send(new BookingReceived($booking->fresh(['customer', 'vehicle', 'pickupLocation', 'returnLocation', 'extras.extra'])));
                $booking->log('email', 'Email επιβεβαίωσης στάλθηκε στον πελάτη', $request->user()->id);
            } catch (\Throwable $e) {
                report($e);
                $booking->log('email_failed', 'Το email στον πελάτη δεν στάλθηκε', $request->user()->id);
            }
        }

        return redirect()->route('admin.bookings.show', $booking)->with('status', "Η προκράτηση {$booking->reference} καταχωρήθηκε. Ορίστε την προκαταβολή.");
    }

    public function edit(Booking $booking)
    {
        abort_unless(in_array($booking->status, Booking::EDITABLE, true), 403, 'Η κράτηση δεν μπορεί πλέον να αλλάξει.');
        $booking->load(['customer', 'extras']);

        return view('admin.bookings.form', $this->formData($booking, $booking->customer));
    }

    public function update(Request $request, Booking $booking)
    {
        abort_unless(in_array($booking->status, Booking::EDITABLE, true), 403, 'Η κράτηση δεν μπορεί πλέον να αλλάξει.');
        $booking->load(['vehicle', 'pickupLocation', 'returnLocation', 'extras.extra']);
        $data = $this->validated($request, $booking);

        $before = $this->describe($booking);
        DB::transaction(function () use ($booking, $data, $request, $before) {
            $booking->update($data['booking']);
            $this->syncExtras($booking, $data['extras'], $data['booking']['days']);
            $after = $this->describe($booking->fresh(['vehicle', 'pickupLocation', 'returnLocation', 'extras.extra']));
            $changes = collect($after)->filter(fn ($v, $k) => ($before[$k] ?? null) !== $v)
                ->map(fn ($v, $k) => "{$k}: ".($before[$k] ?? '—')." → {$v}")->values();
            $booking->log('edited', $changes->isEmpty() ? 'Αποθήκευση χωρίς αλλαγές στα βασικά στοιχεία' : 'Αλλαγή: '.$changes->implode('; ').($data['override'] ? ' · χωρίς έλεγχο διαθεσιμότητας' : ''), $request->user()->id);
        });

        return redirect()->route('admin.bookings.show', $booking)->with('status', 'Οι αλλαγές αποθηκεύτηκαν.');
    }

    /** @return array{booking: array, extras: Collection, override: bool} */
    private function validated(Request $request, ?Booking $booking): array
    {
        $rules = [
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'pickup_at' => ['required', 'date'],
            'return_at' => ['required', 'date', 'after:pickup_at'],
            'pickup_location_id' => ['required', 'exists:locations,id'],
            'return_location_id' => ['required', 'exists:locations,id'],
            'pickup_address' => ['nullable', 'string', 'max:255'],
            'return_address' => ['nullable', 'string', 'max:255'],
            'travel_ref' => ['nullable', 'string', 'max:60'],
            'customer_notes' => ['nullable', 'string', 'max:2000'],
            'source' => ['required', 'in:'.implode(',', array_keys(Booking::SOURCES))],
            'amount' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'extras' => ['nullable', 'array'],
            'extras.*' => ['nullable', 'integer', 'min:0', 'max:10'],
        ];
        if (! $booking) {
            $rules += [
                'customer_id' => ['nullable', 'exists:customers,id'],
                'first_name' => ['required_without:customer_id', 'nullable', 'string', 'max:80'],
                'last_name' => ['required_without:customer_id', 'nullable', 'string', 'max:80'],
                'email' => ['nullable', 'email', 'max:190'],
                'phone_prefix' => ['nullable', 'string', 'max:6'],
                'phone' => ['nullable', 'string', 'max:30'],
                'country' => ['nullable', 'string', 'max:80'],
            ];
        }
        $v = $request->validate($rules, [
            'return_at.after' => 'Η επιστροφή πρέπει να είναι μετά την παραλαβή.',
            'first_name.required_without' => 'Συμπληρώστε το όνομα του πελάτη.',
            'last_name.required_without' => 'Συμπληρώστε το επώνυμο του πελάτη.',
        ]);
        if (! $booking && ! $request->filled('customer_id') && ! $request->filled('email') && ! $request->filled('phone')) {
            throw ValidationException::withMessages(['phone' => 'Συμπληρώστε κινητό ή email για να μπορείτε να επικοινωνήσετε με τον πελάτη.']);
        }

        $vehicle = Vehicle::with('seasonalRates')->findOrFail($v['vehicle_id']);
        $pickup = Location::findOrFail($v['pickup_location_id']);
        $return = Location::findOrFail($v['return_location_id']);
        if ($pickup->is_custom && blank($v['pickup_address'] ?? null)) {
            throw ValidationException::withMessages(['pickup_address' => 'Γράψτε τη διεύθυνση παράδοσης.']);
        }
        if ($return->is_custom && blank($v['return_address'] ?? null)) {
            throw ValidationException::withMessages(['return_address' => 'Γράψτε τη διεύθυνση επιστροφής.']);
        }
        $from = Carbon::parse($v['pickup_at']);
        $to = Carbon::parse($v['return_at']);

        $override = $request->boolean('override');
        if (! $override && $vehicle->isBookedBetween($from, $to, $booking?->id)) {
            $clash = $vehicle->bookings()->whereNotIn('status', ['cancelled'])
                ->when($booking, fn ($q) => $q->whereKeyNot($booking->id))
                ->where('pickup_at', '<', $to)->where('return_at', '>', $from)->orderBy('pickup_at')->first();
            $msg = $clash
                ? "Το {$vehicle->name} είναι κλεισμένο {$clash->pickup_at->format('d/m H:i')} – {$clash->return_at->format('d/m H:i')} ({$clash->reference})."
                : "Το {$vehicle->name} έχει κλειστές ημέρες (σέρβις κ.λπ.) σε αυτό το διάστημα.";
            throw ValidationException::withMessages(['vehicle_id' => $msg])->redirectTo(url()->previous());
        }

        $extras = Extra::get()
            ->filter(fn (Extra $x) => in_array($vehicle->type, $x->vehicle_types ?? [], true))
            ->map(fn (Extra $x) => ['extra' => $x, 'quantity' => min((int) ($v['extras'][$x->id] ?? 0), $x->max_quantity)])
            ->filter(fn ($r) => $r['quantity'] > 0)->values();
        $quote = Quote::make($vehicle, $from, $to, $pickup, $return, $extras);

        return [
            'booking' => [
                'vehicle_id' => $vehicle->id,
                'pickup_at' => $from,
                'return_at' => $to,
                'days' => $quote['days'],
                'pickup_location_id' => $pickup->id,
                'pickup_address' => $pickup->is_custom ? trim($v['pickup_address']) : null,
                'return_location_id' => $return->id,
                'return_address' => $return->is_custom ? trim($v['return_address']) : null,
                'travel_ref' => $v['travel_ref'] ?? null,
                'customer_notes' => $v['customer_notes'] ?? null,
                'source' => $v['source'],
                'amount' => $v['amount'] ?? null,
                'estimated_total' => $quote['total'],
            ],
            'extras' => $extras,
            'override' => $override,
        ];
    }

    private function findOrCreateCustomer(Request $request, array $data): Customer
    {
        if ($request->filled('customer_id')) {
            return Customer::findOrFail($request->integer('customer_id'));
        }
        $email = $request->filled('email') ? mb_strtolower(trim($request->input('email'))) : null;
        $phone = trim((string) $request->input('phone'));
        $customer = $email ? Customer::where('email', $email)->first() : null;
        if (! $customer && $phone !== '') {
            $digits = preg_replace('/\D/', '', $phone);
            $customer = Customer::whereNotNull('phone')->get()
                ->first(fn ($c) => preg_replace('/\D/', '', $c->phone) === $digits && ($c->phone_prefix ?: '+30') === ($request->input('phone_prefix') ?: '+30'));
        }
        $customer ??= new Customer(['locale' => 'el']);
        $customer->fill(array_filter([
            'first_name' => trim((string) $request->input('first_name')),
            'last_name' => trim((string) $request->input('last_name')),
            'email' => $email,
            'phone_prefix' => $request->input('phone_prefix') ?: '+30',
            'phone' => $phone,
            'country' => $request->input('country'),
        ], fn ($v) => $v !== null && $v !== ''));
        $customer->save();

        return $customer;
    }

    private function syncExtras(Booking $booking, Collection $extras, int $days): void
    {
        $booking->extras()->delete();
        foreach ($extras as ['extra' => $extra, 'quantity' => $qty]) {
            $booking->extras()->create(['extra_id' => $extra->id, 'quantity' => $qty, 'line_total' => $extra->totalFor($days, $qty)]);
        }
    }

    /** Short labels of the main fields, for the history entry after an edit. */
    private function describe(Booking $b): array
    {
        return [
            'όχημα' => $b->vehicle->name,
            'παραλαβή' => $b->pickup_at->format('d/m H:i').' '.$b->placeLabel('pickup'),
            'επιστροφή' => $b->return_at->format('d/m H:i').' '.$b->placeLabel('return'),
            'πρόσθετα' => $b->extras->map(fn ($x) => ($x->quantity > 1 ? $x->quantity.'× ' : '').$x->extra->name_el)->implode(', ') ?: '—',
            'ποσό' => $b->amount === null ? '—' : number_format($b->amount, 2, ',', '.').' €',
        ];
    }

    private function formData(Booking $booking, ?Customer $customer): array
    {
        return [
            'booking' => $booking,
            'editing' => $booking->exists,
            'customer' => $customer,
            'vehicles' => Vehicle::orderBy('sort_order')->get(),
            'locations' => Location::where('is_active', true)->orWhereIn('id', array_filter([$booking->pickup_location_id, $booking->return_location_id]))->orderBy('sort_order')->get(),
            'extras' => Extra::orderBy('sort_order')->get(),
            'qty' => $booking->exists ? $booking->extras->pluck('quantity', 'extra_id') : collect(),
        ];
    }
}
