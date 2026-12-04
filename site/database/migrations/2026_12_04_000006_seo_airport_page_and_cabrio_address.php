<?php

use App\Support\PageUrls;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * December 2026 (SEO):
 * - New page "Ενοικίαση αυτοκινήτου στο αεροδρόμιο Θεσσαλονίκης" at its search-friendly address.
 * - The cabrio page drops "polytela / luxury" from its address (there are no luxury cars now).
 *   The old addresses keep working with a 301.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('page_urls')) {
            return;
        }
        $wanted = [];
        foreach (['airport', 'category:luxury-convertible'] as $page) {
            [$el, $en] = PageUrls::RECOMMENDED[$page];
            $wanted[$page] = ['el' => $el, 'en' => $en];
        }
        PageUrls::flush();
        PageUrls::saveAll($wanted);
    }

    public function down(): void
    {
        // Addresses can be changed in admin → Links σελίδων.
    }
};
