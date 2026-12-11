<?php

use App\Support\PageUrls;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * December 2026 (SEO): new pages "Ενοικίαση αυτοκινήτου χωρίς πιστωτική κάρτα"
 * and "Ενοικίαση αυτοκινήτου για Χαλκιδική", at their search-friendly addresses.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('page_urls')) {
            return;
        }
        $wanted = [];
        foreach (['nocard', 'chalkidiki'] as $page) {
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
