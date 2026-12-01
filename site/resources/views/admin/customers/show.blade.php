@extends('admin.layout')
@section('title', $customer->full_name)
@section('content')
<div class="top"><div><a class="crumb" href="{{ route('admin.customers.index') }}">← Πελατολόγιο</a><h1>{{ $customer->full_name }}</h1><p class="muted num" style="margin-top:.2rem">ID πελάτη (κινητό): <b>{{ $customer->phone_id ?: '—' }}</b></p></div><a class="btn btn-primary" href="{{ route('admin.bookings.create', ['customer' => $customer->id]) }}">+ Νέα προκράτηση</a></div>
<div class="split">
  <section class="card">
    <div class="card-head"><h2>Κρατήσεις ({{ $customer->bookings->count() }})</h2></div>
    <div class="table-wrap"><table>
      <thead><tr><th>Κωδικός</th><th>Όχημα</th><th>Παράδοση</th><th class="r">Ποσό</th><th>Κατάσταση</th></tr></thead>
      <tbody>@foreach($customer->bookings as $b)
        <tr class="link" onclick="location.href='{{ route('admin.bookings.show', $b) }}'">
          <td><a class="code" href="{{ route('admin.bookings.show', $b) }}">{{ $b->reference }}</a></td><td>{{ $b->vehicle->name }}</td>
          <td class="num">{{ $b->pickup_at->format('d/m/Y') }}</td>
          <td class="r num">{{ $b->amount ? number_format($b->amount, 2, ',', '.').' €' : '—' }}</td>
          <td><span class="pill st-{{ $b->status }}">{{ \App\Models\Booking::STATUSES[$b->status] }}</span></td></tr>
      @endforeach</tbody></table></div>
  </section>
  <section class="card">
    <div class="card-head"><h2>Στοιχεία</h2></div>
    <div class="card-body" style="display:grid;gap:1rem">
      <div class="actions">
        @if($customer->phone)<a class="btn btn-ghost btn-sm" href="tel:{{ $customer->phone_prefix }}{{ preg_replace('/\D/', '', $customer->phone) }}">Κλήση</a>
          <a class="btn btn-ghost btn-sm" href="https://api.whatsapp.com/send?phone={{ ltrim($customer->phone_prefix ?: '+30', '+') }}{{ preg_replace('/\D/', '', $customer->phone) }}" target="_blank" rel="noopener">WhatsApp ↗</a>@endif
        @if($customer->email)<a class="btn btn-ghost btn-sm" href="mailto:{{ $customer->email }}">Email</a>@endif
      </div>
      <form method="post" action="{{ route('admin.customers.update', $customer) }}" class="form-grid" style="grid-template-columns:1fr 1fr">
        @csrf @method('patch')
        <div class="field"><label class="lbl" for="first_name">Όνομα</label><input class="control" id="first_name" name="first_name" value="{{ old('first_name', $customer->first_name) }}" required></div>
        <div class="field"><label class="lbl" for="last_name">Επώνυμο</label><input class="control" id="last_name" name="last_name" value="{{ old('last_name', $customer->last_name) }}" required></div>
        <div class="field full"><label class="lbl" for="email">Email</label><input class="control" id="email" name="email" type="email" value="{{ old('email', $customer->email) }}"></div>
        <div class="field"><label class="lbl" for="phone_prefix">Κωδικός</label><input class="control" id="phone_prefix" name="phone_prefix" value="{{ old('phone_prefix', $customer->phone_prefix) }}" placeholder="+30"></div>
        <div class="field"><label class="lbl" for="phone">Κινητό</label><input class="control" id="phone" name="phone" type="tel" value="{{ old('phone', $customer->phone) }}"></div>
        <div class="field full"><label class="lbl" for="country">Χώρα</label><input class="control" id="country" name="country" value="{{ old('country', $customer->country) }}"></div>
        <div class="field full" style="margin-top:.4rem"><span class="lbl" style="color:var(--yellow)">Για το προσυμβόλαιο</span></div>
        <div class="field"><label class="lbl" for="date_of_birth">Ημ. γέννησης</label><input class="control" id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $customer->date_of_birth?->toDateString()) }}"></div>
        <div class="field"><label class="lbl" for="id_number">Ταυτότητα / διαβατήριο</label><input class="control" id="id_number" name="id_number" value="{{ old('id_number', $customer->id_number) }}"></div>
        <div class="field"><label class="lbl" for="licence_number">Αρ. διπλώματος</label><input class="control" id="licence_number" name="licence_number" value="{{ old('licence_number', $customer->licence_number) }}"></div>
        <div class="field"><label class="lbl" for="licence_country">Χώρα διπλώματος</label><input class="control" id="licence_country" name="licence_country" value="{{ old('licence_country', $customer->licence_country) }}"></div>
        <div class="field"><label class="lbl" for="licence_expires_on">Λήξη διπλώματος</label><input class="control" id="licence_expires_on" name="licence_expires_on" type="date" value="{{ old('licence_expires_on', $customer->licence_expires_on?->toDateString()) }}"></div>
        <div class="field full"><label class="lbl" for="address">Διεύθυνση μόνιμης κατοικίας (όπως στον λογαριασμό ρεύματος / νερού / τηλεφώνου)</label><input class="control" id="address" name="address" value="{{ old('address', $customer->address) }}"></div>
        <div class="field full" style="margin-top:.4rem"><span class="lbl" style="color:var(--yellow)">Ιστορικό</span></div>
        <div class="field full"><label class="lbl" for="hotel">Ξενοδοχείο / κατάλυμα (τελευταίο)</label><input class="control" id="hotel" name="hotel" value="{{ old('hotel', $customer->hotel) }}" maxlength="150"></div>
        <div class="field"><label class="lbl" for="last_rental_on">Τελευταία ενοικίαση</label><input class="control" id="last_rental_on" name="last_rental_on" type="date" value="{{ old('last_rental_on', $customer->last_rental_on?->toDateString()) }}"></div>
        <div class="field"><label class="lbl" for="previous_rentals">Ενοικιάσεις πριν το νέο σύστημα</label><input class="control" id="previous_rentals" name="previous_rentals" type="number" min="0" value="{{ old('previous_rentals', $customer->previous_rentals) }}"></div>
        <p class="hint full">Σύνολο ενοικιάσεων: <b>{{ $customer->totalRentals() }}</b>@if($customer->lastRental()) · τελευταία: <b>{{ $customer->lastRental()->format('d/m/Y') }}</b>@endif</p>
        <label class="check full"><input type="checkbox" name="marketing_consent" value="1" @checked(old('marketing_consent', $customer->marketing_consent))><span>Δέχεται email με προσφορές @if($customer->marketing_consent_at)<span class="muted">(από {{ $customer->marketing_consent_at->format('d/m/Y') }})</span>@endif</span></label>
        <div class="field full"><label class="lbl" for="notes">Σημειώσεις γραφείου</label><textarea class="control" id="notes" name="notes" maxlength="2000">{{ old('notes', $customer->notes) }}</textarea></div>
        <div class="full" style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap"><button class="btn btn-ghost" type="submit">Αποθήκευση</button><span class="hint">Πελάτης από {{ $customer->created_at->format('d/m/Y') }}</span></div>
      </form>
    </div>
  </section>
</div>
@endsection
