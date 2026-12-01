@extends('site.layout')
@section('title', 'Επικοινωνία | Vision Car Rentals Μύκονος · Ορνός, 24/7')
@section('description', 'Επικοινωνήστε με τη Vision Car Rentals στη Μύκονο: τηλέφωνο '.$s['phone'].', WhatsApp, email. Κατάστημα στον Ορνό, ανοιχτά 24 ώρες, με παράδοση στο αεροδρόμιο, στο λιμάνι και στο ξενοδοχείο σας.')
@php
  $tel = fn ($p) => preg_replace('/[^\d+]/', '', (string) $p);
  $lat = (float) ($s['map_lat'] ?? 37.4245);
  $lng = (float) ($s['map_lng'] ?? 25.3216);
  $mapEmbed = 'https://www.openstreetmap.org/export/embed.html?bbox='.($lng - 0.012).','.($lat - 0.007).','.($lng + 0.012).','.($lat + 0.007).'&layer=mapnik&marker='.$lat.','.$lng;
  $google = ($s['google_maps_url'] ?? null) ?: 'https://www.google.com/maps/dir/?api=1&destination='.$lat.','.$lng;
  $apple = 'https://maps.apple.com/?daddr='.$lat.','.$lng.'&q='.urlencode('Vision Car Rentals');
  $wa = 'https://api.whatsapp.com/send?phone='.$s['whatsapp'];
  $schema = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'ContactPage', 'url' => route('contact'), 'name' => 'Επικοινωνία', 'about' => ['@id' => url('/').'#business']],
    ['@type' => 'AutoRental', '@id' => url('/').'#business', 'name' => 'Vision Car Rentals Mykonos', 'telephone' => $s['phone'], 'email' => $s['email'],
      'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Ορνός', 'addressLocality' => 'Μύκονος', 'postalCode' => '84600', 'addressCountry' => 'GR'],
      'geo' => ['@type' => 'GeoCoordinates', 'latitude' => $lat, 'longitude' => $lng], 'hasMap' => $google,
      'openingHoursSpecification' => [['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 'opens' => '00:00', 'closes' => '23:59']],
      'contactPoint' => array_values(array_filter([
        ['@type' => 'ContactPoint', 'telephone' => $s['phone'], 'contactType' => 'reservations', 'areaServed' => 'GR', 'availableLanguage' => ['Greek', 'English'], 'hoursAvailable' => 'Mo-Su 00:00-23:59'],
        ! empty($s['phone2']) ? ['@type' => 'ContactPoint', 'telephone' => $s['phone2'], 'contactType' => 'customer service', 'areaServed' => 'GR'] : null,
      ]))],
    ['@type' => 'BreadcrumbList', 'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Αρχική', 'item' => route('home')],
      ['@type' => 'ListItem', 'position' => 2, 'name' => 'Επικοινωνία', 'item' => route('contact')],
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
    <section class="section cat-hero contact-page">
      <div class="wrap">
        <nav class="crumbs" aria-label="Διαδρομή"><ol><li><a href="{{ route('home') }}">Αρχική</a></li><li><span aria-current="page">Επικοινωνία</span></li></ol></nav>
        <p class="eyebrow">Vision Mykonos · Ανοιχτά 24/7</p>
        <h1 class="disp section-title">Επικοινωνία</h1>
        <p class="intro-lead">Είμαστε στον Ορνό και απαντάμε 24 ώρες το 24ωρο. Καλέστε μας, στείλτε μας στο WhatsApp ή συμπληρώστε τη φόρμα. Το όχημα σας το φέρνουμε όπου βρίσκεστε στη Μύκονο.</p>

        @if(session('status'))<div class="contact-ok" role="status">{{ session('status') }}</div>@endif

        <div class="contact-grid">
          <div class="contact-cards">
            <a class="ccard ccard-main" href="tel:{{ $tel($s['phone']) }}">
              <span class="ccard-k">Τηλέφωνο Μυκόνου · 24/7</span><b class="num">{{ $s['phone'] }}</b><span class="ccard-a">Καλέστε μας →</span></a>
            @if(! empty($s['phone2']))
            <a class="ccard" href="tel:{{ $tel($s['phone2']) }}">
              <span class="ccard-k">Δεύτερο τηλέφωνο</span><b class="num">{{ $s['phone2'] }}</b><span class="ccard-a">Καλέστε μας →</span></a>
            @endif
            <a class="ccard" href="{{ $wa }}" target="_blank" rel="noopener">
              <span class="ccard-k">WhatsApp</span><b>Στείλτε μήνυμα</b><span class="ccard-a">Απάντηση σε λίγα λεπτά →</span></a>
            <a class="ccard" href="mailto:{{ $s['email'] }}">
              <span class="ccard-k">Email</span><b class="ccard-mail">{{ $s['email'] }}</b><span class="ccard-a">Γράψτε μας →</span></a>
            <div class="ccard ccard-wide">
              <span class="ccard-k">Κατάστημα</span><b>{{ $s['address'] }}</b>
              <span class="muted">Ανοιχτά 24 ώρες, 7 ημέρες την εβδομάδα</span>
              <div class="ccard-btns"><a class="btn btn-primary btn-sm" href="{{ $google }}" target="_blank" rel="noopener">Οδηγίες στο Google Maps</a><a class="btn btn-ghost btn-sm" href="{{ $apple }}" target="_blank" rel="noopener">Apple Maps</a></div>
            </div>
            <div class="ccard ccard-wide ccard-social">
              <span class="ccard-k">Ακολουθήστε μας</span>
              <div class="ccard-btns">
                @if(! empty($s['instagram']))<a class="btn btn-ghost btn-sm" href="{{ $s['instagram'] }}" target="_blank" rel="noopener">Instagram</a>@endif
                @if(! empty($s['facebook']))<a class="btn btn-ghost btn-sm" href="{{ $s['facebook'] }}" target="_blank" rel="noopener">Facebook</a>@endif
              </div>
            </div>
          </div>

          <div class="contact-map">
            <iframe title="Χάρτης: το κατάστημα της Vision στον Ορνό, Μύκονος" src="{{ $mapEmbed }}" loading="lazy" referrerpolicy="no-referrer"></iframe>
            <p class="hint">Το κατάστημά μας στον Ορνό. <a href="{{ $google }}" target="_blank" rel="noopener">Μεγαλύτερος χάρτης και οδηγίες ↗</a></p>
          </div>
        </div>

        <div class="contact-lower">
          <form class="panel contact-form" method="post" action="{{ route('contact.send') }}" novalidate>
            @csrf
            <h2 class="panel-title">Στείλτε μας μήνυμα</h2>
            <p class="muted" style="margin:.3rem 0 1rem">Για ερωτήσεις, προσφορές για μεγάλες ενοικιάσεις, transfers ή εκδηλώσεις. Για κράτηση χρησιμοποιήστε τη <a href="{{ route('home') }}/#book">φόρμα κράτησης</a>.</p>
            @if($errors->any())<div class="contact-err" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
            <div class="form-2">
              <label class="field"><span class="lbl">Ονοματεπώνυμο</span><input class="control" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name"></label>
              <label class="field"><span class="lbl">Κινητό</span><input class="control" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel" placeholder="+30 69…"></label>
              <label class="field full"><span class="lbl">Email</span><input class="control" name="email" type="email" value="{{ old('email') }}" maxlength="190" autocomplete="email"></label>
              <label class="field full"><span class="lbl">Μήνυμα</span><textarea class="control" name="message" rows="5" required maxlength="3000">{{ old('message') }}</textarea></label>
              <label class="hp" aria-hidden="true">Ιστοσελίδα<input name="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <button class="btn btn-primary" type="submit">Αποστολή μηνύματος</button>
            <p class="hint" style="margin-top:.7rem">Τα στοιχεία σας χρησιμοποιούνται μόνο για να σας απαντήσουμε. <a href="{{ route('privacy') }}">Πολιτική απορρήτου</a></p>
          </form>

          <div class="contact-side">
            <div class="panel">
              <h2 class="panel-title">Παράδοση όπου βρίσκεστε</h2>
              <p class="muted" style="margin-top:.4rem">Δεν χρειάζεται να έρθετε στο κατάστημα. Σας φέρνουμε το όχημα στο αεροδρόμιο, στο νέο λιμάνι, στο ξενοδοχείο ή στη βίλα σας, και το παραλαμβάνουμε από εκεί που σας βολεύει.</p>
              <p style="margin-top:.8rem"><a class="btn btn-ghost btn-sm" href="{{ route('home') }}/#book">Κάντε κράτηση</a></p>
            </div>
            <div class="panel">
              <h2 class="panel-title">Έχετε ερώτηση;</h2>
              <p class="muted" style="margin-top:.4rem">Δείτε τις απαντήσεις για κράτηση, ακύρωση, δίπλωμα, έγγραφα και ασφάλεια.</p>
              <p style="margin-top:.8rem"><a class="btn btn-ghost btn-sm" href="{{ route('faq') }}">Συχνές ερωτήσεις</a></p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
  @include('site.partials.footer')
  @include('site.partials.wa')
</div>
@endsection
