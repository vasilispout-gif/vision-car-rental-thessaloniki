<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    public const STATUSES = [
        'new' => 'Νέα',
        'payment_sent' => 'Αναμονή πληρωμής',
        'paid' => 'Πληρωμένη',
        'active' => 'Σε εξέλιξη',
        'completed' => 'Ολοκληρώθηκε',
        'cancelled' => 'Ακυρώθηκε',
    ];

    /** Where a booking came from. */
    public const SOURCES = [
        'website' => 'Site',
        'phone' => 'Τηλέφωνο',
        'whatsapp' => 'WhatsApp',
        'office' => 'Κατάστημα',
        'email' => 'Email',
        'partner' => 'Συνεργάτης / ξενοδοχείο',
    ];

    /** Bookings that can still be changed from the admin. */
    public const EDITABLE = ['new', 'payment_sent', 'paid', 'active'];

    protected $guarded = [];

    protected $attributes = [
        'status' => 'new',
        'currency' => 'EUR',
        'locale' => 'el',
        'source' => 'website',
    ];

    protected $casts = [
        'pickup_at' => 'datetime',
        'return_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'estimated_total' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function pickupLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'pickup_location_id');
    }

    public function returnLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'return_location_id');
    }

    public function extras(): HasMany
    {
        return $this->hasMany(BookingExtra::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(BookingEvent::class)->latest('created_at');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function log(string $type, string $message, ?int $userId = null): BookingEvent
    {
        return $this->events()->create(['type' => $type, 'message' => $message, 'user_id' => $userId]);
    }

    /** Next reference in the VSN-##### series. */
    public static function nextReference(): string
    {
        $last = static::query()->orderByDesc('id')->value('reference');
        $n = $last ? ((int) substr($last, 4)) + 1 : 24001;

        return 'VSN-'.$n;
    }

    public function placeLabel(string $which): string
    {
        $loc = $which === 'pickup' ? $this->pickupLocation : $this->returnLocation;
        $addr = $which === 'pickup' ? $this->pickup_address : $this->return_address;

        return $loc?->is_custom && $addr ? $addr : ($loc?->name_el ?? '—');
    }

    public function mapsUrl(string $which): ?string
    {
        $addr = $which === 'pickup' ? $this->pickup_address : $this->return_address;
        $lat = $which === 'pickup' ? $this->pickup_lat : $this->return_lat;
        $lng = $which === 'pickup' ? $this->pickup_lng : $this->return_lng;
        if ($lat && $lng) {
            return "https://www.google.com/maps/search/?api=1&query={$lat},{$lng}";
        }

        return $addr ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($addr.', Mykonos, Greece') : null;
    }
}
