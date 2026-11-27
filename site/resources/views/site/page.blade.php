@extends('site.layout')
@section('title', $title.' · Vision Car Rentals Μύκονος')
@section('description', $title.' της Vision Car Rentals για ενοικίαση αυτοκινήτων, ATV και scooter στη Μύκονο.')
@if(! $body)@section('robots', 'noindex,follow')@endif
@section('body')
<header class="site-header">
  <div class="wrap">
    <a class="logo-link" href="{{ route('home') }}" aria-label="Vision, αρχική"><img class="logo" src="{{ asset('images/logo.webp') }}" alt="Vision Ενοικιάσεις Αυτοκινήτων" width="338" height="111"></a>
    <a class="btn btn-primary btn-sm header-cta" href="{{ route('home') }}#book">Κράτηση</a>
  </div>
</header>
<main class="wrap legal">
  <a class="crumb-back" href="{{ route('home') }}">← Αρχική</a>
  <h1 class="disp">{{ $title }}</h1>
  @if ($body)
    <div class="legal-body">{!! nl2br(e($body)) !!}</div>
  @else
    <p class="muted">Το κείμενο ετοιμάζεται. Για οποιαδήποτε ερώτηση καλέστε μας στο <a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}">{{ $s['phone'] }}</a> ή γράψτε μας στο <a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a>.</p>
  @endif
</main>
<footer class="site-footer"><div class="foot-bottom"><div class="wrap"><span>© {{ date('Y') }} Vision Car Rentals · Μύκονος</span><span><a href="{{ route('terms') }}">Όροι ενοικίασης</a> · <a href="{{ route('privacy') }}">Απόρρητο</a> · <a href="#" data-cookie-settings>Cookies</a></span></div></div></footer>
@endsection
