@extends('admin.layout')
@section('title', 'Πρόγραμμα '.$date->format('d/m'))
@section('content')
@php
  $label = $date->isToday() ? 'Σήμερα' : ($date->isTomorrow() ? 'Αύριο' : ($date->isYesterday() ? 'Χθες' : ''));
  $tel = fn ($c) => ($c->phone_prefix ?: '+30').preg_replace('/\D/', '', (string) $c->phone);
@endphp
<div class="top">
  <div><h1>Πρόγραμμα ημέρας</h1><p class="muted" style="margin-top:.2rem">{{ $label ? $label.', ' : '' }}{{ $date->locale('el')->isoFormat('dddd D MMMM YYYY') }}</p></div>
  <form class="toolbar no-print" method="get">
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.schedule', ['date' => $date->copy()->subDay()->toDateString()]) }}" aria-label="Προηγούμενη μέρα">←</a>
    <a class="chip {{ $date->isToday() ? 'on' : '' }}" href="{{ route('admin.schedule') }}">Σήμερα</a>
    <a class="chip {{ $date->isTomorrow() ? 'on' : '' }}" href="{{ route('admin.schedule', ['date' => today()->addDay()->toDateString()]) }}">Αύριο</a>
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.schedule', ['date' => $date->copy()->addDay()->toDateString()]) }}" aria-label="Επόμενη μέρα">→</a>
    <input class="control" type="date" name="date" value="{{ $date->toDateString() }}" style="min-width:0;width:auto" onchange="this.form.submit()" aria-label="Ημερομηνία">
    <button class="btn btn-light btn-sm" type="button" onclick="window.print()">Εκτύπωση</button>
  </form>
</div>

@foreach(['pickup' => ['Παραδόσεις', $pickups, 'pickup_at'], 'return' => ['Επιστροφές', $returns, 'return_at']] as $kind => [$title, $list, $field])
<section class="card sched">
  <div class="card-head"><h2>{{ $title }} <span class="muted">({{ $list->count() }})</span></h2></div>
  @forelse($list as $b)
    @php($c = $b->customer)
    <article class="sched-item">
      <div class="sched-time num">{{ $b->$field->format('H:i') }}</div>
      <div class="sched-main">
        <div class="sched-line"><a class="code" href="{{ route('admin.bookings.show', $b) }}">{{ $b->reference }}</a> <span class="pill st-{{ $b->status }}">{{ \App\Models\Booking::STATUSES[$b->status] }}</span></div>
        <p><b>{{ $b->vehicle->name }}</b> · {{ $b->days }} {{ $b->days == 1 ? 'ημέρα' : 'ημέρες' }}
          @if($kind === 'pickup') <span class="muted">· επιστροφή {{ $b->return_at->format('d/m H:i') }}</span>@else <span class="muted">· από {{ $b->pickup_at->format('d/m H:i') }}</span>@endif</p>
        <p class="sched-place">📍 {{ $b->placeLabel($kind) }}
          @if($url = $b->mapsUrl($kind)) <a class="btn-link no-print" href="{{ $url }}" target="_blank" rel="noopener">Χάρτης ↗</a>@endif
          @if($b->travel_ref) · ✈︎ {{ $b->travel_ref }}@endif</p>
        @if($kind === 'pickup' && $b->extras->isNotEmpty())<p class="muted">Πρόσθετα: {{ $b->extras->map(fn ($x) => ($x->quantity > 1 ? $x->quantity.'× ' : '').$x->extra->name_el)->implode(', ') }}</p>@endif
        @if($b->customer_notes)<p class="sched-note">{{ $b->customer_notes }}</p>@endif
        @if($kind === 'pickup' && $b->isPre())<p class="sched-warn">Προκράτηση χωρίς προκαταβολή · ποσό {{ $b->total() !== null ? number_format($b->total(), 2, ',', '.').' €' : 'δεν έχει οριστεί' }}</p>
        @elseif($kind === 'pickup' && ($bal = $b->balance()) > 0)<p class="sched-warn">Είσπραξη υπολοίπου: {{ number_format($bal, 2, ',', '.') }} €</p>@endif
      </div>
      <div class="sched-cust">
        <b>{{ $c->full_name }}</b>
        @if($c->phone)<a class="num" href="tel:{{ $tel($c) }}">{{ $c->phone_prefix }} {{ $c->phone }}</a>
          <a class="btn-link no-print" href="https://api.whatsapp.com/send?phone={{ ltrim($tel($c), '+') }}" target="_blank" rel="noopener">WhatsApp ↗</a>@endif
      </div>
    </article>
  @empty
    <p class="empty">Καμία {{ $kind === 'pickup' ? 'παράδοση' : 'επιστροφή' }}.</p>
  @endforelse
</section>
@endforeach
@endsection
