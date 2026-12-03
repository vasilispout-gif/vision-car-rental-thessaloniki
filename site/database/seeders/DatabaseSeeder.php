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
            'phone' => '+30 698 089 8150',      // main, 24/7
            'phone2' => '+30 698 297 2504',
            'whatsapp' => '306982972504',
            'email' => 'visionmykonos@gmail.com',
            'notify_email' => 'visionmykonos@gmail.com',
            'deposit_percent' => '30',
            'address' => 'Θεσσαλονίκη',
            'gtm_id' => '',                     // the old site's container is not reused; add the new one in the admin
            'address_en' => 'Thessaloniki, Greece',
            'map_lat' => '40.6401',
            'map_lng' => '22.9444',
            'instagram' => 'https://www.instagram.com/vision_car_rental/',
            'facebook' => 'https://web.facebook.com/visionrentacars/',
            'booking_prefix' => 'VTH',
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
