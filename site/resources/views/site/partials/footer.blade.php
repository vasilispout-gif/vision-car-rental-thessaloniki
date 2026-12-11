@php($footCats = \App\Models\Category::visible()->orderBy('sort_order')->get(['slug', 'name_el', 'name_en', 'parent_id']))
<footer class="site-footer" id="contact">
  <div class="wrap cols">
    <div>
      <img class="logo" src="{{ asset(\App\Support\Locale::current() === 'en' ? 'images/logo-en.webp' : 'images/logo.webp') }}" alt="{{ __('Vision Ενοικιάσεις Αυτοκινήτων') }}" style="height:44px" width="137" height="44" loading="lazy">
      <p style="margin-top:1rem;max-width:22rem">{{ __('Ενοικίαση αυτοκινήτου στη Θεσσαλονίκη. Παράδοση στο αεροδρόμιο, στον σταθμό, στο ξενοδοχείο ή στο σπίτι σας, 24/7.') }}</p>
    </div>
    <div><h4>{{ __('Επικοινωνία') }}</h4><ul>
      <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}">{{ $s['phone'] }}</a> <span class="muted">(24/7)</span></li>
      @if(! empty($s['phone2']))<li><a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone2']) }}">{{ $s['phone2'] }}</a></li>@endif
      <li><a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a></li>
      <li>{{ $s['address'] }}@if(! empty($s['address_note']))<br><span class="muted">{{ $s['address_note'] }}</span>@endif</li>
      @if(! empty($s['contact_person']))<li>{{ __('Υπεύθυνος επικοινωνίας') }}: {{ $s['contact_person'] }}</li>@endif
      <li>{{ __('Ανοιχτά 24 ώρες, 7 ημέρες') }}</li>
      <li><a href="{{ lroute('contact') }}">{{ __('Χάρτης και επικοινωνία →') }}</a></li></ul></div>
    <div><h4>{{ __('Ενοικίαση στη Θεσσαλονίκη') }}</h4><ul class="foot-cats">
      <li><a href="{{ lroute('airport') }}">{{ __('Αεροδρόμιο Θεσσαλονίκης') }}</a></li>
      <li><a href="{{ lroute('nocard') }}">{{ __('Χωρίς πιστωτική κάρτα') }}</a></li>
      <li><a href="{{ lroute('chalkidiki') }}">{{ __('Ταξίδι στη Χαλκιδική') }}</a></li>
      @foreach($footCats as $c)<li><a href="{{ lroute('category', $c->slug) }}">{{ \App\Support\Locale::field($c, 'name') }}</a></li>@endforeach
    </ul></div>
    <div><h4>{{ __('Ακολουθήστε μας') }}</h4><ul>
      <li><a href="{{ $s['instagram'] }}" target="_blank" rel="noopener">Instagram</a></li>
      <li><a href="{{ $s['facebook'] }}" target="_blank" rel="noopener">Facebook</a></li>
      <li><a href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" target="_blank" rel="noopener">WhatsApp</a></li>
      @if(! empty($s['google_maps_url']))<li><a href="{{ $s['google_maps_url'] }}" target="_blank" rel="noopener">{{ __('Google (κριτικές)') }}</a></li>@endif</ul></div>
  </div>
  <div class="foot-bottom"><div class="wrap"><span>© {{ date('Y') }} {{ ($s['company_legal_name'] ?? null) ?: 'Vision Car Rentals' }} · {{ __('Θεσσαλονίκη') }}{{ ! empty($s['company_vat']) ? ' · '.__('ΑΦΜ').' '.$s['company_vat'] : '' }}{{ ! empty($s['company_gemi']) ? ' · '.__('ΓΕΜΗ').' '.$s['company_gemi'] : '' }}{{ ! empty($s['company_mhte']) ? ' · '.__('ΜΗΤΕ').' '.$s['company_mhte'] : '' }}</span><span><a href="{{ lroute('faq') }}">{{ __('Συχνές ερωτήσεις') }}</a> · <a href="{{ lroute('terms') }}">{{ __('Όροι και προϋποθέσεις') }}</a> · <a href="{{ lroute('privacy') }}">{{ __('Απόρρητο') }}</a> · <a href="#" data-cookie-settings>Cookies</a> · {{ __('Ασφαλείς πληρωμές μέσω Viva Wallet') }}</span></div></div>
</footer>
