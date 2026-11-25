<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Each physical car/ATV/scooter of a model: plate, mileage and document dates. */
    public function up(): void
    {
        Schema::create('vehicle_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->string('plate', 15)->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('color', 40)->nullable();
            $table->string('vin', 30)->nullable();
            $table->unsignedInteger('mileage')->nullable();          // km, as last recorded
            $table->date('kteo_until')->nullable();                   // ΚΤΕΟ valid until
            $table->date('insurance_until')->nullable();
            $table->string('insurance_company', 80)->nullable();
            $table->date('service_due_on')->nullable();               // next service by date
            $table->unsignedInteger('service_due_km')->nullable();    // next service by km
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_units');
    }
};
