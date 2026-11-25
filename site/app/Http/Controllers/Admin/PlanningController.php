<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\VehicleBlock;
use Carbon\Carbon;
use Illuminate\Http\Request;

/** Fleet calendar and the daily delivery/return schedule. */
class PlanningController extends Controller
{
    public function calendar(Request $request)
    {
        $days = in_array($request->integer('days'), [7, 14, 31], true) ? $request->integer('days') : 14;
        $start = $request->filled('start') ? Carbon::parse($request->query('start'))->startOfDay() : today()->subDay();
        $end = $start->copy()->addDays($days);
        $slots = $days * 2; // half days: 00–12 and 12–24
        $slotOf = fn (Carbon $t) => (int) floor($start->diffInMinutes($t, false) / 720);

        $vehicles = Vehicle::orderBy('sort_order')->get();
        $bookings = Booking::with('customer')->whereNotIn('status', ['cancelled'])
            ->where('pickup_at', '<', $end)->where('return_at', '>', $start)
            ->orderBy('pickup_at')->get()->groupBy('vehicle_id');
        $blocks = VehicleBlock::where('starts_at', '<', $end)->where('ends_at', '>', $start)->get()->groupBy('vehicle_id');

        $rows = $vehicles->map(function (Vehicle $v) use ($bookings, $blocks, $slotOf, $slots) {
            $items = collect();
            foreach ($bookings->get($v->id, collect()) as $b) {
                $items->push(['kind' => 'booking', 'b' => $b, 'from' => $b->pickup_at, 'to' => $b->return_at]);
            }
            foreach ($blocks->get($v->id, collect()) as $bl) {
                $items->push(['kind' => 'block', 'bl' => $bl, 'from' => $bl->starts_at, 'to' => $bl->ends_at]);
            }
            // Lay overlapping items on separate lanes (a vehicle can have more than one unit).
            $laneEnds = [];
            $items = $items->sortBy('from')->values()->map(function ($it) use (&$laneEnds, $slotOf, $slots) {
                $s = max(0, $slotOf($it['from']));
                $e = min($slots, max($s + 1, (int) ceil($slotOf($it['to']->copy()->subSecond()) + 1)));
                $lane = 0;
                while (isset($laneEnds[$lane]) && $laneEnds[$lane] > $s) {
                    $lane++;
                }
                $laneEnds[$lane] = $e;

                return $it + ['s' => $s, 'e' => $e, 'lane' => $lane];
            });

            return ['vehicle' => $v, 'items' => $items, 'lanes' => max(1, count($laneEnds))];
        });

        $dates = collect(range(0, $days - 1))->map(fn ($i) => $start->copy()->addDays($i));

        return view('admin.calendar', compact('rows', 'dates', 'start', 'days', 'slots'));
    }

    public function schedule(Request $request)
    {
        $date = $request->filled('date') ? Carbon::parse($request->query('date'))->startOfDay() : today();
        $with = ['customer', 'vehicle', 'pickupLocation', 'returnLocation', 'extras.extra', 'payments'];

        $pickups = Booking::with($with)->whereNotIn('status', ['cancelled'])
            ->whereBetween('pickup_at', [$date, $date->copy()->endOfDay()])->orderBy('pickup_at')->get();
        $returns = Booking::with($with)->whereNotIn('status', ['cancelled'])
            ->whereBetween('return_at', [$date, $date->copy()->endOfDay()])->orderBy('return_at')->get();

        return view('admin.schedule', compact('date', 'pickups', 'returns'));
    }
}
