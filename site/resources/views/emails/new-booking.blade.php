@extends('emails.layout')
@section('title', 'Νέα προκράτηση '.$b->reference)
@section('preheader', $b->customer->full_name.' · '.$b->vehicle->name.' · '.$b->pickup_at->format('d/m H:i'))
@section('content')
<p style="margin:0 0 6px;font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#8a6d00">Νέα προκράτηση από το site</p>
<h1 style="margin:0 0 16px;font-size:24px;line-height:1.25">{{ $b->reference }} · {{ $b->vehicle->name }}</h1>
<table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 18px"><tr><td style="background:#fbc601;border-radius:6px">
  <a href="{{ route('admin.bookings.show', $b) }}" style="display:inline-block;padding:12px 20px;color:#161200;font-weight:700;text-decoration:none">Άνοιγμα στο admin →</a>
</td></tr></table>
@php $row = 'padding:9px 0;border-bottom:1px solid #ececea;vertical-align:top'; $lbl = $row.';color:#6b6f73;width:130px;font-size:14px'; $c = $b->customer; @endphp
<h2 style="margin:0;font-size:16px">Πελάτης</h2>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;margin:6px 0 18px">
  <tr><td style="{{ $lbl }}">Όνομα</td><td style="{{ $row }}"><b>{{ $c->full_name }}</b>@if($c->country) <span style="color:#6b6f73">· {{ $c->country }}</span>@endif</td></tr>
  <tr><td style="{{ $lbl }}">Email</td><td style="{{ $row }}"><a href="mailto:{{ $c->email }}" style="color:#1b1c1e">{{ $c->email }}</a></td></tr>
  <tr><td style="{{ $lbl }};border-bottom:0">Κινητό</td><td style="{{ $row }};border-bottom:0"><a href="tel:{{ $c->phone_prefix }}{{ preg_replace('/\D/', '', $c->phone) }}" style="color:#1b1c1e">{{ $c->phone_prefix }} {{ $c->phone }}</a> · <a href="https://api.whatsapp.com/send?phone={{ ltrim($c->phone_prefix, '+') }}{{ preg_replace('/\D/', '', $c->phone) }}" style="color:#1b1c1e">WhatsApp</a></td></tr>
</table>
<h2 style="margin:0;font-size:16px">Κράτηση</h2>
@include('emails._details')
<p style="margin:0 0 6px;font-size:13px;color:#6b6f73">Πατήστε «Απάντηση» για να γράψετε απευθείας στον πελάτη.</p>
@endsection
