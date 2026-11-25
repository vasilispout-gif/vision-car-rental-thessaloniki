@extends('admin.layout')
@section('title', 'Κρατήσεις')
@section('content')
<div class="top"><h1>Κρατήσεις</h1><a class="btn btn-primary" href="{{ route('admin.bookings.create') }}">+ Νέα κράτηση</a></div>

<div class="kpis">
  <a class="kpi" href="{{ route('admin.bookings.index', ['when' => 'today']) }}"><small>Παραδόσεις σήμερα</small><b class="num">{{ $kpis['pickups'] }}</b></a>
  <a class="kpi" href="{{ route('admin.bookings.index', ['when' => 'today']) }}"><small>Επιστροφές σήμερα</small><b class="num">{{ $kpis['returns'] }}</b></a>
  <a class="kpi {{ $kpis['new'] ? 'attn' : '' }}" href="{{ route('admin.bookings.index', ['status' => 'new']) }}"><small>Νέες κρατήσεις</small><b class="num">{{ $kpis['new'] }}</b></a>
  <a class="kpi" href="{{ route('admin.bookings.index', ['status' => 'payment_sent']) }}"><small>Αναμονή πληρωμής</small><b class="num">{{ $kpis['payment_sent'] }}</b></a>
</div>

<div class="card">
  <div class="card-head">
    <div class="chips">
      <a class="chip {{ !$status ? 'on' : '' }}" href="{{ route('admin.bookings.index', array_filter(['q' => $q, 'when' => $when])) }}">Όλες</a>
      @foreach(\App\Models\Booking::STATUSES as $key => $label)
        <a class="chip {{ $status === $key ? 'on' : '' }}" href="{{ route('admin.bookings.index', array_filter(['status' => $key, 'q' => $q, 'when' => $when])) }}">{{ $label }}<small>{{ $counts[$key] ?? 0 }}</small></a>
      @endforeach
    </div>
    <form class="toolbar" method="get" action="{{ route('admin.bookings.index') }}">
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
      <thead><tr><th>Κωδικός</th><th>Πελάτης</th><th>Όχημα</th><th>Παράδοση</th><th>Επιστροφή</th><th class="r">Ποσό</th><th>Κατάσταση</th></tr></thead>
      <tbody>
      @forelse($bookings as $b)
        <tr class="link" onclick="location.href='{{ route('admin.bookings.show', $b) }}'">
          <td><a class="code" href="{{ route('admin.bookings.show', $b) }}">{{ $b->reference }}</a><span class="sub">{{ $b->created_at->diffForHumans() }}</span></td>
          <td>{{ $b->customer->full_name }}<span class="sub">{{ $b->customer->country }}</span></td>
          <td>{{ $b->vehicle->name }}<span class="sub">{{ $b->days }} {{ $b->days == 1 ? 'ημέρα' : 'ημέρες' }}</span></td>
          <td class="num">{{ $b->pickup_at->format('d/m H:i') }}<span class="sub">{{ \Illuminate\Support\Str::limit($b->placeLabel('pickup'), 28) }}</span></td>
          <td class="num">{{ $b->return_at->format('d/m H:i') }}<span class="sub">{{ \Illuminate\Support\Str::limit($b->placeLabel('return'), 28) }}</span></td>
          <td class="r num"><b>{{ $b->amount ? number_format($b->amount, 2, ',', '.').' €' : ($b->estimated_total ? '~'.number_format($b->estimated_total, 0, ',', '.').' €' : '—') }}</b></td>
          <td><span class="pill st-{{ $b->status }}">{{ \App\Models\Booking::STATUSES[$b->status] }}</span></td>
        </tr>
      @empty
        <tr><td colspan="7" class="empty">Δεν υπάρχουν κρατήσεις με αυτά τα φίλτρα.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @include('admin.partials.pager', ['paginator' => $bookings])
</div>
@endsection
