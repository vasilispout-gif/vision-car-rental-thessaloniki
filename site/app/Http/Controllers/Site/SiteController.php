<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Extra;
use App\Models\Location;
use App\Models\Setting;
use App\Models\Vehicle;
use Carbon\Carbon;
use App\Support\Locale;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    private const LOCATION_ICONS = ['office' => 'office', 'airport' => 'plane', 'station' => 'train', 'ktel' => 'bus', 'port' => 'ship', 'custom' => 'pin'];

    public function home()
    {
        $vehicles = $this->vehicleData(Vehicle::active());

        $s = $this->settings();

        return view('site.home', [
            's' => $s,
            'phoneTel' => preg_replace('/[^\d+]/', '', $s['phone']),
            'data' => [
                'vehicles' => $vehicles,
                'categories' => Category::visible()->with('parent')->orderBy('sort_order')->get()->map(fn ($c) => ['id' => $c->slug, 'name' => Locale::field($c, 'name'), 'parent' => $c->parent?->slug, 'url' => $c->url()])->values(),
                'locations' => Location::where('is_active', true)->orderBy('sort_order')->get()->map(fn ($l) => [
                    'id' => $l->slug, 'name' => Locale::field($l, 'name'), 'short' => Locale::field($l, 'short') ?: Locale::field($l, 'name'), 'note' => (string) Locale::field($l, 'note'),
                    'icon' => self::LOCATION_ICONS[$l->slug] ?? 'pin', 'fee' => (float) $l->fee,
                ])->values(),
                'extras' => Extra::where('is_active', true)->orderBy('sort_order')->get()->map(fn ($x) => [
                    'id' => $x->slug,
                    'types' => $x->vehicle_types ?? [],
                    'name' => Locale::field($x, 'name'),
                    'desc' => (string) Locale::field($x, 'description'),
                    'free' => $x->pricing === 'free',
                    'onReq' => $x->pricing === 'on_request',
                    'flat' => $x->pricing === 'flat' ? (float) $x->price : null,
                    'perDay' => $x->pricing === 'per_day' ? (float) $x->price : null,
                    'cap' => $x->max_total === null ? null : (float) $x->max_total,
                    'max' => $x->max_quantity,
                ])->values(),
                'media' => asset('images/site').'/',
                'images' => asset('images').'/',
                'video' => asset('video').'/',
                'bookingUrl' => route('booking.store'),
                'availabilityUrl' => route('availability'),
                'termsUrl' => lroute('terms'),
                'privacyUrl' => lroute('privacy'),
                'lang' => Locale::current(),
                'csrf' => csrf_token(),
                'phone' => $s['phone'],
                'phoneTel' => preg_replace('/[^\d+]/', '', $s['phone']),
                'plusVat' => ($s['prices_plus_vat'] ?? '') === '1',
                'kmPerDay' => (int) ($s['km_per_day'] ?? 0) ?: null,
            ],
        ]);
    }

    /** Vehicles that cannot be booked for the given dates. */
    public function availability(Request $request)
    {
        $data = $request->validate([
            'from' => ['required', 'date_format:Y-m-d H:i'],
            'to' => ['required', 'date_format:Y-m-d H:i', 'after:from'],
        ]);
        $from = Carbon::createFromFormat('Y-m-d H:i', $data['from']);
        $to = Carbon::createFromFormat('Y-m-d H:i', $data['to']);

        $unavailable = Vehicle::active()->get()
            ->filter(fn (Vehicle $v) => $v->isBookedBetween($from, $to))
            ->pluck('slug')->values();

        return response()->json(['unavailable' => $unavailable]);
    }

    /** Vehicles as the site's script and cards need them. */
    private function vehicleData($query): array
    {
        $today = today()->toDateString();

        return $query
            ->with(['photos', 'categories', 'seasonalRates' => fn ($q) => $q->where('ends_on', '>=', $today)->orderBy('starts_on')])
            ->get()
            ->map(function (Vehicle $v) {
                $seasons = $v->seasonalRates->map(fn ($r) => [
                    'from' => $r->starts_on->toDateString(),
                    'to' => $r->ends_on->toDateString(),
                    'rate' => (float) $r->daily_rate,
                ])->values();
                $rates = $seasons->pluck('rate')->push($v->daily_rate === null ? null : (float) $v->daily_rate)->filter(fn ($r) => $r !== null);

                return [
                    'id' => $v->slug,
                    'type' => $v->type,
                    'name' => $v->name,
                    'cats' => $v->categories->pluck('slug')->values(),
                    'catName' => Locale::field($v, 'label') ?: __(Vehicle::TYPES[$v->type] ?? Vehicle::TYPES['car']),
                    'seats' => $v->seats,
                    'doors' => $v->doors,
                    'bags' => $v->bags,
                    'trans' => $v->transmission,
                    'desc' => (string) Locale::field($v, 'description'),
                    'imgs' => $v->photos->map(fn ($p) => asset($p->path))->values(),
                    'th' => $v->photos->map(fn ($p) => asset(\App\Support\ImageOptimizer::small($p->path)))->values(),
                    'pos' => $v->photo_position ?: '50% 60%',
                    'rate' => $v->daily_rate === null ? null : (float) $v->daily_rate,
                    'from' => $rates->isEmpty() ? null : $rates->min(),
                    'seasons' => $seasons,
                    'on' => true,
                ];
            })->values()->all();

    }

    /** Category pages: /c/cars, /c/small, ... the same addresses as the old site. */
    public function category(string $slug)
    {
        // Hidden categories (no vehicles right now): their old addresses lead to the cars page.
        if (\App\Support\CategoryCatalog::isHidden($slug)) {
            return redirect()->to(lroute('category', 'cars'), 301);
        }
        $category = Category::where('slug', $slug)->with(['parent', 'children'])->firstOrFail();
        $ids = $category->children->pluck('id')->push($category->id);
        $vehicles = $this->vehicleData(Vehicle::active()
            ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $ids))
            ->orderBy('sort_order'));

        return view('site.category', [
            's' => $this->settings(),
            'category' => $category,
            'vehicles' => $vehicles,
            'siblings' => Category::visible()->where('parent_id', $category->parent_id ?? $category->id)->orderBy('sort_order')->get(),
            'top' => Category::visible()->whereNull('parent_id')->orderBy('sort_order')->get(),
        ]);
    }

    /** Landing page for car rental at Thessaloniki Airport (SKG), with the whole fleet. */
    public function airport()
    {
        return view('site.airport', [
            's' => $this->settings(),
            'vehicles' => $this->vehicleData(Vehicle::active()->orderBy('sort_order')),
        ]);
    }

    /** Landing pages for searches the category pages do not answer (see App\Support\Landing). */
    public function landing(string $key)
    {
        return view('site.landing', [
            's' => $this->settings(),
            'key' => $key,
            'page' => \App\Support\Landing::get($key, Locale::isEn()),
            'vehicles' => $this->vehicleData(Vehicle::active()->orderBy('sort_order')),
        ]);
    }

    /** Contact page (same address as the old site: /contact). */
    public function contact()
    {
        return view('site.contact', ['s' => $this->settings()]);
    }

    public function sendContact(\Illuminate\Http\Request $request)
    {
        // Bots fill the hidden "website" field; pretend success, send nothing.
        if (filled($request->input('website'))) {
            return redirect()->to(lroute('contact'))->with('status', __('Ευχαριστούμε! Λάβαμε το μήνυμά σας.'));
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/\d{6,}/'],
            'email' => ['nullable', 'email', 'max:190'],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ], [
            'name.required' => __('Συμπληρώστε το όνομά σας.'),
            'phone.required' => __('Συμπληρώστε το κινητό σας για να σας απαντήσουμε.'),
            'phone.regex' => __('Ελέγξτε τον αριθμό του κινητού σας.'),
            'email.email' => __('Ελέγξτε το email σας.'),
            'message.required' => __('Γράψτε το μήνυμά σας.'),
            'message.min' => __('Γράψτε το μήνυμά σας.'),
        ]);
        $to = Setting::get('notify_email') ?: Setting::get('email');
        try {
            \Illuminate\Support\Facades\Mail::to($to)->send(new \App\Mail\ContactMessage($data));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors(['message' => __('Το μήνυμα δεν στάλθηκε. Καλέστε μας στο :phone ή στείλτε μας στο WhatsApp.', ['phone' => Setting::get('phone')])]);
        }

        return redirect()->to(lroute('contact'))->with('status', __('Ευχαριστούμε! Λάβαμε το μήνυμά σας και θα σας απαντήσουμε σύντομα.'));
    }

    /** Frequently asked questions (same address as the old site: /faqs). */
    public function faq()
    {
        return view('site.faq', ['s' => $this->settings(), 'groups' => \App\Support\Faq::groups()]);
    }

    public function page(string $page)
    {
        $titles = ['terms' => __('Όροι και προϋποθέσεις ενοικίασης'), 'privacy' => __('Πολιτική απορρήτου')];
        $key = $page.'_'.Locale::current();
        $view = [
            's' => $this->settings(),
            'title' => $titles[$page],
            'body' => Setting::get($key),
            'updated' => Setting::where('key', $key)->value('updated_at'),
        ];
        if ($page === 'terms') {
            $text = \App\Support\Terms::current();
            $view += ['html' => \App\Support\Terms::html($text), 'toc' => \App\Support\Terms::toc($text)];
            $view['body'] = $text;
        } elseif ($page === 'privacy' && ($text = \App\Support\Terms::privacy())) {
            // Text from the admin if there is one, otherwise the default privacy policy (resources/legal/privacy_*.md).
            $view += ['html' => \App\Support\Terms::html($text), 'toc' => \App\Support\Terms::toc($text)];
            $view['body'] = $text;
        }
        $view['kind'] = $page;

        return view('site.page', $view);
    }

    /** Pages for search engines. Legal pages are listed only once they have text. */
    public function sitemap()
    {
        // Every page is listed in both languages, each with hreflang links to the other.
        $vehicles = Vehicle::max('updated_at');
        $pages = [
            ['home', [], $vehicles, '1.0'],
            ['airport', [], $vehicles, '0.9'],
            ['nocard', [], $vehicles, '0.8'],
            ['chalkidiki', [], $vehicles, '0.8'],
            ['contact', [], Setting::where('key', 'phone')->value('updated_at'), '0.6'],
            ['faq', [], Setting::where('key', 'faq_el')->value('updated_at'), '0.6'],
        ];
        foreach (Category::visible()->orderBy('sort_order')->get() as $c) {
            $pages[] = ['category', ['slug' => $c->slug], max($c->updated_at, $vehicles), $c->parent_id ? '0.7' : '0.8'];
        }
        foreach (['terms' => 'terms_el', 'privacy' => 'privacy_el'] as $name => $key) {
            if (Setting::get($key) || is_file(resource_path("legal/{$key}.md"))) {
                $pages[] = [$name, [], Setting::where('key', $key)->value('updated_at'), '0.3'];
            }
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";
        foreach ($pages as [$name, $params, $lastmod, $priority]) {
            $urls = ['el' => Locale::route($name, $params, 'el'), 'en' => Locale::route($name, $params, 'en')];
            $links = '';
            foreach ($urls as $hl => $href) {
                $links .= '<xhtml:link rel="alternate" hreflang="'.$hl.'" href="'.e($href).'"/>';
            }
            $links .= '<xhtml:link rel="alternate" hreflang="x-default" href="'.e($urls['el']).'"/>';
            foreach ($urls as $loc) {
                $xml .= '  <url><loc>'.e($loc).'</loc>'.($lastmod ? '<lastmod>'.Carbon::parse($lastmod)->toDateString().'</lastmod>' : '').'<priority>'.$priority.'</priority>'.$links.'</url>'."\n";
            }
        }

        return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $body = app()->environment('production')
            ? "User-agent: *\nDisallow: /admin\nDisallow: /availability\nDisallow: /booking\n\nSitemap: ".route('sitemap')."\n"
            : "User-agent: *\nDisallow: /\n"; // test copies stay out of Google

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /** @return array<string, string> */
    private function settings(): array
    {
        $s = array_merge([
            'business_name' => 'Vision Car Rentals Thessaloniki',
            'phone' => '+30 698 680 9371',      // the only number: calls and WhatsApp, 24/7
            'whatsapp' => '306986809371',
            'email' => 'visioncarsrental@gmail.com',
            'address' => 'Κασσάνδρου 91, 546 33 Θεσσαλονίκη',
            'address_en' => 'Kassandrou 91, 546 33 Thessaloniki, Greece',
            'address_note' => 'Δίπλα στην εκκλησία του «Αγίου Δημητρίου»',
            'address_note_en' => 'Next to the church of «Agios Dimitrios»',
            'contact_person' => 'Γιώργος',
            'contact_person_en' => 'Giorgos',
            'map_lat' => '40.6406',
            'map_lng' => '22.9479',
            'instagram' => 'https://www.instagram.com/vision_car_rental/',
            'facebook' => 'https://web.facebook.com/visionrentacars/',
        ], array_filter(Setting::pluck('value', 'key')->all(), fn ($v) => $v !== null && $v !== ''));

        // English site: use the English version of a setting where there is one (address_en …).
        if (\App\Support\Locale::isEn()) {
            foreach ($s as $key => $value) {
                if (! str_ends_with($key, '_en') && filled($s[$key.'_en'] ?? null)) {
                    $s[$key] = $s[$key.'_en'];
                }
            }
        }

        return $s;
    }
}
