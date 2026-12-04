<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\PageUrls;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PageUrlsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        putenv('SEED_ADMIN_PASSWORD=Test-12345');
        $this->seed(DatabaseSeeder::class);
        // The live site's state after the migration: recommended addresses.
        $wanted = [];
        foreach (PageUrls::RECOMMENDED as $page => [$el, $en]) {
            $wanted[$page] = ['el' => $el, 'en' => $en];
        }
        PageUrls::saveAll($wanted);
    }

    private function admin()
    {
        return $this->actingAs(User::where('role', 'admin')->firstOrFail());
    }

    public function test_pages_answer_at_their_seo_addresses_and_old_ones_redirect_once(): void
    {
        $this->get('/mikra-autokinita-thessaloniki')->assertOk()
            ->assertSee('<link rel="canonical" href="'.url('/mikra-autokinita-thessaloniki').'">', false)
            ->assertSee('hreflang="en" href="'.url('/en/small-car-rental-thessaloniki').'"', false)
            ->assertSee('<html lang="el">', false);
        $this->get('/en/small-car-rental-thessaloniki')->assertOk()->assertSee('<html lang="en">', false)
            ->assertSee('hreflang="el" href="'.url('/mikra-autokinita-thessaloniki').'"', false);
        $this->get('/syxnes-erotiseis')->assertOk()->assertSee('Συχνές ερωτήσεις');
        $this->get('/en/faq')->assertOk();
        $this->get('/epikoinonia')->assertOk();
        $this->get('/oroi-enoikiasis')->assertOk();
        $this->get('/en/privacy-policy')->assertOk();

        // Built-in addresses: one 301 to the new one, query string kept.
        $this->get('/c/small?x=1')->assertStatus(301)->assertRedirect(url('/mikra-autokinita-thessaloniki?x=1'));
        $this->get('/en/c/large')->assertStatus(301)->assertRedirect(url('/en/family-car-rental-thessaloniki'));
        $this->get('/faqs')->assertStatus(301)->assertRedirect(url('/syxnes-erotiseis'));
        $this->get('/oroi')->assertStatus(301)->assertRedirect(url('/oroi-enoikiasis'));
        $this->get('/c/cars')->assertStatus(301)->assertRedirect(url('/enoikiasi-autokinitou-thessaloniki'));
        // Mykonos-site addresses are not carried over, and the removed categories have no page.
        $this->get('/vehicles')->assertNotFound();
        $this->get('/en/car-rental-terms')->assertNotFound();
        $this->get('/transfer-mykonos')->assertNotFound();
        $this->get('/c/atv')->assertNotFound();
        $this->get('/den-yparxei')->assertNotFound();
        $this->get('/c/unknown')->assertNotFound();
        // The contact form still posts to its own address.
        $this->post('/contact', [])->assertRedirect();
    }

    public function test_links_menu_sitemap_and_faq_use_the_new_addresses(): void
    {
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('href="'.url('/syxnes-erotiseis').'"', $home);
        $this->assertStringContainsString('href="'.url('/oikogeneiaka-autokinita-thessaloniki').'"', $home);
        $this->assertStringNotContainsString('href="'.url('/c/large').'"', $home);
        $this->assertStringNotContainsString('href="'.url('/faqs').'"', $home);

        $xml = $this->get('/sitemap.xml')->getContent();
        $this->assertStringContainsString('<loc>'.url('/mikra-autokinita-thessaloniki').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.url('/en/small-car-rental-thessaloniki').'</loc>', $xml);
        $this->assertStringNotContainsString('/c/', $xml);

        // FAQ answers written with "/c/medium" follow the page.
        $this->assertStringContainsString('href="'.url('/mesaia-autokinita-thessaloniki').'"', $this->get('/syxnes-erotiseis')->getContent());
        $faq = $this->get('/syxnes-erotiseis')->getContent();
        $this->assertDoesNotMatchRegularExpression('#href="[^"]*/c/[a-z0-9-]+"#', $faq);
    }

    public function test_admin_changes_an_address_and_the_old_one_keeps_working(): void
    {
        $this->get('/admin/urls')->assertRedirect();
        $this->admin()->get('/admin/urls')->assertOk()->assertSee('Links σελίδων')->assertSee('mikra-autokinita-thessaloniki');

        $urls = [];
        foreach (array_keys(PageUrls::pages()) as $page) {
            $urls[$page] = ['el' => PageUrls::custom($page, 'el') ?? '', 'en' => PageUrls::custom($page, 'en') ?? ''];
        }
        $urls['category:small']['el'] = '/Mikra-Autokinita/ ';   // cleaned to "mikra-autokinita"
        $urls['category:luxury-convertible']['en'] = 'cabrio-rental-thessaloniki';
        $this->admin()->put('/admin/urls', ['urls' => $urls])->assertSessionHasNoErrors()->assertSessionHas('status');

        $this->get('/mikra-autokinita')->assertOk();
        $this->get('/mikra-autokinita-thessaloniki')->assertStatus(301)->assertRedirect(url('/mikra-autokinita'));
        $this->get('/c/small')->assertStatus(301)->assertRedirect(url('/mikra-autokinita'));
        $this->get('/en/cabrio-rental-thessaloniki')->assertOk();
        $this->get('/en/luxury-convertible-car-rental-thessaloniki')->assertStatus(301)->assertRedirect(url('/en/cabrio-rental-thessaloniki'));

        // Change again: the first old address now goes straight to the newest (one hop).
        $urls['category:small']['el'] = 'mikra-amaxia-thessaloniki';
        $this->admin()->put('/admin/urls', ['urls' => $urls])->assertSessionHasNoErrors();
        $this->get('/mikra-autokinita-thessaloniki')->assertRedirect(url('/mikra-amaxia-thessaloniki'));
        $this->get('/mikra-autokinita')->assertRedirect(url('/mikra-amaxia-thessaloniki'));
        $this->assertSame(2, (int) DB::table('redirects')->where('from_path', 'mikra-autokinita-thessaloniki')->value('hits'));

        // Going back to an older address works, and its redirect steps aside.
        $urls['category:small']['el'] = 'mikra-autokinita-thessaloniki';
        $this->admin()->put('/admin/urls', ['urls' => $urls])->assertSessionHasNoErrors();
        $this->get('/mikra-autokinita-thessaloniki')->assertOk();
        $this->get('/mikra-amaxia-thessaloniki')->assertRedirect(url('/mikra-autokinita-thessaloniki'));

        // Two pages swap addresses in one save.
        [$urls['category:large']['el'], $urls['category:luxury-convertible']['el']] = [$urls['category:luxury-convertible']['el'], $urls['category:large']['el']];
        $this->admin()->put('/admin/urls', ['urls' => $urls])->assertSessionHasNoErrors();
        $this->get('/oikogeneiaka-autokinita-thessaloniki')->assertOk()->assertSee('Fiat 500 Cabrio</h3>', false)->assertDontSee('Fiat Tipo</h3>', false);

        // Empty = built-in address again.
        $urls['faq']['el'] = '';
        $this->admin()->put('/admin/urls', ['urls' => $urls])->assertSessionHasNoErrors();
        $this->get('/faqs')->assertOk();
        $this->get('/syxnes-erotiseis')->assertStatus(301)->assertRedirect(url('/faqs'));
    }

    public function test_admin_rejects_addresses_that_would_break_the_site(): void
    {
        $base = [];
        foreach (array_keys(PageUrls::pages()) as $page) {
            $base[$page] = ['el' => PageUrls::custom($page, 'el') ?? '', 'en' => PageUrls::custom($page, 'en') ?? ''];
        }
        $cases = [
            ['category:small', 'el', 'admin'],
            ['category:small', 'el', 'images'],
            ['category:small', 'el', 'μικρά'],
            ['category:small', 'el', 'two words'],
            ['category:small', 'el', 'oikogeneiaka-autokinita-thessaloniki'], // another page has it
            ['category:small', 'el', 'enoikiasi-suv-thessaloniki'],      // a hidden category keeps it
            ['category:small', 'el', 'faqs'],                             // built-in address of the FAQ
            ['contact', 'en', 'terms'],
        ];
        foreach ($cases as [$page, $locale, $value]) {
            $urls = $base;
            $urls[$page][$locale] = $value;
            $this->admin()->put('/admin/urls', ['urls' => $urls])->assertSessionHasErrors("urls.$page.$locale");
        }
        $this->get('/mikra-autokinita-thessaloniki')->assertOk();
    }

    public function test_admin_adds_and_removes_a_redirect(): void
    {
        $this->admin()->post('/admin/urls/redirects', ['from_path' => 'https://visionrentacar.gr/Palia-Selida/', 'to_path' => '/c/large', 'code' => '301'])
            ->assertSessionHasNoErrors();
        // Stored against the page's current address.
        $this->get('/palia-selida')->assertStatus(301)->assertRedirect(url('/oikogeneiaka-autokinita-thessaloniki'));

        $this->admin()->post('/admin/urls/redirects', ['from_path' => '/syxnes-erotiseis', 'to_path' => '/', 'code' => '301'])->assertSessionHasErrors('from_path');
        $this->admin()->post('/admin/urls/redirects', ['from_path' => '/loop', 'to_path' => '/loop', 'code' => '301'])->assertSessionHasErrors('to_path');

        $id = DB::table('redirects')->where('from_path', 'palia-selida')->value('id');
        $this->admin()->delete('/admin/urls/redirects/'.$id)->assertSessionHas('status');
        $this->get('/palia-selida')->assertNotFound();
    }

    public function test_slugify_matches_greeklish_rules(): void
    {
        $this->assertSame('enoikiasi-suv-tzip-sti-thessaloniki', PageUrls::slugify('Ενοικίαση SUV (τζιπ) στη Θεσσαλονίκη'));
        $this->assertSame('cabrio-polyteli-avtokinita', PageUrls::slugify('Cabrio & Πολυτελή Αυτοκίνητα'));
    }
}
