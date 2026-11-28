<?php

use App\Models\Customer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The mobile number is the customer's ID everywhere: one customer per number
     * (country code + number, e.g. 306941234567). Email is no longer unique.
     */
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('phone_key', 20)->nullable()->after('phone');
        });
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->index('email');
        });

        // Existing customers: first record per number keeps it (older duplicates are left for the office to merge).
        $seen = [];
        foreach (Customer::orderBy('id')->get() as $c) {
            $key = Customer::phoneKey($c->phone_prefix, $c->phone);
            if ($key && ! isset($seen[$key])) {
                $seen[$key] = true;
                Customer::whereKey($c->id)->update(['phone_key' => $key]);
            }
        }

        Schema::table('customers', function (Blueprint $table) {
            $table->unique('phone_key');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['phone_key']);
            $table->dropColumn('phone_key');
            $table->dropIndex(['email']);
            $table->unique('email');
        });
    }
};
