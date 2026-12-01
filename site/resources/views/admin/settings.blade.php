@extends('admin.layout')
@section('title', 'Ρυθμίσεις')
@section('content')
<div class="top"><h1>Ρυθμίσεις</h1></div>

<form class="card" method="post" action="{{ route('admin.settings.update') }}">
  @csrf @method('put')
  <div class="card-head"><h2>Στοιχεία επιχείρησης</h2><span class="hint">Εμφανίζονται στο site και στα email.</span></div>
  <div class="card-body form-grid">
    @foreach(\App\Http\Controllers\Admin\SettingsController::FIELDS as $key => $label)
      <div class="field"><label class="lbl" for="s-{{ $key }}">{{ $label }}</label><input class="control" id="s-{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}"></div>
    @endforeach
    <div class="full"><button class="btn btn-primary" type="submit">Αποθήκευση</button></div>
  </div>
</form>

<form class="card" method="post" action="{{ route('admin.settings.texts') }}">
  @csrf @method('put')
  <div class="card-head"><h2>Όροι &amp; απόρρητο</h2><span class="hint">Εμφανίζονται στις σελίδες <a class="btn-link" href="{{ route('terms') }}" target="_blank">Όροι και προϋποθέσεις</a> και <a class="btn-link" href="{{ route('privacy') }}" target="_blank">Πολιτική απορρήτου</a>, και οι όροι τυπώνονται στο προσυμβόλαιο.</span></div>
  <div class="card-body" style="padding-bottom:0"><div class="notice">
    <b>Πώς γράφονται οι όροι:</b> γραμμή που αρχίζει με <code>## </code> = τίτλος ενότητας · <code>- </code> = κουκκίδα · <code>&nbsp;&nbsp;- </code> (δύο κενά μπροστά) = υπο-κουκκίδα · κενή γραμμή = νέα παράγραφος.<br>
    Τα <code>[ΑΠΑΛΛΑΓΗ]</code>, <code>[ΕΓΓΥΗΣΗ]</code>, <code>[ΠΡΟΚΑΤΑΒΟΛΗ]</code>, <code>[ΣΤΟΙΧΕΙΑ_ΕΤΑΙΡΕΙΑΣ]</code>, <code>[ΔΙΕΥΘΥΝΣΗ]</code>, <code>[ΤΗΛΕΦΩΝΟ]</code>, <code>[EMAIL]</code> συμπληρώνονται αυτόματα από τα «Στοιχεία επιχείρησης» παραπάνω.<br>
    Κάθε κράτηση κρατά την έκδοση των όρων που αποδέχτηκε ο πελάτης· αλλαγές εδώ ισχύουν μόνο για νέες κρατήσεις.<br>
    <b>Συχνές ερωτήσεις:</b> <code>## </code> = ενότητα · <code>Q: </code> = ερώτηση (οι επόμενες γραμμές είναι η απάντηση) · <code>Q+: </code> = εμφανίζεται και στην αρχική · <code>[κείμενο](/oroi)</code> = σύνδεσμος · <code>[ΑΥΤΟΜΑΤΑ]</code> = τα αυτόματα αυτοκίνητα του στόλου.
  </div></div>
  <div class="card-body form-grid">
    @foreach(\App\Http\Controllers\Admin\SettingsController::TEXTS as $key => $label)
      <div class="field full"><label class="lbl" for="t-{{ $key }}">{{ $label }}</label><textarea class="control" id="t-{{ $key }}" name="{{ $key }}" rows="{{ in_array($key, ['terms_el', 'faq_el']) ? 28 : 10 }}" style="font-family:ui-monospace,monospace;font-size:.86rem">{{ old($key, $values[$key] ?? '') }}</textarea></div>
    @endforeach
    <div class="full"><button class="btn btn-primary" type="submit">Αποθήκευση κειμένων</button></div>
  </div>
</form>

