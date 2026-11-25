<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $guarded = [];

    protected $casts = ['marketing_consent' => 'boolean', 'marketing_consent_at' => 'datetime', 'date_of_birth' => 'date', 'licence_expires_on' => 'date'];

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

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}
