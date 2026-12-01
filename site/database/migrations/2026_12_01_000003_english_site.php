<?php

use App\Support\EnglishContent;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** English site (/en): English texts for the category pages, and English content for vehicles, locations, extras. */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('h1_en', 120)->nullable()->after('intro_el');
            $table->string('meta_title_en', 120)->nullable()->after('h1_en');
            $table->string('meta_description_en', 200)->nullable()->after('meta_title_en');
            $table->text('intro_en')->nullable()->after('meta_description_en');
        });

        EnglishContent::apply();
    }

    public function down(): void
    {
        Schema::table('categories', fn (Blueprint $t) => $t->dropColumn(['h1_en', 'meta_title_en', 'meta_description_en', 'intro_en']));
    }
};
