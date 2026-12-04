<?php

use App\Models\Category;
use App\Support\CategoryCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * December 2026: the Opel Corsa and the manual Fiat 500 Cabrio leave the fleet
 * (the automatic Fiat 500 Cabrio stays).
 *
 * - Made inactive, not deleted (old bookings point to them), and taken out of the categories.
 * - Category texts that still mention the Corsa or a manual Fiat 500 are replaced;
 *   texts written differently in the admin are left alone.
 *
 * Safe to run again.
 */
return new class extends Migration
{
    private const REMOVED = ['corsa', 'fiat500'];

    private const OUTDATED = '/\bCorsa\b|χειροκίνητο ή αυτόματο κιβώτιο|manual or automatic gearbox/iu';

    /** Only these categories mention the two cars. */
    private const CATEGORIES = ['medium', 'luxury-convertible'];

    public function up(): void
    {
        DB::table('vehicles')->whereIn('slug', self::REMOVED)->where('is_active', true)->update(['is_active' => false, 'updated_at' => now()]);

        if (! Category::exists()) {
            return;
        }
        CategoryCatalog::sync();

        $all = CategoryCatalog::all();
        $english = CategoryCatalog::english();
        foreach (self::CATEGORIES as $slug) {
            if (! ($c = Category::where('slug', $slug)->first())) {
                continue;
            }
            [, , , $h1, $title, $desc, $intro] = $all[$slug];
            $new = ['h1_el' => $h1, 'meta_title_el' => $title, 'meta_description_el' => $desc, 'intro_el' => $intro]
                + array_combine(['h1_en', 'meta_title_en', 'meta_description_en', 'intro_en'], $english[$slug]);
            foreach ($new as $field => $text) {
                if (blank($c->{$field}) || preg_match(self::OUTDATED, (string) $c->{$field})) {
                    $c->{$field} = $text;
                }
            }
            $c->save();
        }
    }

    public function down(): void
    {
        // The vehicles can be made active again in admin → Στόλος.
    }
};
