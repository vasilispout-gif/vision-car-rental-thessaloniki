@extends('admin.layout')
@section('title', 'Πελατολόγιο')
@section('content')
<div class="top"><h1>Πελατολόγιο</h1>
  <div class="actions" style="display:flex;gap:.6rem;flex-wrap:wrap">
    @can('admin')<a class="btn btn-primary" href="{{ route('admin.customers.import') }}">Εισαγωγή από Excel</a>@endcan
    <a class="btn btn-ghost" href="{{ route('admin.customers.export', request()->only('q', 'marketing')) }}">Εξαγωγή σε Excel (CSV)</a></div></div>
<div class="kpis">
  <div class="kpi"><small>Πελάτες</small><b class="num">{{ $total }}</b></div>
  <a class="kpi" href="{{ route('admin.customers.index', ['marketing' => 1]) }}"><small>Δέχονται προσφορές</small><b class="num">{{ $consenting }}</b></a>
</div>
<div class="card">
  <div class="card-head"><h2>Όλοι οι πελάτες</h2>
    <form class="toolbar" method="get">
      <label class="check"><input type="checkbox" name="marketing" value="1" @checked(request('marketing')) onchange="this.form.submit()"> Μόνο όσοι δέχονται προσφορές</label>
      <input class="control" type="search" name="q" value="{{ $q }}" placeholder="Κινητό, όνομα, email, ξενοδοχείο" aria-label="Αναζήτηση">
      <button class="btn btn-ghost" type="submit">Αναζήτηση</button>
    </form></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Κινητό (ID)</th><th>Πελάτης</th><th>Ξενοδοχείο</th><th>Τελ. ενοικίαση</th><th class="r">Ενοικιάσεις</th><th class="r">Πληρωμές</th><th>Προσφορές</th></tr></thead>
    <tbody>
    @forelse($customers as $c)
      <tr class="link" onclick="location.href='{{ route('admin.customers.show', $c) }}'">
        <td class="num"><a class="code" href="{{ route('admin.customers.show', $c) }}">{{ $c->phone_id ?: '—' }}</a></td>
        <td>{{ $c->full_name }}</td>
        <td>{{ $c->hotel }}</td>
        <td class="num">{{ $c->lastRental()?->format('d/m/Y') }}</td>
        <td class="r num">{{ $c->totalRentals() ?: '' }}</td>
        <td class="r num"><b>{{ number_format((float) $c->paid_total, 2, ',', '.') }} €</b></td>
        <td>{!! $c->marketing_consent ? '<span class="pill st-yes">Ναι</span>' : '<span class="pill st-no">Όχι</span>' !!}</td>
      </tr>
    @empty
      <tr><td colspan="7" class="empty">Δεν βρέθηκαν πελάτες. Δημιουργούνται αυτόματα με κάθε κράτηση από το site, ή περάστε το υπάρχον πελατολόγιο με «Εισαγωγή από Excel».</td></tr>
    @endforelse
    </tbody></table></div>
  @include('admin.partials.pager', ['paginator' => $customers])
</div>
@endsection
