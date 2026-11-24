@extends('admin.layout')
@section('title', $customer->full_name)
@section('content')
<div class="top"><div><a class="crumb" href="{{ route('admin.customers.index') }}">← Πελατολόγιο</a><h1>{{ $customer->full_name }}</h1></div></div>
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
      <dl class="dl">
        <dt>Email</dt><dd><a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a></dd>
        <dt>Κινητό</dt><dd class="num">{{ $customer->phone_prefix }} {{ $customer->phone }}</dd>
        <dt>Χώρα</dt><dd>{{ $customer->country ?: '—' }}</dd>
        <dt>Προσφορές</dt><dd>{{ $customer->marketing_consent ? 'Ναι, από '.$customer->marketing_consent_at?->format('d/m/Y') : 'Όχι' }}</dd>
        <dt>Πελάτης από</dt><dd>{{ $customer->created_at->format('d/m/Y') }}</dd>
      </dl>
      <form method="post" action="{{ route('admin.customers.update', $customer) }}" style="display:grid;gap:.5rem">
        @csrf @method('patch')
        <label class="lbl" for="notes">Σημειώσεις γραφείου</label>
        <textarea class="control" id="notes" name="notes" maxlength="2000">{{ old('notes', $customer->notes) }}</textarea>
        <button class="btn btn-ghost" type="submit" style="justify-self:start">Αποθήκευση</button>
      </form>
    </div>
  </section>
</div>
@endsection
