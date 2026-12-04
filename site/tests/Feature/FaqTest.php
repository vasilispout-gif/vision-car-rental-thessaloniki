<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Support\Faq;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        putenv('SEED_ADMIN_PASSWORD=Test-12345');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_faq_page_lists_every_question_with_schema_and_links(): void
    {
        Setting::put('insurance_excess', '800 €');
        $html = $this->get('/faqs')->assertOk()
            ->assertSee('<h1 class="disp section-title">Συχνές ερωτήσεις για ενοικίαση αυτοκινήτου στη Θεσσαλονίκη</h1>', false)
            ->assertSee('<link rel="canonical" href="'.url('/faqs').'">', false)
            ->getContent();

        $groups = Faq::groups();
        $this->assertCount(9, $groups);
        $questions = array_merge(...array_column($groups, 'items'));
        $this->assertGreaterThanOrEqual(45, count($questions));
        foreach ($questions as $q) {
            $this->assertStringContainsString('<summary>'.e($q['q']).'</summary>', $html);
        }

        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $faq = json_decode($m[1], true)['@graph'][0];
        $this->assertSame('FAQPage', $faq['@type']);
        $this->assertCount(count($questions), $faq['mainEntity']);

        // Same rules as the terms, filled in from the settings and the fleet.
        $this->assertStringContainsString('δωρεάν και η προκαταβολή επιστρέφεται', $html);
        $this->assertStringContainsString('23 ετών με δίπλωμα τουλάχιστον 2 ετών', $html);
        $this->assertStringContainsString('με απαλλαγή (800 €) ανά συμβάν', $html);
        $this->assertStringContainsString('Γιατί ζητάτε λογαριασμό ρεύματος, νερού ή τηλεφώνου;', $html);
        $this->assertStringNotContainsString('πιστωτική κάρτα στο όνομα', $html);
        $this->assertStringContainsString('Fiat 500 Cabrio, Opel Corsa', $html);   // [ΑΥΤΟΜΑΤΑ]: active automatic cars only
        $this->assertStringNotContainsString('[ΤΗΛΕΦΩΝΟ]', $html);
        $this->assertStringContainsString('<a href="'.url('/c/medium').'">μεσαίο</a>', $html);
        $this->assertStringNotContainsString('crossover-suv', $html);
        $this->assertStringNotContainsString('VIP Van', $html);
        $this->assertStringContainsString('<a href="'.url('/oroi#oros-6').'">όρους ενοικίασης</a>', $html);
        $this->assertStringNotContainsString('](/', $html);
        // Schema answers are plain text.
        $this->assertStringNotContainsString('<a ', json_encode($faq));
        $this->assertStringContainsString('id="faq-q"', $html);   // search box
    }

    public function test_menu_old_address_and_admin_edits(): void
    {
        $this->get('/')->assertSee('<a href="'.route('faq').'">Ερωτήσεις</a>', false);
        $this->get('/c/cars')->assertSee('<a href="'.route('faq').'">Ερωτήσεις</a>', false);
        $this->get('/faq')->assertNotFound();   // no redirects from the Mykonos site

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin)->put('/admin/settings/texts', [
            'faq_el' => "## Γενικά\n\nQ+: Δέχεστε σκύλους;\nΝαι, με κλουβί. Καλέστε στο [ΤΗΛΕΦΩΝΟ].\n\nQ: Δεύτερη;\nΑπάντηση.",
        ])->assertSessionHasNoErrors();

        $this->get('/faqs')->assertSee('Δέχεστε σκύλους;')->assertSee('Δεύτερη;')->assertSee('Καλέστε στο +30');
        $this->get('/')->assertSee('Δέχεστε σκύλους;')->assertDontSee('<summary>Δεύτερη;</summary>', false);
    }
}
