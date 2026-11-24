<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    public const TYPES = ['car' => 'Αυτοκίνητο', 'atv' => 'ATV / Buggy', 'moto' => 'Scooter'];

    protected $guarded = [];

    protected $casts = [
        'daily_rate' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(VehiclePhoto::class)->orderBy('sort_order');
    }

    public function seasonalRates(): HasMany
    {
        return $this->hasMany(SeasonalRate::class);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(VehicleBlock::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }

    /** Daily rate for a given date: a matching season wins over the base rate. Null = on request. */
    public function rateOn(\DateTimeInterface $date): ?float
    {
        $season = $this->seasonalRates
            ->first(fn ($r) => $r->starts_on <= $date && $r->ends_on >= $date);

        $rate = $season?->daily_rate ?? $this->daily_rate;

        return $rate === null ? null : (float) $rate;
    }

    /** True if no unit is free between the two moments (bookings + manual blocks). */
    public function isBookedBetween(\DateTimeInterface $from, \DateTimeInterface $to): bool
    {
        $overlapping = $this->bookings()
            ->whereNotIn('status', ['cancelled'])
            ->where('pickup_at', '<', $to)
            ->where('return_at', '>', $from)
            ->count();

        $blocked = $this->blocks()
            ->where('starts_at', '<', $to)
            ->where('ends_at', '>', $from)
            ->exists();

        return $blocked || $overlapping >= $this->units;
    }
}
