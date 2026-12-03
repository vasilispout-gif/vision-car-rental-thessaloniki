<?php

namespace Tests;

use App\Support\PageUrls;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    /**
     * Tests start from the built-in page addresses (/faqs, /c/small, ...). The migration gives a live
     * site the recommended SEO addresses; PageUrlsTest covers those.
     */
    protected function setUpTraits()
    {
        $uses = parent::setUpTraits();
        PageUrls::flush();
        if (Schema::hasTable('page_urls')) {
            DB::table('page_urls')->delete();
            PageUrls::flush();
            // Redirects that point at a recommended address go back to the built-in one.
            foreach (PageUrls::RECOMMENDED as $page => [$el, $en]) {
                foreach (['' => $el, 'en/' => $en] as $prefix => $path) {
                    DB::table('redirects')->where('to_path', '/'.$prefix.$path)
                        ->update(['to_path' => '/'.$prefix.PageUrls::builtIn($page, $prefix ? 'en' : 'el')]);
                }
            }
        }

        return $uses;
    }
}
