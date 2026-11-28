<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $guarded = [];

    protected $casts = ['marketing_consent' => 'boolean', 'marketing_consent_at' => 'datetime', 'date_of_birth' => 'date', 'licence_expires_on' => 'date', 'last_rental_on' => 'date', 'previous_rentals' => 'integer'];

    /** Details the pre-contract needs that the customer has not given yet. */
    public function missingForContract(): array
    {
        return array_keys(array_filter([
            'Ημερομηνία γέννησης' => ! $this->date_of_birth,
            'Αρ. ταυτότητας / διαβατηρίου' => ! $this->id_number,
            'Αρ. διπλώματος' => ! $this->licence_number,
            'Διεύθυνση' => ! $this->address,
        ]));
    }

    /**
     * The customer's ID: the mobile number with country code, digits only ("+30 694 123 4567" → "306941234567").
     * "0030…", "+30…" and a Greek 10-digit number without code all give the same key.
     */
    public static function phoneKey(?string $prefix, ?string $phone): ?string
    {
        if (trim((string) $phone) === '') {
            return null;
        }
        [$pre, $number] = \App\Support\CustomerImporter::phone((string) $phone, $prefix);
        $digits = preg_replace('/\D/', '', (string) $pre).preg_replace('/\D/', '', $number);

        return strlen($digits) >= 6 ? substr($digits, 0, 20) : null;
    }

    /** Find the customer by mobile; an older record with the same email and no mobile is the same person. */
    public static function identify(?string $prefix, ?string $phone, ?string $email = null): ?self
    {
        if ($key = self::phoneKey($prefix, $phone)) {
            if ($c = self::where('phone_key', $key)->first()) {
                return $c;
            }
        }
        $email = $email ? mb_strtolower(trim($email)) : null;

        return $email ? self::where('email', $email)->whereNull('phone_key')->first() : null;
    }

    protected static function booted(): void
    {
        static::saving(function (Customer $c) {
            if ($c->isDirty(['phone', 'phone_prefix']) || ! $c->exists) {
                if ($c->phone) {
                    [$pre, $number] = \App\Support\CustomerImporter::phone((string) $c->phone, $c->phone_prefix);
                    $c->phone_prefix = $pre ?: $c->phone_prefix;
                }
                $c->phone_key = self::phoneKey($c->phone_prefix, $c->phone);
            }
        });
    }

    /** Latest rental: the newest booking in the system or the date from the old customer list. */
    public function lastRental(): ?\Carbon\Carbon
    {
        $fromBookings = $this->last_pickup ?? $this->bookings()->max('pickup_at');
        $dates = array_filter([$fromBookings ? \Carbon\Carbon::parse($fromBookings) : null, $this->last_rental_on]);

        return $dates ? max($dates) : null;
    }

    /** Rentals before the new system plus bookings in it (cancelled ones not counted). */
    public function totalRentals(): int
    {
        $count = $this->bookings_count ?? $this->bookings()->where('status', '!=', 'cancelled')->count();

        return (int) $this->previous_rentals + (int) $count;
    }

    /** How the ID is shown: "+30 6941234567". */
    public function getPhoneIdAttribute(): string
    {
        return trim(($this->phone_prefix ?: '').' '.$this->phone);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}
