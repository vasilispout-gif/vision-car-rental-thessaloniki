@extends('site.layout')
@push('head')
{{-- First hero photo: start downloading it before the script builds the slider (faster first paint). --}}
<link rel="preload" as="image" type="image/webp" href="{{ asset('images/site/h-sunset.webp') }}" media="(min-width: 861px)" fetchpriority="high">
<link rel="preload" as="image" type="image/webp" href="{{ asset('images/site/m-windmill.webp') }}" media="(max-width: 860px)" fetchpriority="high">
@php
  $faq = \App\Support\Faq::home();   // questions marked Q+ in Ρυθμίσεις → Συχνές ερωτήσεις
  $schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'AutoRental', '@id' => url('/').'#business',
        'name' => 'Vision Car Rentals Mykonos', 'alternateName' => [$s['business_name'], 'Vision Rent a Car Mykonos'],
        'description' => __('Ενοικίαση αυτοκινήτων, ATV, buggy και scooter και transfers στη Μύκονο, με παράδοση στο αεροδρόμιο, στο λιμάνι και στο ξενοδοχείο.'),
        'url' => lroute('home'), 'telephone' => $s['phone'], 'email' => $s['email'],
        'logo' => asset('images/logo.png'),
        'image' => [asset('images/site/og.jpg'), asset('images/site/shop.webp')],
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => __('Ορνός'), 'addressLocality' => __('Μύκονος'), 'postalCode' => '84600', 'addressRegion' => __('Νότιο Αιγαίο'), 'addressCountry' => 'GR'],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 37.4245, 'longitude' => 25.3216],
        'openingHoursSpecification' => [['@type' => 'OpeningHoursSpecification',
          'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 'opens' => '00:00', 'closes' => '23:59']],
        'areaServed' => ['@type' => 'Place', 'name' => __('Μύκονος')],
        'currenciesAccepted' => 'EUR',
        'sameAs' => array_values(array_filter([$s['instagram'] ?? null, $s['facebook'] ?? null])),
      ],
      ['@type' => 'WebSite', '@id' => url('/').'#website', 'url' => url('/'), 'name' => 'Vision Car Rentals Mykonos', 'inLanguage' => \App\Support\Locale::current(), 'publisher' => ['@id' => url('/').'#business']],
    ],
  ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@section('body')
