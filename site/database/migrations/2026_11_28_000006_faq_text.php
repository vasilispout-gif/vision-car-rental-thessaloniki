<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Frequently asked questions, editable in Ρυθμίσεις (shown on /faqs and the home page). */
    public function up(): void
    {
        if (blank(Setting::get('faq_el'))) {
            Setting::put('faq_el', file_get_contents(resource_path('legal/faq_el.md')));
        }
    }

    public function down(): void
    {
    }
};
