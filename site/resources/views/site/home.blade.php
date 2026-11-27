@extends('site.layout')
@push('head')
{{-- First hero photo: start downloading it before the script builds the slider (faster first paint). --}}
<link rel="preload" as="image" type="image/webp" href="{{ asset('images/site/h-sunset.webp') }}" media="(min-width: 861px)" fetchpriority="high">
<link rel="preload" as="image" type="image/webp" href="{{ asset('images/site/m-windmill.webp') }}" media="(max-width: 860px)" fetchpriority="high">
@php
  $faq = [
    ['Πώς πληρώνω την κράτηση;', 'Κάνετε την προκράτηση χωρίς κάρτα. Επιβεβαιώνουμε τη διαθεσιμότητα και την τελική τιμή και σας στέλνουμε email για την προκαταβολή, με ασφαλή πληρωμή μέσω Viva Wallet (κάρτα, Apple Pay ή Google Pay). Το υπόλοιπο εξοφλείται στην παραλαβή.'],
    ['Τι δίπλωμα χρειάζομαι για ATV, buggy ή scooter;', 'Για αυτοκίνητα, ATV και buggy χρειάζεστε δίπλωμα αυτοκινήτου σε ισχύ. Για scooter χρειάζεστε δίπλωμα μοτοσικλέτας. Τις ακριβείς προϋποθέσεις για κάθε όχημα τις επιβεβαιώνουμε με την κράτηση.'],
    ['Περιλαμβάνονται κράνη;', 'Ναι. Κάθε ATV, buggy και scooter παραδίδεται με κράνος για τον οδηγό, και αν το ζητήσετε, και για τον συνοδηγό.'],
    ['Πού μπορώ να παραλάβω το όχημα;', 'Στο κατάστημά μας στον Ορνό, στο αεροδρόμιο της Μυκόνου, στο νέο λιμάνι ή σε όποια τοποθεσία μας δώσετε: ξενοδοχείο, βίλα, παραλία ή διεύθυνση. Τη βρίσκετε με αναζήτηση στη φόρμα κράτησης.'],
    ['Είστε ανοιχτά όλο το 24ωρο;', 'Ναι. Το κατάστημά μας στον Ορνό λειτουργεί 24 ώρες το 24ωρο και η οδική βοήθεια είναι διαθέσιμη 24/7 σε όλη τη διάρκεια της ενοικίασης. Παραδίδουμε και παραλαμβάνουμε οχήματα και για πρωινές ή βραδινές πτήσεις και πλοία.'],
    ['Κάνετε transfers από το αεροδρόμιο;', 'Ναι. Με Mercedes V-Class ή Range Rover και επαγγελματία οδηγό, από το αεροδρόμιο και τα λιμάνια προς όλο το νησί. Επιλέξτε «Οδηγός (σοφέρ)» στα πρόσθετα ή στείλτε μας μήνυμα στο WhatsApp.'],
  ];
  $schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'AutoRental', '@id' => url('/').'#business',
        'name' => 'Vision Car Rentals Mykonos', 'alternateName' => [$s['business_name'], 'Vision Rent a Car Mykonos'],
        'description' => 'Ενοικίαση αυτοκινήτων, ATV, buggy και scooter και transfers στη Μύκονο, με παράδοση στο αεροδρόμιο, στο λιμάνι και στο ξενοδοχείο.',
        'url' => url('/'), 'telephone' => $s['phone'], 'email' => $s['email'],
        'logo' => asset('images/logo.png'),
        'image' => [asset('images/site/og.jpg'), asset('images/site/shop.webp')],
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Ορνός', 'addressLocality' => 'Μύκονος', 'postalCode' => '84600', 'addressRegion' => 'Νότιο Αιγαίο', 'addressCountry' => 'GR'],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 37.4245, 'longitude' => 25.3216],
        'openingHoursSpecification' => [['@type' => 'OpeningHoursSpecification',
          'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 'opens' => '00:00', 'closes' => '23:59']],
        'areaServed' => ['@type' => 'Place', 'name' => 'Μύκονος'],
        'currenciesAccepted' => 'EUR',
        'sameAs' => array_values(array_filter([$s['instagram'] ?? null, $s['facebook'] ?? null])),
      ],
      ['@type' => 'WebSite', '@id' => url('/').'#website', 'url' => url('/'), 'name' => 'Vision Car Rentals Mykonos', 'inLanguage' => 'el', 'publisher' => ['@id' => url('/').'#business']],
      ['@type' => 'FAQPage', 'mainEntity' => array_map(fn ($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $faq)],
    ],
  ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@section('body')
<div id="public">
  <header class="site-header">
    <div class="wrap">
      <a class="logo-link" href="#home" aria-label="Vision, αρχική"><img class="logo" src="{{ asset('images/logo.webp') }}" alt="Vision Ενοικιάσεις Αυτοκινήτων" width="338" height="111"></a>
      <nav class="main-nav" aria-label="Κύριο μενού">
        <a href="#fleet">Στόλος</a><a href="#services">Υπηρεσίες</a><a href="#faq">Ερωτήσεις</a><a href="#contact">Επικοινωνία</a>
      </nav>
      <a class="hdr-phone" href="tel:{{ $phoneTel }}"><span>Κρατήσεις 24/7</span><b>{{ $s['phone'] }}</b></a>
      <div class="lang" role="group" aria-label="Γλώσσα"><button type="button" aria-pressed="true">ΕΛ</button><button type="button" aria-pressed="false" id="lang-en">EN</button></div>
      <a class="btn btn-primary btn-sm header-cta" href="#book">Κράτηση</a>
    </div>
  </header>

  <main id="view-home">
    <section class="hero" aria-label="Vision Mykonos">
      <div class="slider" id="slider" role="region" aria-roledescription="carousel" aria-label="Προβολές">
        <div class="slides" id="slides"></div>
        <div class="slider-ui"><div class="wrap">
          <div class="slide-tabs" id="slide-tabs" role="tablist" aria-label="Επιλογή προβολής"></div>
          <div class="slide-ctrl">
            <button type="button" class="round" id="sl-pause" aria-label="Παύση"></button>
            <button type="button" class="round" id="sl-prev" aria-label="Προηγούμενη προβολή"><svg class="icon" viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></svg></button>
            <button type="button" class="round" id="sl-next" aria-label="Επόμενη προβολή"><svg class="icon" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg></button>
          </div>
        </div></div>
      </div>
      <div class="search-band" id="book">
        <div class="wrap">
          <form class="search" id="search" novalidate>
            <div class="field"><label for="s-pick">Παραλαβή</label><select class="control" id="s-pick"></select></div>
            <div class="field"><label for="s-ret">Επιστροφή</label><select class="control" id="s-ret"></select></div>
            <div class="field"><span class="lbl" id="l-pd">Ημερομηνία παραλαβής</span>
              <div class="dt"><input class="control" type="date" id="s-pd" aria-labelledby="l-pd"><select class="control" id="s-pt" aria-label="Ώρα παραλαβής"></select></div></div>
            <div class="field"><span class="lbl" id="l-rd">Ημερομηνία επιστροφής</span>
              <div class="dt"><input class="control" type="date" id="s-rd" aria-labelledby="l-rd"><select class="control" id="s-rt" aria-label="Ώρα επιστροφής"></select></div></div>
            <button class="btn btn-primary" type="submit">Δείτε οχήματα <svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
            <div class="addr-row" id="addr-row" hidden>
              <div class="field" id="addr-pick-wrap" hidden><label for="s-pick-addr">Τοποθεσία παραλαβής</label>
                <div class="ac"><input class="control" id="s-pick-addr" autocomplete="off" placeholder="Αναζητήστε ξενοδοχείο, βίλα, παραλία ή διεύθυνση" role="combobox" aria-expanded="false" aria-controls="ac-pick"><ul class="ac-list" id="ac-pick" role="listbox" hidden></ul></div>
                <a class="map-link" id="map-pick" target="_blank" rel="noopener" hidden>Δείτε την τοποθεσία στο Google Maps ↗</a></div>
              <div class="field" id="addr-ret-wrap" hidden><label for="s-ret-addr">Τοποθεσία επιστροφής</label>
                <div class="ac"><input class="control" id="s-ret-addr" autocomplete="off" placeholder="Αναζητήστε ξενοδοχείο, βίλα, παραλία ή διεύθυνση" role="combobox" aria-expanded="false" aria-controls="ac-ret"><ul class="ac-list" id="ac-ret" role="listbox" hidden></ul></div>
                <a class="map-link" id="map-ret" target="_blank" rel="noopener" hidden>Δείτε την τοποθεσία στο Google Maps ↗</a></div>
            </div>
            <p class="search-err" id="search-err" hidden></p>
          </form>
        </div>
        <div class="road" aria-hidden="true"></div>
      </div>
    </section>

    <section class="trust" aria-label="Γιατί Vision">
      <div class="wrap"><ul>
        <li><svg class="icon" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18"/><path d="M7 15h3"/></svg><div><b>Κράτηση χωρίς κάρτα</b><span>Πληρώνετε με ασφαλές link Viva Wallet μετά την επιβεβαίωση.</span></div></li>
        <li><svg class="icon" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg><div><b>Παράδοση όπου βρίσκεστε</b><span>Αεροδρόμιο, λιμάνια, ξενοδοχείο ή βίλα.</span></div></li>
        <li><svg class="icon" viewBox="0 0 24 24"><path d="M4 15a8 8 0 0 1 16 0v2H4z"/><path d="M12 7v4M4 17h16"/></svg><div><b>Κράνη μαζί</b><span>Σε κάθε ATV, buggy και scooter.</span></div></li>
        <li><svg class="icon" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><div><b>Οδική βοήθεια 24/7</b><span>Σε όλη τη διάρκεια της ενοικίασης.</span></div></li>
      </ul></div>
    </section>

    <section class="section intro" id="about">
      <div class="wrap intro-grid">
        <div>
          <p class="eyebrow">Car rental Mykonos · ATV · Scooter · Transfers</p>
          <h1 class="disp section-title">Ενοικίαση αυτοκινήτων στη Μύκονο</h1>
          <p class="intro-lead">Αυτοκίνητα, ATV, buggy και scooter με παράδοση στο αεροδρόμιο, στο λιμάνι ή στο ξενοδοχείο σας.</p>
        </div>
        <div class="intro-text">
          <p>Η Vision είναι εταιρεία ενοικίασης αυτοκινήτων και οχημάτων με κατάστημα στον Ορνό της Μυκόνου. Νοικιάζουμε μικρά αυτοκίνητα, SUV και 4x4, cabrio, ATV, buggy και scooter, και κάνουμε transfers με Mercedes V-Class και Range Rover με επαγγελματία οδηγό. Σας παραδίδουμε το όχημα στο αεροδρόμιο της Μυκόνου, στο νέο λιμάνι, στο ξενοδοχείο ή στη βίλα σας, και το παραλαμβάνουμε από όπου σας βολεύει στο τέλος της ενοικίασης.</p>
          <h2>Ποιο όχημα για ποια Μύκονο</h2>
          <p>Για τη Χώρα, τη Μικρή Βενετία και τα στενά δρομάκια του νησιού, ένα μικρό αυτοκίνητο όπως το Fiat Panda, το Kia Picanto ή το Toyota Aygo παρκάρει εύκολα. Για οικογένειες και παρέες με βαλίτσες, το Kia Stonic, το Peugeot 2008 και το Mercedes Vito έχουν χώρο για όλους. Για τις παραλίες του νότου και τους χωματόδρομους του βόρειου νησιού, τα ATV CFMOTO και το Polaris RZR είναι η πιο διασκεδαστική επιλογή, ενώ για το ηλιοβασίλεμα στον φάρο του Αρμενιστή, το Jeep Wrangler, το Fiat 500 Cabrio και το Mini Cooper Cabrio κάνουν τη διαδρομή μέρος της εμπειρίας. Για scooter στη Μύκονο, το Scooter 125cc είναι ιδανικό για γρήγορες μετακινήσεις και εύκολο παρκάρισμα.</p>
          <h2>Κράτηση χωρίς κάρτα, βοήθεια όλο το 24ωρο</h2>
          <p>Κάνετε την κράτηση online σε λίγα λεπτά, χωρίς λογαριασμό και χωρίς πιστωτική κάρτα. Επιβεβαιώνουμε τη διαθεσιμότητα και την τελική τιμή, πληρώνετε μια μικρή προκαταβολή με ασφαλές link Viva Wallet και το υπόλοιπο στην παραλαβή. Σε κάθε ATV, buggy και scooter δίνουμε κράνη, και σε όλη τη διάρκεια της ενοικίασης έχετε οδική βοήθεια 24/7.</p>
        </div>
      </div>
    </section>

    <section class="section" id="types" style="padding-bottom:0">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">Vision Mykonos</p><h2 class="disp section-title">Τι θα οδηγήσετε;</h2></div>
          <p class="section-lead">Από Range Rover και Jeep μέχρι ATV, buggy και scooter. Επιλέξτε τον τρόπο που θα ζήσετε το νησί.</p></div>
        <div class="types">
          <button type="button" class="type" data-type="car"><img src="{{ asset('images/site') }}/t-cars.webp" alt="Ενοικίαση αυτοκινήτων στη Μύκονο" loading="lazy"><div class="type-body"><div><h3>Αυτοκίνητα</h3><p>SUV, 4x4, cabrio, μικρά και VIP Van</p></div><span class="arrow"><svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></div></button>
          <button type="button" class="type" data-type="atv"><img src="{{ asset('images/site') }}/t-atv.webp" alt="ATV και buggy στη Μύκονο" loading="lazy" style="object-position:50% 40%"><div class="type-body"><div><h3>ATV &amp; Buggy</h3><p>CFMOTO και Polaris RZR για κάθε παραλία</p></div><span class="arrow"><svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></div></button>
          <button type="button" class="type" data-type="moto"><img src="{{ asset('images/site') }}/t-moto.webp" alt="Scooter στη Μύκονο" loading="lazy"><div class="type-body"><div><h3>Scooter</h3><p>Εύκολο παρκάρισμα στη Χώρα</p></div><span class="arrow"><svg class="icon" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></div></button>
        </div>
      </div>
    </section>

    <section class="section" id="fleet">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">Ο στόλος μας</p><h2 class="disp section-title">Επιλέξτε όχημα</h2></div>
          <div class="chips" id="home-chips" role="group" aria-label="Κατηγορία"></div></div>
        <div class="tiles" id="home-tiles">
          @foreach($data['vehicles'] as $v)
            <article class="tile" data-qv="{{ $v['id'] }}">
              <div class="ph"><span class="tag-cat">{{ $v['catName'] }}</span>@if(count($v['th']))<img src="{{ $v['th'][0] }}" alt="{{ $v['name'] }} για ενοικίαση στη Μύκονο" loading="lazy" style="object-position:{{ $v['pos'] }}">@endif</div>
              <div class="tile-body"><h3 class="tile-name">{{ $v['name'] }}</h3>
                <div class="specs">@if($v['type'] === 'car')<span>{{ $v['seats'] }} θέσεις</span>@if($v['doors'])<span>{{ $v['doors'] }} πόρτες</span>@endif<span>{{ $v['trans'] === 'A' ? 'Αυτόματο' : 'Χειροκίνητο' }}</span>@else<span>έως {{ $v['seats'] }} άτομα</span><span>Κράνη μαζί</span>@endif</div>
                <div class="tile-foot">@if($v['from'] !== null)<div class="from">από<b class="num">{{ number_format($v['from'], 0, ',', '.') }} €</b>την ημέρα</div>@else<div class="from">Τιμή<b class="req">κατόπιν αιτήματος</b></div>@endif</div></div>
            </article>
          @endforeach
        </div>
      </div>
    </section>

    <section class="section band finder" id="finder">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">Βρείτε όχημα</p><h2 class="disp section-title">Ποιο σας ταιριάζει;</h2></div>
          <p class="section-lead">Πείτε μας τι θέλετε να οδηγήσετε, πόσοι είστε και για πόσες ημέρες. Σας δείχνουμε τις καλύτερες επιλογές.</p></div>
        <div class="finder-grid">
          <form class="panel" id="finder-form" novalidate>
            <fieldset><legend>Όχημα</legend><div class="seg">
              <label><input type="radio" name="vtype" value="car" checked><span>Αυτοκίνητο</span></label>
              <label><input type="radio" name="vtype" value="atv"><span>ATV/Buggy</span></label>
              <label><input type="radio" name="vtype" value="moto"><span>Scooter</span></label>
            </div></fieldset>
            <fieldset><legend>Άτομα</legend><div class="seg">
              <label><input type="radio" name="ppl" value="2" checked><span>1–2</span></label>
              <label><input type="radio" name="ppl" value="4"><span>3–4</span></label>
              <label><input type="radio" name="ppl" value="5"><span>5</span></label>
              <label><input type="radio" name="ppl" value="7"><span>6–7</span></label>
            </div></fieldset>
            <fieldset id="fs-bags"><legend>Βαλίτσες</legend><div class="seg">
              <label><input type="radio" name="bags" value="1" checked><span>0–1</span></label>
              <label><input type="radio" name="bags" value="2"><span>2</span></label>
              <label><input type="radio" name="bags" value="3"><span>3–4</span></label>
              <label><input type="radio" name="bags" value="5"><span>5+</span></label>
            </div></fieldset>
            <div class="field">
              <div class="days-line"><label class="flabel" for="fd">Ημέρες</label><output class="days-out num" id="fd-out" for="fd">3</output></div>
              <input type="range" id="fd" min="1" max="21" value="3">
            </div>
          </form>
          <div class="finder-res" id="finder-res" aria-live="polite"></div>
        </div>
      </div>
    </section>

    <section class="section" id="reels">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">@@vision_car_rental</p><h2 class="disp section-title">Η Μύκονος σε βίντεο</h2></div>
          <a class="btn btn-ghost" href="{{ $s['instagram'] }}" target="_blank" rel="noopener">Ακολουθήστε μας στο Instagram</a></div>
        <div class="reels" id="reel-list"></div>
      </div>
    </section>

    <section class="section band" id="services">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">Υπηρεσίες</p><h2 class="disp section-title">Car rentals · ATVs · Transfers</h2></div>
          <p class="section-lead">Ό,τι χρειάζεστε για να κινηθείτε στη Μύκονο, από την άφιξη μέχρι την αναχώρηση.</p></div>
        <div class="svc-grid">
          <article class="svc"><img src="{{ asset('images/site') }}/s-cars.webp" alt="Range Rover και Jeep στον φάρο του Αρμενιστή" loading="lazy"><div class="svc-body"><h3>Ενοικίαση αυτοκινήτων</h3><p>Από μικρά αυτοκίνητα για τη Χώρα μέχρι Range Rover, Jeep και cabrio για τις πιο όμορφες διαδρομές.</p><button type="button" class="btn btn-primary btn-sm" data-type="car">Δείτε τα αυτοκίνητα</button></div></article>
          <article class="svc"><img src="{{ asset('images/site') }}/s-atv.webp" alt="Ζευγάρι σε ATV CFMOTO στην παραλία" loading="lazy" style="object-position:50% 35%"><div class="svc-body"><h3>ATV &amp; Buggy</h3><p>Η πιο διασκεδαστική επιλογή για τις παραλίες και τους χωματόδρομους του νησιού. Κράνη μαζί.</p><button type="button" class="btn btn-line btn-sm" data-type="atv">Δείτε τα ATV</button></div></article>
          <article class="svc"><img src="{{ asset('images/site') }}/s-transfer.webp" alt="Οδηγός της Vision δίπλα σε Mercedes V-Class στο αεροδρόμιο" loading="lazy" style="object-position:50% 30%"><div class="svc-body"><h3>Transfers</h3><p>Μεταφορές με Mercedes V-Class και Range Rover από το αεροδρόμιο και τα λιμάνια, με επαγγελματία οδηγό.</p><button type="button" class="btn btn-line btn-sm" data-go="book" data-pick-loc="airport" data-chauffeur="1">Κλείστε transfer</button></div></article>
        </div>
      </div>
    </section>

    <section class="section" id="how">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">Πώς λειτουργεί</p><h2 class="disp section-title">Τρία βήματα ως το τιμόνι</h2></div>
          <p class="section-lead">Δεν χρειάζεστε λογαριασμό. Συμπληρώνετε τα στοιχεία σας μία φορά και εμείς φροντίζουμε τα υπόλοιπα.</p></div>
        <ol class="steps-how">
          <li><h3>Κάνετε κράτηση online</h3><p>Επιλέγετε όχημα, ημερομηνίες, σημείο παράδοσης και πρόσθετα. Δεν ζητάμε κάρτα.</p></li>
          <li><h3>Πληρώνετε προκαταβολή</h3><p>Επιβεβαιώνουμε τη διαθεσιμότητα και την τελική τιμή και σας στέλνουμε email για μια μικρή προκαταβολή. Μόλις πληρωθεί, λαμβάνετε το προσυμβόλαιο.</p><span class="viva-tag"><svg class="icon" viewBox="0 0 24 24" style="width:14px;height:14px"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>Πληρωμή μέσω Viva Wallet</span></li>
          <li><h3>Σας παραδίδουμε το όχημα</h3><p>Στην ώρα σας, στο σημείο που διαλέξατε, καθαρό και έτοιμο για το νησί.</p></li>
        </ol>
      </div>
    </section>

    <section class="section" id="locations" style="padding-top:0">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">Σημεία παράδοσης</p><h2 class="disp section-title">Εκεί που φτάνετε</h2></div>
          <p class="section-lead">Παραδίδουμε και παραλαμβάνουμε το όχημα όπου σας βολεύει σε όλη τη Μύκονο.</p></div>
        <div class="locs" id="locs">
          @foreach($data['locations'] as $l)<div class="loc"><h3>{{ $l['name'] }}</h3><p>{{ $l['note'] }}</p></div>@endforeach
        </div>
      </div>
    </section>

    <section class="section">
      <div class="wrap shop">
        <div class="ph"><img src="{{ asset('images/site') }}/shop.webp" alt="Το κατάστημα της Vision στον Ορνό με scooter και ATV" loading="lazy"></div>
        <div>
          <p class="eyebrow">Το κατάστημά μας</p>
          <h2 class="disp section-title">Στον Ορνό, δίπλα στη θάλασσα</h2>
          <p>Περάστε από το κατάστημά μας στον Ορνό για να παραλάβετε το όχημά σας, να διαλέξετε κράνος ή να ρωτήσετε για τις καλύτερες διαδρομές του νησιού. Ή μείνετε εκεί που είστε και σας φέρνουμε το όχημα.</p>
          <div class="actions"><a class="btn btn-primary" href="#book">Κάντε κράτηση</a><a class="btn btn-ghost" href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" target="_blank" rel="noopener">Στείλτε μας μήνυμα</a></div>
        </div>
      </div>
    </section>

    <section class="section band" id="faq">
      <div class="wrap">
        <div class="section-head"><div><p class="eyebrow">Συχνές ερωτήσεις</p><h2 class="disp section-title">Πριν κλείσετε</h2></div></div>
        <div class="faq">
          @foreach($faq as $i => [$q, $a])<details @if($i === 0) open @endif><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
          @endforeach
        </div>
      </div>
    </section>

    <section class="cta-band">
      <img src="{{ asset('images/site') }}/h-sunset.webp" alt="" loading="lazy">
      <div class="wrap"><h2 class="disp">Η Μύκονος σας περιμένει.</h2><a class="btn btn-primary" href="#book">Ελέγξτε διαθεσιμότητα</a></div>
    </section>
  </main>

  <div id="view-flow" hidden>
    <div class="trip-bar" id="trip-bar"></div>
    <div class="wrap flow">
      <ol class="stepper" id="stepper"></ol>
      <div class="book-grid"><div id="flow-main"></div><aside id="flow-side" aria-label="Σύνοψη κράτησης"></aside></div>
    </div>
    <div class="mobile-bar" id="mobile-bar"></div>
  </div>

  <footer class="site-footer" id="contact">
    <div class="wrap cols">
      <div>
        <img class="logo" src="{{ asset('images/logo.webp') }}" alt="Vision Ενοικιάσεις Αυτοκινήτων" style="height:44px">
        <p style="margin-top:1rem;max-width:22rem">Car rentals, ATVs &amp; transfers στη Μύκονο. Παράδοση σε αεροδρόμιο, λιμάνια, ξενοδοχεία και βίλες.</p>
      </div>
      <div><h4>Επικοινωνία</h4><ul>
        <li><a href="tel:{{ $phoneTel }}">{{ $s['phone'] }}</a></li>
        <li><a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a></li>
        <li>{{ $s['address'] }}</li>
        <li>Ανοιχτά 24 ώρες, 7 ημέρες</li></ul></div>
      <div><h4>Στόλος</h4><ul id="foot-fleet">@foreach(collect($data['vehicles'])->take(6) as $v)<li><a href="#fleet">{{ $v['name'] }}</a></li>@endforeach</ul></div>
      <div><h4>Ακολουθήστε μας</h4><ul>
        <li><a href="{{ $s['instagram'] }}" target="_blank" rel="noopener">Instagram</a></li>
        <li><a href="{{ $s['facebook'] }}" target="_blank" rel="noopener">Facebook</a></li>
        <li><a href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" target="_blank" rel="noopener">WhatsApp</a></li></ul></div>
    </div>
    <div class="foot-bottom"><div class="wrap"><span>© {{ date('Y') }} Vision Car Rentals · Μύκονος</span><span><a href="{{ route('terms') }}">Όροι ενοικίασης</a> · <a href="{{ route('privacy') }}">Απόρρητο</a> · <a href="#" data-cookie-settings>Cookies</a> · Ασφαλείς πληρωμές μέσω Viva Wallet</span></div></div>
  </footer>

  <a class="wa" href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" target="_blank" rel="noopener" aria-label="Μήνυμα στο WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.6.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.3 2.2 2.2 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg>
    <span>WhatsApp</span>
  </a>
</div>

<div class="modal-back qv-back" id="qv" hidden>
  <div class="qv" role="dialog" aria-modal="true" aria-labelledby="qv-title">
    <button type="button" class="round m-close" id="qv-close" aria-label="Κλείσιμο">×</button>
    <div id="qv-body"></div>
  </div>
</div>
<div class="modal-back" id="lb" hidden>
  <div class="lb" role="dialog" aria-modal="true" aria-label="Προβολή">
    <div id="lb-media" style="display:contents"></div>
    <button type="button" class="round g-nav g-prev" id="lb-prev" aria-label="Προηγούμενο"><svg class="icon" viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></svg></button>
    <button type="button" class="round g-nav g-next" id="lb-next" aria-label="Επόμενο"><svg class="icon" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg></button>
    <button type="button" class="round m-close" id="lb-close" aria-label="Κλείσιμο">×</button>
  </div>
</div>

<div class="toast" id="toast" role="status" hidden></div>

@endsection
@push('scripts')
<script>window.VISION = {!! json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!};</script>
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}"></script>
@endpush
