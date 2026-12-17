<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

/**
 * December 2026: the office address is Kassandrou 60 (not 91), as in the Google Business Profile.
 * Only the old value is replaced, so an address already changed in admin → Ρυθμίσεις stays as it is.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['address' => ['Κασσάνδρου 91', 'Κασσάνδρου 60'], 'address_en' => ['Kassandrou 91', 'Kassandrou 60']] as $key => [$old, $new]) {
            $value = (string) Setting::get($key);
            if (str_contains($value, $old)) {
                Setting::put($key, str_replace($old, $new, $value));
            }
        }
    }

    public function down(): void
    {
        // The address can be changed in admin → Ρυθμίσεις.
    }
};
