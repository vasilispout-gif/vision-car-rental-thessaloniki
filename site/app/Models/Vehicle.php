<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    /** Vehicle types offered. (The island site also rented 'atv' and 'moto'; Thessaloniki rents cars only.) */
    public const TYPES = ['car' => 'Αυτοκίνητο'];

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

    /** The physical cars of this model (plates, documents). */
    public function unitsList(): HasMany
    {
        return $this->hasMany(VehicleUnit::class)->orderBy('id');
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
        // Compare calendar days, so the last day of a season still counts.
        // When periods overlap, the shortest one wins (e.g. "15 Αυγούστου" inside "Υψηλή σεζόν").
        $day = $date->format('Y-m-d');
        $season = $this->seasonalRates
            ->filter(fn ($r) => $r->starts_on->toDateString() <= $day && $r->ends_on->toDateString() >= $day)
            ->sortBy(fn ($r) => [$r->starts_on->diffInDays($r->ends_on), -$r->starts_on->timestamp])
            ->first();

        $rate = $season?->daily_rate ?? $this->daily_rate;

        return $rate === null ? null : (float) $rate;
    }

    /** True if no unit is free between the two moments (bookings + manual blocks). */
    public function isBookedBetween(\DateTimeInterface $from, \DateTimeInterface $to, ?int $ignoreBookingId = null): bool
    {
        $overlapping = $this->bookings()
            ->whereNotIn('status', ['cancelled'])
            ->when($ignoreBookingId, fn ($q) => $q->whereKeyNot($ignoreBookingId))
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
