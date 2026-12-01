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
            'business_name' => 'Vision Car Rentals · ATVs · Transfers',
            'phone' => '+30 698 089 8150',      // Mykonos (main)
            'phone2' => '+30 698 297 2504',
            'whatsapp' => '306982972504',
            'email' => 'visionmykonos@gmail.com',
            'notify_email' => 'visionmykonos@gmail.com',
            'deposit_percent' => '30',
            'address' => 'Ορνός, 84600 Μύκονος',
            'gtm_id' => 'GTM-NK8WZSWF',
            'address_en' => 'Ornos, 84600 Mykonos, Greece',
            'map_lat' => '37.4245',
            'map_lng' => '25.3216',
            'instagram' => 'https://www.instagram.com/vision_car_rental/',
            'facebook' => 'https://web.facebook.com/visionrentacars/',
            'booking_prefix' => 'VSN',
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
