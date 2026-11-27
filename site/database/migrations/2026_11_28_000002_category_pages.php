<?php

use App\Support\CategoryCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Category pages with the old site's addresses (/c/cars, /c/small, ... /c/scooters):
     * sub-categories under "Αυτοκίνητα", and texts for Google (H1, title, description, intro).
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->after('id')->constrained('categories')->nullOnDelete();
            $table->string('h1_el', 120)->nullable()->after('name_en');
            $table->string('meta_title_el', 120)->nullable()->after('h1_el');
            $table->string('meta_description_el', 200)->nullable()->after('meta_title_el');
            $table->text('intro_el')->nullable()->after('meta_description_el');
        });

        CategoryCatalog::sync();
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_id');
            $table->dropColumn(['h1_el', 'meta_title_el', 'meta_description_el', 'intro_el']);
        });
    }
};
