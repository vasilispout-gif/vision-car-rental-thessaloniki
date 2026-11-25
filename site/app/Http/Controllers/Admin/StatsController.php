<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingExtra;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Revenue and fleet statistics. Revenue = paid, in progress or completed bookings,
 * counted on the pickup date, using the final amount (or the estimate if none was set).
 */
class StatsController extends Controller
{
    public const EARNED = ['paid', 'active', 'completed'];

    public function index(Request $request)
    {
        [$from, $to, $period] = $this->range($request);
        $bookings = $this->bookingsBetween($from, $to);
        $prevFrom = $from->copy()->subYear();
        $prevTo = $to->copy()->subYear();
        $prev = $this->bookingsBetween($prevFrom, $prevTo);

        $earned = $bookings->whereIn('status', self::EARNED);
        $kpis = [
            'revenue' => $this->sum($earned),
            'revenue_prev' => $this->sum($prev->whereIn('status', self::EARNED)),
            'pending' => $this->sum($bookings->where('status', 'payment_sent')),
            'bookings' => $bookings->where('status', '!=', 'cancelled')->count(),
            'bookings_prev' => $prev->where('status', '!=', 'cancelled')->count(),
            'days' => (int) $bookings->where('status', '!=', 'cancelled')->sum('days'),
            'avg' => $earned->count() ? $this->sum($earned) / $earned->count() : null,
            'cancelled' => $bookings->where('status', 'cancelled')->count(),
            'new' => $bookings->where('status', 'new')->count(),
        ];

        // Monthly revenue for the year of the period (and the previous year, for the table)
        $year = $from->year;
        $monthly = collect(range(1, 12))->map(function ($m) use ($year) {
            $s = Carbon::create($year, $m, 1);
            $b = $this->bookingsBetween($s, $s->copy()->endOfMonth());
            $p = $this->bookingsBetween($s->copy()->subYear(), $s->copy()->subYear()->endOfMonth());

            return [
                'month' => $s,
                'revenue' => $this->sum($b->whereIn('status', self::EARNED)),
                'prev' => $this->sum($p->whereIn('status', self::EARNED)),
                'bookings' => $b->where('status', '!=', 'cancelled')->count(),
            ];
        });

        // By vehicle, with utilisation = booked hours / available hours in the period
        $periodHours = max(1, $from->diffInHours($to->copy()->addSecond()));
        $active = $bookings->where('status', '!=', 'cancelled');
        $byVehicle = Vehicle::orderBy('sort_order')->get()->map(function (Vehicle $v) use ($active, $from, $to, $periodHours) {
            $list = $active->where('vehicle_id', $v->id);
            $hours = $list->sum(fn ($b) => max(0, max($b->pickup_at, $from)->diffInHours(min($b->return_at, $to))));
            $earned = $list->whereIn('status', self::EARNED);

            return [
                'vehicle' => $v,
                'bookings' => $list->count(),
                'days' => (int) $list->sum('days'),
                'revenue' => $this->sum($earned),
                'utilisation' => min(100, round($hours / ($periodHours * max(1, $v->units)) * 100)),
            ];
        })->sortByDesc('revenue')->values();

        $bySource = $active->groupBy('source')->map(fn ($list, $src) => [
            'source' => Booking::SOURCES[$src] ?? $src,
            'bookings' => $list->count(),
            'revenue' => $this->sum($list->whereIn('status', self::EARNED)),
        ])->sortByDesc('bookings')->values();

        $extras = BookingExtra::with('extra')->whereIn('booking_id', $earned->pluck('id'))->get()
            ->groupBy('extra_id')->map(fn ($l) => [
                'name' => $l->first()->extra->name_el,
                'qty' => (int) $l->sum('quantity'),
                'bookings' => $l->count(),
                'revenue' => (float) $l->sum('line_total'),
            ])->sortByDesc('qty')->values();

        $topCustomers = $earned->groupBy('customer_id')->map(fn ($l) => [
            'customer' => $l->first()->customer,
            'bookings' => $l->count(),
            'revenue' => $this->sum($l),
        ])->sortByDesc('revenue')->take(8)->values();

        return view('admin.stats', compact('from', 'to', 'period', 'kpis', 'monthly', 'year', 'byVehicle', 'bySource', 'extras', 'topCustomers'));
    }

    /** All bookings of the period as a spreadsheet (for the accountant). */
    public function export(Request $request)
    {
        [$from, $to] = $this->range($request);
        $rows = $this->bookingsBetween($from, $to);
        $filename = 'vision-bookings-'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Κωδικός', 'Κατάσταση', 'Πηγή', 'Παραλαβή', 'Επιστροφή', 'Ημέρες', 'Όχημα', 'Πελάτης', 'Email', 'Κινητό', 'Χώρα', 'Ποσό (€)', 'Εκτίμηση (€)', 'Καταχώρηση'], ';');
            foreach ($rows as $b) {
                fputcsv($out, [
                    $b->reference, Booking::STATUSES[$b->status] ?? $b->status, Booking::SOURCES[$b->source] ?? $b->source,
                    $b->pickup_at->format('d/m/Y H:i'), $b->return_at->format('d/m/Y H:i'), $b->days, $b->vehicle->name,
                    $b->customer->full_name, $b->customer->email, trim($b->customer->phone_prefix.' '.$b->customer->phone), $b->customer->country,
                    $b->amount === null ? '' : number_format($b->amount, 2, ',', ''), $b->estimated_total === null ? '' : number_format($b->estimated_total, 2, ',', ''),
                    $b->created_at->format('d/m/Y H:i'),
                ], ';');
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array{0: Carbon, 1: Carbon, 2: string} */
    private function range(Request $request): array
    {
        $period = $request->query('period', 'year');
        $now = today();
        [$from, $to] = match ($period) {
            'month' => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            'last_month' => [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()],
            'season' => [Carbon::create($now->year, 4, 1), Carbon::create($now->year, 10, 31)->endOfDay()],
            'last_year' => [Carbon::create($now->year - 1, 1, 1), Carbon::create($now->year - 1, 12, 31)->endOfDay()],
            'custom' => [
                Carbon::parse($request->query('from', $now->copy()->startOfMonth()->toDateString()))->startOfDay(),
                Carbon::parse($request->query('to', $now->toDateString()))->endOfDay(),
            ],
            default => [Carbon::create($now->year, 1, 1), Carbon::create($now->year, 12, 31)->endOfDay()],
        };
        if ($to->lt($from)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        return [$from, $to, $period];
    }

    private function bookingsBetween(Carbon $from, Carbon $to): Collection
    {
        return Booking::with(['vehicle', 'customer'])->whereBetween('pickup_at', [$from, $to->copy()->endOfDay()])->orderBy('pickup_at')->get();
    }

    private function sum(Collection $bookings): float
    {
        return (float) $bookings->sum(fn ($b) => (float) ($b->amount ?? $b->estimated_total ?? 0));
    }
}