<div id="public">
  @include('site.partials.header', ['home' => true])

  <main id="view-home">
    <section class="hero" aria-label="Vision Mykonos">
      <div class="slider" id="slider" role="region" aria-roledescription="carousel" aria-label="{{ __('Προβολές') }}">
        <div class="slides" id="slides"></div>
        <div class="slider-ui"><div class="wrap">
          <div class="slide-tabs" id="slide-tabs" role="tablist" aria-label="{{ __('Επιλογή προβολής') }}"></div>
          <div class="slide-ctrl">
            <button type="button" class="round" id="sl-pause" aria-label="{{ __('Παύση') }}"></button>
            <button type="button" class="round" id="sl-prev" aria-label="{{ __('Προηγούμενη προβολή') }}"><svg class="icon" viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></svg></button>
            <button type="button" class="round" id="sl-next" aria-label="{{ __('Επόμενη προβολή') }}"><svg class="icon" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg></button>
          </div>
        </div></div>
      </div>
      <div class="search-band" id="book">
        <div class="wrap">
          <form class="search" id="search" novalidate>
            <div class="field"><label for="s-pick">{{ __('Παραλαβή') }}</label><select class="control" id="s-pick"></select></div>
            <div class="field"><label for="s-ret">{{ __('Επιστροφή') }}</label><select class="control" id="s-ret"></select></div>
            <div class="field"><span class="lbl" id="l-pd">{{ __('Ημερομηνία παραλαβής') }}</span>
              <div class="dt"><input class="control" type="date" id="s-pd" aria-labelledby="l-pd"><select class="control" id="s-pt" aria-label="{{ __('Ώρα παραλαβής') }}"></select></div></div>
            <div class="field"><span class="lbl" id="l-rd">{{ __('Ημερομηνία επιστροφής') }}</span>
              <div class="dt"><input class="control" type="date" id="s-rd" aria-labelledby="l-rd"><select class="control" id="s-rt" aria-label="{{ __('Ώρα επιστροφής') }}"></select></div></div>
            <button class="btn btn-primary" type="submit">{{ __('Δείτε οχήματα') }} <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
            <div class="addr-row" id="addr-row" hidden>
              <div class="field" id="addr-pick-wrap" hidden><label for="s-pick-addr">{{ __('Τοποθεσία παραλαβής') }}</label>
                <div class="ac"><input class="control" id="s-pick-addr" autocomplete="off" placeholder="{{ __('Αναζητήστε ξενοδοχείο, βίλα, παραλία ή διεύθυνση') }}" role="combobox" aria-expanded="false" aria-controls="ac-pick"><ul class="ac-list" id="ac-pick" role="listbox" hidden></ul></div>
                <a class="map-link" id="map-pick" target="_blank" rel="noopener" hidden>{{ __('Δείτε την τοποθεσία στο Google Maps ↗') }}</a></div>
              <div class="field" id="addr-ret-wrap" hidden><label for="s-ret-addr">{{ __('Τοποθεσία επιστροφής') }}</label>
                <div class="ac"><input class="control" id="s-ret-addr" autocomplete="off" placeholder="{{ __('Αναζητήστε ξενοδοχείο, βίλα, παραλία ή διεύθυνση') }}" role="combobox" aria-expanded="false" aria-controls="ac-ret"><ul class="ac-list" id="ac-ret" role="listbox" hidden></ul></div>
                <a class="map-link" id="map-ret" target="_blank" rel="noopener" hidden>{{ __('Δείτε την τοποθεσία στο Google Maps ↗') }}</a></div>
            </div>
            <p class="search-err" id="search-err" hidden></p>
          </form>
        </div>
        <div class="road" aria-hidden="true"></div>
      </div>
    </section>

    @include('site.partials.trust')

    <section class="section intro" id="about">
      @include('site.content.home-intro-'.\App\Support\Locale::current())
    </section>

    <section class="section" id="types" style="padding-bottom:0">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">Vision Mykonos</p><h2 class="disp section-title">{{ __('Τι θα οδηγήσετε;') }}</h2></div>
          <p class="section-lead">{{ __('Από Range Rover και Jeep μέχρι ATV, buggy και scooter. Επιλέξτε τον τρόπο που θα ζήσετε το νησί.') }}</p></div>
        <div class="types">
          <button type="button" class="type" data-type="car"><img src="{{ asset('images/site') }}/t-cars.webp" alt="{{ __('Ενοικίαση αυτοκινήτων στη Μύκονο') }}" loading="lazy"><div class="type-body"><div><h3>{{ __('Αυτοκίνητα') }}</h3><p>{{ __('SUV, 4x4, cabrio, μικρά και VIP Van') }}</p></div><span class="arrow"><svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></div></button>
          <button type="button" class="type" data-type="atv"><img src="{{ asset('images/site') }}/t-atv.webp" alt="{{ __('ATV και buggy στη Μύκονο') }}" loading="lazy" style="object-position:50% 40%"><div class="type-body"><div><h3>ATV &amp; Buggy</h3><p>{{ __('CFMOTO και Polaris RZR για κάθε παραλία') }}</p></div><span class="arrow"><svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></div></button>
          <button type="button" class="type" data-type="moto"><img src="{{ asset('images/site') }}/t-moto.webp" alt="{{ __('Scooter στη Μύκονο') }}" loading="lazy"><div class="type-body"><div><h3>Scooter</h3><p>{{ __('Εύκολο παρκάρισμα στη Χώρα') }}</p></div><span class="arrow"><svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></div></button>
        </div>
      </div>
    </section>

    <section class="section" id="fleet">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">{{ __('Ο στόλος μας') }}</p><h2 class="disp section-title">{{ __('Επιλέξτε όχημα') }}</h2></div>
          <div class="chips" id="home-chips" role="group" aria-label="{{ __('Κατηγορία') }}"></div></div>
        <div class="tiles" id="home-tiles">
          @foreach($data['vehicles'] as $v)
            @include('site.partials.tile', ['v' => $v])
          @endforeach
        </div>
      </div>
    </section>

    <section class="section band finder" id="finder">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">{{ __('Βρείτε όχημα') }}</p><h2 class="disp section-title">{{ __('Ποιο σας ταιριάζει;') }}</h2></div>
          <p class="section-lead">{{ __('Πείτε μας τι θέλετε να οδηγήσετε, πόσοι είστε και για πόσες ημέρες. Σας δείχνουμε τις καλύτερες επιλογές.') }}</p></div>
        <div class="finder-grid">
          <form class="panel" id="finder-form" novalidate>
            <fieldset><legend>{{ __('Όχημα') }}</legend><div class="seg">
              <label><input type="radio" name="vtype" value="car" checked><span>{{ __('Αυτοκίνητο') }}</span></label>
              <label><input type="radio" name="vtype" value="atv"><span>ATV/Buggy</span></label>
              <label><input type="radio" name="vtype" value="moto"><span>Scooter</span></label>
            </div></fieldset>
            <fieldset><legend>{{ __('Άτομα') }}</legend><div class="seg">
              <label><input type="radio" name="ppl" value="2" checked><span>1–2</span></label>
              <label><input type="radio" name="ppl" value="4"><span>3–4</span></label>
              <label><input type="radio" name="ppl" value="5"><span>5</span></label>
              <label><input type="radio" name="ppl" value="7"><span>6–7</span></label>
            </div></fieldset>
            <fieldset id="fs-bags"><legend>{{ __('Βαλίτσες') }}</legend><div class="seg">
              <label><input type="radio" name="bags" value="1" checked><span>0–1</span></label>
              <label><input type="radio" name="bags" value="2"><span>2</span></label>
              <label><input type="radio" name="bags" value="3"><span>3–4</span></label>
              <label><input type="radio" name="bags" value="5"><span>5+</span></label>
            </div></fieldset>
            <div class="field">
              <div class="days-line"><label class="flabel" for="fd">{{ __('Ημέρες') }}</label><output class="days-out num" id="fd-out" for="fd">3</output></div>
              <input type="range" id="fd" min="1" max="21" value="3">
            </div>
          </form>
          <div class="finder-res" id="finder-res" aria-live="polite"></div>
        </div>
      </div>
    </section>

    <section class="section" id="reels">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">@@vision_car_rental</p><h2 class="disp section-title">{{ __('Η Μύκονος σε βίντεο') }}</h2></div>
          <a class="btn btn-ghost" href="{{ $s['instagram'] }}" target="_blank" rel="noopener">{{ __('Ακολουθήστε μας στο Instagram') }}</a></div>
        <div class="reels" id="reel-list"></div>
      </div>
    </section>

    <section class="section band" id="services">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">{{ __('Υπηρεσίες') }}</p><h2 class="disp section-title">Car rentals · ATVs · Transfers</h2></div>
          <p class="section-lead">{{ __('Ό,τι χρειάζεστε για να κινηθείτε στη Μύκονο, από την άφιξη μέχρι την αναχώρηση.') }}</p></div>
        <div class="svc-grid">
          <article class="svc"><img src="{{ asset('images/site') }}/s-cars.webp" alt="{{ __('Range Rover και Jeep στον φάρο του Αρμενιστή') }}" loading="lazy"><div class="svc-body"><h3>{{ __('Ενοικίαση αυτοκινήτων') }}</h3><p>{{ __('Από μικρά αυτοκίνητα για τη Χώρα μέχρι Range Rover, Jeep και cabrio για τις πιο όμορφες διαδρομές.') }}</p><button type="button" class="btn btn-primary btn-sm" data-type="car">{{ __('Δείτε τα αυτοκίνητα') }}</button></div></article>
          <article class="svc"><img src="{{ asset('images/site') }}/s-atv.webp" alt="{{ __('Ζευγάρι σε ATV CFMOTO στην παραλία') }}" loading="lazy" style="object-position:50% 35%"><div class="svc-body"><h3>ATV &amp; Buggy</h3><p>{{ __('Η πιο διασκεδαστική επιλογή για τις παραλίες και τους χωματόδρομους του νησιού. Κράνη μαζί.') }}</p><button type="button" class="btn btn-line btn-sm" data-type="atv">{{ __('Δείτε τα ATV') }}</button></div></article>
          <article class="svc"><img src="{{ asset('images/site') }}/s-transfer.webp" alt="{{ __('Οδηγός της Vision δίπλα σε Mercedes V-Class στο αεροδρόμιο') }}" loading="lazy" style="object-position:50% 30%"><div class="svc-body"><h3>Transfers</h3><p>{{ __('Μεταφορές με Mercedes V-Class και Range Rover από το αεροδρόμιο και τα λιμάνια, με επαγγελματία οδηγό.') }}</p><button type="button" class="btn btn-line btn-sm" data-go="book" data-pick-loc="airport" data-chauffeur="1">{{ __('Κλείστε transfer') }}</button></div></article>
        </div>
      </div>
    </section>

    <section class="section" id="how">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">{{ __('Πώς λειτουργεί') }}</p><h2 class="disp section-title">{{ __('Τρία βήματα ως το τιμόνι') }}</h2></div>
          <p class="section-lead">{{ __('Δεν χρειάζεστε λογαριασμό. Συμπληρώνετε τα στοιχεία σας μία φορά και εμείς φροντίζουμε τα υπόλοιπα.') }}</p></div>
        <ol class="steps-how">
          <li><h3>{{ __('Κάνετε κράτηση online') }}</h3><p>{{ __('Επιλέγετε όχημα, ημερομηνίες, σημείο παράδοσης και πρόσθετα. Δεν ζητάμε κάρτα.') }}</p></li>
          <li><h3>{{ __('Πληρώνετε προκαταβολή') }}</h3><p>{{ __('Επιβεβαιώνουμε τη διαθεσιμότητα και την τελική τιμή και σας στέλνουμε email για μια μικρή προκαταβολή. Μόλις πληρωθεί, λαμβάνετε το προσυμβόλαιο.') }}</p><span class="viva-tag"><svg class="icon" viewBox="0 0 24 24" style="width:14px;height:14px"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>{{ __('Πληρωμή μέσω Viva Wallet') }}</span></li>
          <li><h3>{{ __('Σας παραδίδουμε το όχημα') }}</h3><p>{{ __('Στην ώρα σας, στο σημείο που διαλέξατε, καθαρό και έτοιμο για το νησί.') }}</p></li>
        </ol>
      </div>
    </section>

    <section class="section" id="locations" style="padding-top:0">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">{{ __('Σημεία παράδοσης') }}</p><h2 class="disp section-title">{{ __('Εκεί που φτάνετε') }}</h2></div>
          <p class="section-lead">{{ __('Παραδίδουμε και παραλαμβάνουμε το όχημα όπου σας βολεύει σε όλη τη Μύκονο.') }}</p></div>
        <div class="locs" id="locs">
          @foreach($data['locations'] as $l)<div class="loc"><h3>{{ $l['name'] }}</h3><p>{{ $l['note'] }}</p></div>@endforeach
        </div>
      </div>
    </section>

    <section class="section">
      <div class="wrap shop">
        <div class="ph"><img src="{{ asset('images/site') }}/shop.webp" alt="{{ __('Το κατάστημα της Vision στον Ορνό με scooter και ATV') }}" loading="lazy"></div>
        <div>
          <p class="eyebrow">{{ __('Το κατάστημά μας') }}</p>
          <h2 class="disp section-title">{{ __('Στον Ορνό, δίπλα στη θάλασσα') }}</h2>
          <p>{{ __('Περάστε από το κατάστημά μας στον Ορνό για να παραλάβετε το όχημά σας, να διαλέξετε κράνος ή να ρωτήσετε για τις καλύτερες διαδρομές του νησιού. Ή μείνετε εκεί που είστε και σας φέρνουμε το όχημα.') }}</p>
          <div class="actions"><a class="btn btn-primary" href="#book">{{ __('Κάντε κράτηση') }}</a><a class="btn btn-ghost" href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" target="_blank" rel="noopener">{{ __('Στείλτε μας μήνυμα') }}</a></div>
        </div>
      </div>
    </section>

    <section class="section band" id="faq">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">{{ __('Συχνές ερωτήσεις') }}</p><h2 class="disp section-title">{{ __('Πριν κλείσετε') }}</h2></div></div>
        <div class="faq">
          @foreach($faq as $i => $item)<details @if($i === 0) open @endif><summary>{{ $item['q'] }}</summary><p>{!! \App\Support\Faq::html($item['a']) !!}</p></details>
          @endforeach
        </div>
        <p class="faq-more"><a class="btn btn-ghost" href="{{ lroute('faq') }}">{{ __('Όλες οι ερωτήσεις') }}</a></p>
      </div>
    </section>

    <section class="cta-band">
      <img src="{{ asset('images/site') }}/h-sunset.webp" alt="" loading="lazy">
      <div class="wrap"><h2 class="disp">{{ __('Η Μύκονος σας περιμένει.') }}</h2><a class="btn btn-primary" href="#book">{{ __('Ελέγξτε διαθεσιμότητα') }}</a></div>
    </section>
  </main>

  <div id="view-flow" hidden>
    <div class="trip-bar" id="trip-bar"></div>
    <div class="wrap flow">
      <ol class="stepper" id="stepper"></ol>
      <div class="book-grid"><div id="flow-main"></div><aside id="flow-side" aria-label="{{ __('Σύνοψη κράτησης') }}"></aside></div>
    </div>
    <div class="mobile-bar" id="mobile-bar"></div>
  </div>

  @include('site.partials.footer')

  @include('site.partials.wa')
