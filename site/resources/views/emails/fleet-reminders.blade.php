@extends('emails.layout')
@section('title', 'Υπενθυμίσεις στόλου')
@section('content')
<h1 style="margin:0 0 14px;font-size:22px">Υπενθυμίσεις στόλου</h1>
<p style="margin:0 0 14px">Τα παρακάτω λήγουν μέσα σε {{ \App\Models\VehicleUnit::WARN_DAYS }} ημέρες ή έχουν ήδη λήξει.</p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;margin:0 0 18px">
  @foreach($items as $d)
  <tr>
    <td style="padding:8px 0;border-bottom:1px solid #ececea;width:110px;font-weight:700;color:{{ $d['level'] === 'overdue' ? '#b3261e' : ($d['level'] === 'soon' ? '#8a5a00' : '#1b1c1e') }}">
      {{ $d['level'] === 'overdue' ? 'Έληξε' : ($d['days'] !== null ? ($d['days'] === 0 ? 'Σήμερα' : 'Σε '.$d['days'].' ημ.') : 'Σε '.number_format($d['km_left'], 0, ',', '.').' km') }}</td>
    <td style="padding:8px 0;border-bottom:1px solid #ececea"><b>{{ $d['what'] }}</b> · {{ $d['unit']->vehicle->name }} <b>{{ $d['unit']->plate }}</b><br><span style="color:#6b6f73">{{ $d['detail'] }}</span></td>
  </tr>
  @endforeach
</table>
<table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 12px"><tr><td style="background:#fbc601;border-radius:6px">
  <a href="{{ route('admin.fleet.index') }}" style="display:inline-block;padding:11px 18px;color:#161200;font-weight:700;text-decoration:none">Άνοιγμα στόλου →</a>
</td></tr></table>
@endsection
