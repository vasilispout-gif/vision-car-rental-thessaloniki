@extends('admin.layout')
@section('title', $booking->reference)
@section('content')
<div class="top">
  <div><a class="crumb" href="{{ route('admin.bookings.index') }}">← Κρατήσεις</a>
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
    <section class="card">
      <div class="card-head"><h2>Πληρωμή &amp; ενέργειες</h2></div>
      <div class="card-body" style="display:grid;gap:1rem">
        @if(in_array($booking->status, ['new', 'payment_sent']))
        <form class="inline" method="post" action="{{ route('admin.bookings.amount', $booking) }}">
          @csrf @method('patch')
          <div class="field"><label class="lbl" for="amount">Ποσό πληρωμής (€)</label>
            <input class="control num" id="amount" name="amount" type="number" step="0.01" min="1" value="{{ old('amount', $booking->amount ?? $booking->estimated_total) }}" required></div>
          <button class="btn btn-ghost" type="submit">Αποθήκευση</button>
        </form>
        @else
          <p>Ποσό: <b class="num">{{ $booking->amount ? number_format($booking->amount, 2, ',', '.').' €' : '—' }}</b></p>
        @endif

        @foreach($booking->payments as $p)
          <div class="notice">Πληρωμή {{ number_format($p->amount, 2, ',', '.') }} € ·
            {{ ['pending' => 'αναμένεται', 'paid' => 'πληρώθηκε', 'failed' => 'απέτυχε', 'expired' => 'έληξε', 'refunded' => 'επιστράφηκε'][$p->status] ?? $p->status }}
            @if($p->paid_at) στις {{ $p->paid_at->format('d/m H:i') }}@endif
            @if($p->checkout_url)<br><a class="btn-link" href="{{ $p->checkout_url }}" target="_blank" rel="noopener">Link πληρωμής ↗</a>@endif
          </div>
        @endforeach

        @if($actions)
        <div class="actions">
          @foreach($actions as $action => [$to, $label])
            <form method="post" action="{{ route('admin.bookings.status', $booking) }}">
              @csrf <input type="hidden" name="action" value="{{ $action }}">
              @php($cls = $action === 'cancel' ? 'btn-danger' : ($loop->first ? 'btn-primary' : 'btn-ghost'))
              <button class="btn {{ $cls }}" type="submit" @if($action === 'cancel') onclick="return confirm('Ακύρωση της κράτησης {{ $booking->reference }};')" @endif>
                {{ ['confirm' => 'Επιβεβαίωση & link πληρωμής', 'paid_office' => 'Πληρώθηκε στο κατάστημα', 'paid' => 'Σήμανση ως πληρωμένη', 'handover' => 'Παράδοση οχήματος', 'return' => 'Καταχώρηση επιστροφής', 'cancel' => 'Ακύρωση κράτησης'][$action] }}
              </button>
            </form>
          @endforeach
        </div>
        @if($booking->status === 'new')<p class="hint">Η αυτόματη δημιουργία του link Viva Wallet και το email στον πελάτη προστίθενται στο επόμενο βήμα.</p>@endif
        @endif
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
