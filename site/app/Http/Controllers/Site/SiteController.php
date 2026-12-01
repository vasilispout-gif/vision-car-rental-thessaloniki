<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Extra;
use App\Models\Location;
use App\Models\Setting;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    private const LOCATION_ICONS = ['office' => 'office', 'airport' => 'plane', 'newport' => 'ship', 'oldport' => 'anchor', 'custom' => 'pin'];

    public function home()
    {
        $vehicles = $this->vehicleData(Vehicle::active());

        $s = $this->settings();

        return view('site.home', [
            's' => $s,
            'phoneTel' => preg_replace('/[^\d+]/', '', $s['phone']),
            'data' => [
                'vehicles' => $vehicles,
                'categories' => Category::with('parent')->orderBy('sort_order')->get()->map(fn ($c) => ['id' => $c->slug, 'name' => $c->name_el, 'parent' => $c->parent?->slug, 'url' => $c->url()])->values(),
                'locations' => Location::where('is_active', true)->orderBy('sort_order')->get()->map(fn ($l) => [
                    'id' => $l->slug, 'name' => $l->name_el, 'short' => $l->short_el ?: $l->name_el, 'note' => (string) $l->note_el,
                    'icon' => self::LOCATION_ICONS[$l->slug] ?? 'pin', 'fee' => (float) $l->fee,
                ])->values(),
                'extras' => Extra::where('is_active', true)->orderBy('sort_order')->get()->map(fn ($x) => [
                    'id' => $x->slug,
                    'types' => $x->vehicle_types ?? [],
                    'name' => $x->name_el,
                    'desc' => (string) $x->description_el,
                    'free' => $x->pricing === 'free',
                    'onReq' => $x->pricing === 'on_request',
                    'flat' => $x->pricing === 'flat' ? (float) $x->price : null,
                    'perDay' => $x->pricing === 'per_day' ? (float) $x->price : null,
                    'cap' => $x->max_total === null ? null : (float) $x->max_total,
                    'max' => $x->max_quantity,
                ])->values(),
                'media' => asset('images/site').'/',
                'video' => asset('video').'/',
                'bookingUrl' => route('booking.store'),
                'availabilityUrl' => route('availability'),
                'termsUrl' => route('terms'),
                'privacyUrl' => route('privacy'),
                'csrf' => csrf_token(),
                'phone' => $s['phone'],
                'phoneTel' => preg_replace('/[^\d+]/', '', $s['phone']),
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
                    'catName' => $v->label_el ?: Vehicle::TYPES[$v->type],
                    'seats' => $v->seats,
                    'doors' => $v->doors,
                    'bags' => $v->bags,
                    'trans' => $v->transmission,
                    'desc' => (string) $v->description_el,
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
        $category = Category::where('slug', $slug)->with(['parent', 'children'])->firstOrFail();
        $ids = $category->children->pluck('id')->push($category->id);
        $vehicles = $this->vehicleData(Vehicle::active()
            ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $ids))
            ->orderBy('sort_order'));

        return view('site.category', [
            's' => $this->settings(),
            'category' => $category,
            'vehicles' => $vehicles,
            'siblings' => Category::where('parent_id', $category->parent_id ?? $category->id)->orderBy('sort_order')->get(),
            'top' => Category::whereNull('parent_id')->orderBy('sort_order')->get(),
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
            return redirect()->route('contact')->with('status', 'Ευχαριστούμε! Λάβαμε το μήνυμά σας.');
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/\d{6,}/'],
            'email' => ['nullable', 'email', 'max:190'],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ], [
            'name.required' => 'Συμπληρώστε το όνομά σας.',
            'phone.required' => 'Συμπληρώστε το κινητό σας για να σας απαντήσουμε.',
            'phone.regex' => 'Ελέγξτε τον αριθμό του κινητού σας.',
            'email.email' => 'Ελέγξτε το email σας.',
            'message.required' => 'Γράψτε το μήνυμά σας.',
            'message.min' => 'Γράψτε το μήνυμά σας.',
        ]);
        $to = Setting::get('notify_email') ?: Setting::get('email');
        try {
            \Illuminate\Support\Facades\Mail::to($to)->send(new \App\Mail\ContactMessage($data));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors(['message' => 'Το μήνυμα δεν στάλθηκε. Καλέστε μας στο '.Setting::get('phone').' ή στείλτε μας στο WhatsApp.']);
        }

        return redirect()->route('contact')->with('status', 'Ευχαριστούμε! Λάβαμε το μήνυμά σας και θα σας απαντήσουμε σύντομα.');
    }

    /** Frequently asked questions (same address as the old site: /faqs). */
    public function faq()
    {
        return view('site.faq', ['s' => $this->settings(), 'groups' => \App\Support\Faq::groups()]);
    }

    public function page(string $page)
    {
        $titles = ['terms' => 'Όροι και προϋποθέσεις ενοικίασης', 'privacy' => 'Πολιτική απορρήτου'];
        $view = [
            's' => $this->settings(),
            'title' => $titles[$page],
            'body' => Setting::get($page.'_el'),
            'updated' => Setting::where('key', $page.'_el')->value('updated_at'),
        ];
        if ($page === 'terms') {
            $text = \App\Support\Terms::current();
            $view += ['html' => \App\Support\Terms::html($text), 'toc' => \App\Support\Terms::toc($text)];
            $view['body'] = $text;
        }

        return view('site.page', $view);
    }

    /** Pages for search engines. Legal pages are listed only once they have text. */
    public function sitemap()
    {
        $pages = [['loc' => route('home'), 'lastmod' => Vehicle::max('updated_at'), 'priority' => '1.0']];
        $pages[] = ['loc' => route('contact'), 'lastmod' => Setting::where('key', 'phone')->value('updated_at'), 'priority' => '0.6'];
        $pages[] = ['loc' => route('faq'), 'lastmod' => Setting::where('key', 'faq_el')->value('updated_at'), 'priority' => '0.6'];
        foreach (Category::orderBy('sort_order')->get() as $c) {
            $pages[] = ['loc' => $c->url(), 'lastmod' => max($c->updated_at, Vehicle::max('updated_at')), 'priority' => $c->parent_id ? '0.7' : '0.8'];
        }
        foreach (['terms' => 'terms_el', 'privacy' => 'privacy_el'] as $route => $key) {
            if (Setting::get($key)) {
                $pages[] = ['loc' => route($route), 'lastmod' => Setting::where('key', $key)->value('updated_at'), 'priority' => '0.3'];
            }
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($pages as $p) {
            $xml .= '  <url><loc>'.e($p['loc']).'</loc>'.($p['lastmod'] ? '<lastmod>'.Carbon::parse($p['lastmod'])->toDateString().'</lastmod>' : '').'<priority>'.$p['priority'].'</priority></url>'."\n";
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
        return array_merge([
            'business_name' => 'Vision Car Rentals · ATVs · Transfers',
            'phone' => '+30 698 089 8150',      // Mykonos (main)
            'phone2' => '+30 698 297 2504',
            'whatsapp' => '306982972504',
            'email' => 'visionmykonos@gmail.com',
            'address' => 'Ορνός, 84600 Μύκονος',
            'instagram' => 'https://www.instagram.com/vision_car_rental/',
            'facebook' => 'https://web.facebook.com/visionrentacars/',
        ], array_filter(Setting::pluck('value', 'key')->all(), fn ($v) => $v !== null && $v !== ''));
    }
}
