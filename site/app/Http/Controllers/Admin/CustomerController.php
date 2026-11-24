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
                ->orWhere('country', 'like', "%{$q}%")))
            ->when($request->boolean('marketing'), fn ($c) => $c->where('marketing_consent', true))
            ->orderByDesc('last_pickup');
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
        $customer->update($request->validate(['notes' => ['nullable', 'string', 'max:2000']]));

        return back()->with('status', 'Οι σημειώσεις αποθηκεύτηκαν.');
    }

    /** CSV that opens correctly in Excel (UTF-8 BOM, semicolons). */
    public function export(Request $request): StreamedResponse
    {
        $rows = $this->query($request)->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Όνομα', 'Επώνυμο', 'Email', 'Κινητό', 'Χώρα', 'Κρατήσεις', 'Πληρωμές (€)', 'Προσφορές', 'Πελάτης από'], ';');
            foreach ($rows as $c) {
                fputcsv($out, [
                    $c->first_name, $c->last_name, $c->email, trim($c->phone_prefix.' '.$c->phone), $c->country,
                    $c->bookings_count, number_format((float) $c->paid_total, 2, ',', ''),
                    $c->marketing_consent ? 'Ναι' : 'Όχι', $c->created_at?->format('d/m/Y'),
                ], ';');
            }
            fclose($out);
        }, 'pelatologio-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
