<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Price periods shared by the whole fleet (e.g. "Υψηλή σεζόν" 1/7–31/8). */
    public function up(): void
    {
        Schema::create('rate_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->date('starts_on');
            $table->date('ends_on');
            $table->timestamps();
        });
        Schema::table('seasonal_rates', function (Blueprint $table) {
            $table->foreignId('rate_period_id')->nullable()->after('vehicle_id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('seasonal_rates', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rate_period_id');
        });
        Schema::dropIfExists('rate_periods');
    }
};
