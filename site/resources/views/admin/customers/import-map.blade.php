@extends('admin.layout')
@section('title', 'Εισαγωγή πελατών')
@section('content')
<div class="top"><div><a class="crumb" href="{{ route('admin.customers.import') }}">← Άλλο αρχείο</a><h1>Εισαγωγή πελατών</h1></div></div>

<form method="post" action="{{ route('admin.customers.import.run', $token) }}">
  @csrf
  <div class="card" style="margin-bottom:1rem">
    <div class="card-head"><h2>2. Ποια στήλη είναι τι · {{ $fileName }} · {{ $count }} {{ $count === 1 ? 'γραμμή' : 'γραμμές' }}</h2></div>
    <div class="card-body">
      <p class="hint" style="margin-bottom:.8rem">Τα έχουμε μαντέψει από τους τίτλους. Διορθώστε ό,τι δεν ταιριάζει· όσες στήλες δεν χρειάζονται αφήστε τες «Να μην περαστεί». Στις «Σημειώσεις» μπορούν να πάνε πολλές στήλες (π.χ. ξενοδοχείο, ενοικιάσεις)· γράφονται με τον τίτλο τους.</p>
      <div class="table-wrap"><table>
        <thead><tr><th>Στήλη στο αρχείο</th><th>Παραδείγματα</th><th style="min-width:230px">Να περαστεί ως</th></tr></thead>
        <tbody>
        @foreach($headers as $i => $h)
          <tr>
            <td><b>{{ $h !== '' ? $h : 'Στήλη '.($i + 1) }}</b></td>
            <td class="muted">{{ collect($samples)->map(fn ($r) => str_starts_with($r[$i] ?? '', 'xls-date:') ? \App\Support\CustomerImporter::date($r[$i]) : ($r[$i] ?? ''))->filter()->map(fn ($v) => \Illuminate\Support\Str::limit($v, 28))->implode(' · ') }}</td>
            <td><select class="control" name="map[{{ $i }}]" aria-label="Στήλη {{ $h }}">
              <option value="">— Να μην περαστεί —</option>
              @foreach(\App\Support\CustomerImporter::FIELDS as $f => $label)
                <option value="{{ $f }}" @selected(($map[$i] ?? '') === $f)>{{ $label }}</option>
              @endforeach
            </select></td>
          </tr>
        @endforeach
        </tbody>
      </table></div>
      <label class="check" style="margin-top:.9rem"><input type="checkbox" name="surname_first" value="1" @checked($surnameFirst)>
        Στο «Ονοματεπώνυμο» γράφεται πρώτα το επώνυμο (π.χ. «Παπαδόπουλος Γιάννης»)</label>
    </div>
  </div>

  <div class="card" style="margin-bottom:1rem">
    <div class="card-head"><h2>3. Έτσι θα αποθηκευτούν οι πρώτοι</h2>
      <button class="btn btn-ghost btn-sm" type="submit" name="action" value="preview">Ανανέωση προεπισκόπησης</button></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Όνομα</th><th>Επώνυμο</th><th>Email</th><th>Κινητό</th><th>Χώρα</th><th style="min-width:240px">Άλλα</th><th></th></tr></thead>
      <tbody>
      @foreach($preview as [$a, $err])
        <tr>
          <td>{{ $a['first_name'] ?? '' }}</td><td>{{ $a['last_name'] ?? '' }}</td><td>{{ $a['email'] ?? '' }}</td>
          <td class="num" style="white-space:nowrap">{{ trim(($a['phone_prefix'] ?? '').' '.($a['phone'] ?? '')) }}</td><td>{{ $a['country'] ?? '' }}</td>
          <td class="hint">{{ collect($a)->except(['first_name', 'last_name', 'email', 'phone', 'phone_prefix', 'country'])->map(fn ($v, $k) => (\App\Support\CustomerImporter::FIELDS[$k] ?? $k).': '.(is_bool($v) ? ($v ? 'Ναι' : 'Όχι') : \Illuminate\Support\Str::limit((string) $v, 30)))->implode(' · ') }}</td>
          <td>@if($err)<span class="pill st-no">Θα παραλειφθεί: {{ $err }}</span>@else<span class="pill st-yes">OK</span>@endif</td>
        </tr>
      @endforeach
      </tbody>
    </table></div>
  </div>

  <div class="actions" style="display:flex;gap:.8rem;align-items:center;flex-wrap:wrap">
    <button class="btn btn-primary" type="submit" name="action" value="import">Εισαγωγή {{ $count }} πελατών</button>
    <span class="hint">Οι πελάτες αναγνωρίζονται από το κινητό (ID): ίδιο κινητό = ίδιος πελάτης, δεν ξαναγράφεται.</span>
  </div>
</form>
@endsection
