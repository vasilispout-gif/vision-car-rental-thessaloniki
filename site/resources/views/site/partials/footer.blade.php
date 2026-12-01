@php($footCats = \App\Models\Category::orderBy('sort_order')->get(['slug', 'name_el', 'parent_id']))
<footer class="site-footer" id="contact">
  <div class="wrap cols">
    <div>
      <img class="logo" src="{{ asset('images/logo.webp') }}" alt="Vision Ενοικιάσεις Αυτοκινήτων" style="height:44px" width="134" height="44" loading="lazy">
      <p style="margin-top:1rem;max-width:22rem">Car rentals, ATVs &amp; transfers στη Μύκονο. Παράδοση σε αεροδρόμιο, λιμάνια, ξενοδοχεία και βίλες.</p>
    </div>
    <div><h4>Επικοινωνία</h4><ul>
      <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}">{{ $s['phone'] }}</a> <span class="muted">(Μύκονος)</span></li>
      @if(! empty($s['phone2']))<li><a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone2']) }}">{{ $s['phone2'] }}</a></li>@endif
      <li><a href="mailto:{{ $s['email'] }}">{{ $s['email'] }}</a></li>
      <li>{{ $s['address'] }}</li>
      <li>Ανοιχτά 24 ώρες, 7 ημέρες</li>
      <li><a href="{{ route('contact') }}">Χάρτης και επικοινωνία →</a></li></ul></div>
    <div><h4>Ενοικίαση στη Μύκονο</h4><ul class="foot-cats">
      @foreach($footCats as $c)<li><a href="{{ route('category', $c->slug) }}">{{ $c->name_el }}</a></li>@endforeach
    </ul></div>
    <div><h4>Ακολουθήστε μας</h4><ul>
      <li><a href="{{ $s['instagram'] }}" target="_blank" rel="noopener">Instagram</a></li>
      <li><a href="{{ $s['facebook'] }}" target="_blank" rel="noopener">Facebook</a></li>
      <li><a href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" target="_blank" rel="noopener">WhatsApp</a></li></ul></div>
  </div>
  <div class="foot-bottom"><div class="wrap"><span>© {{ date('Y') }} {{ ($s['company_legal_name'] ?? null) ?: 'Vision Car Rentals' }} · Μύκονος{{ ! empty($s['company_vat']) ? ' · ΑΦΜ '.$s['company_vat'] : '' }}{{ ! empty($s['company_gemi']) ? ' · ΓΕΜΗ '.$s['company_gemi'] : '' }}{{ ! empty($s['company_mhte']) ? ' · ΜΗΤΕ '.$s['company_mhte'] : '' }}</span><span><a href="{{ route('faq') }}">Συχνές ερωτήσεις</a> · <a href="{{ route('terms') }}">Όροι και προϋποθέσεις</a> · <a href="{{ route('privacy') }}">Απόρρητο</a> · <a href="#" data-cookie-settings>Cookies</a> · Ασφαλείς πληρωμές μέσω Viva Wallet</span></div></div>
</footer>
