<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** December 2026: the medium and family cars (Citroën C3, Renault Clio, Fiat Tipo) cost 40 € a day + VAT. */
return new class extends Migration
{
    public const RATES = ['c3' => 40, 'clio' => 40, 'tipo' => 40];

    public function up(): void
    {
        foreach (self::RATES as $slug => $rate) {
            DB::table('vehicles')->where('slug', $slug)->update(['daily_rate' => $rate, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        // Prices can be changed in admin → Στόλος.
    }
};
