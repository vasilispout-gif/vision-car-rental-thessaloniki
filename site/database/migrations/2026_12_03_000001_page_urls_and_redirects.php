<?php

use App\Support\PageUrls;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Editable page addresses ("Links σελίδων" in the admin) and 301 redirects.
 * On a site that already has its categories, the recommended SEO addresses are applied;
 * the built-in addresses (/c/small, /faqs, ...) keep working with a 301 to the new ones.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_urls', function (Blueprint $table) {
            $table->id();
            $table->string('page', 120);       // "faq", "contact", "terms", "privacy", "category:{slug}"
            $table->string('locale', 2);
            $table->string('path', 80);        // without /en, e.g. "mikra-autokinita-mykonos"
            $table->timestamps();
            $table->unique(['page', 'locale']);
            $table->unique(['locale', 'path']);
        });

        Schema::create('redirects', function (Blueprint $table) {
            $table->id();
            $table->string('from_path', 191)->unique();   // without the first "/", e.g. "en/vehicles"
            $table->string('to_path', 500);               // "/c/cars", "/#services" or a full https:// address
            $table->unsignedSmallInteger('code')->default(301);
            $table->unsignedInteger('hits')->default(0);
            $table->timestamp('last_hit_at')->nullable();
            $table->string('note', 120)->nullable();
            $table->timestamps();
        });

        // Addresses of the old visionrentacar.gr (were in routes/web.php), now editable in the admin.
        $old = [
            'vehicles' => ['/c/cars', 301], 'el' => ['/', 301], 'epikoinonia' => ['/contact', 301], 'faq' => ['/faqs', 301],
            'our-company' => ['/#about', 301], 'extras' => ['/#services', 301],
            'terms' => ['/oroi', 301], 'car-rental-terms' => ['/oroi', 301], 'cancellation-policy' => ['/oroi', 301],
            'payment-methods' => ['/oroi', 301], 'transactions-security' => ['/oroi', 301], 'privacy' => ['/aporrito', 301],
            'transfer-mykonos' => ['/c/vip-van', 302], 'tour-mykonos' => ['/c/vip-van', 302],
            'en/vehicles' => ['/en/c/cars', 301], 'en/faq' => ['/en/faqs', 301], 'en/car-rental-terms' => ['/en/terms', 301],
            'en/cancellation-policy' => ['/en/terms', 301],
        ];
        $now = now();
        foreach ($old as $from => [$to, $code]) {
            DB::table('redirects')->insert(['from_path' => $from, 'to_path' => $to, 'code' => $code, 'note' => 'Παλιό site', 'created_at' => $now, 'updated_at' => $now]);
        }

        // Live site: apply the recommended addresses (a fresh install keeps the built-in ones).
        $slugs = DB::table('categories')->pluck('slug')->all();
        if ($slugs) {
            foreach (PageUrls::RECOMMENDED as $page => [$el, $en]) {
                if (str_starts_with($page, 'category:') && ! in_array(substr($page, 9), $slugs, true)) {
                    continue;
                }
                foreach (['el' => $el, 'en' => $en] as $locale => $path) {
                    DB::table('page_urls')->insert(['page' => $page, 'locale' => $locale, 'path' => $path, 'created_at' => $now, 'updated_at' => $now]);
                }
            }
            PageUrls::tidyRedirects();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('redirects');
        Schema::dropIfExists('page_urls');
    }
};
