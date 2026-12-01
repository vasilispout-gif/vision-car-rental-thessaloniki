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
        'fiat500' => 'Open top for drives to the beaches and easy parking in the narrow streets of Mykonos Town.',
        'fiat500a' => 'Open top and automatic gearbox, for easy driving in the narrow streets of Mykonos Town and trips to the beaches.',
        'mini' => 'Drop the roof and drive up to Ano Mera with views over the Aegean.',
        'wrangler' => 'Open top, high driving position and 4x4 for the dirt roads to the most secluded beaches.',
        'rrsport' => 'The black Range Rover Sport for nights out, sunsets at Armenistis lighthouse and transfers in style.',
        'vito' => 'Black Mercedes Vito with premium grille and tinted rear windows. Ideal for large groups and VIP transfers, with or without a driver.',
        'vclass' => 'For groups, families and VIP transfers from the airport and the ports, with or without a driver.',
        'scooter' => 'Easy parking in Mykonos Town and quick trips between the beaches.',
        'atv' => 'The most fun way to see Mykonos. For two people, with a top box and helmets.',
        'rzr' => 'Buggy with a protective roll cage and suspension for the roughest roads on the island.',
    ];

    public const LOCATIONS = [
        'office' => ['Vision store, Ornos', 'Ornos store', 'Pick up from our store in Ornos.'],
        'airport' => ['Mykonos Airport', 'Airport', 'We meet you at arrivals. Just give us your flight number.'],
        'newport' => ['Mykonos New Port', 'New port', 'Delivered at the exit of your ferry or cruise ship.'],
        'custom' => ['Your location', 'Your location', 'Hotel, villa, beach or any address in Mykonos.'],
    ];

    public const EXTRAS = [
        'helmet' => 'A second helmet in the right size',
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
            Setting::put('address_en', 'Ornos, 84600 Mykonos, Greece');
        }
        foreach (['terms_en' => 'terms_en.md', 'faq_en' => 'faq_en.md'] as $key => $file) {
            if (blank(Setting::get($key)) && is_file(resource_path('legal/'.$file))) {
                Setting::put($key, file_get_contents(resource_path('legal/'.$file)));
            }
        }
    }
}
