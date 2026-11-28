<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerController extends Controller
{
    private function query(Request $request)
    {
        $q = trim((string) $request->query('q'));

        return Customer::query()
            ->withCount('bookings')
            ->withSum(['bookings as paid_total' => fn ($b) => $b->whereIn('status', ['paid', 'active', 'completed'])], 'amount')
            ->withMax('bookings as last_pickup', 'pickup_at')
            ->when($q !== '', fn ($c) => $c->where(fn ($w) => $w->where('first_name', 'like', "%{$q}%")
                ->orWhere('last_name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->when(preg_match('/^\+\d{1,4}$/', $q), fn ($w) => $w->orWhere('phone_prefix', $q))   // "+33" = all French numbers
                ->when(strlen(preg_replace('/\D/', '', $q)) >= 4, fn ($w) => $w->orWhere('phone_key', 'like', '%'.preg_replace('/\D/', '', $q).'%'))
                ->orWhere('hotel', 'like', "%{$q}%")
                ->orWhere('country', 'like', "%{$q}%")))
            ->when($request->boolean('marketing'), fn ($c) => $c->where('marketing_consent', true))
            ->orderByDesc('last_pickup')->orderByDesc('last_rental_on')->orderBy('last_name');
    }

    public function index(Request $request)
    {
        return view('admin.customers.index', [
            'customers' => $this->query($request)->paginate(30)->withQueryString(),
            'total' => Customer::count(),
            'consenting' => Customer::where('marketing_consent', true)->count(),
            'q' => $request->query('q'),
        ]);
    }

    public function show(Customer $customer)
    {
        $customer->load(['bookings' => fn ($b) => $b->with('vehicle')->latest('pickup_at')]);

        return view('admin.customers.show', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone_prefix' => ['nullable', 'string', 'max:6'],
            'phone' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:80'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'id_number' => ['nullable', 'string', 'max:40'],
            'licence_number' => ['nullable', 'string', 'max:40'],
            'licence_country' => ['nullable', 'string', 'max:60'],
            'licence_expires_on' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:255'],
            'hotel' => ['nullable', 'string', 'max:150'],
            'last_rental_on' => ['nullable', 'date', 'before_or_equal:today'],
            'previous_rentals' => ['nullable', 'integer', 'min:0', 'max:65000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        // The mobile number is the customer's ID: it cannot belong to two customers.
        $key = Customer::phoneKey($data['phone_prefix'] ?? null, $data['phone'] ?? null);
        if (! $key) {
            return back()->withInput()->withErrors(['phone' => 'Το κινητό είναι η ταυτότητα του πελάτη και δεν μπορεί να μείνει κενό.']);
        }
        if ($other = Customer::where('phone_key', $key)->whereKeyNot($customer->id)->first()) {
            return back()->withInput()->withErrors(['phone' => "Το κινητό ανήκει ήδη στον πελάτη {$other->full_name}."]);
        }
        $data['email'] = isset($data['email']) ? mb_strtolower(trim($data['email'])) : null;

        $consent = $request->boolean('marketing_consent');
        if ($consent !== $customer->marketing_consent) {
            $data['marketing_consent'] = $consent;
            $data['marketing_consent_at'] = $consent ? now() : null;
        }
        $customer->update($data);

        return back()->with('status', 'Τα στοιχεία του πελάτη αποθηκεύτηκαν.');
    }

    /** CSV that opens correctly in Excel (UTF-8 BOM, semicolons). */
    public function export(Request $request): StreamedResponse
    {
        $rows = $this->query($request)->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Κινητό (ID)', 'Όνομα', 'Επώνυμο', 'Email', 'Χώρα', 'Ξενοδοχείο', 'Τελευταία ενοικίαση', 'Ενοικιάσεις', 'Πληρωμές (€)', 'Προσφορές', 'Πελάτης από'], ';');
            foreach ($rows as $c) {
                fputcsv($out, [
                    $c->phone_id, $c->first_name, $c->last_name, $c->email, $c->country,
                    $c->hotel, $c->lastRental()?->format('d/m/Y'), $c->totalRentals(), number_format((float) $c->paid_total, 2, ',', ''),
                    $c->marketing_consent ? 'Ναι' : 'Όχι', $c->created_at?->format('d/m/Y'),
                ], ';');
            }
            fclose($out);
        }, 'pelatologio-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
