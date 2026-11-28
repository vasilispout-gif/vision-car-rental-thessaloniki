@extends('admin.layout')
@section('title', 'Εισαγωγή πελατών')
@section('content')
<div class="top"><div><a class="crumb" href="{{ route('admin.customers.index') }}">← Πελατολόγιο</a><h1>Εισαγωγή πελατών</h1></div></div>

@if($r = session('import'))
<div class="card" style="margin-bottom:1rem">
  <div class="card-head"><h2>Έγινε η εισαγωγή · {{ $r['file'] }}</h2></div>
  <div class="card-body">
    <div class="kpis" style="margin:0 0 1rem">
      <div class="kpi"><small>Νέοι πελάτες</small><b class="num">{{ $r['created'] }}</b></div>
      <div class="kpi"><small>Υπήρχαν, συμπληρώθηκαν στοιχεία</small><b class="num">{{ $r['updated'] }}</b></div>
      <div class="kpi"><small>Υπήρχαν ήδη, χωρίς αλλαγή</small><b class="num">{{ $r['unchanged'] }}</b></div>
      <div class="kpi"><small>Παραλείφθηκαν</small><b class="num">{{ count($r['skipped']) }}</b></div>
    </div>
    @if($r['skipped'])
      <p class="hint">Οι γραμμές που παραλείφθηκαν (ο αριθμός είναι η γραμμή στο Excel). Μπορείτε να τις διορθώσετε στο αρχείο και να το ανεβάσετε ξανά: όσοι πελάτες έχουν ήδη περαστεί δεν θα διπλοεγγραφούν.</p>
      <div class="table-wrap"><table>
        <thead><tr><th class="r">Γραμμή</th><th>Πελάτης</th><th>Αιτία</th></tr></thead>
        <tbody>@foreach(array_slice($r['skipped'], 0, 300) as $s)<tr><td class="r num">{{ $s['line'] }}</td><td>{{ $s['name'] }}</td><td>{{ $s['reason'] }}</td></tr>@endforeach</tbody>
      </table></div>
      @if(count($r['skipped']) > 300)<p class="hint">…και άλλες {{ count($r['skipped']) - 300 }}.</p>@endif
    @endif
    <p style="margin-top:1rem"><a class="btn btn-primary" href="{{ route('admin.customers.index') }}">Δείτε το πελατολόγιο</a></p>
  </div>
</div>
@endif

<div class="card">
  <div class="card-head"><h2>1. Ανεβάστε το αρχείο</h2></div>
  <div class="card-body" style="display:grid;gap:1rem;max-width:720px">
    <p>Excel (<b>.xlsx</b>) ή <b>CSV</b>. Η πρώτη γραμμή πρέπει να έχει τους τίτλους των στηλών (π.χ. Όνομα, Επώνυμο, Email, Κινητό). Στο επόμενο βήμα θα δείτε ποια στήλη πάει πού, πριν αποθηκευτεί οτιδήποτε.</p>
    <form method="post" action="{{ route('admin.customers.import.upload') }}" enctype="multipart/form-data" class="inline" style="display:flex;gap:.8rem;flex-wrap:wrap;align-items:end">
      @csrf
      <div class="field"><label class="lbl" for="file">Αρχείο πελατών</label>
        <input class="control" id="file" name="file" type="file" accept=".xlsx,.csv,.txt" required></div>
      <button class="btn btn-primary" type="submit">Συνέχεια →</button>
    </form>
    <div class="notice">
      <b>Το κινητό είναι η ταυτότητα του πελάτη.</b> Αν υπάρχει ήδη πελάτης με το ίδιο κινητό, δεν φτιάχνεται δεύτερος. Γραμμές χωρίς κινητό παραλείπονται.
      Συμπληρώνονται μόνο όσα στοιχεία του λείπουν· ό,τι έχετε ήδη γράψει δεν αλλάζει.
    </div>
    <p class="hint"><b>Προσφορές (GDPR):</b> οι πελάτες που εισάγονται μπαίνουν με «Δέχεται προσφορές: Όχι», εκτός αν το αρχείο έχει στήλη που λέει «Ναι»
      (βάλτε «Ναι» μόνο σε όσους έχουν πράγματι συμφωνήσει να λαμβάνουν προσφορές).</p>
  </div>
</div>
@endsection
