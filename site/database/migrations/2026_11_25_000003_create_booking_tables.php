<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Πελατολόγιο: one row per email, built automatically from bookings (no customer accounts)
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('email')->nullable()->unique(); // phone/office bookings may have no email
            $table->string('phone_prefix', 8)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('country', 80)->nullable();
            $table->string('locale', 5)->default('el');
            $table->boolean('marketing_consent')->default(false);
            $table->timestamp('marketing_consent_at')->nullable();
            $table->text('notes')->nullable();              // internal notes by the office
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();      // e.g. VTH-24186
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('vehicle_id')->constrained()->restrictOnDelete();

            $table->foreignId('pickup_location_id')->constrained('locations')->restrictOnDelete();
            $table->string('pickup_address')->nullable();   // when the location is "Η τοποθεσία σας"
            $table->string('pickup_place_id')->nullable();  // Google Maps place id
            $table->decimal('pickup_lat', 10, 7)->nullable();
            $table->decimal('pickup_lng', 10, 7)->nullable();

            $table->foreignId('return_location_id')->constrained('locations')->restrictOnDelete();
            $table->string('return_address')->nullable();
            $table->string('return_place_id')->nullable();
            $table->decimal('return_lat', 10, 7)->nullable();
            $table->decimal('return_lng', 10, 7)->nullable();

            $table->dateTime('pickup_at');
            $table->dateTime('return_at');
            $table->unsignedSmallInteger('days');
            $table->string('travel_ref', 60)->nullable();   // flight, train, bus or ferry
            $table->text('customer_notes')->nullable();

            // new -> payment_sent -> paid -> active -> completed, or cancelled
            $table->string('status', 20)->default('new');
            $table->decimal('estimated_total', 10, 2)->nullable(); // computed on the site; null if any item is on request
            $table->decimal('amount', 10, 2)->nullable();          // final amount set by the office
            $table->char('currency', 3)->default('EUR');
            $table->string('locale', 5)->default('el');
            $table->string('source', 20)->default('website');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['vehicle_id', 'pickup_at', 'return_at']);
            $table->index(['status', 'pickup_at']);
        });

        Schema::create('booking_extras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('extra_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('quantity')->default(1);
            $table->decimal('line_total', 10, 2)->nullable(); // null = on request
            $table->timestamps();
        });

        // Ιστορικό κράτησης (created, link sent, paid, handed over, ...)
        Schema::create('booking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 30);
            $table->string('message');
            $table->timestamp('created_at')->useCurrent();
        });

        // Viva Wallet payment orders (Smart Checkout)
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('provider', 20)->default('viva');
            $table->string('order_code', 40)->nullable()->unique();
            $table->string('transaction_id', 60)->nullable();
            $table->decimal('amount', 10, 2);
            $table->char('currency', 3)->default('EUR');
            $table->string('status', 20)->default('pending'); // pending | paid | failed | expired | refunded
            $table->string('checkout_url')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->json('payload')->nullable();              // last webhook body, for support
            $table->timestamps();
        });

        // Business details editable from the admin (phone, email, address, ...)
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 60)->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('booking_events');
        Schema::dropIfExists('booking_extras');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('customers');
    }
};
