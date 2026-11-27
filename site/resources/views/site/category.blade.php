@extends('site.layout')
@section('title', $category->meta_title_el ?: $category->h1_el.' | Vision Car Rentals')
@section('description', $category->meta_description_el ?: 'Ενοικίαση '.$category->name_el.' στη Μύκονο με παράδοση στο αεροδρόμιο, στο λιμάνι και στο ξενοδοχείο σας.')
@php
  $crumbs = array_values(array_filter([
    ['Αρχική', route('home')],
    $category->parent ? [$category->parent->name_el, $category->parent->url()] : null,
    [$category->name_el, $category->url()],
  ]));
  $paras = array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', (string) $category->intro_el))));
  $chipsTop = $top;
  $sub = $category->parent ?? ($category->children->isNotEmpty() ? $category : null);
  $schema = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]], $crumbs, array_keys($crumbs))],
    ['@type' => 'ItemList', 'name' => $category->h1_el ?: $category->name_el, 'numberOfItems' => count($vehicles),
      'itemListElement' => array_map(fn ($v, $i) => array_filter(['@type' => 'ListItem', 'position' => $i + 1, 'name' => $v['name'], 'url' => route('home').'/?v='.$v['id'], 'image' => $v['imgs'][0] ?? null]), $vehicles, array_keys($vehicles))],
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
        <nav class="crumbs" aria-label="Διαδρομή"><ol>
          @foreach($crumbs as $i => [$name, $url])
            <li>@if($i < count($crumbs) - 1)<a href="{{ $url }}">{{ $name }}</a>@else<span aria-current="page">{{ $name }}</span>@endif</li>
          @endforeach
        </ol></nav>
        <div class="cat-head">
          <div>
            <p class="eyebrow">Vision Mykonos · {{ $category->parent ? $category->parent->name_el.' · ' : '' }}{{ $category->name_el }}</p>
            <h1 class="disp section-title">{{ $category->h1_el ?: 'Ενοικίαση '.$category->name_el.' στη Μύκονο' }}</h1>
            @if($paras)<p class="intro-lead">{{ $paras[0] }}</p>@endif
            <div class="actions" style="margin-top:1.4rem"><a class="btn btn-primary" href="{{ route('home') }}/#book">Ελέγξτε διαθεσιμότητα</a>
              <a class="btn btn-ghost" href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" target="_blank" rel="noopener">Ρωτήστε μας στο WhatsApp</a></div>
          </div>
          @if(count($paras) > 1)<div class="intro-text">@foreach(array_slice($paras, 1) as $p)<p>{{ $p }}</p>@endforeach</div>@endif
        </div>
      </div>
    </section>

    @include('site.partials.trust')

    <section class="section" id="fleet">
      <div class="wrap">
        <nav class="chips" aria-label="Κατηγορίες οχημάτων">
          @foreach($chipsTop as $c)
            <a class="chip" href="{{ $c->url() }}" @if($c->id === $category->id || $c->id === $category->parent_id) aria-current="page" @endif>{{ $c->name_el }}</a>
          @endforeach
          @if($sub)
            <div class="chips-sub">
              <a class="chip" href="{{ $sub->url() }}" @if($sub->id === $category->id) aria-current="page" @endif>Όλα τα {{ mb_strtolower($sub->name_el) }}</a>
              @foreach($sub->children as $c)<a class="chip" href="{{ $c->url() }}" @if($c->id === $category->id) aria-current="page" @endif>{{ $c->name_el }}</a>@endforeach
            </div>
          @endif
        </nav>
        <h2 class="cat-count">{{ count($vehicles) }} {{ count($vehicles) === 1 ? 'όχημα' : 'οχήματα' }} · {{ $category->name_el }}</h2>
        @if($vehicles)
          <div class="tiles">@foreach($vehicles as $v)@include('site.partials.tile', ['v' => $v, 'book' => true])@endforeach</div>
        @else
          <p class="empty">Αυτή τη στιγμή δεν υπάρχουν διαθέσιμα οχήματα σε αυτή την κατηγορία. Καλέστε μας στο <a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}">{{ $s['phone'] }}</a>.</p>
        @endif
      </div>
    </section>

    <section class="cta-band">
      <img src="{{ asset('images/site') }}/h-sunset.webp" alt="" loading="lazy">
      <div class="wrap"><h2 class="disp">Παράδοση όπου βρίσκεστε στη Μύκονο.</h2><a class="btn btn-primary" href="{{ route('home') }}/#book">Κάντε κράτηση</a></div>
    </section>
  </main>

  @include('site.partials.footer')
  @include('site.partials.wa')
</div>
@endsection
