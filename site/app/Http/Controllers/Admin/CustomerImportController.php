<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CustomerImporter;
use App\Support\SheetReader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Πελατολόγιο → Εισαγωγή: upload an Excel/CSV list, match the columns, import.
 * The uploaded rows wait in storage/app/imports (not public) and are deleted after the import.
 */
class CustomerImportController extends Controller
{
    private function dir(): string
    {
        return storage_path('app/imports');
    }

    private function file(string $token): string
    {
        abort_unless(preg_match('/^[a-z0-9]{32}$/', $token), 404);

        return $this->dir()."/{$token}.json";
    }

    public function create()
    {
        // Leftovers from imports that were never finished.
        foreach (File::glob($this->dir().'/*.json') as $old) {
            if (filemtime($old) < now()->subDay()->getTimestamp()) {
                File::delete($old);
            }
        }

        return view('admin.customers.import');
    }

    public function upload(Request $request)
    {
        $request->validate(
            ['file' => ['required', 'file', 'max:10240']],
            ['file.required' => 'Διαλέξτε το αρχείο με τους πελάτες.', 'file.max' => 'Το αρχείο είναι πάνω από 10 MB.']
        );
        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        if ($ext === 'xls') {
            return back()->withErrors(['file' => 'Το παλιό .xls δεν διαβάζεται. Στο Excel: Αρχείο → Αποθήκευση ως → «Βιβλίο εργασίας Excel (.xlsx)» ή «CSV UTF-8».']);
        }

        try {
            $rows = SheetReader::read($file->getRealPath(), $ext);
        } catch (\Throwable $e) {
            return back()->withErrors(['file' => $e instanceof \RuntimeException ? $e->getMessage() : 'Δεν διαβάζεται το αρχείο. Αποθηκεύστε το ως .xlsx ή CSV και δοκιμάστε ξανά.']);
        }
        if (count($rows) < 2) {
            return back()->withErrors(['file' => 'Το αρχείο δεν έχει πελάτες (χρειάζεται μια γραμμή επικεφαλίδων και από κάτω οι πελάτες).']);
        }

        $token = Str::lower(Str::random(32));
        File::ensureDirectoryExists($this->dir());
        File::put($this->file($token), json_encode(['name' => $file->getClientOriginalName(), 'rows' => $rows], JSON_UNESCAPED_UNICODE));

        return redirect()->route('admin.customers.import.map', $token);
    }

    public function map(Request $request, string $token)
    {
        $data = $this->load($token);
        $headers = $data['rows'][0];
        $width = max(array_map('count', $data['rows']));
        $headers = array_pad($headers, $width, '');
        $map = $request->old('map', CustomerImporter::guess($headers));
        $surnameFirst = (bool) $request->old('surname_first', false);

        // Preview of the first rows as they would be saved.
        $preview = [];
        foreach (array_slice($data['rows'], 1, 8) as $row) {
            $preview[] = CustomerImporter::normalise($row, $map, $surnameFirst, $headers);
        }

        return view('admin.customers.import-map', [
            'token' => $token,
            'fileName' => $data['name'],
            'headers' => $headers,
            'samples' => array_slice($data['rows'], 1, 3),
            'count' => count($data['rows']) - 1,
            'map' => $map,
            'surnameFirst' => $surnameFirst,
            'preview' => $preview,
        ]);
    }

    public function run(Request $request, string $token)
    {
        $data = $this->load($token);
        $fields = array_keys(CustomerImporter::FIELDS);
        $map = array_map(fn ($f) => in_array($f, $fields, true) ? $f : '', (array) $request->input('map', []));
        $surnameFirst = $request->boolean('surname_first');

        $chosen = array_filter($map);
        $single = array_filter($chosen, fn ($f) => $f !== 'notes');
        if (count($single) !== count(array_unique($single))) {
            return back()->withInput()->withErrors(['map' => 'Κάθε στοιχείο μπορεί να αντιστοιχιστεί σε μία μόνο στήλη (εκτός από τις Σημειώσεις, που μπορούν να πάρουν πολλές).']);
        }
        if (! array_intersect($chosen, ['full_name', 'first_name', 'last_name'])) {
            return back()->withInput()->withErrors(['map' => 'Διαλέξτε ποια στήλη έχει το όνομα του πελάτη.']);
        }
        if (! in_array('phone', $chosen, true)) {
            return back()->withInput()->withErrors(['map' => 'Διαλέξτε ποια στήλη έχει το κινητό· είναι η ταυτότητα του πελάτη.']);
        }
        if ($request->input('action') === 'preview') {
            return back()->withInput();
        }

        $result = CustomerImporter::import(array_slice($data['rows'], 1), $map, $surnameFirst, true, $data['rows'][0]);
        File::delete($this->file($token));

        return redirect()->route('admin.customers.import')->with('import', $result + ['file' => $data['name']]);
    }

    private function load(string $token): array
    {
        $path = $this->file($token);
        if (! is_file($path)) {
            abort(redirect()->route('admin.customers.import')->withErrors(['file' => 'Η προσωρινή αποθήκευση του αρχείου έληξε. Ανεβάστε το ξανά.']));
        }

        return json_decode(File::get($path), true);
    }
}
