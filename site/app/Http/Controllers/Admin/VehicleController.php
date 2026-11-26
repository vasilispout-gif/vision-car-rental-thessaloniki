<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SeasonalRate;
use App\Models\Vehicle;
use App\Models\VehicleBlock;
use App\Models\VehiclePhoto;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    private const PHOTO_DIR = 'images/fleet';

    public function index()
    {
        $vehicles = Vehicle::with(['photos', 'categories', 'unitsList'])->withCount(['bookings' => fn ($b) => $b->where('status', '!=', 'cancelled')])
            ->orderBy('sort_order')->get();

        return view('admin.fleet.index', compact('vehicles'));
    }

    /** Inline price / online toggle from the fleet list. */
    public function quick(Request $request)
    {
        $data = $request->validate([
            'vehicle' => ['required', 'exists:vehicles,id'],
            'daily_rate' => ['nullable', 'numeric', 'min:1', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $vehicle = Vehicle::findOrFail($data['vehicle']);
        $vehicle->update([
            'daily_rate' => $data['daily_rate'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', "{$vehicle->name}: αποθηκεύτηκε.");
    }

    public function create()
    {
        return view('admin.fleet.edit', ['vehicle' => new Vehicle(['type' => 'car', 'seats' => 5, 'is_active' => false, 'units' => 1]), 'categories' => Category::orderBy('sort_order')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['sort_order'] = (int) Vehicle::max('sort_order') + 10;
        $vehicle = Vehicle::create($data);
        $vehicle->categories()->sync($request->input('categories', []));

        return redirect()->route('admin.fleet.edit', $vehicle)->with('status', 'Το όχημα δημιουργήθηκε. Προσθέστε φωτογραφίες.');
    }

    public function edit(Vehicle $vehicle)
    {
        $vehicle->load(['photos', 'categories', 'unitsList', 'seasonalRates' => fn ($r) => $r->orderBy('starts_on'), 'blocks' => fn ($b) => $b->where('ends_at', '>=', now())->orderBy('starts_at')]);

        return view('admin.fleet.edit', ['vehicle' => $vehicle, 'categories' => Category::orderBy('sort_order')->get()]);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $vehicle->update($this->validated($request, $vehicle));
        $vehicle->categories()->sync($request->input('categories', []));

        return back()->with('status', 'Το όχημα αποθηκεύτηκε.');
    }

    public function addPhotos(Request $request, Vehicle $vehicle)
    {
        $request->validate(['photos' => ['required', 'array', 'max:20'], 'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192']]);
        File::ensureDirectoryExists(public_path(self::PHOTO_DIR));
        $next = (int) $vehicle->photos()->max('sort_order') + 1;

        foreach ($request->file('photos') as $file) {
            $name = $vehicle->slug.'-'.Str::lower(Str::random(8)).'.'.$file->extension();
            $file->move(public_path(self::PHOTO_DIR), $name);
            // Web-ready WebP (large + small for cards); phone photos shrink from MBs to ~150 KB.
            try {
                $name = basename(ImageOptimizer::toWebp(public_path(self::PHOTO_DIR.'/'.$name)));
            } catch (\Throwable $e) {
                report($e); // keep the original if the server cannot convert it
            }
            $vehicle->photos()->create(['path' => self::PHOTO_DIR.'/'.$name, 'alt' => $vehicle->name, 'sort_order' => $next++]);
        }

        return back()->with('status', 'Οι φωτογραφίες προστέθηκαν.');
    }

    /** Save the order of the photos as arranged on the page (first = main photo on the site). */
    public function orderPhotos(Request $request, Vehicle $vehicle)
    {
        $ids = $request->validate(['order' => ['required', 'array'], 'order.*' => ['integer']])['order'];
        $own = $vehicle->photos()->pluck('id')->all();
        abort_unless(count($ids) === count($own) && empty(array_diff($ids, $own)), 422, 'Η λίστα φωτογραφιών άλλαξε. Ανανεώστε τη σελίδα.');
        foreach (array_values($ids) as $i => $id) {
            VehiclePhoto::whereKey($id)->update(['sort_order' => $i]);
        }

        return back()->with('status', 'Η σειρά των φωτογραφιών αποθηκεύτηκε.');
    }

    public function mainPhoto(Vehicle $vehicle, VehiclePhoto $photo)
    {
        abort_unless($photo->vehicle_id === $vehicle->id, 404);
        $vehicle->photos()->where('id', '!=', $photo->id)->increment('sort_order');
        $photo->update(['sort_order' => 0]);

        return back()->with('status', 'Ορίστηκε η κύρια φωτογραφία.');
    }

    public function deletePhoto(Vehicle $vehicle, VehiclePhoto $photo)
    {
        abort_unless($photo->vehicle_id === $vehicle->id, 404);
        if (str_starts_with($photo->path, self::PHOTO_DIR.'/') && ! VehiclePhoto::where('path', $photo->path)->where('id', '!=', $photo->id)->exists()) {
            File::delete([public_path($photo->path), public_path(preg_replace('/\.webp$/i', '-sm.webp', $photo->path))]);
        }
        $photo->delete();

        return back()->with('status', 'Η φωτογραφία διαγράφηκε.');
    }

    public function addRate(Request $request, Vehicle $vehicle)
    {
        $vehicle->seasonalRates()->create($request->validate([
            'name' => ['nullable', 'string', 'max:60'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after_or_equal:starts_on'],
            'daily_rate' => ['required', 'numeric', 'min:1', 'max:5000'],
        ]));

        return back()->with('status', 'Η τιμή σεζόν προστέθηκε.');
    }

    public function deleteRate(Vehicle $vehicle, SeasonalRate $rate)
    {
        abort_unless($rate->vehicle_id === $vehicle->id, 404);
        $rate->delete();

        return back()->with('status', 'Η τιμή σεζόν διαγράφηκε.');
    }

    public function addBlock(Request $request, Vehicle $vehicle)
    {
        $vehicle->blocks()->create($request->validate([
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'reason' => ['nullable', 'string', 'max:190'],
        ]));

        return back()->with('status', 'Οι ημέρες κλείστηκαν.');
    }

    public function deleteBlock(Vehicle $vehicle, VehicleBlock $block)
    {
        abort_unless($block->vehicle_id === $vehicle->id, 404);
        $block->delete();

        return back()->with('status', 'Οι ημέρες άνοιξαν ξανά.');
    }

    private function validated(Request $request, ?Vehicle $vehicle = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(array_keys(Vehicle::TYPES))],
            'label_el' => ['nullable', 'string', 'max:80'],
            'label_en' => ['nullable', 'string', 'max:80'],
            'seats' => ['required', 'integer', 'min:1', 'max:20'],
            'doors' => ['nullable', 'integer', 'min:1', 'max:6'],
            'bags' => ['nullable', 'integer', 'min:0', 'max:20'],
            'transmission' => ['nullable', 'in:A,M'],
            'fuel' => ['nullable', 'string', 'max:30'],
            'licence' => ['nullable', 'string', 'max:10'],
            'description_el' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'daily_rate' => ['nullable', 'numeric', 'min:1', 'max:5000'],
            'units' => ['required', 'integer', 'min:1', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65000'],
            'categories' => ['array'],
            'categories.*' => ['exists:categories,id'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['categories']);
        if (! isset($data['sort_order'])) {
            unset($data['sort_order']);
        }

        return $data;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'vehicle';
        $slug = $base;
        for ($i = 2; Vehicle::where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }

    // ---- Physical units: plate, mileage, documents ----

    public function addUnit(Request $request, Vehicle $vehicle)
    {
        $vehicle->unitsList()->create($this->unitData($request));

        return back()->with('status', 'Το αυτοκίνητο προστέθηκε.')->withFragment('cars');
    }

    public function updateUnit(Request $request, Vehicle $vehicle, \App\Models\VehicleUnit $unit)
    {
        abort_unless($unit->vehicle_id === $vehicle->id, 404);
        $unit->update($this->unitData($request));

        return back()->with('status', 'Τα στοιχεία του '.$unit->label().' αποθηκεύτηκαν.')->withFragment('cars');
    }

    public function deleteUnit(Vehicle $vehicle, \App\Models\VehicleUnit $unit)
    {
        abort_unless($unit->vehicle_id === $vehicle->id, 404);
        $unit->delete();

        return back()->with('status', 'Το αυτοκίνητο αφαιρέθηκε.')->withFragment('cars');
    }

    private function unitData(Request $request): array
    {
        $data = $request->validate([
            'plate' => ['nullable', 'string', 'max:15'],
            'year' => ['nullable', 'integer', 'min:1980', 'max:'.(date('Y') + 1)],
            'color' => ['nullable', 'string', 'max:40'],
            'vin' => ['nullable', 'string', 'max:30'],
            'mileage' => ['nullable', 'integer', 'min:0', 'max:2000000'],
            'kteo_until' => ['nullable', 'date'],
            'insurance_until' => ['nullable', 'date'],
            'insurance_company' => ['nullable', 'string', 'max:80'],
            'service_due_on' => ['nullable', 'date'],
            'service_due_km' => ['nullable', 'integer', 'min:0', 'max:2000000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $data['plate'] = isset($data['plate']) ? mb_strtoupper(trim($data['plate'])) : null;
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}
