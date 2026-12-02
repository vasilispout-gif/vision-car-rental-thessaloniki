@extends('site.layout')
@section('title', __('Pilates στη Μύκονο με τη Demi | CÉLINE Pilates & More, Ορνός'))
@section('description', __('Reformer και mat pilates στη Μύκονο με τη Demi (Δήμητρα Κοκκινοπούλου). Στούντιο στον Ορνό, ιδιωτικά μαθήματα σε βίλα, σκάφος ή ξενοδοχείο. Όλο τον χρόνο.'))
@section('robots', 'noindex,follow')
@php
  $d = [
    'phone' => '+30 698 402 2839',
    'whatsapp' => '306984022839',
    'email' => 'info@pilatesreformermykonos.com',
    'instagram' => 'https://www.instagram.com/celinepilatesand_more/',
    'site' => 'https://pilatesreformermykonos.com/',
    'map' => 'https://maps.app.goo.gl/qmHp14UJMCuB4ZTX6',
  ];
  $tel = preg_replace('/[^\d+]/', '', $d['phone']);
  $wa = 'https://api.whatsapp.com/send?phone='.$d['whatsapp'];
  $services = [
    [__('Reformer Pilates'), __('Ακριβής δουλειά σε ξύλινα reformer μέσα στο στούντιο-σπηλιά: δύναμη, ευθυγράμμιση και επιμήκυνση σε ίση δόση.')],
    [__('Mat Pilates'), __('Γειωμένες, ρέουσες ακολουθίες στα στρώματα του CÉLINE, στο στούντιο ή όπου σας βρει η μέρα.')],
    [__('Ιδιωτικά & ημι-ιδιωτικά μαθήματα'), __('Ένας προς έναν ή σε ζευγάρι, προσαρμοσμένα στο σώμα, στον ρυθμό και στους στόχους σας.')],
    [__('Μαθήματα σε βίλα, σκάφος ή ξενοδοχείο'), __('Pilates όπου κι αν μένετε στη Μύκονο: εξοπλισμός, στήσιμο και η Demi μαζί.')],
    [__('Ομαδικές εμπειρίες & εκδηλώσεις'), __('Πρωινά retreat, γιορτές και εταιρικές εκδηλώσεις: ομαδικά μαθήματα δίπλα στην πισίνα ή στο κατάστρωμα.')],
  ];
  $schema = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'ExerciseGym', 'name' => 'CÉLINE Pilates & More', 'url' => $d['site'], 'telephone' => $d['phone'], 'email' => $d['email'],
      'image' => asset('images/demi/demi-studio.webp'), 'sameAs' => [$d['instagram']],
      'address' => ['@type' => 'PostalAddress', 'streetAddress' => __('Ορνός'), 'addressLocality' => __('Μύκονος'), 'postalCode' => '84600', 'addressCountry' => 'GR'],
      'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 37.425427, 'longitude' => 25.323016],
      'founder' => ['@type' => 'Person', 'name' => 'Dimitra Kokkinopoulou', 'alternateName' => 'Demi', 'jobTitle' => 'Pilates instructor']],
    ['@type' => 'BreadcrumbList', 'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => __('Αρχική'), 'item' => lroute('home')],
      ['@type' => 'ListItem', 'position' => 2, 'name' => 'Demi', 'item' => lroute('demi')],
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
    <section class="section cat-hero demi-page">
      <div class="wrap">
        <nav class="crumbs" aria-label="{{ __('Διαδρομή') }}"><ol><li><a href="{{ lroute('home') }}">{{ __('Αρχική') }}</a></li><li><span aria-current="page">Demi</span></li></ol></nav>

        <div class="demi-hero">
          <div>
            <p class="eyebrow">CÉLINE · Pilates &amp; More · {{ __('Ορνός, Μύκονος') }}</p>
            <h1 class="disp section-title">{{ __('Pilates στη Μύκονο με τη Demi') }}</h1>
            <p class="intro-lead">{{ __('Η Δήμητρα Κοκκινοπούλου, η Demi, είναι πιστοποιημένη δασκάλα pilates και η ψυχή του CÉLINE. Εδώ και χρόνια διδάσκει reformer, mat και λειτουργική προπόνηση στη Μύκονο, σε κάθε ηλικία και επίπεδο, με ηρεμία και προσοχή στη λεπτομέρεια.') }}</p>
            <p class="demi-text">{{ __('Η φιλοσοφία της είναι απλή: η κίνηση είναι ένας τρόπος να ξανασυνδεθείτε με τον εαυτό σας. Τα μαθήματα προχωρούν αργά και με ακρίβεια, σε συντονισμό με την αναπνοή και το φως, ώστε η δύναμη να έρχεται χωρίς κόπο, στο στούντιο ή όπου κι αν ξυπνήσετε στο νησί.') }}</p>
            <blockquote class="demi-quote">“{{ __('Ξανασυνδεθείτε με τον εαυτό σας, φυσικά, αβίαστα και σε βάθος.') }}” <cite>— Demi</cite></blockquote>
            <div class="demi-btns">
              <a class="btn btn-primary" href="{{ $wa }}" target="_blank" rel="noopener">{{ __('Κράτηση στο WhatsApp') }}</a>
              <a class="btn btn-ghost" href="tel:{{ $tel }}">{{ $d['phone'] }}</a>
            </div>
          </div>
          <figure class="demi-photo"><img src="{{ asset('images/demi/demi-portrait.webp') }}" alt="{{ __('Η Demi σε reformer στο στούντιο CÉLINE στον Ορνό') }}" width="900" height="1200"></figure>
        </div>
      </div>
    </section>

    <section class="section" style="padding-top:0">
      <div class="wrap">
        <div class="svc-grid">
          <article class="svc">
            <img src="{{ asset('images/demi/demi-studio.webp') }}" alt="{{ __('Ξύλινα reformer στο στούντιο CÉLINE με τους λευκούς πέτρινους τοίχους') }}" loading="lazy" width="756" height="953">
            <div class="svc-body"><h3>{{ __('Το στούντιο') }}</h3>
              <p>{{ __('Ένα μικρό, ζεστό στούντιο reformer στον Ορνό: λευκοί πέτρινοι τοίχοι που καμπυλώνουν σαν σπηλιά, ξύλινα reformer με δέρμα και φως που κινείται αργά μέσα στον χώρο. Ανοιχτό όλο τον χρόνο, από το πρωί ως αργά, με μικρά τμήματα και ιδιωτικά μαθήματα.') }}</p></div>
          </article>
          <article class="svc">
            <img src="{{ asset('images/demi/demi-villa.webp') }}" alt="{{ __('Pilates σε reformer σε εξωτερικό χώρο βίλας στη Μύκονο') }}" loading="lazy" width="800" height="1200">
            <div class="svc-body"><h3>{{ __('Στη βίλα ή στο σκάφος σας') }}</h3>
              <p>{{ __('Η Demi φέρνει το στούντιο σε εσάς: στρώματα, όργανα και, αν το ζητήσετε, reformer, σε βίλες, σκάφη και ξενοδοχεία σε όλη τη Μύκονο. Για έναν, για ζευγάρια ή για μικρές ομάδες.') }}</p></div>
          </article>
          <article class="svc">
            <img src="{{ asset('images/demi/demi-group.webp') }}" alt="{{ __('Ομαδικό μάθημα pilates δίπλα σε πισίνα βίλας') }}" loading="lazy" width="675" height="1200">
            <div class="svc-body"><h3>{{ __('Ομάδες & εκδηλώσεις') }}</h3>
              <p>{{ __('Πρωινά retreat, μάθημα στο κατάστρωμα με την ανατολή ή χαλαρές διατάσεις δίπλα στην πισίνα με το χρυσό φως του δειλινού.') }}</p></div>
          </article>
        </div>
      </div>
    </section>

    <section class="section" style="padding-top:0">
      <div class="wrap demi-cols">
        <div>
          <p class="eyebrow">{{ __('Υπηρεσίες') }}</p>
          <h2 class="disp section-title">{{ __('Τι προσφέρει') }}</h2>
          <ol class="demi-list">
            @foreach($services as $i => [$name, $text])
              <li><span class="n">{{ sprintf('%02d', $i + 1) }}</span><div><h3>{{ $name }}</h3><p>{{ $text }}</p></div></li>
            @endforeach
          </ol>
          <p class="muted" style="margin-top:1rem">{{ __('Κάθε κράτηση κανονίζεται προσωπικά. Οι τιμές δίνονται κατόπιν ερώτησης. Τα μαθήματα γίνονται στα ελληνικά και στα αγγλικά.') }}</p>
        </div>
        <div>
          <p class="eyebrow">{{ __('Επικοινωνία') }}</p>
          <h2 class="disp section-title">{{ __('Κλείστε μάθημα') }}</h2>
          <p class="muted" style="margin:.6rem 0 1.2rem">{{ __('Πείτε της πού μένετε και πώς θέλετε να κινηθείτε. Η Demi απαντά προσωπικά σε κάθε μήνυμα.') }}</p>
          <div class="contact-cards">
            <a class="ccard ccard-main" href="{{ $wa }}" target="_blank" rel="noopener"><span class="ccard-k">WhatsApp</span><b>{{ __('Στείλτε μήνυμα') }}</b><span class="ccard-a">{{ __('Γράψτε της →') }}</span></a>
            <a class="ccard" href="tel:{{ $tel }}"><span class="ccard-k">{{ __('Τηλέφωνο') }}</span><b class="num">{{ $d['phone'] }}</b><span class="ccard-a">{{ __('Καλέστε →') }}</span></a>
            <a class="ccard" href="mailto:{{ $d['email'] }}"><span class="ccard-k">Email</span><b class="ccard-mail">{{ $d['email'] }}</b></a>
            <a class="ccard" href="{{ $d['instagram'] }}" target="_blank" rel="noopener"><span class="ccard-k">Instagram</span><b>@celinepilatesand_more</b></a>
            <div class="ccard ccard-wide">
              <span class="ccard-k">{{ __('Στούντιο') }}</span><b>{{ __('Ορνός, 84600 Μύκονος') }}</b>
              <span class="muted">{{ __('Ανοιχτά όλο τον χρόνο, από το πρωί ως αργά') }}</span>
              <div class="ccard-btns"><a class="btn btn-ghost btn-sm" href="{{ $d['map'] }}" target="_blank" rel="noopener">{{ __('Χάρτης ↗') }}</a><a class="btn btn-ghost btn-sm" href="{{ $d['site'] }}" target="_blank" rel="noopener">pilatesreformermykonos.com ↗</a></div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
  @include('site.partials.footer')
</div>
@endsection