<section class="card">
  <div class="card-head"><h2>Πρόσθετα</h2><span class="hint">«Ανά ημέρα» με ανώτατο όριο, «Σταθερή» ανά ενοικίαση, «Δωρεάν», ή «Κατόπιν αιτήματος».</span></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Όνομα (ελ.)</th><th>Όνομα (αγγλ.)</th><th>Χρέωση</th><th>Τιμή €</th><th>Όριο €</th><th>Μέγ. τεμ.</th><th>Ενεργό</th><th></th></tr></thead>
    <tbody>@foreach($extras as $x)
      <tr>
        <td><input form="ex-{{ $x->id }}" class="control" name="name_el" value="{{ $x->name_el }}" aria-label="Όνομα"></td>
        <td><input form="ex-{{ $x->id }}" class="control" name="name_en" value="{{ $x->name_en }}" aria-label="Name"></td>
        <td><select form="ex-{{ $x->id }}" class="control" name="pricing" aria-label="Χρέωση">
          @foreach(['per_day' => 'Ανά ημέρα', 'flat' => 'Σταθερή', 'free' => 'Δωρεάν', 'on_request' => 'Κατόπιν αιτήματος'] as $k => $l)<option value="{{ $k }}" @selected($x->pricing === $k)>{{ $l }}</option>@endforeach</select></td>
        <td><input form="ex-{{ $x->id }}" class="control num" style="width:90px" name="price" type="number" step="0.01" min="0" value="{{ $x->price }}" aria-label="Τιμή"></td>
        <td><input form="ex-{{ $x->id }}" class="control num" style="width:90px" name="max_total" type="number" step="0.01" min="0" value="{{ $x->max_total }}" aria-label="Όριο"></td>
        <td><input form="ex-{{ $x->id }}" class="control num" style="width:70px" name="max_quantity" type="number" min="1" value="{{ $x->max_quantity }}" aria-label="Μέγιστα τεμάχια"></td>
        <td><label class="switch"><input form="ex-{{ $x->id }}" type="checkbox" name="is_active" value="1" @checked($x->is_active) aria-label="Ενεργό"><span></span></label></td>
        <td><form id="ex-{{ $x->id }}" method="post" action="{{ route('admin.settings.extras.update', $x) }}">@csrf @method('put')<button class="btn btn-ghost btn-sm" type="submit">Αποθήκευση</button></form></td>
      </tr>
    @endforeach</tbody></table></div>
</section>

<section class="card">
  <div class="card-head"><h2>Σημεία παράδοσης</h2><span class="hint">Χρέωση ανά μετάβαση (0 = δωρεάν).</span></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Όνομα (ελ.)</th><th>Όνομα (αγγλ.)</th><th>Σημείωση</th><th>Χρέωση €</th><th>Ενεργό</th><th></th></tr></thead>
    <tbody>@foreach($locations as $l)
      <tr>
        <td><input form="loc-{{ $l->id }}" class="control" name="name_el" value="{{ $l->name_el }}" aria-label="Όνομα"></td>
        <td><input form="loc-{{ $l->id }}" class="control" name="name_en" value="{{ $l->name_en }}" aria-label="Name"></td>
        <td><input form="loc-{{ $l->id }}" class="control" name="note_el" value="{{ $l->note_el }}" aria-label="Σημείωση"></td>
        <td><input form="loc-{{ $l->id }}" class="control num" style="width:90px" name="fee" type="number" step="0.01" min="0" value="{{ $l->fee }}" aria-label="Χρέωση"></td>
        <td><label class="switch"><input form="loc-{{ $l->id }}" type="checkbox" name="is_active" value="1" @checked($l->is_active) aria-label="Ενεργό"><span></span></label></td>
        <td><form id="loc-{{ $l->id }}" method="post" action="{{ route('admin.settings.locations.update', $l) }}">@csrf @method('put')<button class="btn btn-ghost btn-sm" type="submit">Αποθήκευση</button></form></td>
      </tr>
    @endforeach</tbody></table></div>
</section>
@endsection
