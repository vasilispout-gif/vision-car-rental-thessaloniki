<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;
use App\Support\BookingMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Pre-bookings and bookings.
 * new (προκράτηση) → payment_sent (αίτημα προκαταβολής) → paid (κράτηση, προσυμβόλαιο) → active → completed, or cancelled.
 */
class BookingController extends Controller
{
    /** Status changes that need no extra input: current status => [action => [new status, history message]] */
    private const TRANSITIONS = [
        'new' => ['cancel' => ['cancelled', 'Ακύρωση προκράτησης']],
        'payment_sent' => ['cancel' => ['cancelled', 'Ακύρωση προκράτησης']],
        'paid' => [
            'handover' => ['active', 'Παράδοση οχήματος'],
            'cancel' => ['cancelled', 'Ακύρωση κράτησης'],
        ],
        'active' => ['return' => ['completed', 'Επιστροφή οχήματος']],
    ];

    public function prebookings(Request $request)
    {
        return $this->index($request, 'pre');
    }

    public function index(Request $request, string $scope = 'bookings')
    {
        $statuses = $scope === 'pre' ? Booking::PRE : [...Booking::CONFIRMED, 'cancelled'];
        $status = in_array($request->query('status'), $statuses, true) ? $request->query('status') : null;
        $q = trim((string) $request->query('q'));
        $when = $request->query('when'); // today | upcoming | past

        $base = fn () => Booking::query()->whereIn('status', $statuses);
        $bookings = $base()
            ->with(['customer', 'vehicle', 'pickupLocation', 'returnLocation', 'payments'])
            ->when($status, fn ($b) => $b->where('status', $status))
            ->when($q !== '', fn ($b) => $b->where(function ($w) use ($q) {
                $w->where('reference', 'like', "%{$q}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('first_name', 'like', "%{$q}%")
                        ->orWhere('last_name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%"));
            }))
            ->when($when === 'today', fn ($b) => $b->where(fn ($w) => $w->whereDate('pickup_at', today())->orWhereDate('return_at', today())))
            ->when($when === 'upcoming', fn ($b) => $b->where('pickup_at', '>=', now()))
            ->when($when === 'past', fn ($b) => $b->where('return_at', '<', now()))
            ->orderBy($when === 'past' ? 'return_at' : 'pickup_at', $when === 'past' ? 'desc' : 'asc')
            ->paginate(25)
            ->withQueryString();

        $kpis = $scope === 'pre' ? [
            ['Νέες προκρατήσεις', Booking::where('status', 'new')->count(), ['status' => 'new'], true],
            ['Αναμονή προκαταβολής', Booking::where('status', 'payment_sent')->count(), ['status' => 'payment_sent'], false],
            ['Παραλαβή μέσα σε 3 ημέρες', Booking::whereIn('status', Booking::PRE)->whereBetween('pickup_at', [now(), now()->addDays(3)])->count(), ['when' => 'upcoming'], true],
            ['Αξία προκρατήσεων', number_format(Booking::whereIn('status', Booking::PRE)->get()->sum(fn ($b) => $b->total() ?? 0), 0, ',', '.').' €', [], false],
        ] : [
            ['Παραδόσεις σήμερα', Booking::whereDate('pickup_at', today())->whereIn('status', Booking::CONFIRMED)->count(), ['when' => 'today'], false],
            ['Επιστροφές σήμερα', Booking::whereDate('return_at', today())->whereIn('status', Booking::CONFIRMED)->count(), ['when' => 'today'], false],
            ['Επιβεβαιωμένες επερχόμενες', Booking::where('status', 'paid')->where('pickup_at', '>=', now())->count(), ['status' => 'paid'], false],
            ['Σε εξέλιξη', Booking::where('status', 'active')->count(), ['status' => 'active'], false],
        ];
        $counts = Booking::whereIn('status', $statuses)->select('status', DB::raw('count(*) as n'))->groupBy('status')->pluck('n', 'status');
        $route = $scope === 'pre' ? 'admin.prebookings.index' : 'admin.bookings.index';

        return view('admin.bookings.index', compact('bookings', 'kpis', 'counts', 'status', 'q', 'when', 'scope', 'statuses', 'route'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['customer', 'vehicle.photos', 'pickupLocation', 'returnLocation', 'extras.extra', 'events.user', 'payments']);

        return view('admin.bookings.show', [
            'booking' => $booking,
            'actions' => self::TRANSITIONS[$booking->status] ?? [],
        ]);
    }

    public function amount(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:100000'],
            'deposit_amount' => ['nullable', 'numeric', 'min:0', 'lte:amount'],
        ], ['deposit_amount.lte' => 'Η προκαταβολή δεν μπορεί να είναι μεγαλύτερη από το συνολικό ποσό.']);
        $booking->update(['amount' => $data['amount'], 'deposit_amount' => $data['deposit_amount'] ?? $booking->deposit_amount]);
        $booking->log('amount', 'Ποσό '.$this->eur($data['amount']).(isset($data['deposit_amount']) ? ' · προκαταβολή '.$this->eur($data['deposit_amount']) : ''), $request->user()->id);

        return back()->with('status', 'Τα ποσά αποθηκεύτηκαν.');
    }

    /** Ask the customer for the deposit (email; the Viva Wallet link is added in the payments step). */
    public function requestDeposit(Request $request, Booking $booking)
    {
        abort_unless($booking->isPre(), 422, 'Η κράτηση είναι ήδη επιβεβαιωμένη.');
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:100000'],
            'deposit_amount' => ['required', 'numeric', 'min:1', 'lte:amount'],
        ], [
            'amount.required' => 'Ορίστε το συνολικό ποσό.',
            'deposit_amount.required' => 'Ορίστε την προκαταβολή.',
            'deposit_amount.lte' => 'Η προκαταβολή δεν μπορεί να είναι μεγαλύτερη από το συνολικό ποσό.',
        ]);
        if (! $booking->customer->email) {
            return back()->withErrors(['deposit_amount' => 'Ο πελάτης δεν έχει email. Προσθέστε το στην καρτέλα του, ή καταχωρήστε την προκαταβολή αν πλήρωσε στο κατάστημα.']);
        }

