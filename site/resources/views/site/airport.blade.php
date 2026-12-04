@extends('site.layout')
@php
  $en = \App\Support\Locale::isEn();
  $h1 = $en ? 'Car rental at Thessaloniki Airport' : 'Ενοικίαση αυτοκινήτου στο αεροδρόμιο Θεσσαλονίκης';
  $crumbs = [[__('Αρχική'), lroute('home')], [$en ? 'Thessaloniki Airport' : 'Αεροδρόμιο Θεσσαλονίκης', lroute('airport')]];
  // Questions shown on the page and given to Google as FAQPage.
  $faq = $en ? [
    ['Where do I collect the car at Thessaloniki Airport?', 'In the arrivals area, right after baggage claim. Add your flight number to the booking and we will be there even if your flight is delayed.'],
    ['How far is the airport from the city centre?', 'Thessaloniki Airport "Macedonia" (SKG) is about 15 km from the centre, 20 to 30 minutes by car depending on traffic.'],
    ['Can I return the car at the airport?', 'Yes. Choose "Airport" as the return point and tell us your flight time. Allow some extra time for traffic on the ring road at rush hour.'],
    ['Do I need a credit card?', 'No. You book online with no credit card and no security deposit.'],
  ] : [
    ['Πού παραλαμβάνω το αυτοκίνητο στο αεροδρόμιο Θεσσαλονίκης;', 'Στις αφίξεις, μόλις βγείτε από την αίθουσα παραλαβής αποσκευών. Δώστε μας τον αριθμό πτήσης στην κράτηση και θα σας περιμένουμε ακόμη κι αν η πτήση καθυστερήσει.'],
    ['Πόσο απέχει το αεροδρόμιο από το κέντρο;', 'Το αεροδρόμιο «Μακεδονία» (SKG) απέχει περίπου 15 χιλιόμετρα από το κέντρο της Θεσσαλονίκης, δηλαδή 20 έως 30 λεπτά με αυτοκίνητο ανάλογα με την κίνηση.'],
    ['Μπορώ να επιστρέψω το αυτοκίνητο στο αεροδρόμιο;', 'Ναι. Επιλέξτε «Αεροδρόμιο» ως σημείο επιστροφής και πείτε μας την ώρα της πτήσης σας. Υπολογίστε λίγο επιπλέον χρόνο για την κίνηση στην περιφερειακή οδό τις ώρες αιχμής.'],
    ['Χρειάζομαι πιστωτική κάρτα;', 'Όχι. Η κράτηση γίνεται online χωρίς πιστωτική κάρτα και χωρίς εγγύηση.'],
  ];
  $schema = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]], $crumbs, array_keys($crumbs))],
    ['@type' => 'FAQPage', 'mainEntity' => array_map(fn ($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $faq)],
    ['@type' => 'Service', 'name' => $h1, 'serviceType' => $en ? 'Car rental' : 'Ενοικίαση αυτοκινήτου', 'provider' => ['@id' => url('/').'#business'],
      'areaServed' => ['@type' => 'Airport', 'name' => $en ? 'Thessaloniki Airport "Macedonia"' : 'Αεροδρόμιο Θεσσαλονίκης «Μακεδονία»', 'iataCode' => 'SKG']],
  ]];
@endphp
@section('title', $en ? 'Car Rental Thessaloniki Airport (SKG) | Delivery 24/7 | Vision' : 'Ενοικίαση Αυτοκινήτου Αεροδρόμιο Θεσσαλονίκης | 24/7 | Vision')
@section('description', $en
  ? 'Car rental at Thessaloniki Airport (SKG): we meet you in arrivals with your car, 24/7, even if your flight is late. Book online with no credit card.'
  : 'Ενοικίαση αυτοκινήτου στο αεροδρόμιο Θεσσαλονίκης «Μακεδονία»: σας περιμένουμε στις αφίξεις με το αυτοκίνητο, 24/7. Κράτηση online χωρίς κάρτα.')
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
            <p class="eyebrow">Vision Thessaloniki · SKG</p>
            <h1 class="disp section-title">{{ $h1 }}</h1>
            <p class="intro-lead">{{ $en
              ? 'Land in Thessaloniki and drive away straight from arrivals. We bring your car to Thessaloniki Airport "Macedonia" at the time your flight lands, 24 hours a day, and collect it there when you fly home.'
              : 'Προσγειώνεστε στη Θεσσαλονίκη και φεύγετε κατευθείαν από τις αφίξεις. Φέρνουμε το αυτοκίνητό σας στο αεροδρόμιο «Μακεδονία» την ώρα που προσγειώνεται η πτήση σας, 24 ώρες το 24ωρο, και το παραλαμβάνουμε εκεί όταν φεύγετε.' }}</p>
            <div class="actions" style="margin-top:1.4rem"><a class="btn btn-primary" href="{{ lroute('home') }}/#book">{{ __('Ελέγξτε διαθεσιμότητα') }}</a>
              <a class="btn btn-ghost" href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" target="_blank" rel="noopener">{{ __('Ρωτήστε μας στο WhatsApp') }}</a></div>
          </div>
          <div class="intro-text">
            @include('site.content.airport-'.($en ? 'en' : 'el'))
          </div>
        </div>
      </div>
    </section>

    @include('site.partials.trust')

    <section class="section" id="fleet">
      <div class="wrap">
        <h2 class="cat-count">{{ $en ? 'Cars available at Thessaloniki Airport' : 'Αυτοκίνητα για παραλαβή στο αεροδρόμιο' }}</h2>
        <div class="tiles">@foreach($vehicles as $v)@include('site.partials.tile', ['v' => $v, 'book' => true])@endforeach</div>
      </div>
    </section>

    <section class="section seo-more">
      <div class="wrap narrow">
        <h2>{{ $en ? 'Questions about airport pickup' : 'Ερωτήσεις για την παραλαβή στο αεροδρόμιο' }}</h2>
        @foreach($faq as [$q, $a])
          <h3>{{ $q }}</h3>
          <p>{{ $a }}</p>
        @endforeach
        <p><a href="{{ lroute('faq') }}">{{ $en ? 'All questions →' : 'Όλες οι ερωτήσεις →' }}</a></p>
      </div>
    </section>

    <section class="cta-band">
      <img src="{{ asset('images/fleet/tipo-wt2.webp') }}" alt="" loading="lazy">
      <div class="wrap"><h2 class="disp">{{ $en ? 'We will meet you in arrivals.' : 'Σας περιμένουμε στις αφίξεις.' }}</h2><a class="btn btn-primary" href="{{ lroute('home') }}/#book">{{ __('Κάντε κράτηση') }}</a></div>
    </section>
  </main>

  @include('site.partials.footer')
  @include('site.partials.wa')
</div>
@endsection
