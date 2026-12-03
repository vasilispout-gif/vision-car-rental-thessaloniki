<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Default address (Thessaloniki; there is no store yet, the owner adds it in the admin) and an empty
     * Google Tag Manager id: the container of the old site is not reused, the new one is set in the admin.
     */
    public function up(): void
    {
        if (blank(Setting::get('address'))) {
            Setting::put('address', 'Θεσσαλονίκη');
        }
        if (Setting::get('gtm_id') === null) {
            Setting::put('gtm_id', '');
        }
    }

    public function down(): void
    {
    }
};
