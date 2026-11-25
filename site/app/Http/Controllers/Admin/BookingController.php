<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /** Allowed status changes: current status => [action => [new status, history message]] */
    private const TRANSITIONS = [
        'new' => [
            'confirm' => ['payment_sent', 'Επιβεβαίωση και αποστολή link πληρωμής'],
            'paid_office' => ['paid', 'Πληρώθηκε στο κατάστημα (μετρητά / POS)'],
            'cancel' => ['cancelled', 'Ακύρωση από το γραφείο'],
        ],
        'payment_sent' => [
            'paid' => ['paid', 'Η πληρωμή καταχωρήθηκε'],
            'cancel' => ['cancelled', 'Ακύρωση από το γραφείο'],
        ],
        'paid' => [
            'handover' => ['active', 'Παράδοση οχήματος'],
            'cancel' => ['cancelled', 'Ακύρωση από το γραφείο'],
        ],
        'active' => [
            'return' => ['completed', 'Επιστροφή οχήματος'],
        ],
    ];

    public function index(Request $request)
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q'));
        $when = $request->query('when'); // today | upcoming | past

        $bookings = Booking::query()
            ->with(['customer', 'vehicle', 'pickupLocation', 'returnLocation'])
            ->when($status && isset(Booking::STATUSES[$status]), fn ($b) => $b->where('status', $status))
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

        $kpis = [
            'pickups' => Booking::whereDate('pickup_at', today())->where('status', '!=', 'cancelled')->count(),
            'returns' => Booking::whereDate('return_at', today())->where('status', '!=', 'cancelled')->count(),
            'new' => Booking::where('status', 'new')->count(),
            'payment_sent' => Booking::where('status', 'payment_sent')->count(),
        ];

        $counts = Booking::select('status', DB::raw('count(*) as n'))->groupBy('status')->pluck('n', 'status');

        return view('admin.bookings.index', compact('bookings', 'kpis', 'counts', 'status', 'q', 'when'));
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
        $data = $request->validate(['amount' => ['required', 'numeric', 'min:1', 'max:100000']]);
        $booking->update(['amount' => $data['amount']]);
        $booking->log('amount', 'Ορίστηκε ποσό '.number_format($data['amount'], 2, ',', '.').' €', $request->user()->id);

        return back()->with('status', 'Το ποσό αποθηκεύτηκε.');
    }

    public function status(Request $request, Booking $booking)
    {
        $action = $request->input('action');
        $allowed = self::TRANSITIONS[$booking->status] ?? [];
        abort_unless(isset($allowed[$action]), 422, 'Η ενέργεια δεν επιτρέπεται για αυτή την κατάσταση.');

        if (in_array($action, ['confirm', 'paid_office'], true) && ! $booking->amount) {
            return back()->withErrors(['amount' => 'Ορίστε πρώτα το ποσό πληρωμής.']);
        }

        [$newStatus, $message] = $allowed[$action];

        DB::transaction(function () use ($booking, $action, $newStatus, $message, $request) {
            $changes = ['status' => $newStatus];
            if ($action === 'confirm') {
                $changes['confirmed_at'] = now();
                // Viva Wallet order is created here in the next step; for now record the pending payment.
                $booking->payments()->create(['amount' => $booking->amount, 'sent_at' => now()]);
            }
            if ($action === 'paid_office') {
                $changes['confirmed_at'] = now();
                $booking->payments()->create(['provider' => 'office', 'amount' => $booking->amount, 'status' => 'paid', 'paid_at' => now()]);
            }
            if ($action === 'paid') {
                $booking->payments()->where('status', 'pending')->latest()->first()?->update(['status' => 'paid', 'paid_at' => now()]);
            }
            if ($action === 'cancel') {
                $changes['cancelled_at'] = now();
            }
            $booking->update($changes);
            $booking->log($action, $message, $request->user()->id);
        });

        return back()->with('status', 'Η κράτηση ενημερώθηκε: '.Booking::STATUSES[$newStatus].'.');
    }

    public function note(Request $request, Booking $booking)
    {
        $data = $request->validate(['note' => ['required', 'string', 'max:500']]);
        $booking->log('note', $data['note'], $request->user()->id);

        return back()->with('status', 'Η σημείωση προστέθηκε.');
    }
}
