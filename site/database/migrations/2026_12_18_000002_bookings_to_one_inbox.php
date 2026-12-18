<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

/**
 * December 2026: new bookings and contact messages of all stores go to one inbox,
 * with the store first in the subject. The email shown on the site does not change.
 */
return new class extends Migration
{
    public function up(): void
    {
        Setting::put('notify_email', 'visionmykonos@gmail.com');
    }

    public function down(): void
    {
        // Can be changed in admin → Ρυθμίσεις.
    }
};
