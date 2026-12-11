@extends('site.layout')
@php
  $en = \App\Support\Locale::isEn();
  $h1 = $page['h1'];
  $faq = $page['faq'];
  $crumbs = [[__('Αρχική'), lroute('home')], [$page['crumb'], lroute($key)]];
  $schema = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]], $crumbs, array_keys($crumbs))],
    ['@type' => 'FAQPage', 'mainEntity' => array_map(fn ($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $faq)],
    ['@type' => 'Service', 'name' => $h1, 'serviceType' => $en ? 'Car rental' : 'Ενοικίαση αυτοκινήτου', 'provider' => ['@id' => url('/').'#business'],
      'areaServed' => $key === 'chalkidiki'
        ? [['@type' => 'City', 'name' => $en ? 'Thessaloniki' : 'Θεσσαλονίκη'], ['@type' => 'AdministrativeArea', 'name' => $en ? 'Halkidiki' : 'Χαλκιδική']]
        : ['@type' => 'City', 'name' => $en ? 'Thessaloniki' : 'Θεσσαλονίκη']],
  ]];
@endphp
@section('title', $page['title'])
@section('description', $page['description'])
@push('head')
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@section('body')
<div id="public">
  @include('site.partials.header')

  <main>
    <section class="section cat-hero">
      <div class="wrap">
        <nav class="crumbs" aria-label="{{ __('Διαδρομή') }}"><ol>
          <li><a href="{{ $crumbs[0][1] }}">{{ $crumbs[0][0] }}</a></li><li><span aria-current="page">{{ $crumbs[1][0] }}</span></li>
        </ol></nav>
        <div class="cat-head">
          <div>
            <p class="eyebrow">{{ $page['eyebrow'] }}</p>
            <h1 class="disp section-title">{{ $h1 }}</h1>
            <p class="intro-lead">{{ $page['lead'] }}</p>
            <div class="actions" style="margin-top:1.4rem"><a class="btn btn-primary" href="{{ lroute('home') }}/#book">{{ __('Ελέγξτε διαθεσιμότητα') }}</a>
              <a class="btn btn-ghost" href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" target="_blank" rel="noopener">{{ __('Ρωτήστε μας στο WhatsApp') }}</a></div>
          </div>
          <div class="intro-text">
            @include('site.content.'.$key.'-'.($en ? 'en' : 'el'))
          </div>
        </div>
      </div>
    </section>

    @include('site.partials.trust')

    <section class="section" id="fleet">
      <div class="wrap">
        <h2 class="cat-count">{{ $page['fleet_title'] }}</h2>
        <div class="tiles">@foreach($vehicles as $v)@include('site.partials.tile', ['v' => $v, 'book' => true])@endforeach</div>
      </div>
    </section>

    <section class="section seo-more">
      <div class="wrap narrow">
        <h2>{{ $page['faq_title'] }}</h2>
        @foreach($faq as [$q, $a])
          <h3>{{ $q }}</h3>
          <p>{{ $a }}</p>
        @endforeach
        <p><a href="{{ lroute('faq') }}">{{ $en ? 'All questions →' : 'Όλες οι ερωτήσεις →' }}</a></p>
      </div>
    </section>

    <section class="cta-band">
      <img src="{{ asset($page['cta_img']) }}" alt="" loading="lazy">
      <div class="wrap"><h2 class="disp">{{ $page['cta'] }}</h2><a class="btn btn-primary" href="{{ lroute('home') }}/#book">{{ __('Κάντε κράτηση') }}</a></div>
    </section>
  </main>

  @include('site.partials.footer')
  @include('site.partials.wa')
</div>
@endsection
