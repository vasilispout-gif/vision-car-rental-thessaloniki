<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleUnit extends Model
{
    protected $guarded = [];

    protected $casts = [
        'kteo_until' => 'date',
        'insurance_until' => 'date',
        'service_due_on' => 'date',
        'is_active' => 'boolean',
    ];

    /** Warn this many days (or km) before something is due. */
    public const WARN_DAYS = 30;

    public const WARN_KM = 1000;

    protected static function booted(): void
    {
        // When the office lists the actual cars, the model's unit count follows them.
        $sync = function (VehicleUnit $u) {
            $vehicle = Vehicle::find($u->vehicle_id);
            if ($vehicle && $vehicle->unitsList()->exists()) {
                $vehicle->update(['units' => max(1, $vehicle->unitsList()->where('is_active', true)->count())]);
            }
        };
        static::saved($sync);
        static::deleted($sync);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function label(): string
    {
        return $this->plate ?: 'Χωρίς πινακίδα #'.$this->id;
    }

    /**
     * Upcoming or overdue items for this unit.
     *
     * @return array<int, array{what: string, detail: string, days: ?int, level: string}>
     */
    public function dueItems(): array
    {
        if (! $this->is_active) {
            return [];
        }
        $items = [];
        foreach (['kteo_until' => 'ΚΤΕΟ', 'insurance_until' => 'Ασφάλεια', 'service_due_on' => 'Σέρβις'] as $field => $what) {
            if ($date = $this->$field) {
                $days = (int) today()->diffInDays($date, false);
                if ($days <= self::WARN_DAYS) {
                    $items[] = ['what' => $what, 'detail' => $date->format('d/m/Y'), 'days' => $days, 'level' => $days < 0 ? 'overdue' : ($days <= 7 ? 'soon' : 'upcoming')];
                }
            }
        }
        if ($this->service_due_km && $this->mileage !== null && $this->mileage >= $this->service_due_km - self::WARN_KM) {
            $left = $this->service_due_km - $this->mileage;
            $items[] = ['what' => 'Σέρβις', 'detail' => number_format($this->service_due_km, 0, ',', '.').' km', 'days' => null, 'level' => $left <= 0 ? 'overdue' : 'soon', 'km_left' => $left];
        }

        return $items;
    }

    /** Every due item across the fleet, most urgent first. */
    public static function allDue(): \Illuminate\Support\Collection
    {
        return static::with('vehicle')->where('is_active', true)->get()
            ->flatMap(fn (VehicleUnit $u) => collect($u->dueItems())->map(fn ($i) => $i + ['unit' => $u]))
            ->sortBy(fn ($i) => [$i['level'] === 'overdue' ? 0 : 1, $i['days'] ?? -1])
            ->values();
    }
}
