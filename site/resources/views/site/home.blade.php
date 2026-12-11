@extends('site.layout')
@push('head')
{{-- First hero photo: start downloading it before the script builds the slider (faster first paint). --}}
<link rel="preload" as="image" type="image/webp" href="{{ asset('images/fleet/aygo-wt1.webp') }}" fetchpriority="high">
@php
  $faq = \App\Support\Faq::home();   // questions marked Q+ in Ρυθμίσεις → Συχνές ερωτήσεις
  $schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'AutoRental', '@id' => url('/').'#business',
        'name' => 'Vision Car Rentals Thessaloniki', 'alternateName' => array_values(array_unique([$s['business_name'], 'Vision Rent a Car Thessaloniki'])),
        'description' => __('Ενοικίαση αυτοκινήτου στη Θεσσαλονίκη, με παράδοση στο αεροδρόμιο Μακεδονία, στον σταθμό, στο λιμάνι, στο ξενοδοχείο ή στο σπίτι σας.'),
        'url' => lroute('home'), 'telephone' => $s['phone'], 'email' => $s['email'],
        'logo' => asset('images/logo.png'),
        'image' => [asset('images/site/og.jpg')],
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => __('Κασσάνδρου 91'), 'postalCode' => '546 33', 'addressLocality' => __('Θεσσαλονίκη'), 'addressRegion' => __('Κεντρική Μακεδονία'), 'addressCountry' => 'GR'],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => (float) ($s['map_lat'] ?? 40.6401), 'longitude' => (float) ($s['map_lng'] ?? 22.9444)],
        'openingHoursSpecification' => [['@type' => 'OpeningHoursSpecification',
          'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 'opens' => '00:00', 'closes' => '23:59']],
        'areaServed' => [['@type' => 'City', 'name' => __('Θεσσαλονίκη')], ['@type' => 'Airport', 'name' => __('Αεροδρόμιο Θεσσαλονίκης «Μακεδονία»'), 'iataCode' => 'SKG']],
        'priceRange' => (function () { $r = \App\Models\Vehicle::active()->whereNotNull('daily_rate')->pluck('daily_rate'); return $r->isEmpty() ? '€€' : (int) $r->min().'–'.(int) $r->max().' € '.__('+ ΦΠΑ / ημέρα'); })(),
        'currenciesAccepted' => 'EUR',
        ...(! empty($s['google_maps_url']) ? ['hasMap' => $s['google_maps_url']] : []),
        'sameAs' => array_values(array_filter([$s['instagram'] ?? null, $s['facebook'] ?? null, $s['google_maps_url'] ?? null])),
      ],
      ['@type' => 'WebSite', '@id' => url('/').'#website', 'url' => url('/'), 'name' => 'Vision Car Rentals Thessaloniki', 'inLanguage' => \App\Support\Locale::current(), 'publisher' => ['@id' => url('/').'#business']],
    ],
  ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@section('body')
