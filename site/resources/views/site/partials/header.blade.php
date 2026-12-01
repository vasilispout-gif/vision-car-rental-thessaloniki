@php($home = $home ?? false)
@php($to = fn ($anchor) => $home ? $anchor : route('home').'/'.$anchor)
<header class="site-header">
  <div class="wrap">
    <a class="logo-link" href="{{ $home ? '#home' : route('home') }}" aria-label="Vision, αρχική"><img class="logo" src="{{ asset('images/logo.webp') }}" alt="Vision Ενοικιάσεις Αυτοκινήτων" width="338" height="111"></a>
    <nav class="main-nav" aria-label="Κύριο μενού">
      <a href="{{ $home ? '#fleet' : route('category', 'cars') }}">Στόλος</a><a href="{{ $to('#services') }}">Υπηρεσίες</a><a href="{{ route('faq') }}">Ερωτήσεις</a><a href="{{ route('contact') }}">Επικοινωνία</a>
    </nav>
    <a class="hdr-phone" href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}"><span>Κρατήσεις 24/7</span><b>{{ $s['phone'] }}</b></a>
    @if($home)<div class="lang" role="group" aria-label="Γλώσσα"><button type="button" aria-pressed="true">ΕΛ</button><button type="button" aria-pressed="false" id="lang-en">EN</button></div>@endif
    <a class="btn btn-primary btn-sm header-cta" href="{{ $to('#book') }}">Κράτηση</a>
  </div>
</header>
