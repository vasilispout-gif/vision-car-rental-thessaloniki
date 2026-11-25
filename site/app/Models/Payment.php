<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $guarded = [];

    public const METHODS = ['viva' => 'Viva Wallet (link)', 'card' => 'Κάρτα / POS', 'cash' => 'Μετρητά', 'bank' => 'Τραπεζική κατάθεση'];

    public const KINDS = ['deposit' => 'Προκαταβολή', 'balance' => 'Υπόλοιπο', 'full' => 'Ολόκληρο το ποσό'];

    protected $attributes = ['provider' => 'viva', 'currency' => 'EUR', 'status' => 'pending'];

    protected $casts = [
        'amount' => 'decimal:2',
        'sent_at' => 'datetime',
        'paid_at' => 'datetime',
        'payload' => 'array',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
