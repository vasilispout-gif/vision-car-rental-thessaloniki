<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RatePeriod;
use App\Models\SeasonalRate;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Price list: base price and one price per period for every vehicle, on one screen. */
class PricingController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->integer('year') ?: (int) date('Y');
        $periods = RatePeriod::whereYear('ends_on', '>=', $year)->whereYear('starts_on', '<=', $year)->orderBy('starts_on')->get();
        $vehicles = Vehicle::with('seasonalRates')->orderBy('sort_order')->get();
        $rates = SeasonalRate::whereIn('rate_period_id', $periods->pluck('id'))->get()
            ->groupBy('vehicle_id')->map(fn ($r) => $r->pluck('daily_rate', 'rate_period_id'));

        // Price check for one day
        $checkDate = $request->filled('date') ? Carbon::parse($request->query('date')) : null;
        $check = $checkDate ? $vehicles->mapWithKeys(fn (Vehicle $v) => [$v->id => $v->rateOn($checkDate)]) : null;
        $activePeriods = $checkDate ? $periods->filter(fn ($p) => $p->starts_on->lte($checkDate) && $p->ends_on->gte($checkDate)) : collect();

        $overlaps = [];
        foreach ($periods as $i => $a) {
            foreach ($periods->slice($i + 1) as $b) {
                if ($a->starts_on->lte($b->ends_on) && $b->starts_on->lte($a->ends_on)) {
                    $overlaps[] = [$a, $b];
                }
            }
        }

        $years = RatePeriod::pluck('starts_on')->map(fn ($d) => (int) $d->year)->push((int) date('Y'), (int) date('Y') + 1, $year)->unique()->sort()->values();

        return view('admin.pricing', compact('year', 'years', 'periods', 'vehicles', 'rates', 'checkDate', 'check', 'activePeriods', 'overlaps'));
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'base' => ['array'], 'base.*' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'rates' => ['array'], 'rates.*' => ['array'], 'rates.*.*' => ['nullable', 'numeric', 'min:0', 'max:100000'],
        ], ['*.numeric' => 'Οι τιμές πρέπει να είναι αριθμοί.']);

        $periods = RatePeriod::all()->keyBy('id');
        $changed = 0;
        DB::transaction(function () use ($data, $periods, &$changed) {
            foreach ($data['base'] ?? [] as $vehicleId => $price) {
                $changed += Vehicle::whereKey($vehicleId)->update(['daily_rate' => $price === null || $price === '' ? null : $price]);
            }
            foreach ($data['rates'] ?? [] as $vehicleId => $byPeriod) {
                foreach ($byPeriod as $periodId => $price) {
                    $period = $periods->get($periodId);
                    if (! $period) {
                        continue;
                    }
                    $existing = SeasonalRate::where('vehicle_id', $vehicleId)->where('rate_period_id', $periodId)->first();
                    if ($price === null || $price === '') {
                        $existing?->delete();
                    } else {
                        SeasonalRate::updateOrCreate(['vehicle_id' => $vehicleId, 'rate_period_id' => $periodId], [
                            'name' => $period->name, 'starts_on' => $period->starts_on, 'ends_on' => $period->ends_on, 'daily_rate' => $price,
                        ]);
                    }
                }
            }
        });

        return back()->with('status', 'Ο τιμοκατάλογος αποθηκεύτηκε.');
    }

    public function storePeriod(Request $request)
    {
        $data = $this->periodData($request);
        $period = RatePeriod::create($data);

        // Optionally fill the new column: copy another period, or base price ± percent.
        $vehicles = Vehicle::all();
        if ($request->filled('copy_from') && ($src = RatePeriod::find($request->integer('copy_from')))) {
            foreach ($src->rates as $r) {
                $this->setRate($r->vehicle_id, $period, (float) $r->daily_rate);
            }
        } elseif ($request->filled('percent')) {
            $pct = (float) $request->input('percent');
            foreach ($vehicles->whereNotNull('daily_rate') as $v) {
                $this->setRate($v->id, $period, round($v->daily_rate * (1 + $pct / 100)));
            }
        }

        return redirect()->route('admin.pricing.index', ['year' => $period->starts_on->year])->with('status', "Η περίοδος «{$period->name}» προστέθηκε.");
    }

    public function updatePeriod(Request $request, RatePeriod $period)
    {
        $period->update($this->periodData($request));
        $period->rates()->update(['name' => $period->name, 'starts_on' => $period->starts_on, 'ends_on' => $period->ends_on]);

        if ($request->filled('adjust')) {
            $pct = (float) $request->input('adjust');
            foreach ($period->rates as $r) {
                $r->update(['daily_rate' => round($r->daily_rate * (1 + $pct / 100))]);
            }
        }

        return back()->with('status', "Η περίοδος «{$period->name}» ενημερώθηκε.");
    }

    public function deletePeriod(RatePeriod $period)
    {
        $name = $period->name;
        $period->delete(); // its prices go with it

        return back()->with('status', "Η περίοδος «{$name}» και οι τιμές της διαγράφηκαν.");
    }

    private function setRate(int $vehicleId, RatePeriod $period, float $price): void
    {
        SeasonalRate::updateOrCreate(['vehicle_id' => $vehicleId, 'rate_period_id' => $period->id], [
            'name' => $period->name, 'starts_on' => $period->starts_on, 'ends_on' => $period->ends_on, 'daily_rate' => $price,
        ]);
    }

    private function periodData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after_or_equal:starts_on'],
            'copy_from' => ['nullable', 'exists:rate_periods,id'],
            'percent' => ['nullable', 'numeric', 'min:-90', 'max:500'],
            'adjust' => ['nullable', 'numeric', 'min:-90', 'max:500'],
        ], ['ends_on.after_or_equal' => 'Η λήξη πρέπει να είναι μετά την έναρξη.']);

        return ['name' => $data['name'], 'starts_on' => $data['starts_on'], 'ends_on' => $data['ends_on']];
    }
}
