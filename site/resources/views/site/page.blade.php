@extends('site.layout')
@section('title', $title.' · Vision Car Rentals Μύκονος')
@section('description', $title.' της Vision Car Rentals για ενοικίαση αυτοκινήτων, ATV και scooter στη Μύκονο.')
@if(! $body)@section('robots', 'noindex,follow')@endif
@section('body')
@include('site.partials.header')
<main class="wrap legal">
  <a class="crumb-back" href="{{ route('home') }}">← Αρχική</a>
  <h1 class="disp">{{ $title }}</h1>
  @if ($body)
    <div class="legal-body">{!! nl2br(e($body)) !!}</div>
  @else
    <p class="muted">Το κείμενο ετοιμάζεται. Για οποιαδήποτε ερώτηση καλέστε μας στο <a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}">{{ $s['phone'] }}</a> ή γράψτε μας στο <a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a>.</p>
  @endif
</main>
@include('site.partials.footer')
@endsection
