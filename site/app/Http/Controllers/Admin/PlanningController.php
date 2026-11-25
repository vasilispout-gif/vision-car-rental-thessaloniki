<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

/** The daily delivery/return schedule. */
class PlanningController extends Controller
{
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
