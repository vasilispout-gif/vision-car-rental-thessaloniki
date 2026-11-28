<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Customer history from before the new system: last hotel, last rental date, number of rentals. */
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('hotel', 150)->nullable()->after('address');
            $table->date('last_rental_on')->nullable()->after('hotel');
            $table->unsignedSmallInteger('previous_rentals')->nullable()->after('last_rental_on');
            $table->index('last_rental_on');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex(['last_rental_on']);
            $table->dropColumn(['hotel', 'last_rental_on', 'previous_rentals']);
        });
    }
};
