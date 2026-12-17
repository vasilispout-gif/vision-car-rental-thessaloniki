@extends('site.layout')
@section('title', $title.' · '.__('Vision Car Rentals Θεσσαλονίκη'))
@section('description', ($kind ?? '') === 'terms' ? __('Όροι και προϋποθέσεις ενοικίασης αυτοκινήτου της Vision στη Θεσσαλονίκη: οδηγός, έγγραφα, κράτηση, ακύρωση, ασφάλεια και επιστροφή.') : __(':title της Vision Car Rentals για ενοικίαση αυτοκινήτου στη Θεσσαλονίκη.', ['title' => $title]))
@if(! $body)@section('robots', 'noindex,follow')@endif
@section('body')
@include('site.partials.header')
<main class="wrap legal">
  <a class="crumb-back" href="{{ lroute('home') }}">{{ __('← Αρχική') }}</a>
  <h1 class="disp">{{ $title }}</h1>
  @if($updated)<p class="muted legal-date">{{ __('Τελευταία ενημέρωση:') }} {{ \Carbon\Carbon::parse($updated)->format('d/m/Y') }}</p>@endif
  @if(isset($html))
    @if(count($toc) > 2)
      <nav class="legal-toc" aria-label="{{ __('Περιεχόμενα') }}"><b>{{ __('Περιεχόμενα') }}</b><ol>@foreach($toc as $t)<li><a href="#{{ $t['id'] }}">{{ preg_replace('/^\d+\.\s*/', '', $t['title']) }}</a></li>@endforeach</ol></nav>
    @endif
    <div class="legal-body legal-rich">{!! $html !!}</div>
    <p class="legal-contact">{{ ($kind ?? '') === 'privacy' ? __('Για ερωτήσεις σχετικά με τα προσωπικά σας δεδομένα:') : __('Για ερωτήσεις σχετικά με τους όρους:') }} <a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}">{{ $s['phone'] }}</a> · <a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a></p>
  @elseif ($body)
    <div class="legal-body">{!! nl2br(e($body)) !!}</div>
  @else
    <p class="muted">{{ __('Το κείμενο ετοιμάζεται. Για οποιαδήποτε ερώτηση καλέστε μας στο') }} <a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}">{{ $s['phone'] }}</a> {{ __('ή γράψτε μας στο') }} <a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a>.</p>
  @endif
</main>
@include('site.partials.footer')
@endsection
