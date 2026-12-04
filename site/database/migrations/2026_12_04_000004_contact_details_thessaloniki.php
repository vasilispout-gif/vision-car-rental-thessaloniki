<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

/**
 * December 2026: the contact details of the Thessaloniki office.
 * One phone number for calls and WhatsApp, the address on Kassandrou street and the contact person.
 * Asked for by the owner, so the old values (the Mykonos numbers) are replaced.
 */
return new class extends Migration
{
    public const SETTINGS = [
        'phone' => '+30 698 680 9371',
        'phone2' => '',
        'whatsapp' => '306986809371',
        'address' => 'Κασσάνδρου 91, 546 33 Θεσσαλονίκη',
        'address_en' => 'Kassandrou 91, 546 33 Thessaloniki, Greece',
        'address_note' => 'Δίπλα στην εκκλησία του «Αγίου Δημητρίου»',
        'address_note_en' => 'Next to the church of «Agios Dimitrios»',
        'contact_person' => 'Γιώργος',
        'contact_person_en' => 'Giorgos',
        'map_lat' => '40.6406',
        'map_lng' => '22.9479',
        'google_maps_url' => '',
    ];

    public function up(): void
    {
        foreach (self::SETTINGS as $key => $value) {
            Setting::put($key, $value);
        }
    }

    public function down(): void
    {
        // The details can be changed in admin → Ρυθμίσεις.
    }
};
