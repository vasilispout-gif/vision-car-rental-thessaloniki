<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Filter groups shown on the site (Αυτοκίνητα, SUV & 4x4, Cabrio, ...)
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->string('name_el', 80);
            $table->string('name_en', 80);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('type', 10);                    // car | atv | moto
            $table->string('name', 120);
            $table->string('label_el', 80)->nullable();    // e.g. "Πολυτελές SUV"
            $table->string('label_en', 80)->nullable();
            $table->unsignedTinyInteger('seats')->default(4);
            $table->unsignedTinyInteger('doors')->nullable();
            $table->unsignedTinyInteger('bags')->nullable();
            $table->char('transmission', 1)->nullable();   // A | M
            $table->string('fuel', 30)->nullable();
            $table->string('licence', 10)->nullable();     // required licence category, e.g. B, A1
            $table->text('description_el')->nullable();
            $table->text('description_en')->nullable();
            $table->decimal('daily_rate', 8, 2)->nullable(); // null = price on request
            $table->unsignedSmallInteger('units')->default(1); // how many of this model the fleet has
            $table->boolean('is_active')->default(true);   // shown on the site
            $table->unsignedSmallInteger('sort_order')->default(0); // smallest to largest
            $table->string('photo_position', 20)->nullable(); // CSS object-position for the main photo crop
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('category_vehicle', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->primary(['category_id', 'vehicle_id']);
        });

        Schema::create('vehicle_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->string('path');                        // relative to public/, e.g. images/fleet/panda-1.jpg
            $table->string('alt')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0); // 0 = main photo
            $table->timestamps();
        });

        // Season prices override daily_rate between two dates (e.g. July–August)
        Schema::create('seasonal_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60)->nullable();        // e.g. "Υψηλή σεζόν"
            $table->date('starts_on');
            $table->date('ends_on');
            $table->decimal('daily_rate', 8, 2);
            $table->timestamps();
            $table->index(['vehicle_id', 'starts_on', 'ends_on']);
        });

        // Days a vehicle cannot be booked (service, owner use, ...)
        Schema::create('vehicle_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('extras', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->string('name_el', 100);
            $table->string('name_en', 100);
            $table->string('description_el')->nullable();
            $table->string('description_en')->nullable();
            $table->string('pricing', 12)->default('per_day'); // per_day | flat | free | on_request
            $table->decimal('price', 8, 2)->nullable();
            $table->decimal('max_total', 8, 2)->nullable();    // cap for per_day extras
            $table->unsignedTinyInteger('max_quantity')->default(1);
            $table->json('vehicle_types');                     // ["car"], ["atv","moto"], ...
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->string('name_el', 100);
            $table->string('name_en', 100);
            $table->string('short_el', 60)->nullable();
            $table->string('short_en', 60)->nullable();
            $table->string('note_el')->nullable();
            $table->string('note_en')->nullable();
            $table->boolean('is_custom')->default(false);      // "Η τοποθεσία σας": customer types an address
            $table->decimal('fee', 8, 2)->default(0);          // delivery fee per trip
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations');
        Schema::dropIfExists('extras');
        Schema::dropIfExists('vehicle_blocks');
        Schema::dropIfExists('seasonal_rates');
        Schema::dropIfExists('vehicle_photos');
        Schema::dropIfExists('category_vehicle');
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('categories');
    }
};
