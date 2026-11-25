@extends('admin.layout')
@section('title', 'Τιμοκατάλογος')
@section('content')
@php
  $eur = fn ($n) => $n === null ? '—' : number_format((float) $n, 0, ',', '.').' €';
  $fmt = fn ($d) => $d->locale('el')->isoFormat('D MMM');
@endphp
<div class="top">
  <div><a class="crumb" href="{{ route('admin.fleet.index') }}">← Στόλος</a><h1>Τιμοκατάλογος {{ $year }}</h1></div>
  <form class="toolbar" method="get">
    <select class="control" name="year" style="min-width:0;width:auto" onchange="this.form.submit()" aria-label="Έτος">@foreach($years as $y)<option @selected($y === $year)>{{ $y }}</option>@endforeach</select>
    <label class="hint" for="date">Τιμή στις</label>
    <input class="control" type="date" id="date" name="date" value="{{ $checkDate?->toDateString() }}" style="min-width:0;width:auto">
    <button class="btn btn-ghost btn-sm" type="submit">Έλεγχος</button>
    @if($checkDate)<a class="btn-link" href="{{ route('admin.pricing.index', ['year' => $year]) }}">καθαρισμός</a>@endif
  </form>
</div>

<p class="hint" style="margin:-.6rem 0 1rem;max-width:72ch">Η <b>βασική τιμή</b> ισχύει όλο τον χρόνο. Μέσα σε μια <b>περίοδο</b> ισχύει η τιμή της περιόδου. Αν δύο περίοδοι πέφτουν στις ίδιες μέρες, ισχύει η πιο σύντομη (π.χ. «15 Αυγούστου» μέσα στην «Υψηλή σεζόν»). Κενό κελί = βασική τιμή· κενή βασική = «κατόπιν αιτήματος».</p>

@foreach($overlaps as [$a, $b])
  <div class="notice" style="margin-bottom:.6rem">Οι περίοδοι «{{ $a->name }}» και «{{ $b->name }}» έχουν κοινές μέρες. Στις κοινές μέρες ισχύει η «{{ $a->days() <= $b->days() ? $a->name : $b->name }}».</div>
@endforeach

<form method="post" action="{{ route('admin.pricing.save') }}" id="grid-form">
  @csrf @method('put')
  <div class="card">
    <div class="table-wrap"><table class="price-grid">
      <thead><tr>
        <th>Όχημα</th>
        <th class="r">Βασική<br><span class="muted" style="text-transform:none;letter-spacing:0;font-weight:500">όλο τον χρόνο</span></th>
        @foreach($periods as $p)
          <th class="r {{ $activePeriods->contains('id', $p->id) ? 'is-active' : '' }}">{{ $p->name }}<br><span class="muted" style="text-transform:none;letter-spacing:0;font-weight:500">{{ $fmt($p->starts_on) }} – {{ $fmt($p->ends_on) }}</span></th>
        @endforeach
        @if($checkDate)<th class="r is-check">Ισχύει στις<br>{{ $checkDate->format('d/m/Y') }}</th>@endif
      </tr></thead>
      <tbody>
      @foreach($vehicles as $v)
        <tr>
          <td><b>{{ $v->name }}</b><span class="sub">{{ $v->label_el }}@unless($v->is_active) · κρυφό @endunless</span></td>
          <td class="r"><input class="control num price-in" name="base[{{ $v->id }}]" type="number" min="0" step="1" value="{{ $v->daily_rate !== null ? (float) $v->daily_rate : '' }}" aria-label="Βασική τιμή {{ $v->name }}" placeholder="—"></td>
          @foreach($periods as $p)
            @php($val = $rates[$v->id][$p->id] ?? null)
            <td class="r {{ $activePeriods->contains('id', $p->id) ? 'is-active' : '' }}"><input class="control num price-in" name="rates[{{ $v->id }}][{{ $p->id }}]" type="number" min="0" step="1" value="{{ $val !== null ? (float) $val : '' }}" aria-label="{{ $p->name }} {{ $v->name }}" placeholder="—"></td>
          @endforeach
          @if($checkDate)<td class="r is-check num"><b>{{ $check[$v->id] === null ? 'κατόπιν αιτ.' : $eur($check[$v->id]) }}</b></td>@endif
        </tr>
      @endforeach
      </tbody>
    </table></div>
  </div>
  <div class="save-bar"><span class="hint">Τιμές ανά ημέρα, με ΦΠΑ.</span><button class="btn btn-primary" type="submit">Αποθήκευση τιμοκαταλόγου</button></div>
