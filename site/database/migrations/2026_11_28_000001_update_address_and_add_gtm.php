<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Full address with postcode (same as on Google Maps) and the Google Tag Manager id of the old site. */
    public function up(): void
    {
        if (in_array(Setting::get('address'), [null, '', 'Ορνός, Μύκονος'], true)) {
            Setting::put('address', 'Ορνός, 84600 Μύκονος');
        }
        if (Setting::get('gtm_id') === null) {
            Setting::put('gtm_id', 'GTM-NK8WZSWF');
        }
    }

    public function down(): void
    {
    }
};
