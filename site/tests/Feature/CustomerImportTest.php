<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use App\Support\CustomerImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use ZipArchive;

class CustomerImportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::create(['name' => 'A', 'email' => 'a@v.local', 'password' => 'x', 'role' => 'admin', 'is_active' => true]);
    }

    private function upload(UploadedFile $file): string
    {
        $res = $this->actingAs($this->admin)->post('/admin/customers/import', ['file' => $file])->assertSessionHasNoErrors();
        $url = $res->headers->get('Location');
        $this->assertMatchesRegularExpression('#/admin/customers/import/[a-z0-9]{32}$#', $url);

        return $url;
    }

    public function test_greek_csv_with_duplicates_fills_only_missing_fields(): void
    {
        // Already in the system, with a note and no address.
        Customer::create(['first_name' => 'Γιάννης', 'last_name' => 'Παπαδόπουλος', 'email' => 'giannis@example.com', 'notes' => 'Καλός πελάτης', 'country' => 'Ελλάδα']);

        $csv = "Ονοματεπώνυμο;E-mail;Κινητό;Χώρα;Διεύθυνση;Newsletter;Ημ. γέννησης\n"
            ."Γιάννης Παπαδόπουλος;GIANNIS@example.com;6941234567;Greece;Ερμού 1, Αθήνα;Ναι;01/02/1985\n"
            ."Maria Rossi;maria@example.it;+39 333 1234567;Italia;;;\n"
            ."Χωρίς Στοιχεία;;;;;;\n"
            ."John Smith;;0044 7700 900123;UK;;yes;\n"
            ."John Smith;;+44 7700 900123;UK;;;\n";
        $file = UploadedFile::fake()->createWithContent('pelates.csv', iconv('UTF-8', 'Windows-1253', $csv));

        $url = $this->upload($file);
        $page = $this->actingAs($this->admin)->get($url)->assertOk()->assertSee('Ονοματεπώνυμο')->assertSee('5 γραμμές');
        $page->assertSee('<option value="full_name" selected>', false)->assertSee('<option value="email" selected>', false);

        $res = $this->actingAs($this->admin)->post($url, [
            'map' => ['full_name', 'email', 'phone', 'country', 'address', 'marketing_consent', 'date_of_birth'],
            'action' => 'import',
        ])->assertRedirect('/admin/customers/import');
        $r = session('import');

        $this->assertSame(2, $r['created']);           // Maria, John
        $this->assertSame(1, $r['updated']);           // Γιάννης: phone, address, birth date added
        $this->assertCount(2, $r['skipped']);          // no contact details; second John (same phone)
        $this->assertSame(4, $r['skipped'][0]['line']);

        $g = Customer::where('email', 'giannis@example.com')->first();
        $this->assertSame('Ελλάδα', $g->country);       // not overwritten
        $this->assertSame('Ερμού 1, Αθήνα', $g->address);
        $this->assertSame(['+30', '6941234567'], [$g->phone_prefix, $g->phone]);
        $this->assertSame('1985-02-01', $g->date_of_birth->toDateString());
        $this->assertFalse($g->marketing_consent);      // consent of existing customers is not changed by an import

        $m = Customer::where('email', 'maria@example.it')->first();
        $this->assertSame(['Maria', 'Rossi', '+39', '3331234567'], [$m->first_name, $m->last_name, $m->phone_prefix, $m->phone]);
        $this->assertFalse($m->marketing_consent);

        $j = Customer::where('last_name', 'Smith')->first();
        $this->assertSame('+44', $j->phone_prefix);
        $this->assertTrue($j->marketing_consent);
        $this->assertNotNull($j->marketing_consent_at);

        // Same file again: nothing new.
        $url = $this->upload(UploadedFile::fake()->createWithContent('pelates.csv', iconv('UTF-8', 'Windows-1253', $csv)));
        $this->actingAs($this->admin)->post($url, ['map' => ['full_name', 'email', 'phone', 'country', 'address', 'marketing_consent', 'date_of_birth'], 'action' => 'import']);
        $this->assertSame(0, session('import')['created']);
        $this->assertSame(3, Customer::count());
    }

    public function test_xlsx_with_separate_name_columns_and_excel_dates(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'x').'.xlsx';
        $this->makeXlsx($path, [
            ['Επώνυμο', 'Όνομα', 'Τηλέφωνο', 'Email', 'Λήξη διπλώματος', 'Σημειώσεις'],
            ['Νικολάου', 'Ελένη', '2289012345', 'eleni@example.gr', 46000, 'VIP'],
            ['Müller', 'Hans', '+49 151 2345678', '', 45292, ''],
        ]);
        $url = $this->upload(new UploadedFile($path, 'clients.xlsx', null, null, true));

        $page = $this->actingAs($this->admin)->get($url)->assertOk()->assertSee('Νικολάου');
        $guess = CustomerImporter::guess(['Επώνυμο', 'Όνομα', 'Τηλέφωνο', 'Email', 'Λήξη διπλώματος', 'Σημειώσεις']);
        $this->assertSame(['last_name', 'first_name', 'phone', 'email', 'licence_expires_on', 'notes'], $guess);

        $this->actingAs($this->admin)->post($url, ['map' => $guess, 'action' => 'import'])->assertRedirect();
        $this->assertSame(2, session('import')['created']);

        $e = Customer::where('email', 'eleni@example.gr')->first();
        $this->assertSame(['Ελένη', 'Νικολάου', '+30', '2289012345', 'VIP'], [$e->first_name, $e->last_name, $e->phone_prefix, $e->phone, $e->notes]);
        $this->assertSame('2025-12-09', $e->licence_expires_on->toDateString());
        $this->assertSame('+49', Customer::where('last_name', 'Müller')->value('phone_prefix'));
    }

    public function test_mapping_needs_name_and_contact_and_staff_cannot_import(): void
    {
        $url = $this->upload(UploadedFile::fake()->createWithContent('a.csv', "Name,Mail\nA B,a@b.gr\n"));
        $this->actingAs($this->admin)->post($url, ['map' => ['', 'email'], 'action' => 'import'])->assertSessionHasErrors('map');
        $this->actingAs($this->admin)->post($url, ['map' => ['full_name', ''], 'action' => 'import'])->assertSessionHasErrors('map');
        $this->assertSame(0, Customer::count());

        $staff = User::create(['name' => 'S', 'email' => 's@v.local', 'password' => 'x', 'role' => 'staff', 'is_active' => true]);
        $this->actingAs($staff)->get('/admin/customers/import')->assertForbidden();
        $this->actingAs($staff)->get('/admin/customers')->assertOk()->assertDontSee('/admin/customers/import"', false);
    }

    public function test_hotel_last_rental_and_count_become_customer_fields(): void
    {
        $headers = ['Ονοματεπώνυμο', 'Τηλέφωνο', 'Ξενοδοχείο (τελευταίο)', 'Τελευταία ενοικίαση', 'Ενοικιάσεις', 'Συγκατάθεση marketing'];
        $map = CustomerImporter::guess($headers);
        $this->assertSame(['full_name', 'phone', 'hotel', 'last_rental_on', 'previous_rentals', 'marketing_consent'], $map);

        $r = CustomerImporter::import([['Anna Bianchi', '+39 333 7654321', 'Cavo Tagoo', '14/08/2025', '2', 'Όχι']], $map, false, true, $headers);
        $this->assertSame(1, $r['created']);
        $c = Customer::first();
        $this->assertSame(['Cavo Tagoo', '2025-08-14', 2], [$c->hotel, $c->last_rental_on->toDateString(), $c->previous_rentals]);
        $this->assertNull($c->notes);
        $this->assertSame(['+39', '3337654321'], [$c->phone_prefix, $c->phone]);
        $this->assertSame(2, $c->totalRentals());
        $this->assertSame('2025-08-14', $c->lastRental()->toDateString());

        $admin = $this->admin;
        $this->actingAs($admin)->get('/admin/customers')->assertSee('Cavo Tagoo')->assertSee('14/08/2025');
        $this->actingAs($admin)->get('/admin/customers?q=tagoo')->assertSee('Anna');
        $this->actingAs($admin)->get("/admin/customers/{$c->id}")->assertSee('value="Cavo Tagoo"', false)->assertSee('value="2025-08-14"', false);

        // Several columns can still go into the notes, each with its title.
        $r = CustomerImporter::import([['Bo Li', '+44 7700 900999', 'X', 'Y']], ['full_name', 'phone', 'notes', 'notes'], false, true, ['Όνομα', 'Τηλ', 'Α', 'Β']);
        $this->assertSame('Α: X · Β: Y', Customer::where('last_name', 'Li')->value('notes'));
    }

    public function test_old_xls_is_refused_with_instructions(): void
    {
        $this->actingAs($this->admin)->post('/admin/customers/import', ['file' => UploadedFile::fake()->createWithContent('old.xls', 'xx')])
            ->assertSessionHasErrors(['file' => 'Το παλιό .xls δεν διαβάζεται. Στο Excel: Αρχείο → Αποθήκευση ως → «Βιβλίο εργασίας Excel (.xlsx)» ή «CSV UTF-8».']);
    }

    /** Minimal real .xlsx: shared strings, numbers, a date style on column E. */
    private function makeXlsx(string $path, array $rows): void
    {
        $strings = [];
        $sheetRows = '';
        foreach ($rows as $ri => $row) {
            $cells = '';
            foreach ($row as $ci => $v) {
                $ref = chr(65 + $ci).($ri + 1);
                if ($v === '') {
                    continue;
                }
                if (is_int($v)) {
                    $style = $ci === 4 ? ' s="1"' : '';
                    $cells .= "<c r=\"{$ref}\"{$style}><v>{$v}</v></c>";
                } else {
                    $strings[] = $v;
                    $cells .= "<c r=\"{$ref}\" t=\"s\"><v>".(count($strings) - 1).'</v></c>';
                }
            }
            $sheetRows .= '<row r="'.($ri + 1).'">'.$cells.'</row>';
        }
        $sst = '<?xml version="1.0" encoding="UTF-8"?><sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .implode('', array_map(fn ($s) => '<si><t>'.htmlspecialchars($s).'</t></si>', $strings)).'</sst>';

        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"/>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Πελάτες" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><cellXfs count="2"><xf numFmtId="0"/><xf numFmtId="14"/></cellXfs></styleSheet>');
        $zip->addFromString('xl/sharedStrings.xml', $sst);
        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'.$sheetRows.'</sheetData></worksheet>');
        $zip->close();
    }
}
