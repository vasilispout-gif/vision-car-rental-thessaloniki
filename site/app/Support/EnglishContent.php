<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Extra;
use App\Models\Location;
use App\Models\Setting;
use App\Models\Vehicle;

/**
 * English texts stored in the database (shown on the English site, /en).
 * Only empty fields are filled, so anything written later in the admin is kept.
 */
class EnglishContent
{
    public const VEHICLES = [
        'fiat500' => 'Open top for drives along the seafront and easy parking in the city centre.',
        'fiat500a' => 'Open top and automatic gearbox, for easy driving in Thessaloniki traffic and drives along the seafront.',
        'mini' => 'Drop the roof and drive up to Ano Poli for views over the city and the Thermaic Gulf.',
        'wrangler' => 'Open top, high driving position and 4x4 for day trips to Halkidiki and the mountain roads of Mount Olympus.',
        'rrsport' => 'The black Range Rover Sport for business meetings, nights out and transfers in style.',
        'vito' => 'Black Mercedes Vito with premium grille and tinted rear windows. Ideal for large groups and VIP transfers, with or without a driver.',
        'vclass' => 'For groups, families and VIP transfers from Thessaloniki Airport, the station and the port, with or without a driver.',
    ];

    public const LOCATIONS = [
        'airport' => ['Thessaloniki Airport (SKG)', 'Airport', 'We meet you at arrivals. Just give us your flight number.'],
        'station' => ['Thessaloniki Railway Station', 'Railway station', 'We meet you outside the main entrance of the new railway station.'],
        'ktel' => ['KTEL Macedonia bus station', 'KTEL bus station', 'We meet you at the KTEL Macedonia intercity bus station.'],
        'port' => ['Thessaloniki Port', 'Port', 'Delivered at the passenger terminal of the port.'],
        'custom' => ['Your location', 'Your location', 'Hotel, home or any address in Thessaloniki (city centre, Kalamaria, Panorama, Thermi, etc.).'],
    ];

    public const EXTRAS = [
        'chauffeur' => 'Professional driver for a transfer or the whole rental',
        'driver' => 'A second insured driver',
        'seat' => 'For children aged 0–4',
        'booster' => 'For children aged 4–12',
    ];

    public static function apply(): void
    {
        foreach (self::VEHICLES as $slug => $text) {
            Vehicle::where('slug', $slug)->where(fn ($q) => $q->whereNull('description_en')->orWhere('description_en', ''))->update(['description_en' => $text]);
        }
        foreach (self::LOCATIONS as $slug => [$name, $short, $note]) {
            if ($l = Location::where('slug', $slug)->first()) {
                $l->name_en = filled($l->name_en) ? $l->name_en : $name;
                $l->short_en = filled($l->short_en) && $l->short_en !== $l->name_en ? $l->short_en : $short;
                $l->note_en = filled($l->note_en) ? $l->note_en : $note;
                $l->save();
            }
        }
        foreach (self::EXTRAS as $slug => $text) {
            Extra::where('slug', $slug)->where(fn ($q) => $q->whereNull('description_en')->orWhere('description_en', ''))->update(['description_en' => $text]);
        }
        foreach (CategoryCatalog::english() as $slug => [$h1, $title, $desc, $intro]) {
            if ($c = Category::where('slug', $slug)->first()) {
                foreach (['h1_en' => $h1, 'meta_title_en' => $title, 'meta_description_en' => $desc, 'intro_en' => $intro] as $f => $v) {
                    if (blank($c->{$f})) {
                        $c->{$f} = $v;
                    }
                }
                $c->save();
            }
        }
        if (blank(Setting::get('address_en'))) {
            Setting::put('address_en', 'Thessaloniki, Greece');
        }
        foreach (['terms_en' => 'terms_en.md', 'faq_en' => 'faq_en.md'] as $key => $file) {
            if (blank(Setting::get($key)) && is_file(resource_path('legal/'.$file))) {
                Setting::put($key, file_get_contents(resource_path('legal/'.$file)));
            }
        }
    }
}
