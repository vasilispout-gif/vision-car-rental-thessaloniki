@extends('admin.layout')
@section('title', 'Στατιστικά')
@section('content')
@php
  $eur = fn ($n) => number_format((float) $n, 0, ',', '.').' €';
  $delta = function ($now, $before) { if (! $before) return null; return round(($now - $before) / $before * 100); };
  $periods = ['month' => 'Αυτός ο μήνας', 'last_month' => 'Προηγούμενος μήνας', 'season' => 'Σεζόν (Απρ–Οκτ)', 'year' => 'Φέτος', 'last_year' => 'Πέρσι', 'custom' => 'Επιλογή ημερομηνιών'];
  $max = max(1, $monthly->max('revenue'));
  $step = $max <= 1000 ? 250 : ($max <= 5000 ? 1000 : ($max <= 20000 ? 5000 : ($max <= 50000 ? 10000 : 25000)));
  $top = (int) ceil($max / $step) * $step;
  $ticks = range(0, $top, $step);
  $peak = $monthly->sortByDesc('revenue')->first();
  $months = ['Ιαν','Φεβ','Μαρ','Απρ','Μαΐ','Ιουν','Ιουλ','Αυγ','Σεπ','Οκτ','Νοε','Δεκ'];
@endphp
<div class="top">
  <div><h1>Στατιστικά</h1><p class="muted" style="margin-top:.2rem">{{ $from->format('d/m/Y') }} – {{ $to->format('d/m/Y') }}</p></div>
  <form class="toolbar" method="get" id="stats-filter">
    <select class="control" name="period" style="min-width:0;width:auto" aria-label="Περίοδος" onchange="document.getElementById('custom-range').hidden=this.value!=='custom'; if(this.value!=='custom') this.form.submit()">
      @foreach($periods as $k => $label)<option value="{{ $k }}" @selected($period === $k)>{{ $label }}</option>@endforeach
    </select>
    <span id="custom-range" @if($period !== 'custom') hidden @endif style="display:inline-flex;gap:.4rem">
      <input class="control" type="date" name="from" value="{{ $from->toDateString() }}" style="min-width:0;width:auto" aria-label="Από">
      <input class="control" type="date" name="to" value="{{ $to->toDateString() }}" style="min-width:0;width:auto" aria-label="Έως">
      <button class="btn btn-ghost btn-sm" type="submit">Εμφάνιση</button>
    </span>
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.stats.export', request()->query()) }}">Εξαγωγή CSV</a>
  </form>
</div>

<div class="kpis kpis-5">
  @php($d = $delta($kpis['revenue'], $kpis['revenue_prev']))
  <div class="kpi"><small>Έσοδα</small><b class="num">{{ $eur($kpis['revenue']) }}</b>
    <span class="kpi-delta {{ $d === null ? '' : ($d >= 0 ? 'up' : 'down') }}">{{ $d === null ? 'χωρίς σύγκριση με πέρσι' : ($d >= 0 ? '▲ +' : '▼ ').$d.'% από πέρσι' }}</span></div>
  <div class="kpi"><small>Αναμονή προκαταβολής</small><b class="num">{{ $eur($kpis['pending']) }}</b><span class="kpi-delta">αξία προκρατήσεων με αίτημα</span></div>
  @php($d2 = $delta($kpis['bookings'], $kpis['bookings_prev']))
  <div class="kpi"><small>Κρατήσεις</small><b class="num">{{ $kpis['bookings'] }}</b>
    <span class="kpi-delta {{ $d2 === null ? '' : ($d2 >= 0 ? 'up' : 'down') }}">{{ $d2 === null ? $kpis['cancelled'].' ακυρώσεις' : ($d2 >= 0 ? '▲ +' : '▼ ').$d2.'% · '.$kpis['cancelled'].' ακυρώσεις' }}</span></div>
  <div class="kpi"><small>Ημέρες ενοικίασης</small><b class="num">{{ number_format($kpis['days'], 0, ',', '.') }}</b><span class="kpi-delta">{{ $kpis['new'] }} νέες προς επιβεβαίωση</span></div>
  <div class="kpi"><small>Μέση αξία κράτησης</small><b class="num">{{ $kpis['avg'] === null ? '—' : $eur($kpis['avg']) }}</b><span class="kpi-delta">πληρωμένες κρατήσεις</span></div>
</div>

