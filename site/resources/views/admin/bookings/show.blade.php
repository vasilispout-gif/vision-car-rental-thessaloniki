@extends('admin.layout')
@section('title', $booking->reference)
@section('content')
<div class="top">
  <div><a class="crumb" href="{{ $booking->isPre() ? route('admin.prebookings.index') : route('admin.bookings.index') }}">← {{ $booking->isPre() ? 'Προκρατήσεις' : 'Κρατήσεις' }}</a>
    <h1>{{ $booking->reference }} <span class="pill st-{{ $booking->status }}" style="vertical-align:middle">{{ \App\Models\Booking::STATUSES[$booking->status] }}</span></h1></div>
  @if(in_array($booking->status, \App\Models\Booking::EDITABLE, true))<a class="btn btn-ghost" href="{{ route('admin.bookings.edit', $booking) }}">Αλλαγή κράτησης</a>@endif
</div>

<div class="split">
  <div>
    <section class="card">
      <div class="card-head"><h2>Στοιχεία κράτησης</h2><span class="hint">{{ \App\Models\Booking::SOURCES[$booking->source] ?? $booking->source }} · {{ $booking->created_at->format('d/m/Y H:i') }}</span></div>
      <div class="card-body">
        <dl class="dl">
          <dt>Όχημα</dt><dd><b>{{ $booking->vehicle->name }}</b> <span class="muted">· {{ \App\Models\Vehicle::TYPES[$booking->vehicle->type] ?? '' }}</span></dd>
          <dt>Παράδοση</dt><dd>{{ $booking->pickup_at->translatedFormat('l j F Y, H:i') }}<br><span class="muted">{{ $booking->pickupLocation->name_el }}@if($booking->pickup_address): {{ $booking->pickup_address }}@endif</span>
            @if($url = $booking->mapsUrl('pickup')) · <a class="btn-link" href="{{ $url }}" target="_blank" rel="noopener">Χάρτης ↗</a>@endif</dd>
          <dt>Επιστροφή</dt><dd>{{ $booking->return_at->translatedFormat('l j F Y, H:i') }}<br><span class="muted">{{ $booking->returnLocation->name_el }}@if($booking->return_address): {{ $booking->return_address }}@endif</span>
            @if($url = $booking->mapsUrl('return')) · <a class="btn-link" href="{{ $url }}" target="_blank" rel="noopener">Χάρτης ↗</a>@endif</dd>
          <dt>Διάρκεια</dt><dd>{{ $booking->days }} {{ $booking->days == 1 ? 'ημέρα' : 'ημέρες' }}</dd>
          @if($booking->travel_ref)<dt>Πτήση / πλοίο</dt><dd>{{ $booking->travel_ref }}</dd>@endif
          <dt>Πρόσθετα</dt><dd>
            @forelse($booking->extras as $x)
              {{ $x->quantity > 1 ? $x->quantity.' × ' : '' }}{{ $x->extra->name_el }} <span class="muted">({{ $x->line_total === null ? 'κατόπιν αιτήματος' : number_format($x->line_total, 2, ',', '.').' €' }})</span><br>
            @empty — @endforelse</dd>
          @if($booking->customer_notes)<dt>Σχόλια πελάτη</dt><dd>{{ $booking->customer_notes }}</dd>@endif
          <dt>Όροι ενοικίασης</dt><dd>@if($booking->terms_accepted_at)<span class="pill st-yes">Αποδέχτηκε</span> {{ $booking->terms_accepted_at->format('d/m/Y H:i') }} · IP {{ $booking->terms_accepted_ip }} · έκδοση #{{ $booking->terms_version_id }}@else<span class="muted">Κράτηση από το γραφείο: ο πελάτης υπογράφει τους όρους στο μισθωτήριο.</span>@endif</dd>
          <dt>Εκτίμηση</dt><dd>{{ $booking->estimated_total ? number_format($booking->estimated_total, 2, ',', '.').' €' : 'Κατόπιν αιτήματος' }}</dd>
        </dl>
      </div>
    </section>

    <section class="card">
      <div class="card-head"><h2>Πελάτης</h2><a class="btn-link" href="{{ route('admin.customers.show', $booking->customer) }}">Καρτέλα πελάτη →</a></div>
      <div class="card-body">
        <dl class="dl">
          <dt>Όνομα</dt><dd><b>{{ $booking->customer->full_name }}</b></dd>
          <dt>Email</dt><dd>@if($booking->customer->email)<a href="mailto:{{ $booking->customer->email }}">{{ $booking->customer->email }}</a>@else — @endif</dd>
          <dt>Κινητό</dt><dd class="num"><a href="tel:{{ $booking->customer->phone_prefix }}{{ preg_replace('/\D/', '', $booking->customer->phone) }}">{{ $booking->customer->phone_prefix }} {{ $booking->customer->phone }}</a>
            · <a class="btn-link" href="https://api.whatsapp.com/send?phone={{ ltrim($booking->customer->phone_prefix, '+') }}{{ preg_replace('/\D/', '', $booking->customer->phone) }}" target="_blank" rel="noopener">WhatsApp ↗</a></dd>
          <dt>Χώρα</dt><dd>{{ $booking->customer->country ?: '—' }}</dd>
          <dt>Προσφορές</dt><dd>{!! $booking->customer->marketing_consent ? '<span class="pill st-yes">Ναι</span>' : '<span class="pill st-no">Όχι</span>' !!}</dd>
        </dl>
      </div>
    </section>
  </div>

  <div>
    @php
      $eur = fn ($n) => $n === null ? '—' : number_format((float) $n, 2, ',', '.').' €';
      $total = $booking->total(); $paid = $booking->paidTotal(); $balance = $booking->balance();
      $missing = $booking->customer->missingForContract();
    @endphp
    <section class="card">
      <div class="card-head"><h2>{{ $booking->isPre() ? 'Προκράτηση' : 'Πληρωμές' }}</h2>
        @if($booking->isPre())<span class="hint">Γίνεται κράτηση όταν πληρωθεί η προκαταβολή.</span>@endif</div>
      <div class="card-body" style="display:grid;gap:1rem">
        <table class="money-sum">
          <tr><td>Συνολικό ποσό</td><td class="r num"><b>{{ $eur($total) }}</b>@if($booking->amount === null && $total !== null) <span class="muted">(εκτίμηση)</span>@endif</td></tr>
          <tr><td>Προκαταβολή</td><td class="r num">{{ $eur($booking->deposit_amount) }}@if($booking->deposit_requested_at && $booking->isPre())<span class="sub">ζητήθηκε {{ $booking->deposit_requested_at->format('d/m H:i') }}</span>@endif</td></tr>
          <tr><td>Πληρώθηκαν</td><td class="r num">{{ $eur($paid) }}</td></tr>
          <tr class="bal"><td>Υπόλοιπο</td><td class="r num">{{ $eur($balance) }}</td></tr>
        </table>

        @foreach($booking->payments->where('status', 'paid') as $p)
          <div class="pay-row"><span class="pill st-paid">{{ \App\Models\Payment::KINDS[$p->kind] ?? 'Πληρωμή' }}</span> <b class="num">{{ $eur($p->amount) }}</b>
            <span class="muted">· {{ \App\Models\Payment::METHODS[$p->method] ?? $p->provider }} · {{ $p->paid_at?->format('d/m/Y H:i') }}</span>@if($p->note)<span class="sub">{{ $p->note }}</span>@endif</div>
        @endforeach

        @if($booking->isPre())
          <details class="step" {{ $booking->status === 'new' ? 'open' : '' }}>
            <summary><b>1. Αίτημα προκαταβολής</b> <span class="muted">· email στον πελάτη</span></summary>
            <form class="form-grid" method="post" action="{{ route('admin.bookings.deposit', $booking) }}" style="grid-template-columns:1fr 1fr;margin-top:.7rem">
              @csrf
              <div class="field"><label class="lbl" for="dr-amount">Σύνολο (€)</label><input class="control num" id="dr-amount" name="amount" type="number" step="0.01" min="1" value="{{ old('amount', $total) }}" required></div>
              <div class="field"><label class="lbl" for="dr-dep">Προκαταβολή (€)</label><input class="control num" id="dr-dep" name="deposit_amount" type="number" step="0.01" min="1" value="{{ old('deposit_amount', $booking->suggestedDeposit()) }}" required></div>
              <div class="full"><button class="btn {{ $booking->status === 'new' ? 'btn-primary' : 'btn-ghost' }}" type="submit">{{ $booking->status === 'new' ? 'Αποστολή αιτήματος' : 'Νέα αποστολή αιτήματος' }}</button></div>
            </form>
          </details>
        @endif

        @if($booking->status !== 'cancelled' && ($balance === null || $balance > 0))
          <details class="step" {{ $booking->status === 'payment_sent' || $booking->status === 'active' || ($booking->status === 'paid' && $booking->pickup_at->isToday()) ? 'open' : '' }}>
            <summary><b>{{ $booking->isPre() ? '2. Καταχώρηση προκαταβολής' : 'Καταχώρηση πληρωμής' }}</b> <span class="muted">· {{ $booking->isPre() ? 'η προκράτηση γίνεται κράτηση' : 'π.χ. το υπόλοιπο στην παράδοση' }}</span></summary>
            <form class="form-grid" method="post" action="{{ route('admin.bookings.payments.store', $booking) }}" style="grid-template-columns:1fr 1fr;margin-top:.7rem">
              @csrf
              @if($total === null)<div class="field full"><label class="lbl" for="p-total">Συνολικό ποσό κράτησης (€)</label><input class="control num" id="p-total" name="total" type="number" step="0.01" min="1" required></div>@endif
              <div class="field"><label class="lbl" for="p-amount">Ποσό που εισπράχθηκε (€)</label><input class="control num" id="p-amount" name="pay_amount" type="number" step="0.01" min="1" value="{{ old('pay_amount', $booking->isPre() ? ($booking->deposit_amount ?? $booking->suggestedDeposit()) : $balance) }}" required></div>
              <div class="field"><label class="lbl" for="p-method">Τρόπος</label><select class="control" id="p-method" name="method">@foreach(\App\Models\Payment::METHODS as $k => $label)<option value="{{ $k }}" @selected(old('method', $booking->isPre() ? 'viva' : 'card') === $k)>{{ $label }}</option>@endforeach</select></div>
              <div class="field full"><label class="lbl" for="p-note">Σημείωση</label><input class="control" id="p-note" name="note" placeholder="π.χ. αρ. συναλλαγής Viva"></div>
              @if($booking->isPre())<label class="check full"><input type="checkbox" name="send_contract" value="1" checked><span>Αποστολή επιβεβαίωσης με το προσυμβόλαιο στον πελάτη</span></label>@endif
              <div class="full"><button class="btn {{ $booking->status === 'payment_sent' ? 'btn-primary' : 'btn-ghost' }}" type="submit">Καταχώρηση</button></div>
            </form>
          </details>
        @endif

        @if($actions)
        <div class="actions">
          @foreach($actions as $action => [$to, $label])
            <form method="post" action="{{ route('admin.bookings.status', $booking) }}">
              @csrf <input type="hidden" name="action" value="{{ $action }}">
              @php($cls = $action === 'cancel' ? 'btn-danger' : 'btn-primary')
              <button class="btn {{ $cls }}" type="submit" @if($action === 'cancel') onclick="return confirm('Ακύρωση της {{ $booking->reference }};')" @endif>
                {{ ['handover' => 'Παράδοση οχήματος', 'return' => 'Καταχώρηση επιστροφής', 'cancel' => $booking->isPre() ? 'Ακύρωση προκράτησης' : 'Ακύρωση κράτησης'][$action] }}
              </button>
            </form>
          @endforeach
        </div>
        @if($booking->status === 'paid' && $balance > 0)<p class="hint">Στην παράδοση εισπράξτε το υπόλοιπο {{ $eur($balance) }} και καταχωρήστε το παραπάνω.</p>@endif
        @endif
      </div>
    </section>

    <section class="card">
      <div class="card-head"><h2>Προσυμβόλαιο</h2>@if($booking->contract_sent_at)<span class="hint">Στάλθηκε {{ $booking->contract_sent_at->format('d/m H:i') }}</span>@endif</div>
      <div class="card-body" style="display:grid;gap:.8rem">
        @if($missing)<div class="notice">Λείπουν από τον πελάτη: {{ implode(', ', $missing) }}. Θα μείνουν κενά για συμπλήρωση στην παραλαβή. <a class="btn-link" href="{{ route('admin.customers.show', $booking->customer) }}">Συμπλήρωση</a></div>@endif
        <div class="actions">
          <a class="btn btn-ghost btn-sm" href="{{ route('admin.bookings.contract', $booking) }}" target="_blank">Προβολή / εκτύπωση</a>
          <a class="btn btn-ghost btn-sm" href="{{ route('admin.bookings.contract.pdf', $booking) }}">Λήψη PDF</a>
          @unless($booking->isPre() || $booking->status === 'cancelled')
            <form method="post" action="{{ route('admin.bookings.contract.send', $booking) }}">@csrf<button class="btn btn-ghost btn-sm" type="submit">{{ $booking->contract_sent_at ? 'Νέα αποστολή' : 'Αποστολή στον πελάτη' }}</button></form>
          @endunless
        </div>
        @if($booking->isPre())<p class="hint">Στέλνεται αυτόματα μόλις καταχωρηθεί η προκαταβολή.</p>@endif
      </div>
    </section>

    <section class="card">
      <div class="card-head"><h2>Ιστορικό</h2></div>
      <div class="card-body" style="display:grid;gap:1rem">
        <form class="inline" method="post" action="{{ route('admin.bookings.note', $booking) }}">
          @csrf
          <div class="field"><label class="lbl" for="note">Εσωτερική σημείωση</label><input class="control" id="note" name="note" maxlength="500" placeholder="π.χ. Ο πελάτης ζήτησε παράδοση 30' νωρίτερα"></div>
          <button class="btn btn-ghost" type="submit">Προσθήκη</button>
        </form>
        <ul class="events">
          @foreach($booking->events as $e)
            <li><time class="num">{{ $e->created_at->format('d/m H:i') }}</time><span>{{ $e->message }}@if($e->user) <span class="muted">· {{ $e->user->name }}</span>@endif</span></li>
          @endforeach
        </ul>
      </div>
    </section>
  </div>
</div>
@endsection
