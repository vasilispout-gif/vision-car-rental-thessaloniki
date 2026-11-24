<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extra extends Model
{
    protected $guarded = [];

    protected $casts = [
        'vehicle_types' => 'array',
        'price' => 'decimal:2',
        'max_total' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function appliesTo(string $vehicleType): bool
    {
        return in_array($vehicleType, $this->vehicle_types ?? [], true);
    }

    /** Line total for a rental of $days days. Null = on request. */
    public function totalFor(int $days, int $quantity = 1): ?float
    {
        return match ($this->pricing) {
            'free' => 0.0,
            'on_request' => null,
            'flat' => (float) $this->price * $quantity,
            default => min((float) $this->price * $days, (float) ($this->max_total ?? PHP_INT_MAX)) * $quantity,
        };
    }
}
