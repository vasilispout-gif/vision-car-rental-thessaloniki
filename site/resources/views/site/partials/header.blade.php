@php($home = $home ?? false)
@php($to = fn ($anchor) => $home ? $anchor : lroute('home').'/'.$anchor)
@php($alt = \App\Support\Locale::alternates())
@php($lang = \App\Support\Locale::current())
<header class="site-header">
  <div class="wrap">
    <a class="logo-link" href="{{ $home ? '#home' : lroute('home') }}" aria-label="{{ __('Vision, αρχική') }}"><img class="logo" src="{{ asset('images/logo.webp') }}" alt="{{ __('Vision Ενοικιάσεις Αυτοκινήτων') }}" width="338" height="111"></a>
    <nav class="main-nav" aria-label="{{ __('Κύριο μενού') }}">
      <a href="{{ $home ? '#fleet' : lroute('category', 'cars') }}">{{ __('Στόλος') }}</a><a href="{{ $to('#services') }}">{{ __('Υπηρεσίες') }}</a><a href="{{ lroute('faq') }}">{{ __('Ερωτήσεις') }}</a><a href="{{ lroute('contact') }}">{{ __('Επικοινωνία') }}</a>
    </nav>
    <a class="hdr-phone" href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}"><span>{{ __('Κρατήσεις 24/7') }}</span><b>{{ $s['phone'] }}</b></a>
    @if($alt)
      <nav class="lang" aria-label="{{ __('Γλώσσα') }}"><a href="{{ $alt['el'] }}" hreflang="el" lang="el" @if($lang === 'el') aria-current="true" @endif>ΕΛ</a><a href="{{ $alt['en'] }}" hreflang="en" lang="en" @if($lang === 'en') aria-current="true" @endif>EN</a></nav>
    @endif
    <a class="btn btn-primary btn-sm header-cta" href="{{ $to('#book') }}">{{ __('Κράτηση') }}</a>
  </div>
</header>
