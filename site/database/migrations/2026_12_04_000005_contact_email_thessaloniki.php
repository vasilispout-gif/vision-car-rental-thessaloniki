<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

/**
 * December 2026: the Thessaloniki email. Shown on the site and used for the notices of new
 * bookings and contact messages (it replaces the Mykonos address).
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['email', 'notify_email'] as $key) {
            Setting::put($key, 'visioncarsrental@gmail.com');
        }
    }

    public function down(): void
    {
        // Can be changed in admin → Ρυθμίσεις.
    }
};
