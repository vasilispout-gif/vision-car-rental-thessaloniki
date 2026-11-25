@extends('admin.layout')
@section('title', 'Ημερολόγιο στόλου')
@section('content')
@php
  $prev = $start->copy()->subDays($days)->toDateString();
  $next = $start->copy()->addDays($days)->toDateString();
  $wd = ['Κυ','Δε','Τρ','Τε','Πε','Πα','Σα'];
@endphp
<div class="top">
  <h1>Ημερολόγιο στόλου</h1>
  <form class="toolbar" method="get">
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.calendar', ['start' => $prev, 'days' => $days]) }}" aria-label="Προηγούμενο">←</a>
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.calendar', ['days' => $days]) }}">Σήμερα</a>
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.calendar', ['start' => $next, 'days' => $days]) }}" aria-label="Επόμενο">→</a>
    <input class="control" type="date" name="start" value="{{ $start->toDateString() }}" style="min-width:0;width:auto" aria-label="Από" onchange="this.form.submit()">
    <select class="control" name="days" style="min-width:0;width:auto" aria-label="Εύρος" onchange="this.form.submit()">
      @foreach([7 => '1 εβδομάδα', 14 => '2 εβδομάδες', 31 => '1 μήνας'] as $n => $label)<option value="{{ $n }}" @selected($days === $n)>{{ $label }}</option>@endforeach
    </select>
  </form>
</div>

<div class="cal-legend">
  @foreach(['new' => 'Νέα προκράτηση', 'payment_sent' => 'Αναμονή προκαταβολής', 'paid' => 'Επιβεβαιωμένη κράτηση', 'active' => 'Σε εξέλιξη', 'completed' => 'Ολοκληρώθηκε'] as $st => $label)
    <span><i class="cal-dot cb-{{ $st }}"></i>{{ $label }}</span>
  @endforeach
  <span><i class="cal-dot cb-block"></i>Κλειστό (σέρβις κ.λπ.)</span>
  <span class="hint">Πατήστε σε κενή μέρα για νέα κράτηση.</span>
</div>

<div class="card cal-card">
  <div class="cal" style="--slots:{{ $slots }};--days:{{ $days }}">
    <div class="cal-row cal-head">
      <div class="cal-name">Όχημα</div>
      @foreach($dates as $i => $d)
        <div class="cal-day {{ $d->isToday() ? 'is-today' : '' }} {{ $d->isWeekend() ? 'is-we' : '' }}" style="grid-column:{{ 2 + $i * 2 }} / span 2">
          <small>{{ $wd[$d->dayOfWeek] }}</small><b>{{ $d->format('j') }}</b>@if($d->day === 1 || $i === 0)<small>{{ $d->locale('el')->isoFormat('MMM') }}</small>@endif
        </div>
      @endforeach
    </div>
    @foreach($rows as $row)
      @php($v = $row['vehicle'])
      <div class="cal-row" style="grid-template-rows:repeat({{ $row['lanes'] }}, 40px)">
        <div class="cal-name" style="grid-row:1 / -1">
          @can('admin')<a href="{{ route('admin.fleet.edit', $v) }}">{{ $v->name }}</a>@else{{ $v->name }}@endcan
          <small>{{ $v->label_el }}@if($v->units > 1) · {{ $v->units }} τεμ.@endif @unless($v->is_active) · κρυφό @endunless</small>
        </div>
        @foreach($dates as $i => $d)
          <a class="cal-cell {{ $d->isToday() ? 'is-today' : '' }} {{ $d->isWeekend() ? 'is-we' : '' }}" style="grid-column:{{ 2 + $i * 2 }} / span 2;grid-row:1 / -1"
             href="{{ route('admin.bookings.create', ['vehicle' => $v->id, 'date' => $d->toDateString()]) }}" aria-label="Νέα κράτηση {{ $v->name }} {{ $d->format('d/m') }}" tabindex="-1"></a>
        @endforeach
        @foreach($row['items'] as $it)
          @if($it['kind'] === 'booking')
            @php($b = $it['b'])
            <a class="cal-bar cb-{{ $b->status }}" style="grid-column:{{ 2 + $it['s'] }} / {{ 2 + $it['e'] }};grid-row:{{ $it['lane'] + 1 }}"
               href="{{ route('admin.bookings.show', $b) }}"
               title="{{ $b->reference }} · {{ $b->customer->full_name }}&#10;{{ $b->pickup_at->format('d/m H:i') }} → {{ $b->return_at->format('d/m H:i') }}&#10;{{ \App\Models\Booking::STATUSES[$b->status] }}">
              <b>{{ $b->customer->last_name }}</b> <span>{{ $b->pickup_at->format('H:i') }}–{{ $b->return_at->format('d/m H:i') }}</span>
            </a>
          @else
            <span class="cal-bar cb-block" style="grid-column:{{ 2 + $it['s'] }} / {{ 2 + $it['e'] }};grid-row:{{ $it['lane'] + 1 }}" title="{{ $it['bl']->reason ?: 'Κλειστό' }}&#10;{{ $it['bl']->starts_at->format('d/m H:i') }} → {{ $it['bl']->ends_at->format('d/m H:i') }}">{{ $it['bl']->reason ?: 'Κλειστό' }}</span>
          @endif
        @endforeach
      </div>
    @endforeach
  </div>
</div>
@endsection
