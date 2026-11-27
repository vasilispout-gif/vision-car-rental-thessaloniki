<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Proof of what the customer accepted: each booking keeps the exact terms text
     * (terms_versions), when it was accepted and from which IP address.
     */
    public function up(): void
    {
        Schema::create('terms_versions', function (Blueprint $table) {
            $table->id();
            $table->char('hash', 64)->unique();
            $table->longText('body');
            $table->timestamp('created_at')->nullable();
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('terms_version_id')->nullable()->after('customer_notes')->constrained('terms_versions')->nullOnDelete();
            $table->timestamp('terms_accepted_at')->nullable()->after('terms_version_id');
            $table->string('terms_accepted_ip', 45)->nullable()->after('terms_accepted_at');
        });

        if (blank(Setting::get('terms_el'))) {
            Setting::put('terms_el', file_get_contents(resource_path('legal/terms_el.md')));
        }
    }

    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $t) => $t->dropConstrainedForeignId('terms_version_id'));
        Schema::table('bookings', fn (Blueprint $t) => $t->dropColumn(['terms_accepted_at', 'terms_accepted_ip']));
        Schema::dropIfExists('terms_versions');
    }
};
