<?php

namespace App\Support;

use App\Models\Extra;
use App\Models\Location;
use App\Models\Vehicle;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Price estimate for a booking request. Mirrors quote() in public/js/site.js,
 * so the customer sees the same numbers that are stored with the booking.
 */
class Quote
{
    /** Rental days: started 24h periods, with one hour of grace. */
    public static function days(CarbonInterface $from, CarbonInterface $to): int
    {
        $minutes = $from->diffInMinutes($to);

        return max(1, (int) ceil($minutes / 1440 - 0.0417));
    }

    /**
     * @param  Collection<int, array{extra: Extra, quantity: int}>  $extras
     * @return array{days: int, lines: array<int, array{label: string, amount: ?float, extra_id?: int, quantity?: int}>, total: ?float}
     */
    public static function make(Vehicle $vehicle, CarbonInterface $from, CarbonInterface $to, Location $pickup, Location $return, Collection $extras): array
    {
        $days = self::days($from, $to);
        $rate = $vehicle->rateOn($from);
        $lines = [[
            'label' => $rate === null ? "Ενοικίαση {$days} ".self::dw($days) : "{$days} ".self::dw($days).' × '.number_format($rate, 2, ',', '.').' €',
            'amount' => $rate === null ? null : $rate * $days,
        ]];

        if ((float) $pickup->fee > 0) {
            $lines[] = ['label' => 'Παράδοση: '.$pickup->short_el, 'amount' => (float) $pickup->fee];
        }
        if ((float) $return->fee > 0) {
            $lines[] = ['label' => 'Παραλαβή: '.$return->short_el, 'amount' => (float) $return->fee];
        }

        foreach ($extras as ['extra' => $extra, 'quantity' => $qty]) {
            $lines[] = [
                'label' => ($qty > 1 ? "{$qty} × " : '').$extra->name_el,
                'amount' => $extra->totalFor($days, $qty),
                'extra_id' => $extra->id,
                'quantity' => $qty,
            ];
        }

        $onRequest = collect($lines)->contains(fn ($l) => $l['amount'] === null);

        return [
            'days' => $days,
            'lines' => $lines,
            'total' => $onRequest ? null : round(collect($lines)->sum('amount'), 2),
        ];
    }

    private static function dw(int $n): string
    {
        return $n === 1 ? 'ημέρα' : 'ημέρες';
    }
}