</form>

<div style="margin-top:1rem;display:grid;gap:0">
  <section class="card">
    <div class="card-head"><h2>Περίοδοι {{ $year }}</h2></div>
    @forelse($periods as $p)
      <form class="period-row" method="post" action="{{ route('admin.pricing.periods.update', $p) }}">
        @csrf @method('put')
        <input class="control" name="name" value="{{ $p->name }}" aria-label="Όνομα" required>
        <input class="control" name="starts_on" type="date" value="{{ $p->starts_on->toDateString() }}" aria-label="Από" required>
        <input class="control" name="ends_on" type="date" value="{{ $p->ends_on->toDateString() }}" aria-label="Έως" required>
        <select class="control" name="adjust" aria-label="Αλλαγή τιμών">
          <option value="">Τιμές ίδιες</option>@foreach([-20,-10,-5,5,10,15,20,30] as $pc)<option value="{{ $pc }}">{{ $pc > 0 ? '+' : '' }}{{ $pc }}% σε όλες</option>@endforeach
        </select>
        <button class="btn btn-ghost btn-sm" type="submit">Αποθήκευση</button>
        <button class="btn btn-danger btn-sm" type="submit" form="del-{{ $p->id }}">Διαγραφή</button>
      </form>
      <form id="del-{{ $p->id }}" method="post" action="{{ route('admin.pricing.periods.destroy', $p) }}" onsubmit="return confirm('Διαγραφή της περιόδου «{{ $p->name }}» και των τιμών της;')">@csrf @method('delete')</form>
    @empty
      <p class="empty">Δεν υπάρχουν περίοδοι για το {{ $year }}. Προσθέστε την πρώτη δεξιά.</p>
    @endforelse
  </section>

  <section class="card">
    <div class="card-head"><h2>Νέα περίοδος</h2></div>
    <form class="card-body form-grid" method="post" action="{{ route('admin.pricing.periods.store') }}" style="grid-template-columns:repeat(auto-fill,minmax(180px,1fr))">
      @csrf
      <div class="field full"><label class="lbl" for="np-name">Όνομα</label><input class="control" id="np-name" name="name" placeholder="π.χ. Υψηλή σεζόν" required></div>
      <div class="field"><label class="lbl" for="np-from">Από</label><input class="control" id="np-from" name="starts_on" type="date" required></div>
      <div class="field"><label class="lbl" for="np-to">Έως</label><input class="control" id="np-to" name="ends_on" type="date" required></div>
      <div class="field full"><label class="lbl" for="np-fill">Αρχικές τιμές</label>
        <select class="control" id="np-fill" name="fill" onchange="const v=this.value;this.form.copy_from.value=v.startsWith('c')?v.slice(1):'';this.form.percent.value=v.startsWith('p')?v.slice(1):''">
          <option value="">Κενές (τις συμπληρώνω εγώ)</option>
          @foreach([10,20,30,50,80,100] as $pc)<option value="p{{ $pc }}">Βασική τιμή +{{ $pc }}%</option>@endforeach
          <option value="p-10">Βασική τιμή −10%</option><option value="p-20">Βασική τιμή −20%</option>
          @foreach(\App\Models\RatePeriod::orderByDesc('starts_on')->limit(12)->get() as $src)<option value="c{{ $src->id }}">Αντιγραφή από «{{ $src->name }}» {{ $src->starts_on->year }}</option>@endforeach
        </select>
        <input type="hidden" name="copy_from"><input type="hidden" name="percent">
      </div>
      <div class="full"><button class="btn btn-primary" type="submit">Προσθήκη περιόδου</button></div>
    </form>
  </section>
</div>
@endsection
