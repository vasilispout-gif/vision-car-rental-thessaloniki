@extends('site.layout')
@section('title', 'Συχνές ερωτήσεις για ενοικίαση αυτοκινήτου στη Μύκονο | Vision')
@section('description', 'Όλα όσα ρωτούν οι πελάτες μας για ενοικίαση αυτοκινήτου, ATV και scooter στη Μύκονο: κράτηση, ακύρωση, δίπλωμα, ηλικία, έγγραφα, ασφάλεια, καύσιμα, παράδοση στο αεροδρόμιο.')
@php
  $count = array_sum(array_map(fn ($g) => count($g['items']), $groups));
  $schema = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'FAQPage', 'mainEntity' => array_merge(...array_map(fn ($g) => array_map(fn ($i) => [
      '@type' => 'Question', 'name' => $i['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => \App\Support\Faq::plain($i['a'])],
    ], $g['items']), $groups))],
    ['@type' => 'BreadcrumbList', 'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Αρχική', 'item' => route('home')],
      ['@type' => 'ListItem', 'position' => 2, 'name' => 'Συχνές ερωτήσεις', 'item' => route('faq')],
    ]],
  ]];
@endphp
@push('head')
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@section('body')
<div id="public">
  @include('site.partials.header')
  <main>
    <section class="section cat-hero faq-page">
      <div class="wrap">
        <nav class="crumbs" aria-label="Διαδρομή"><ol><li><a href="{{ route('home') }}">Αρχική</a></li><li><span aria-current="page">Συχνές ερωτήσεις</span></li></ol></nav>
        <p class="eyebrow">Vision Mykonos · {{ $count }} απαντήσεις</p>
        <h1 class="disp section-title">Συχνές ερωτήσεις για ενοικίαση αυτοκινήτου στη Μύκονο</h1>
        <p class="intro-lead">Κράτηση, ακύρωση, δίπλωμα, ασφάλεια, παράδοση στο αεροδρόμιο και οδήγηση στο νησί. Αν δεν βρείτε αυτό που ψάχνετε, γράψτε μας στο WhatsApp. Απαντάμε όλο το 24ωρο.</p>

        <div class="faq-tools">
          <label class="faq-search"><span class="sr-only">Αναζήτηση ερώτησης</span>
            <input class="control" type="search" id="faq-q" placeholder="Αναζήτηση, π.χ. ακύρωση, δίπλωμα, λογαριασμός" autocomplete="off"></label>
          <nav class="chips" aria-label="Ενότητες">@foreach($groups as $g)<a class="chip" href="#{{ $g['id'] }}">{{ $g['title'] }}</a>@endforeach</nav>
        </div>
        <p class="muted" id="faq-none" hidden>Δεν βρέθηκε ερώτηση. Δοκιμάστε άλλη λέξη ή <a href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" target="_blank" rel="noopener">ρωτήστε μας στο WhatsApp</a>.</p>

        @foreach($groups as $g)
          <section class="faq-group" id="{{ $g['id'] }}">
            <h2>{{ $g['title'] }}</h2>
            <div class="faq">
              @foreach($g['items'] as $i)
                <details><summary>{{ $i['q'] }}</summary><p>{!! \App\Support\Faq::html($i['a']) !!}</p></details>
              @endforeach
            </div>
          </section>
        @endforeach

        <div class="faq-cta">
          <div><h2>Δεν βρήκατε την απάντηση;</h2><p class="muted">Είμαστε διαθέσιμοι 24 ώρες το 24ωρο.</p></div>
          <div class="actions">
            <a class="btn btn-primary" href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" target="_blank" rel="noopener">Μήνυμα στο WhatsApp</a>
            <a class="btn btn-ghost" href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}">{{ $s['phone'] }}</a>
          </div>
        </div>
      </div>
    </section>
  </main>
  @include('site.partials.footer')
  @include('site.partials.wa')
</div>
<script>
(function () {
  var input = document.getElementById('faq-q'), none = document.getElementById('faq-none');
  var plain = function (s) { return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); };
  input.addEventListener('input', function () {
    var q = plain(input.value.trim()), shown = 0;
    document.querySelectorAll('.faq-group').forEach(function (g) {
      var any = false;
      g.querySelectorAll('details').forEach(function (d) {
        var hit = !q || plain(d.textContent).indexOf(q) !== -1;
        d.hidden = !hit; if (hit) { any = true; shown++; } d.open = !!q && hit;
      });
      g.hidden = !any;
    });
    none.hidden = shown > 0;
  });
})();
</script>
@endsection
