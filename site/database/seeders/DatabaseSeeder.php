<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(FleetSeeder::class);

        $settings = [
            'business_name' => 'Vision Car Rentals Thessaloniki',
            'phone' => '+30 698 680 9371',      // the only number: calls and WhatsApp, 24/7
            'whatsapp' => '306986809371',
            'email' => 'visioncarsrental@gmail.com',
            'notify_email' => 'visioncarsrental@gmail.com',
            'deposit_percent' => '30',
            'address' => 'Κασσάνδρου 91, 546 33 Θεσσαλονίκη',
            'address_note' => 'Δίπλα στην εκκλησία του «Αγίου Δημητρίου»',
            'address_note_en' => 'Next to the church of «Agios Dimitrios»',
            'contact_person' => 'Γιώργος',
            'contact_person_en' => 'Giorgos',
            'gtm_id' => '',                     // the old site's container is not reused; add the new one in the admin
            'address_en' => 'Kassandrou 91, 546 33 Thessaloniki, Greece',
            'map_lat' => '40.6406',
            'map_lng' => '22.9479',
            'instagram' => 'https://www.instagram.com/vision_car_rental/',
            'facebook' => 'https://web.facebook.com/visionrentacars/',
            'booking_prefix' => 'VTH',
            'prices_plus_vat' => '1',          // prices shown "+ ΦΠΑ"
            'km_per_day' => '150',             // the daily price includes up to 150 km a day
        ];
        foreach ($settings as $key => $value) {
            Setting::put($key, $value);
        }

        // English texts (vehicles, locations, extras, categories, terms, FAQ) for the /en site.
        \App\Support\EnglishContent::apply();

        // First admin. The password comes from SEED_ADMIN_PASSWORD, or a random one is printed once.
        if (! User::where('email', env('SEED_ADMIN_EMAIL', 'admin@vision.local'))->exists()) {
            $password = env('SEED_ADMIN_PASSWORD') ?: bin2hex(random_bytes(6));
            User::create([
                'name' => 'Vision Admin',
                'email' => env('SEED_ADMIN_EMAIL', 'admin@vision.local'),
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_active' => true,
            ]);
            $this->command?->info("Admin: ".env('SEED_ADMIN_EMAIL', 'admin@vision.local')." / {$password}");
        }
    }
}
