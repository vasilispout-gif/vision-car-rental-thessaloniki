<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    public const STATUSES = [
        'new' => 'Νέα προκράτηση',
        'payment_sent' => 'Αναμονή προκαταβολής',
        'paid' => 'Επιβεβαιωμένη',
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

    /** Pre-bookings: the vehicle is held, but no deposit yet. */
    public const PRE = ['new', 'payment_sent'];

    /** Confirmed bookings (deposit paid) and their later stages. */
    public const CONFIRMED = ['paid', 'active', 'completed'];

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
        'terms_accepted_at' => 'datetime',
        'contract_sent_at' => 'datetime',
        'deposit_requested_at' => 'datetime',
        'deposit_amount' => 'decimal:2',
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
        return $this->hasMany(BookingEvent::class)->latest('created_at')->latest('id');  // newest first, stable within the same second
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isPre(): bool
    {
        return in_array($this->status, self::PRE, true);
    }

    /** Agreed total: the final amount, or the site estimate until one is set. */
    public function total(): ?float
    {
        $t = $this->amount ?? $this->estimated_total;

        return $t === null ? null : (float) $t;
    }

    /** Money received so far (deposit and any later payments). */
    public function paidTotal(): float
    {
        return (float) $this->payments->where('status', 'paid')->sum('amount');
    }

    /** What the customer still owes, usually paid at pickup. */
    public function balance(): ?float
    {
        $t = $this->total();

        return $t === null ? null : max(0, round($t - $this->paidTotal(), 2));
    }

    /** Deposit to ask for: the one set by the office, or the default percentage of the total. */
    public function suggestedDeposit(): ?float
    {
        if ($this->deposit_amount !== null) {
            return (float) $this->deposit_amount;
        }
        $t = $this->total();
        $pct = (float) (Setting::get('deposit_percent') ?: 30);

        return $t === null ? null : round($t * $pct / 100);
    }

    public function log(string $type, string $message, ?int $userId = null): BookingEvent
    {
        return $this->events()->create(['type' => $type, 'message' => $message, 'user_id' => $userId]);
    }

    /** Reference prefix (setting "booking_prefix"): VTH-##### for Thessaloniki. */
    public static function prefix(): string
    {
        $p = strtoupper((string) Setting::get('booking_prefix'));

        return preg_match('/^[A-Z]{2,5}$/', $p) ? $p : 'VTH';
    }

    /** Next reference in the PREFIX-##### series. */
    public static function nextReference(): string
    {
        $last = static::query()->orderByDesc('id')->value('reference');
        $n = $last && preg_match('/(\d+)$/', $last, $m) ? ((int) $m[1]) + 1 : 24001;

        return self::prefix().'-'.$n;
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

        return $addr ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($addr.', Thessaloniki, Greece') : null;
    }

    /** The exact rental terms the customer accepted with this booking. */
    public function termsVersion(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(TermsVersion::class);
    }
}
