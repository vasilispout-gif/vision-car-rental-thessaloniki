<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Main phone (24/7) and second phone. Map position: the centre of Thessaloniki until a store address exists. */
    public function up(): void
    {
        if (in_array(Setting::get('phone'), [null, '', '+30 698 297 2504'], true)) {
            Setting::put('phone', '+30 698 089 8150');
        }
        if (blank(Setting::get('phone2'))) {
            Setting::put('phone2', '+30 698 297 2504');
        }
        if (blank(Setting::get('map_lat'))) {
            Setting::put('map_lat', '40.6401');
            Setting::put('map_lng', '22.9444');
        }
    }

    public function down(): void
    {
    }
};
