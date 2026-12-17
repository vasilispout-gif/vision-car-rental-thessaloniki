@extends('site.layout')
@section('title', __('Επικοινωνία | Vision Car Rentals Θεσσαλονίκη · 24/7'))
@section('description', __('Vision Car Rentals Θεσσαλονίκη, Κασσάνδρου 60: τηλέφωνο και WhatsApp :phone, 24/7. Παράδοση αυτοκινήτου στο αεροδρόμιο και όπου βρίσκεστε.', ['phone' => $s['phone']]))
@php
  $tel = fn ($p) => preg_replace('/[^\d+]/', '', (string) $p);
  $lat = (float) ($s['map_lat'] ?? 40.6401);
  $lng = (float) ($s['map_lng'] ?? 22.9444);
  // The office (Kassandrou 60), with the streets around it.
  // Google map of the office address (the same place as the Google Business Profile), so the pin follows the address in the settings.
  $mapEmbed = 'https://maps.google.com/maps?q='.rawurlencode((\App\Models\Setting::get('address') ?: 'Κασσάνδρου 60, 546 33 Θεσσαλονίκη').', Vision Car Rentals').'&z=17&output=embed';
  $google = ($s['google_maps_url'] ?? null) ?: 'https://www.google.com/maps/search/?api=1&query='.rawurlencode(\App\Models\Setting::get('address') ?: $lat.','.$lng);
  $wa = 'https://api.whatsapp.com/send?phone='.$s['whatsapp'];
  $schema = ['@context' => 'https://schema.org', '@graph' => [
    ['@type' => 'ContactPage', 'url' => lroute('contact'), 'name' => __('Επικοινωνία'), 'about' => ['@id' => url('/').'#business']],
    ['@type' => 'AutoRental', '@id' => url('/').'#business', 'name' => 'Vision Car Rentals Thessaloniki', 'telephone' => $s['phone'], 'email' => $s['email'],
      'address' => ['@type' => 'PostalAddress', 'streetAddress' => __('Κασσάνδρου 60'), 'postalCode' => '546 33', 'addressLocality' => __('Θεσσαλονίκη'), 'addressRegion' => __('Κεντρική Μακεδονία'), 'addressCountry' => 'GR'],
      'areaServed' => ['@type' => 'City', 'name' => __('Θεσσαλονίκη')],
      'geo' => ['@type' => 'GeoCoordinates', 'latitude' => $lat, 'longitude' => $lng], 'hasMap' => $google,
      'openingHoursSpecification' => [['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], 'opens' => '00:00', 'closes' => '23:59']],
      'contactPoint' => array_values(array_filter([
        ['@type' => 'ContactPoint', 'telephone' => $s['phone'], 'contactType' => 'reservations', 'areaServed' => 'GR', 'availableLanguage' => ['Greek', 'English'], 'hoursAvailable' => 'Mo-Su 00:00-23:59'],
        ! empty($s['phone2']) ? ['@type' => 'ContactPoint', 'telephone' => $s['phone2'], 'contactType' => 'customer service', 'areaServed' => 'GR'] : null,
      ]))],
    ['@type' => 'BreadcrumbList', 'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => __('Αρχική'), 'item' => lroute('home')],
      ['@type' => 'ListItem', 'position' => 2, 'name' => __('Επικοινωνία'), 'item' => lroute('contact')],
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
        <nav class="crumbs" aria-label="{{ __('Διαδρομή') }}"><ol><li><a href="{{ lroute('home') }}">{{ __('Αρχική') }}</a></li><li><span aria-current="page">{{ __('Επικοινωνία') }}</span></li></ol></nav>
        <p class="eyebrow">{{ __('Vision Thessaloniki · Ανοιχτά 24/7') }}</p>
        <h1 class="disp section-title">{{ __('Επικοινωνία') }}</h1>
        <p class="intro-lead">{{ __('Απαντάμε 24 ώρες το 24ωρο. Καλέστε μας, στείλτε μας στο WhatsApp ή συμπληρώστε τη φόρμα. Το αυτοκίνητο σας το φέρνουμε όπου βρίσκεστε στη Θεσσαλονίκη.') }}</p>

        @if(session('status'))<div class="contact-ok" role="status">{{ session('status') }}</div>
          @push('scripts')<script>window.visionTrack&&window.visionTrack('Contact',{content_name:'contact_form'});</script>@endpush
        @endif

        <div class="contact-grid">
          <div class="contact-cards">
            <a class="ccard ccard-main" href="tel:{{ $tel($s['phone']) }}">
              <span class="ccard-k">{{ __('Τηλέφωνο και WhatsApp · 24/7') }}</span><b class="num">{{ $s['phone'] }}</b>@if(! empty($s['contact_person']))<span class="ccard-who">{{ __('Υπεύθυνος επικοινωνίας') }}: {{ $s['contact_person'] }}</span>@endif<span class="ccard-a">{{ __('Καλέστε μας →') }}</span></a>
            @if(! empty($s['phone2']))
            <a class="ccard" href="tel:{{ $tel($s['phone2']) }}">
              <span class="ccard-k">{{ __('Δεύτερο τηλέφωνο') }}</span><b class="num">{{ $s['phone2'] }}</b><span class="ccard-a">{{ __('Καλέστε μας →') }}</span></a>
            @endif
            <a class="ccard" href="{{ $wa }}" target="_blank" rel="noopener">
              <span class="ccard-k">WhatsApp</span><b class="num">{{ $s['phone'] }}</b><span class="ccard-a">{{ __('Απάντηση σε λίγα λεπτά →') }}</span></a>
            <a class="ccard" href="mailto:{{ $s['email'] }}">
              <span class="ccard-k">Email</span><b class="ccard-mail">{{ $s['email'] }}</b><span class="ccard-a">{{ __('Γράψτε μας →') }}</span></a>
            <div class="ccard ccard-wide">
              <span class="ccard-k">{{ __('Διεύθυνση') }}</span><b>{{ $s['address'] }}</b>
              @if(! empty($s['address_note']))<span>{{ $s['address_note'] }}</span>@endif
              <span class="muted">{{ __('Παράδοση σε όλη την πόλη και στο αεροδρόμιο, 24 ώρες, 7 ημέρες την εβδομάδα') }}</span>
            </div>
            <div class="ccard ccard-wide ccard-social">
              <span class="ccard-k">{{ __('Ακολουθήστε μας') }}</span>
              <div class="ccard-btns">
                @if(! empty($s['instagram']))<a class="btn btn-ghost btn-sm" href="{{ $s['instagram'] }}" target="_blank" rel="noopener">Instagram</a>@endif
                @if(! empty($s['facebook']))<a class="btn btn-ghost btn-sm" href="{{ $s['facebook'] }}" target="_blank" rel="noopener">Facebook</a>@endif
              </div>
            </div>
          </div>

          <div class="contact-map">
            <iframe title="{{ __('Χάρτης: το γραφείο της Vision στην Κασσάνδρου 60, Θεσσαλονίκη') }}" src="{{ $mapEmbed }}" loading="lazy" referrerpolicy="no-referrer"></iframe>
            <p class="hint">{{ __('Παραδίδουμε σε όλη τη Θεσσαλονίκη και στο αεροδρόμιο Μακεδονία.') }} <a href="{{ $google }}" target="_blank" rel="noopener">{{ __('Μεγαλύτερος χάρτης ↗') }}</a></p>
          </div>
        </div>

        <div class="contact-lower">
          <form class="panel contact-form" method="post" action="{{ lroute('contact.send') }}" novalidate>
            @csrf
            <h2 class="panel-title">{{ __('Στείλτε μας μήνυμα') }}</h2>
            <p class="muted" style="margin:.3rem 0 1rem">{{ __('Για ερωτήσεις ή προσφορές για μεγάλες ενοικιάσεις. Για κράτηση χρησιμοποιήστε τη') }} <a href="{{ lroute('home') }}/#book">{{ __('φόρμα κράτησης') }}</a>.</p>
            @if($errors->any())<div class="contact-err" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
            <div class="form-2">
              <label class="field"><span class="lbl">{{ __('Ονοματεπώνυμο') }}</span><input class="control" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name"></label>
              <label class="field"><span class="lbl">{{ __('Κινητό') }}</span><input class="control" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel" placeholder="+30 69…"></label>
              <label class="field full"><span class="lbl">Email</span><input class="control" name="email" type="email" value="{{ old('email') }}" maxlength="190" autocomplete="email"></label>
              <label class="field full"><span class="lbl">{{ __('Μήνυμα') }}</span><textarea class="control" name="message" rows="5" required maxlength="3000">{{ old('message') }}</textarea></label>
              <label class="hp" aria-hidden="true">{{ __('Ιστοσελίδα') }}<input name="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <button class="btn btn-primary" type="submit">{{ __('Αποστολή μηνύματος') }}</button>
            <p class="hint" style="margin-top:.7rem">{{ __('Τα στοιχεία σας χρησιμοποιούνται μόνο για να σας απαντήσουμε.') }} <a href="{{ lroute('privacy') }}">{{ __('Πολιτική απορρήτου') }}</a></p>
          </form>

          <div class="contact-side">
            <div class="panel">
              <h2 class="panel-title">{{ __('Παράδοση όπου βρίσκεστε') }}</h2>
              <p class="muted" style="margin-top:.4rem">{{ __('Δεν χρειάζεται να πάτε σε κατάστημα. Σας φέρνουμε το αυτοκίνητο στο αεροδρόμιο, στον σταθμό, στο ΚΤΕΛ, στο λιμάνι, στο ξενοδοχείο ή στο σπίτι σας, και το παραλαμβάνουμε από εκεί που σας βολεύει.') }}</p>
              <p style="margin-top:.8rem"><a class="btn btn-ghost btn-sm" href="{{ lroute('home') }}/#book">{{ __('Κάντε κράτηση') }}</a></p>
            </div>
            <div class="panel">
              <h2 class="panel-title">{{ __('Έχετε ερώτηση;') }}</h2>
              <p class="muted" style="margin-top:.4rem">{{ __('Δείτε τις απαντήσεις για κράτηση, ακύρωση, δίπλωμα, έγγραφα και ασφάλεια.') }}</p>
              <p style="margin-top:.8rem"><a class="btn btn-ghost btn-sm" href="{{ lroute('faq') }}">{{ __('Συχνές ερωτήσεις') }}</a></p>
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