        $booking->update(['amount' => $data['amount'], 'deposit_amount' => $data['deposit_amount'], 'status' => 'payment_sent', 'deposit_requested_at' => now()]);
        $booking->log('deposit_request', 'Αίτημα προκαταβολής '.$this->eur($data['deposit_amount']).' (σύνολο '.$this->eur($data['amount']).')', $request->user()->id);
        $sent = BookingMailer::depositRequest($booking, $request->user()->id);

        return back()->with('status', $sent ? 'Το αίτημα προκαταβολής στάλθηκε στον πελάτη.' : 'Η προκράτηση ενημερώθηκε, αλλά το email δεν στάλθηκε. Δείτε το ιστορικό.');
    }

    /** Record money received. The first payment that covers the deposit turns a pre-booking into a booking. */
    public function addPayment(Request $request, Booking $booking)
    {
        abort_if($booking->status === 'cancelled', 422);
        $data = $request->validate([
            'pay_amount' => ['required', 'numeric', 'min:1', 'max:100000'],
            'method' => ['required', 'in:'.implode(',', array_keys(Payment::METHODS))],
            'note' => ['nullable', 'string', 'max:190'],
            'total' => ['nullable', 'numeric', 'min:1', 'max:100000'],
        ], ['pay_amount.required' => 'Γράψτε το ποσό που εισπράχθηκε.']);

        if (! empty($data['total'])) {
            $booking->amount = $data['total'];
        }
        if ($booking->total() === null) {
            return back()->withErrors(['total' => 'Ορίστε πρώτα το συνολικό ποσό της κράτησης.']);
        }

        $confirmed = false;
        DB::transaction(function () use ($booking, $data, $request, &$confirmed) {
            $wasPre = $booking->isPre();
            $paidBefore = $booking->paidTotal();
            $kind = $wasPre ? ($paidBefore + $data['pay_amount'] >= $booking->total() ? 'full' : 'deposit') : 'balance';
            $booking->payments()->create([
                'provider' => $data['method'] === 'viva' ? 'viva' : 'office', 'kind' => $kind, 'method' => $data['method'],
                'amount' => $data['pay_amount'], 'status' => 'paid', 'paid_at' => now(), 'note' => $data['note'] ?? null,
            ]);
            $booking->load('payments');
            $booking->log('payment', Payment::KINDS[$kind].' '.$this->eur($data['pay_amount']).' · '.Payment::METHODS[$data['method']].(! empty($data['note']) ? ' · '.$data['note'] : ''), $request->user()->id);

            $changes = ['amount' => $booking->amount];
            $deposit = $booking->deposit_amount ?? $data['pay_amount'];
            if ($wasPre && $booking->paidTotal() >= (float) $deposit) {
                $changes += ['status' => 'paid', 'confirmed_at' => now(), 'deposit_amount' => $booking->deposit_amount ?? $data['pay_amount']];
                $confirmed = true;
            }
            $booking->update($changes);
            if ($confirmed) {
                $booking->log('confirmed', 'Η προκράτηση έγινε κράτηση', $request->user()->id);
            }
        });

        $msg = 'Η πληρωμή καταχωρήθηκε.';
        if ($confirmed) {
            $msg = "Η {$booking->reference} έγινε κράτηση.";
            if ($request->boolean('send_contract')) {
                $msg .= BookingMailer::contract($booking->fresh(), $request->user()->id) ? ' Το προσυμβόλαιο στάλθηκε στον πελάτη.' : ' Το προσυμβόλαιο δεν στάλθηκε (δείτε το ιστορικό).';
            }
        }

        return redirect()->route('admin.bookings.show', $booking)->with('status', $msg);
    }

    public function status(Request $request, Booking $booking)
    {
        $action = $request->input('action');
        $allowed = self::TRANSITIONS[$booking->status] ?? [];
        abort_unless(isset($allowed[$action]), 422, 'Η ενέργεια δεν επιτρέπεται για αυτή την κατάσταση.');
        [$newStatus, $message] = $allowed[$action];

        $changes = ['status' => $newStatus];
        if ($action === 'cancel') {
            $changes['cancelled_at'] = now();
        }
        $booking->update($changes);
        $booking->log($action, $message, $request->user()->id);

        return back()->with('status', 'Η κατάσταση έγινε: '.Booking::STATUSES[$newStatus].'.');
    }

    public function note(Request $request, Booking $booking)
    {
        $data = $request->validate(['note' => ['required', 'string', 'max:500']]);
        $booking->log('note', $data['note'], $request->user()->id);

        return back()->with('status', 'Η σημείωση προστέθηκε.');
    }

    /** Pre-contract as a printable page. */
    public function contract(Booking $booking)
    {
        return view('contracts.pre-contract', $this->contractData($booking) + ['printable' => true]);
    }

    public function contractPdf(Booking $booking)
    {
        return \App\Support\PreContract::pdf($booking)->download("Vision-{$booking->reference}.pdf");
    }

    public function sendContract(Request $request, Booking $booking)
    {
        $ok = BookingMailer::contract($booking, $request->user()->id);

        return back()->with('status', $ok ? 'Το προσυμβόλαιο στάλθηκε στον πελάτη.' : 'Το προσυμβόλαιο δεν στάλθηκε. Δείτε το ιστορικό.');
    }

    private function contractData(Booking $booking): array
    {
        return \App\Support\PreContract::data($booking);
    }

    private function eur($n): string
    {
        return number_format((float) $n, 2, ',', '.').' €';
    }
}
