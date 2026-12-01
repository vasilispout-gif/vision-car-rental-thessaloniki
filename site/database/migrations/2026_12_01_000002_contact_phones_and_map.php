<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Main phone is now the Mykonos number; the old one becomes the second phone. Store position for the map. */
    public function up(): void
    {
        if (in_array(Setting::get('phone'), [null, '', '+30 698 297 2504'], true)) {
            Setting::put('phone', '+30 698 089 8150');
        }
        if (blank(Setting::get('phone2'))) {
            Setting::put('phone2', '+30 698 297 2504');
        }
        if (blank(Setting::get('map_lat'))) {
            Setting::put('map_lat', '37.4245');
            Setting::put('map_lng', '25.3216');
        }
    }

    public function down(): void
    {
    }
};
