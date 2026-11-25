@extends('admin.layout')
@section('title', $editing ? 'Αλλαγή '.$booking->reference : 'Νέα προκράτηση')
@section('content')
<div class="top">
  <div>
    <a class="crumb" href="{{ $editing ? route('admin.bookings.show', $booking) : route('admin.prebookings.index') }}">← {{ $editing ? $booking->reference : 'Προκρατήσεις' }}</a>
    <h1>{{ $editing ? 'Αλλαγή '.$booking->reference : 'Νέα προκράτηση' }}</h1>
  </div>
</div>

@php
  $dt = fn ($field) => old($field, $booking->$field?->format('Y-m-d\TH:i'));
  $prefixes = ['+30','+44','+1','+49','+39','+33','+31','+41','+34','+43','+32','+46','+47','+45','+971','+972','+55','+61','+7','+90'];
@endphp

<form method="post" action="{{ $editing ? route('admin.bookings.update', $booking) : route('admin.bookings.store') }}" id="bk-form">
  @csrf @if($editing) @method('put') @endif
  <div class="split">
    <div>
      <section class="card">
        <div class="card-head"><h2>Πελάτης</h2>
          @if($customer && !$editing)<a class="btn-link" href="{{ route('admin.bookings.create', request()->except('customer')) }}">Άλλος πελάτης</a>@endif</div>
        <div class="card-body">
          @if($customer)
            @unless($editing)<input type="hidden" name="customer_id" value="{{ $customer->id }}">@endunless
            <dl class="dl">
              <dt>Όνομα</dt><dd><b>{{ $customer->full_name }}</b> · <a class="btn-link" href="{{ route('admin.customers.show', $customer) }}">καρτέλα</a></dd>
              <dt>Επικοινωνία</dt><dd>{{ trim($customer->phone_prefix.' '.$customer->phone) ?: '—' }}@if($customer->email) · {{ $customer->email }}@endif</dd>
            </dl>
            @if($editing)<p class="hint" style="margin-top:.6rem">Τα στοιχεία του πελάτη αλλάζουν από την καρτέλα του.</p>@endif
          @else
            <div class="form-grid">
              <div class="field"><label class="lbl" for="first_name">Όνομα</label><input class="control" id="first_name" name="first_name" value="{{ old('first_name') }}" autocomplete="off"></div>
              <div class="field"><label class="lbl" for="last_name">Επώνυμο</label><input class="control" id="last_name" name="last_name" value="{{ old('last_name') }}" autocomplete="off"></div>
              <div class="field"><label class="lbl" for="phone">Κινητό</label>
                <div style="display:flex;gap:.4rem"><select class="control" name="phone_prefix" style="width:92px" aria-label="Κωδικός χώρας">@foreach($prefixes as $p)<option @selected(old('phone_prefix', '+30') === $p)>{{ $p }}</option>@endforeach</select>
                <input class="control" id="phone" name="phone" type="tel" value="{{ old('phone') }}"></div></div>
              <div class="field"><label class="lbl" for="email">Email <span class="muted" style="text-transform:none;letter-spacing:0">(προαιρετικό)</span></label><input class="control" id="email" name="email" type="email" value="{{ old('email') }}"></div>
              <div class="field"><label class="lbl" for="country">Χώρα</label><input class="control" id="country" name="country" value="{{ old('country') }}" list="countries"></div>
            </div>
            <datalist id="countries">@foreach(['Ελλάδα','Ηνωμένο Βασίλειο','ΗΠΑ','Γερμανία','Ιταλία','Γαλλία','Ολλανδία','Ελβετία','Ισπανία','Αυστρία','Βέλγιο','Σουηδία','Ηνωμένα Αραβικά Εμιράτα','Ισραήλ','Βραζιλία','Αυστραλία'] as $c)<option value="{{ $c }}">@endforeach</datalist>
            <p class="hint" style="margin-top:.6rem">Αν υπάρχει ήδη πελάτης με το ίδιο email ή κινητό, η κράτηση μπαίνει στην καρτέλα του.</p>
          @endif
        </div>
      </section>

      <section class="card">
        <div class="card-head"><h2>Όχημα &amp; ημερομηνίες</h2></div>
        <div class="card-body form-grid">
          <div class="field full"><label class="lbl" for="vehicle_id">Όχημα</label>
            <select class="control" id="vehicle_id" name="vehicle_id" required>
              <option value="">Επιλέξτε…</option>
              @foreach(\App\Models\Vehicle::TYPES as $type => $typeName)
                <optgroup label="{{ $typeName }}">
                @foreach($vehicles->where('type', $type) as $v)
                  <option value="{{ $v->id }}" data-type="{{ $v->type }}" @selected((int) old('vehicle_id', $booking->vehicle_id) === $v->id)>{{ $v->name }}{{ $v->label_el ? ' · '.$v->label_el : '' }}{{ $v->is_active ? '' : ' (κρυφό στο site)' }}</option>
                @endforeach
                </optgroup>
              @endforeach
            </select>
            @if($errors->has('vehicle_id'))
              <label class="check" style="margin-top:.6rem"><input type="checkbox" name="override" value="1"><span>Αποθήκευση παρ' όλα αυτά (π.χ. έχετε δεύτερο ίδιο όχημα)</span></label>
            @endif
          </div>
          <div class="field"><label class="lbl" for="pickup_at">Παραλαβή</label><input class="control" id="pickup_at" name="pickup_at" type="datetime-local" step="900" value="{{ $dt('pickup_at') }}" required></div>
          <div class="field"><label class="lbl" for="return_at">Επιστροφή</label><input class="control" id="return_at" name="return_at" type="datetime-local" step="900" value="{{ $dt('return_at') }}" required></div>
          @foreach(['pickup' => 'Σημείο παράδοσης', 'return' => 'Σημείο επιστροφής'] as $k => $label)
            <div class="field"><label class="lbl" for="{{ $k }}_location_id">{{ $label }}</label>
              <select class="control loc-select" id="{{ $k }}_location_id" name="{{ $k }}_location_id" data-addr="{{ $k }}-addr-wrap" required>
                @foreach($locations as $l)<option value="{{ $l->id }}" data-custom="{{ $l->is_custom ? 1 : 0 }}" @selected((int) old($k.'_location_id', $booking->{$k.'_location_id'}) === $l->id)>{{ $l->name_el }}</option>@endforeach
              </select>
              <div id="{{ $k }}-addr-wrap" style="margin-top:.45rem"><input class="control" name="{{ $k }}_address" value="{{ old($k.'_address', $booking->{$k.'_address'}) }}" placeholder="Ξενοδοχείο, βίλα ή διεύθυνση" aria-label="Διεύθυνση"></div>
            </div>
          @endforeach
          <div class="field"><label class="lbl" for="travel_ref">Πτήση / πλοίο</label><input class="control" id="travel_ref" name="travel_ref" value="{{ old('travel_ref', $booking->travel_ref) }}" placeholder="π.χ. A3 360"></div>
          <div class="field"><label class="lbl" for="source">Πηγή κράτησης</label>
            <select class="control" id="source" name="source">@foreach(\App\Models\Booking::SOURCES as $k => $label)<option value="{{ $k }}" @selected(old('source', $booking->source) === $k)>{{ $label }}</option>@endforeach</select></div>
          <div class="field full"><label class="lbl" for="customer_notes">Σχόλια</label><textarea class="control" id="customer_notes" name="customer_notes" rows="3">{{ old('customer_notes', $booking->customer_notes) }}</textarea></div>
        </div>
      </section>
    </div>

    <div>
      <section class="card">
        <div class="card-head"><h2>Πρόσθετα</h2></div>
        <div class="card-body" style="display:grid;gap:.6rem" id="extras-box">
          @foreach($extras as $x)
            <div class="extra-row" data-types="{{ implode(',', $x->vehicle_types ?? []) }}" style="display:flex;justify-content:space-between;align-items:center;gap:.8rem">
              <label for="ex-{{ $x->id }}" style="min-width:0"><b style="display:block;font-weight:600">{{ $x->name_el }}</b>
                <span class="hint">{{ ['free' => 'Δωρεάν', 'on_request' => 'Κατόπιν αιτήματος', 'flat' => number_format((float) $x->price, 2, ',', '.').' €', 'per_day' => number_format((float) $x->price, 2, ',', '.').' € / ημέρα'.($x->max_total ? ' · έως '.number_format((float) $x->max_total, 0, ',', '.').' €' : '')][$x->pricing] }}{{ $x->is_active ? '' : ' · ανενεργό' }}</span></label>
              <input class="control num" id="ex-{{ $x->id }}" name="extras[{{ $x->id }}]" type="number" min="0" max="{{ $x->max_quantity }}" value="{{ old('extras.'.$x->id, $qty[$x->id] ?? 0) }}" style="width:74px">
            </div>
          @endforeach
          <p class="hint" id="extras-none" hidden>Δεν υπάρχουν πρόσθετα για αυτό το όχημα.</p>
        </div>
      </section>

      <section class="card">
        <div class="card-head"><h2>Ποσό</h2></div>
        <div class="card-body" style="display:grid;gap:.6rem">
          <div class="field"><label class="lbl" for="amount">Τελικό ποσό (€)</label><input class="control num" id="amount" name="amount" type="number" step="0.01" min="0" value="{{ old('amount', $booking->amount) }}"></div>
          <p class="hint">Αφήστε το κενό αν δεν έχει συμφωνηθεί ακόμα. Η εκτίμηση υπολογίζεται αυτόματα από τις τιμές του στόλου.</p>
          @if($editing)<p class="hint">Τρέχουσα εκτίμηση: <b>{{ $booking->estimated_total === null ? 'κατόπιν αιτήματος' : number_format($booking->estimated_total, 2, ',', '.').' €' }}</b></p>@endif
        </div>
      </section>

      <section class="card"><div class="card-body" style="display:grid;gap:.8rem">
        @unless($editing)
          <label class="check"><input type="checkbox" name="send_email" value="1" @checked(old('send_email', true))><span>Αποστολή email «λάβαμε την προκράτησή σας» στον πελάτη (αν έχει email)</span></label>
        @endunless
        <button class="btn btn-primary" type="submit">{{ $editing ? 'Αποθήκευση αλλαγών' : 'Καταχώρηση προκράτησης' }}</button>
        @if($editing)<a class="btn btn-ghost" href="{{ route('admin.bookings.show', $booking) }}">Άκυρο</a>@endif
      </div></section>
    </div>
  </div>
</form>

<script>
(function(){
  const veh = document.getElementById('vehicle_id');
  function syncExtras(){
    const opt = veh.selectedOptions[0]; const type = opt ? opt.dataset.type : null; let shown = 0;
    document.querySelectorAll('.extra-row').forEach(r=>{ const ok = !!type && r.dataset.types.split(',').includes(type); r.hidden = !ok; if(!ok) r.querySelector('input').value = 0; else shown++; });
    document.getElementById('extras-none').hidden = shown > 0 || !type;
  }
  function syncAddr(sel){ document.getElementById(sel.dataset.addr).hidden = sel.selectedOptions[0].dataset.custom !== '1'; }
  veh.addEventListener('change', syncExtras); syncExtras();
  document.querySelectorAll('.loc-select').forEach(s=>{ s.addEventListener('change', ()=>syncAddr(s)); syncAddr(s); });
  const p = document.getElementById('pickup_at'), r = document.getElementById('return_at');
  p.addEventListener('change', ()=>{ if(p.value && (!r.value || r.value <= p.value)){ const d = new Date(p.value); d.setDate(d.getDate()+3); r.value = new Date(d - d.getTimezoneOffset()*6e4).toISOString().slice(0,16); } });
})();
</script>
@endsection
