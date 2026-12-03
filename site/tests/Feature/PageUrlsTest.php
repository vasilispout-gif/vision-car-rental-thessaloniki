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
        $this->get('/mikra-autokinita-mykonos')->assertOk()
            ->assertSee('<link rel="canonical" href="'.url('/mikra-autokinita-mykonos').'">', false)
            ->assertSee('hreflang="en" href="'.url('/en/small-car-rental-mykonos').'"', false)
            ->assertSee('<html lang="el">', false);
        $this->get('/en/small-car-rental-mykonos')->assertOk()->assertSee('<html lang="en">', false)
            ->assertSee('hreflang="el" href="'.url('/mikra-autokinita-mykonos').'"', false);
        $this->get('/syxnes-erotiseis')->assertOk()->assertSee('Συχνές ερωτήσεις');
        $this->get('/en/faq')->assertOk();
        $this->get('/epikoinonia')->assertOk();
        $this->get('/oroi-enoikiasis')->assertOk();
        $this->get('/en/privacy-policy')->assertOk();

        // Built-in addresses: one 301 to the new one, query string kept.
        $this->get('/c/small?x=1')->assertStatus(301)->assertRedirect(url('/mikra-autokinita-mykonos?x=1'));
        $this->get('/en/c/atv')->assertStatus(301)->assertRedirect(url('/en/atv-quad-rental-mykonos'));
        $this->get('/faqs')->assertStatus(301)->assertRedirect(url('/syxnes-erotiseis'));
        $this->get('/oroi')->assertStatus(301)->assertRedirect(url('/oroi-enoikiasis'));
        // Old-site addresses go straight to the new page, not through the built-in one.
        $this->get('/vehicles')->assertStatus(301)->assertRedirect(url('/enoikiasi-autokinitou-mykonos'));
        $this->get('/en/car-rental-terms')->assertStatus(301)->assertRedirect(url('/en/rental-terms'));
        $this->get('/transfer-mykonos')->assertStatus(302)->assertRedirect(url('/vip-van-mykonos'));
        $this->get('/den-yparxei')->assertNotFound();
        $this->get('/c/unknown')->assertNotFound();
        // The contact form still posts to its own address.
        $this->post('/contact', [])->assertRedirect();
    }

    public function test_links_menu_sitemap_and_faq_use_the_new_addresses(): void
    {
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('href="'.url('/syxnes-erotiseis').'"', $home);
        $this->assertStringContainsString('href="'.url('/enoikiasi-scooter-mykonos').'"', $home);
        $this->assertStringNotContainsString('href="'.url('/c/scooters').'"', $home);
        $this->assertStringNotContainsString('href="'.url('/faqs').'"', $home);

        $xml = $this->get('/sitemap.xml')->getContent();
        $this->assertStringContainsString('<loc>'.url('/mikra-autokinita-mykonos').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.url('/en/small-car-rental-mykonos').'</loc>', $xml);
        $this->assertStringNotContainsString('/c/', $xml);

        // FAQ answers written with "/c/4x4" follow the page.
        $faq = $this->get('/syxnes-erotiseis')->getContent();
        $this->assertDoesNotMatchRegularExpression('#href="[^"]*/c/[a-z0-9-]+"#', $faq);
    }

    public function test_admin_changes_an_address_and_the_old_one_keeps_working(): void
    {
        $this->get('/admin/urls')->assertRedirect();
        $this->admin()->get('/admin/urls')->assertOk()->assertSee('Links σελίδων')->assertSee('mikra-autokinita-mykonos');

        $urls = [];
        foreach (array_keys(PageUrls::pages()) as $page) {
            $urls[$page] = ['el' => PageUrls::custom($page, 'el') ?? '', 'en' => PageUrls::custom($page, 'en') ?? ''];
        }
        $urls['category:small']['el'] = '/Mikra-Autokinita/ ';   // cleaned to "mikra-autokinita"
        $urls['category:atv']['en'] = 'quad-rental-mykonos';
        $this->admin()->put('/admin/urls', ['urls' => $urls])->assertSessionHasNoErrors()->assertSessionHas('status');

        $this->get('/mikra-autokinita')->assertOk();
        $this->get('/mikra-autokinita-mykonos')->assertStatus(301)->assertRedirect(url('/mikra-autokinita'));
        $this->get('/c/small')->assertStatus(301)->assertRedirect(url('/mikra-autokinita'));
        $this->get('/en/quad-rental-mykonos')->assertOk();
        $this->get('/en/atv-quad-rental-mykonos')->assertStatus(301)->assertRedirect(url('/en/quad-rental-mykonos'));

        // Change again: the first old address now goes straight to the newest (one hop).
        $urls['category:small']['el'] = 'mikra-amaxia-mykonos';
        $this->admin()->put('/admin/urls', ['urls' => $urls])->assertSessionHasNoErrors();
        $this->get('/mikra-autokinita-mykonos')->assertRedirect(url('/mikra-amaxia-mykonos'));
        $this->get('/mikra-autokinita')->assertRedirect(url('/mikra-amaxia-mykonos'));
        $this->assertSame(2, (int) DB::table('redirects')->where('from_path', 'mikra-autokinita-mykonos')->value('hits'));

        // Going back to an older address works, and its redirect steps aside.
        $urls['category:small']['el'] = 'mikra-autokinita-mykonos';
        $this->admin()->put('/admin/urls', ['urls' => $urls])->assertSessionHasNoErrors();
        $this->get('/mikra-autokinita-mykonos')->assertOk();
        $this->get('/mikra-amaxia-mykonos')->assertRedirect(url('/mikra-autokinita-mykonos'));

        // Two pages swap addresses in one save.
        [$urls['category:buggies']['el'], $urls['category:scooters']['el']] = [$urls['category:scooters']['el'], $urls['category:buggies']['el']];
        $this->admin()->put('/admin/urls', ['urls' => $urls])->assertSessionHasNoErrors();
        $this->get('/enoikiasi-scooter-mykonos')->assertOk()->assertSee('Buggy');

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
            ['category:small', 'el', 'enoikiasi-atv-gourouna-mykonos'],   // another page has it
            ['category:small', 'el', 'faqs'],                             // built-in address of the FAQ
            ['contact', 'en', 'terms'],
        ];
        foreach ($cases as [$page, $locale, $value]) {
            $urls = $base;
            $urls[$page][$locale] = $value;
            $this->admin()->put('/admin/urls', ['urls' => $urls])->assertSessionHasErrors("urls.$page.$locale");
        }
        $this->get('/mikra-autokinita-mykonos')->assertOk();
    }

    public function test_admin_adds_and_removes_a_redirect(): void
    {
        $this->admin()->post('/admin/urls/redirects', ['from_path' => 'https://visionrentacar.gr/Palia-Selida/', 'to_path' => '/c/atv', 'code' => '301'])
            ->assertSessionHasNoErrors();
        // Stored against the page's current address.
        $this->get('/palia-selida')->assertStatus(301)->assertRedirect(url('/enoikiasi-atv-gourouna-mykonos'));

        $this->admin()->post('/admin/urls/redirects', ['from_path' => '/syxnes-erotiseis', 'to_path' => '/', 'code' => '301'])->assertSessionHasErrors('from_path');
        $this->admin()->post('/admin/urls/redirects', ['from_path' => '/loop', 'to_path' => '/loop', 'code' => '301'])->assertSessionHasErrors('to_path');

        $id = DB::table('redirects')->where('from_path', 'palia-selida')->value('id');
        $this->admin()->delete('/admin/urls/redirects/'.$id)->assertSessionHas('status');
        $this->get('/palia-selida')->assertNotFound();
    }

    public function test_slugify_matches_greeklish_rules(): void
    {
        $this->assertSame('enoikiasi-atv-gourounas-sti-mykono', PageUrls::slugify('Ενοικίαση ATV (γουρούνας) στη Μύκονο'));
        $this->assertSame('cabrio-polyteli-avtokinita', PageUrls::slugify('Cabrio & Πολυτελή Αυτοκίνητα'));
    }
}
