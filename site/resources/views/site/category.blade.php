@extends('site.layout')
@section('title', \App\Support\Locale::field($category, 'meta_title') ?: \App\Support\Locale::field($category, 'h1').' | Vision Car Rentals')
@section('description', \App\Support\Locale::field($category, 'meta_description') ?: __('Ενοικίαση :name στη Θεσσαλονίκη με παράδοση στο αεροδρόμιο, στον σταθμό, στο ξενοδοχείο ή στο σπίτι σας.', ['name' => \App\Support\Locale::field($category, 'name')]))
@php
  $crumbs = array_values(array_filter([
    [__('Αρχική'), lroute('home')],
    $category->parent ? [\App\Support\Locale::field($category->parent, 'name'), $category->parent->url()] : null,
    [\App\Support\Locale::field($category, 'name'), $category->url()],
  ]));
  $paras = array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', (string) \App\Support\Locale::field($category, 'intro')))));
  $chipsTop = $top;
  $sub = $category->parent ?? ($category->children->isNotEmpty() ? $category : null);
  $schema = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]], $crumbs, array_keys($crumbs))],
    ['@type' => 'ItemList', 'name' => \App\Support\Locale::field($category, 'h1') ?: \App\Support\Locale::field($category, 'name'), 'numberOfItems' => count($vehicles),
      'itemListElement' => array_map(fn ($v, $i) => array_filter(['@type' => 'ListItem', 'position' => $i + 1, 'name' => $v['name'], 'url' => lroute('home', ['v' => $v['id']]), 'image' => $v['imgs'][0] ?? null]), $vehicles, array_keys($vehicles))],
  ]];
@endphp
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
          @foreach($crumbs as $i => [$name, $url])
            <li>@if($i < count($crumbs) - 1)<a href="{{ $url }}">{{ $name }}</a>@else<span aria-current="page">{{ $name }}</span>@endif</li>
          @endforeach
        </ol></nav>
        <div class="cat-head">
          <div>
            <p class="eyebrow">Vision Thessaloniki · {{ $category->parent ? \App\Support\Locale::field($category->parent, 'name').' · ' : '' }}{{ \App\Support\Locale::field($category, 'name') }}</p>
            <h1 class="disp section-title">{{ \App\Support\Locale::field($category, 'h1') ?: __('Ενοικίαση :name στη Θεσσαλονίκη', ['name' => \App\Support\Locale::field($category, 'name')]) }}</h1>
            @if($paras)<p class="intro-lead">{{ $paras[0] }}</p>@endif
            <div class="actions" style="margin-top:1.4rem"><a class="btn btn-primary" href="{{ lroute('home') }}/#book">{{ __('Ελέγξτε διαθεσιμότητα') }}</a>
              <a class="btn btn-ghost" href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" target="_blank" rel="noopener">{{ __('Ρωτήστε μας στο WhatsApp') }}</a></div>
          </div>
          @if(count($paras) > 1)<div class="intro-text">@foreach(array_slice($paras, 1) as $p)<p>{{ $p }}</p>@endforeach</div>@endif
        </div>
      </div>
    </section>

    @include('site.partials.trust')

    <section class="section" id="fleet">
      <div class="wrap">
        <nav class="chips" aria-label="{{ __('Κατηγορίες οχημάτων') }}">
          @foreach($chipsTop as $c)
            <a class="chip" href="{{ $c->url() }}" @if($c->id === $category->id || $c->id === $category->parent_id) aria-current="page" @endif>{{ \App\Support\Locale::field($c, 'name') }}</a>
          @endforeach
          @if($sub)
            <div class="chips-sub">
              <a class="chip" href="{{ $sub->url() }}" @if($sub->id === $category->id) aria-current="page" @endif>{{ __('Όλα τα') }} {{ mb_strtolower(\App\Support\Locale::field($sub, 'name')) }}</a>
              @foreach($sub->children as $c)<a class="chip" href="{{ $c->url() }}" @if($c->id === $category->id) aria-current="page" @endif>{{ \App\Support\Locale::field($c, 'name') }}</a>@endforeach
            </div>
          @endif
        </nav>
        <h2 class="cat-count">{{ count($vehicles) }} {{ count($vehicles) === 1 ? __('όχημα') : __('οχήματα') }} · {{ \App\Support\Locale::field($category, 'name') }}</h2>
        @if($vehicles)
          <div class="tiles">@foreach($vehicles as $v)@include('site.partials.tile', ['v' => $v, 'book' => true])@endforeach</div>
        @else
          <p class="empty">{{ __('Αυτή τη στιγμή δεν υπάρχουν διαθέσιμα οχήματα σε αυτή την κατηγορία. Καλέστε μας στο') }} <a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}">{{ $s['phone'] }}</a>.</p>
        @endif
      </div>
    </section>

    @php($more = 'site.content.category-'.$category->slug.'-'.(\App\Support\Locale::isEn() ? 'en' : 'el'))
    @if(view()->exists($more))
    <section class="section seo-more">
      <div class="wrap narrow">@include($more)</div>
    </section>
    @endif

    <section class="cta-band">
      <img src="{{ asset('images/fleet/clio-wt1.webp') }}" alt="" loading="lazy">
      <div class="wrap"><h2 class="disp">{{ __('Παράδοση όπου βρίσκεστε στη Θεσσαλονίκη.') }}</h2><a class="btn btn-primary" href="{{ lroute('home') }}/#book">{{ __('Κάντε κράτηση') }}</a></div>
    </section>
  </main>

  @include('site.partials.footer')
  @include('site.partials.wa')
</div>
@endsection
