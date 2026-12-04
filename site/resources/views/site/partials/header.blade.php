@php($home = $home ?? false)
@php($to = fn ($anchor) => $home ? $anchor : lroute('home').'/'.$anchor)
@php($alt = \App\Support\Locale::alternates())
@php($lang = \App\Support\Locale::current())
<header class="site-header">
  <div class="wrap">
    <a class="logo-link" href="{{ $home ? '#home' : lroute('home') }}" aria-label="{{ __('Vision, αρχική') }}"><img class="logo" src="{{ asset($lang === 'en' ? 'images/logo-en.webp' : 'images/logo.webp') }}" alt="{{ __('Vision Ενοικιάσεις Αυτοκινήτων') }}" width="{{ $lang === 'en' ? 338 : 625 }}" height="{{ $lang === 'en' ? 111 : 200 }}"></a>
    <nav class="main-nav" id="main-nav" aria-label="{{ __('Κύριο μενού') }}">
      <a href="{{ $home ? '#home' : lroute('home') }}" data-nav-home>{{ __('Αρχική') }}</a><a href="{{ $home ? '#fleet' : lroute('category', 'cars') }}">{{ __('Στόλος') }}</a><a href="{{ $to('#services') }}">{{ __('Υπηρεσίες') }}</a><a href="{{ lroute('faq') }}">{{ __('Ερωτήσεις') }}</a><a href="{{ lroute('contact') }}">{{ __('Επικοινωνία') }}</a>
    </nav>
    <a class="hdr-phone" href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone']) }}"><span>{{ __('Κρατήσεις 24/7') }}</span><b>{{ $s['phone'] }}</b></a>
    @if($alt)
      <nav class="lang" aria-label="{{ __('Γλώσσα') }}"><a href="{{ $alt['el'] }}" hreflang="el" lang="el" @if($lang === 'el') aria-current="true" @endif>ΕΛ</a><a href="{{ $alt['en'] }}" hreflang="en" lang="en" @if($lang === 'en') aria-current="true" @endif>EN</a></nav>
    @endif
    <button type="button" class="nav-toggle" aria-controls="main-nav" aria-expanded="false"><span class="burger" aria-hidden="true"><i></i><i></i><i></i></span>{{ __('Μενού') }}</button>
    <a class="btn btn-primary btn-sm header-cta" href="{{ $to('#book') }}">{{ __('Κράτηση') }}</a>
  </div>
</header>
<script>(function(){var h=document.currentScript.previousElementSibling,b=h.querySelector('.nav-toggle'),n=h.querySelector('.main-nav');if(!b||!n)return;
function set(o){h.classList.toggle('nav-open',o);b.setAttribute('aria-expanded',o?'true':'false');}
b.addEventListener('click',function(){set(!h.classList.contains('nav-open'));});
n.addEventListener('click',function(e){var a=e.target.closest('a');if(!a)return;set(false);
if(a.hasAttribute('data-nav-home')&&a.getAttribute('href')==='#home'&&(location.hash===''||location.hash==='#home')){e.preventDefault();window.scrollTo({top:0,behavior:'smooth'});}});
document.addEventListener('click',function(e){if(!h.contains(e.target))set(false);});
document.addEventListener('keydown',function(e){if(e.key==='Escape'&&h.classList.contains('nav-open')){set(false);b.focus();}});
window.addEventListener('resize',function(){if(window.innerWidth>920)set(false);});})();</script>
