@extends('admin.layout')
@section('title', 'Στόλος & τιμές')
@section('content')
<div class="top"><h1>Στόλος &amp; τιμές</h1><div class="actions"><a class="btn btn-ghost" href="{{ route('admin.categories.index') }}">Κατηγορίες</a><a class="btn btn-ghost" href="{{ route('admin.pricing.index') }}">Τιμοκατάλογος</a><a class="btn btn-primary" href="{{ route('admin.fleet.create') }}">+ Νέο όχημα</a></div></div>
@php($due = \App\Models\VehicleUnit::allDue())
@if($due->isNotEmpty())
<section class="card">
  <div class="card-head"><h2>Υπενθυμίσεις ({{ $due->count() }})</h2><span class="hint">ΚΤΕΟ, ασφάλειες και σέρβις που λήγουν μέσα σε {{ \App\Models\VehicleUnit::WARN_DAYS }} ημέρες ή έχουν λήξει.</span></div>
  <ul class="reminders">@foreach($due as $d)
    <li><span class="pill due-{{ $d['level'] }}">{{ $d['level'] === 'overdue' ? 'Έληξε' : ($d['days'] !== null ? ($d['days'] === 0 ? 'Σήμερα' : 'Σε '.$d['days'].' ημ.') : 'Σε '.number_format($d['km_left'], 0, ',', '.').' km') }}</span>
      <b>{{ $d['what'] }}</b> <span class="plate">{{ $d['unit']->plate ?: '—' }}</span> <a class="btn-link" href="{{ route('admin.fleet.edit', $d['unit']->vehicle) }}#cars">{{ $d['unit']->vehicle->name }}</a> <span class="muted">{{ $d['detail'] }}</span></li>
  @endforeach</ul>
</section>
@endif
<div class="card">
  <div class="card-head"><h2>Οχήματα ({{ $vehicles->count() }})</h2><span class="hint">Κενή τιμή = «κατόπιν αιτήματος». Η σειρά εδώ είναι η σειρά στο site.</span></div>
  <div class="table-wrap"><table>
    <thead><tr><th></th><th>Μοντέλο</th><th>Τύπος</th><th>Άτομα</th><th>Τιμή / ημέρα</th><th class="r">Κρατήσεις</th><th>Online</th><th></th></tr></thead>
    <tbody>
    @foreach($vehicles as $v)
      <tr>
        <td>@if($p = $v->photos->first())<img class="thumb" src="{{ asset($p->path) }}" alt="">@else<span class="thumb"></span>@endif</td>
        <td><a class="code" href="{{ route('admin.fleet.edit', $v) }}">{{ $v->name }}</a><span class="sub">{{ $v->label_el }} · {{ $v->photos->count() }} φωτογραφίες{{ $v->units > 1 ? ' · '.$v->units.' τεμάχια' : '' }}@if($v->unitsList->isNotEmpty())<br>{{ $v->unitsList->pluck('plate')->filter()->implode(', ') }}@endif</span></td>
        <td>{{ \App\Models\Vehicle::TYPES[$v->type] ?? $v->type }}</td>
        <td class="num">{{ $v->seats }}</td>
        <td colspan="3">
          <form class="inline" method="post" action="{{ route('admin.fleet.quick') }}">
            @csrf <input type="hidden" name="vehicle" value="{{ $v->id }}">
            <input class="control num" style="width:110px" name="daily_rate" type="number" step="0.01" min="1" value="{{ $v->daily_rate }}" placeholder="αίτημα" aria-label="Τιμή για {{ $v->name }}">
            <span class="num muted" style="min-width:4rem;text-align:right">{{ $v->bookings_count }}</span>
            <label class="switch" title="Εμφάνιση στο site"><input type="checkbox" name="is_active" value="1" @checked($v->is_active) aria-label="{{ $v->name }} online"><span></span></label>
            <button class="btn btn-ghost btn-sm" type="submit">Αποθήκευση</button>
          </form>
        </td>
        <td><a class="btn btn-ghost btn-sm" href="{{ route('admin.fleet.edit', $v) }}">Επεξεργασία</a></td>
      </tr>
    @endforeach
    </tbody></table></div>
</div>
@endsection
