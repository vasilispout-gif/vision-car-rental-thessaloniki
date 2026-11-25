@extends('admin.layout')
@section('title', $scope === 'pre' ? 'Προκρατήσεις' : 'Κρατήσεις')
@section('content')
<div class="top">
  <div><h1>{{ $scope === 'pre' ? 'Προκρατήσεις' : 'Κρατήσεις' }}</h1>
    <p class="muted" style="margin-top:.2rem">{{ $scope === 'pre' ? 'Το όχημα κρατιέται για τον πελάτη μέχρι να πληρώσει την προκαταβολή. Μετά την πληρωμή γίνεται κράτηση.' : 'Επιβεβαιωμένες κρατήσεις, με προκαταβολή πληρωμένη.' }}</p></div>
  <a class="btn btn-primary" href="{{ route('admin.bookings.create') }}">+ Νέα προκράτηση</a>
</div>

<div class="kpis">
  @foreach($kpis as [$label, $value, $params, $attn])
    <a class="kpi {{ $attn && $value ? 'attn' : '' }}" href="{{ route($route, $params) }}"><small>{{ $label }}</small><b class="num">{{ $value }}</b></a>
  @endforeach
</div>

<div class="card">
  <div class="card-head">
    <div class="chips">
      <a class="chip {{ !$status ? 'on' : '' }}" href="{{ route($route, array_filter(['q' => $q, 'when' => $when])) }}">Όλες</a>
      @foreach($statuses as $key)
        <a class="chip {{ $status === $key ? 'on' : '' }}" href="{{ route($route, array_filter(['status' => $key, 'q' => $q, 'when' => $when])) }}">{{ \App\Models\Booking::STATUSES[$key] }}<small>{{ $counts[$key] ?? 0 }}</small></a>
      @endforeach
    </div>
    <form class="toolbar" method="get" action="{{ route($route) }}">
      @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
      <select class="control" name="when" aria-label="Περίοδος" onchange="this.form.submit()">
        <option value="">Όλες οι ημερομηνίες</option>
        <option value="today" @selected($when === 'today')>Σήμερα</option>
        <option value="upcoming" @selected($when === 'upcoming')>Επερχόμενες</option>
        <option value="past" @selected($when === 'past')>Παλαιότερες</option>
      </select>
      <input class="control" type="search" name="q" value="{{ $q }}" placeholder="Κωδικός, όνομα, email, κινητό" aria-label="Αναζήτηση">
      <button class="btn btn-ghost" type="submit">Αναζήτηση</button>
    </form>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Κωδικός</th><th>Πελάτης</th><th>Όχημα</th><th>Παραλαβή</th><th>Επιστροφή</th><th class="r">Ποσό</th><th class="r">{{ $scope === 'pre' ? 'Προκαταβολή' : 'Υπόλοιπο' }}</th><th>Κατάσταση</th></tr></thead>
      <tbody>
      @forelse($bookings as $b)
        @php($eur = fn ($n) => number_format((float) $n, 0, ',', '.').' €')
        <tr class="link" onclick="location.href='{{ route('admin.bookings.show', $b) }}'">
          <td><a class="code" href="{{ route('admin.bookings.show', $b) }}">{{ $b->reference }}</a><span class="sub">{{ \App\Models\Booking::SOURCES[$b->source] ?? '' }} · {{ $b->created_at->diffForHumans() }}</span></td>
          <td>{{ $b->customer->full_name }}<span class="sub">{{ $b->customer->country }}</span></td>
          <td>{{ $b->vehicle->name }}<span class="sub">{{ $b->days }} {{ $b->days == 1 ? 'ημέρα' : 'ημέρες' }}</span></td>
          <td class="num">{{ $b->pickup_at->format('d/m H:i') }}<span class="sub">{{ \Illuminate\Support\Str::limit($b->placeLabel('pickup'), 28) }}</span></td>
          <td class="num">{{ $b->return_at->format('d/m H:i') }}<span class="sub">{{ \Illuminate\Support\Str::limit($b->placeLabel('return'), 28) }}</span></td>
          <td class="r num"><b>{{ $b->amount ? $eur($b->amount) : ($b->estimated_total ? '~'.$eur($b->estimated_total) : '—') }}</b></td>
          <td class="r num">
            @if($scope === 'pre'){{ $b->deposit_amount ? $eur($b->deposit_amount) : '—' }}
            @else @php($bal = $b->balance()) @if($bal === null) — @elseif($bal > 0)<span style="color:var(--warn);font-weight:700">{{ $eur($bal) }}</span>@else<span class="muted">εξοφλήθηκε</span>@endif
            @endif
          </td>
          <td><span class="pill st-{{ $b->status }}">{{ \App\Models\Booking::STATUSES[$b->status] }}</span></td>
        </tr>
      @empty
        <tr><td colspan="8" class="empty">{{ $scope === 'pre' ? 'Δεν υπάρχουν προκρατήσεις με αυτά τα φίλτρα.' : 'Δεν υπάρχουν κρατήσεις με αυτά τα φίλτρα.' }}</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @include('admin.partials.pager', ['paginator' => $bookings])
</div>
@endsection
