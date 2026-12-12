<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * The Meta Pixel (Facebook/Instagram ads) shared by the Vision sites. It loads only after the visitor
 * accepts cookies. Set only if the admin has not set one already; changed in admin → Ρυθμίσεις.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('settings') && Setting::get('meta_pixel_id') === null) {
            Setting::put('meta_pixel_id', '843105239848423');
        }
    }

    public function down(): void
    {
        // Can be changed in admin → Ρυθμίσεις.
    }
};