<div id="public">
  @include('site.partials.header', ['home' => true])

  <main id="view-home">
    <section class="hero" aria-label="Vision Thessaloniki">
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
                <div class="ac"><input class="control" id="s-pick-addr" autocomplete="off" placeholder="{{ __('Αναζητήστε ξενοδοχείο, περιοχή ή διεύθυνση') }}" role="combobox" aria-expanded="false" aria-controls="ac-pick"><ul class="ac-list" id="ac-pick" role="listbox" hidden></ul></div>
                <a class="map-link" id="map-pick" target="_blank" rel="noopener" hidden>{{ __('Δείτε την τοποθεσία στο Google Maps ↗') }}</a></div>
              <div class="field" id="addr-ret-wrap" hidden><label for="s-ret-addr">{{ __('Τοποθεσία επιστροφής') }}</label>
                <div class="ac"><input class="control" id="s-ret-addr" autocomplete="off" placeholder="{{ __('Αναζητήστε ξενοδοχείο, περιοχή ή διεύθυνση') }}" role="combobox" aria-expanded="false" aria-controls="ac-ret"><ul class="ac-list" id="ac-ret" role="listbox" hidden></ul></div>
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
        <div class="section-head"><div><p class="eyebrow">Vision Thessaloniki</p><h2 class="disp section-title">{{ __('Τι θα οδηγήσετε;') }}</h2></div>
          <p class="section-lead">{{ __('Από μικρά αυτοκίνητα για το κέντρο μέχρι οικογενειακά για τη Χαλκιδική και cabrio για τη Νέα Παραλία. Διαλέξτε αυτό που σας ταιριάζει.') }}</p></div>
        <div class="types">
          <button type="button" class="type" data-go="fleet" data-cat="small"><img src="{{ asset('images/fleet/c3-wt1.webp') }}" alt="{{ __('Μικρό αυτοκίνητο για ενοικίαση στη Θεσσαλονίκη') }}" loading="lazy"><div class="type-body"><div><h3>{{ __('Αυτοκίνητα πόλης') }}</h3><p>{{ __('Μικρά και οικονομικά, για εύκολο παρκάρισμα στο κέντρο') }}</p></div><span class="arrow"><svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></div></button>
          <button type="button" class="type" data-go="fleet" data-cat="large"><img src="{{ asset('images/fleet/tipo-wt1.webp') }}" alt="{{ __('Fiat Tipo για ενοικίαση στη Θεσσαλονίκη') }}" loading="lazy"><div class="type-body"><div><h3>{{ __('Οικογενειακά') }}</h3><p>{{ __('Για εκδρομές στη Χαλκιδική και στον Όλυμπο') }}</p></div><span class="arrow"><svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></div></button>
          <button type="button" class="type" data-go="fleet" data-cat="luxury-convertible"><img src="{{ asset('images/fleet/fiat500-wt1.webp') }}" alt="{{ __('Fiat 500 Cabrio για ενοικίαση στη Θεσσαλονίκη') }}" loading="lazy"><div class="type-body"><div><h3>Cabrio</h3><p>{{ __('Fiat 500 Cabrio με αυτόματο κιβώτιο') }}</p></div><span class="arrow"><svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></div></button>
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
            <input type="hidden" name="vtype" value="car">
            <fieldset><legend>{{ __('Άτομα') }}</legend><div class="seg">
              <label><input type="radio" name="ppl" value="2" checked><span>1–2</span></label>
              <label><input type="radio" name="ppl" value="4"><span>3–4</span></label>
              <label><input type="radio" name="ppl" value="5"><span>5</span></label>
            </div></fieldset>
            <fieldset id="fs-bags"><legend>{{ __('Βαλίτσες') }}</legend><div class="seg">
              <label><input type="radio" name="bags" value="1" checked><span>0–1</span></label>
              <label><input type="radio" name="bags" value="2"><span>2</span></label>
              <label><input type="radio" name="bags" value="3"><span>3</span></label>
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

    <section class="section band" id="services">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">{{ __('Υπηρεσίες') }}</p><h2 class="disp section-title">{{ __('Ενοικιάσεις αυτοκινήτων · Παράδοση στο αεροδρόμιο') }}</h2></div>
          <p class="section-lead">{{ __('Ό,τι χρειάζεστε για να κινηθείτε στη Θεσσαλονίκη, από την άφιξη μέχρι την αναχώρηση.') }}</p></div>
        <div class="svc-grid svc-grid-2">
          <article class="svc"><img src="{{ asset('images/fleet/clio-wt1.webp') }}" alt="{{ __('Renault Clio της Vision') }}" loading="lazy"><div class="svc-body"><h3>{{ __('Ενοικίαση αυτοκινήτων') }}</h3><p>{{ __('Από μικρά αυτοκίνητα για το κέντρο της πόλης μέχρι οικογενειακά και cabrio για εκδρομές στη Χαλκιδική και στον Όλυμπο.') }}</p><button type="button" class="btn btn-primary btn-sm" data-type="car">{{ __('Δείτε τα αυτοκίνητα') }}</button></div></article>
          <article class="svc"><img src="{{ asset('images/fleet/tipo-wt2.webp') }}" alt="{{ __('Fiat Tipo της Vision, έτοιμο για παράδοση') }}" loading="lazy"><div class="svc-body"><h3>{{ __('Παράδοση στο αεροδρόμιο') }}</h3><p>{{ __('Σας περιμένουμε με το αυτοκίνητο στις αφίξεις του αεροδρομίου Μακεδονία, στον σταθμό ή στο λιμάνι, όποια ώρα φτάνετε.') }}</p><button type="button" class="btn btn-line btn-sm" data-go="book" data-pick-loc="airport">{{ __('Παραλαβή στο αεροδρόμιο') }}</button></div></article>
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
          <li><h3>{{ __('Σας παραδίδουμε το όχημα') }}</h3><p>{{ __('Στην ώρα σας, στο σημείο που διαλέξατε, καθαρό και έτοιμο για τον δρόμο.') }}</p></li>
        </ol>
      </div>
    </section>

    <section class="section" id="locations" style="padding-top:0">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">{{ __('Σημεία παράδοσης') }}</p><h2 class="disp section-title">{{ __('Εκεί που φτάνετε') }}</h2></div>
          <p class="section-lead">{{ __('Παραδίδουμε και παραλαμβάνουμε το αυτοκίνητο όπου σας βολεύει σε όλη τη Θεσσαλονίκη, 24 ώρες το 24ωρο.') }}</p></div>
        <div class="locs" id="locs">
          @foreach($data['locations'] as $l)<div class="loc"><h3>{{ $l['name'] }}</h3><p>{{ $l['note'] }}</p></div>@endforeach
        </div>
      </div>
    </section>

    <section class="section">
      <div class="wrap shop">
        <div class="ph"><img src="{{ asset('images/fleet/picanto-wt2.webp') }}" alt="{{ __('Kia Picanto της Vision, έτοιμο για παράδοση') }}" loading="lazy"></div>
        <div>
          <p class="eyebrow">{{ __('Παράδοση 24/7') }}</p>
          <h2 class="disp section-title">{{ __('Παράδοση όπου βρίσκεστε στη Θεσσαλονίκη') }}</h2>
          <p>{{ __('Δεν χρειάζεται να πάτε σε κατάστημα. Σας φέρνουμε το αυτοκίνητο όπου βρίσκεστε στη Θεσσαλονίκη, 24 ώρες το 24ωρο: στο αεροδρόμιο Μακεδονία, στον σιδηροδρομικό σταθμό, στο ΚΤΕΛ, στο λιμάνι, στο ξενοδοχείο ή στο σπίτι σας, από το κέντρο και την Καλαμαριά μέχρι το Πανόραμα και τη Θέρμη. Στο τέλος της ενοικίασης το παραλαμβάνουμε από εκεί που σας βολεύει.') }}</p>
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
      <img src="{{ asset('images/fleet/clio-wt1.webp') }}" alt="" loading="lazy">
      <div class="wrap"><h2 class="disp">{{ __('Η Θεσσαλονίκη σας περιμένει.') }}</h2><a class="btn btn-primary" href="#book">{{ __('Ελέγξτε διαθεσιμότητα') }}</a></div>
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
