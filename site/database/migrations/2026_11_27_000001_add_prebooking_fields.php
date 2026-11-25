<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pre-bookings: a booking stays a "προκράτηση" until the deposit is paid.
     * Payments record each amount received (deposit, balance) and how.
     * Customers get the details the pre-contract needs.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('deposit_amount', 10, 2)->nullable()->after('amount');
            $table->timestamp('deposit_requested_at')->nullable()->after('deposit_amount');
            $table->timestamp('contract_sent_at')->nullable()->after('confirmed_at');
        });
        Schema::table('payments', function (Blueprint $table) {
            $table->string('kind', 10)->default('deposit')->after('provider');   // deposit | balance | full
            $table->string('method', 20)->nullable()->after('kind');             // viva | card | cash | bank
            $table->string('note', 190)->nullable()->after('payload');
        });
        Schema::table('customers', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->after('country');
            $table->string('address')->nullable()->after('date_of_birth');
            $table->string('id_number', 40)->nullable()->after('address');        // ID card or passport
            $table->string('licence_number', 40)->nullable()->after('id_number');
            $table->string('licence_country', 60)->nullable()->after('licence_number');
            $table->date('licence_expires_on')->nullable()->after('licence_country');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $t) => $t->dropColumn(['deposit_amount', 'deposit_requested_at', 'contract_sent_at']));
        Schema::table('payments', fn (Blueprint $t) => $t->dropColumn(['kind', 'method', 'note']));
        Schema::table('customers', fn (Blueprint $t) => $t->dropColumn(['date_of_birth', 'address', 'id_number', 'licence_number', 'licence_country', 'licence_expires_on']));
    }
};
