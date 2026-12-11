<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * The Google Business Profile of the Thessaloniki office: the "directions" link on the
 * contact page, and in the schema (hasMap, sameAs) so Google ties the site to the profile.
 * Set only if the admin has not set a link already.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('settings') && blank(Setting::get('google_maps_url'))) {
            Setting::put('google_maps_url', 'https://share.google/3weYuYsowPLOy4ACf');
        }
    }

    public function down(): void
    {
        // Can be changed in admin → Ρυθμίσεις.
    }
};