<section class="card">
  <div class="card-head"><h2>Έσοδα ανά μήνα · {{ $year }}</h2><span class="hint">Πληρωμένες, σε εξέλιξη και ολοκληρωμένες κρατήσεις, με βάση την ημερομηνία παραλαβής.</span></div>
  <div class="card-body">
    <div class="chart" role="img" aria-label="Έσοδα ανά μήνα {{ $year }}. Υψηλότερος μήνας: {{ $months[$peak['month']->month - 1] }} με {{ $eur($peak['revenue']) }}.">
      <div class="chart-y" aria-hidden="true">@foreach(array_reverse($ticks) as $t)<span>{{ $t >= 10000 ? ($t / 1000).'K' : number_format($t, 0, ',', '.') }}</span>@endforeach</div>
      <div class="chart-plot">
        <div class="chart-grid" aria-hidden="true">@foreach($ticks as $t)<i style="bottom:{{ $t / $top * 100 }}%"></i>@endforeach</div>
        @foreach($monthly as $m)
          @php($h = $m['revenue'] / $top * 100)
          <div class="chart-col" tabindex="0">
            <div class="chart-bar" style="height:{{ $h }}%">@if($m === $peak && $m['revenue'] > 0)<span class="chart-val">{{ $eur($m['revenue']) }}</span>@endif</div>
            <div class="chart-tip" role="tooltip"><b>{{ $m['month']->locale('el')->isoFormat('MMMM YYYY') }}</b><br>{{ $eur($m['revenue']) }} · {{ $m['bookings'] }} κρατήσεις<br><span class="muted">Πέρσι: {{ $eur($m['prev']) }}</span></div>
            <span class="chart-x">{{ $months[$m['month']->month - 1] }}</span>
          </div>
        @endforeach
      </div>
    </div>
    <details style="margin-top:1rem"><summary class="btn-link" style="cursor:pointer">Πίνακας ανά μήνα</summary>
      <div class="table-wrap" style="margin-top:.6rem"><table>
        <thead><tr><th>Μήνας</th><th class="r">Κρατήσεις</th><th class="r">Έσοδα {{ $year }}</th><th class="r">Έσοδα {{ $year - 1 }}</th></tr></thead>
        <tbody>@foreach($monthly as $m)<tr><td>{{ $m['month']->locale('el')->isoFormat('MMMM') }}</td><td class="r num">{{ $m['bookings'] }}</td><td class="r num">{{ $eur($m['revenue']) }}</td><td class="r num muted">{{ $eur($m['prev']) }}</td></tr>@endforeach
          <tr><td><b>Σύνολο</b></td><td class="r num"><b>{{ $monthly->sum('bookings') }}</b></td><td class="r num"><b>{{ $eur($monthly->sum('revenue')) }}</b></td><td class="r num muted">{{ $eur($monthly->sum('prev')) }}</td></tr></tbody>
      </table></div>
    </details>
  </div>
</section>

<section class="card">
  <div class="card-head"><h2>Ανά όχημα</h2><span class="hint">Πληρότητα = πόσες από τις διαθέσιμες ώρες της περιόδου ήταν νοικιασμένο.</span></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Όχημα</th><th class="r">Κρατήσεις</th><th class="r">Ημέρες</th><th class="r">Έσοδα</th><th style="width:30%">Πληρότητα</th></tr></thead>
    <tbody>@foreach($byVehicle as $r)
      <tr><td><b>{{ $r['vehicle']->name }}</b><span class="sub">{{ $r['vehicle']->label_el }}</span></td>
        <td class="r num">{{ $r['bookings'] }}</td><td class="r num">{{ $r['days'] }}</td><td class="r num">{{ $eur($r['revenue']) }}</td>
        <td><div class="meter" title="{{ $r['utilisation'] }}%"><i style="width:{{ $r['utilisation'] }}%"></i></div><span class="meter-v num">{{ $r['utilisation'] }}%</span></td></tr>
    @endforeach</tbody>
  </table></div>
</section>

<div class="split split-even">
  <section class="card">
    <div class="card-head"><h2>Από πού έρχονται οι κρατήσεις</h2></div>
    @php($srcMax = max(1, $bySource->max('bookings')))
    <div class="table-wrap"><table>
      <thead><tr><th>Πηγή</th><th style="width:40%"></th><th class="r">Κρατήσεις</th><th class="r">Έσοδα</th></tr></thead>
      <tbody>@forelse($bySource as $r)
        <tr><td>{{ $r['source'] }}</td><td><div class="meter"><i style="width:{{ $r['bookings'] / $srcMax * 100 }}%"></i></div></td><td class="r num">{{ $r['bookings'] }}</td><td class="r num">{{ $eur($r['revenue']) }}</td></tr>
      @empty<tr><td colspan="4" class="empty">Καμία κράτηση στην περίοδο.</td></tr>@endforelse</tbody>
    </table></div>
  </section>
  <section class="card">
    <div class="card-head"><h2>Πρόσθετα</h2><span class="hint">Σε πληρωμένες κρατήσεις.</span></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Πρόσθετο</th><th class="r">Τεμάχια</th><th class="r">Κρατήσεις</th><th class="r">Έσοδα</th></tr></thead>
      <tbody>@forelse($extras as $r)
        <tr><td>{{ $r['name'] }}</td><td class="r num">{{ $r['qty'] }}</td><td class="r num">{{ $r['bookings'] }}</td><td class="r num">{{ $eur($r['revenue']) }}</td></tr>
      @empty<tr><td colspan="4" class="empty">Κανένα πρόσθετο στην περίοδο.</td></tr>@endforelse</tbody>
    </table></div>
  </section>
</div>

<section class="card">
  <div class="card-head"><h2>Κορυφαίοι πελάτες</h2></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Πελάτης</th><th>Χώρα</th><th class="r">Κρατήσεις</th><th class="r">Έσοδα</th></tr></thead>
    <tbody>@forelse($topCustomers as $r)
      <tr><td><a class="code" href="{{ route('admin.customers.show', $r['customer']) }}">{{ $r['customer']->full_name }}</a></td><td>{{ $r['customer']->country ?: '—' }}</td><td class="r num">{{ $r['bookings'] }}</td><td class="r num">{{ $eur($r['revenue']) }}</td></tr>
    @empty<tr><td colspan="4" class="empty">Καμία πληρωμένη κράτηση στην περίοδο.</td></tr>@endforelse</tbody>
  </table></div>
</section>
@endsection