</div>

<div class="modal-back qv-back" id="qv" hidden>
  <div class="qv" role="dialog" aria-modal="true" aria-labelledby="qv-title">
    <button type="button" class="round m-close" id="qv-close" aria-label="{{ __('Κλείσιμο') }}">×</button>
    <div id="qv-body"></div>
  </div>
</div>
<div class="modal-back" id="lb" hidden>
  <div class="lb" role="dialog" aria-modal="true" aria-label="{{ __('Προβολή') }}">
    <div id="lb-media" style="display:contents"></div>
    <button type="button" class="round g-nav g-prev" id="lb-prev" aria-label="{{ __('Προηγούμενο') }}"><svg class="icon" viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></svg></button>
    <button type="button" class="round g-nav g-next" id="lb-next" aria-label="{{ __('Επόμενο') }}"><svg class="icon" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg></button>
    <button type="button" class="round m-close" id="lb-close" aria-label="{{ __('Κλείσιμο') }}">×</button>
  </div>
</div>

<div class="toast" id="toast" role="status" hidden></div>

@endsection
@push('scripts')
<script>window.VISION = {!! json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!};</script>
@if(\App\Support\Locale::isEn())<script src="{{ asset('js/i18n/en.js') }}?v={{ filemtime(public_path('js/i18n/en.js')) }}"></script>
@endif
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}"></script>
@endpush
