@php
  $pageTitle = html_entity_decode(trim($__env->yieldContent('title', __('Ενοικίαση Αυτοκινήτου Θεσσαλονίκη | Vision Car Rentals'))), ENT_QUOTES, 'UTF-8');  // @section() escapes; avoid &amp;amp;
  $pageDesc = html_entity_decode(trim($__env->yieldContent('description', __('Ενοικίαση αυτοκινήτου στη Θεσσαλονίκη με παράδοση στο αεροδρόμιο Μακεδονία, στον σταθμό, στο ξενοδοχείο ή στο σπίτι σας, 24/7. Κράτηση online χωρίς κάρτα.'))), ENT_QUOTES, 'UTF-8');
  $gtm = preg_match('/^GTM-[A-Z0-9]{4,12}$/', (string) ($s['gtm_id'] ?? '')) ? $s['gtm_id'] : null;
  $loadGtm = $gtm && app()->environment('production');
  $pixel = preg_match('/^\d{10,20}$/', trim((string) ($s['meta_pixel_id'] ?? ''))) ? trim($s['meta_pixel_id']) : null;
  $loadPixel = $pixel && app()->environment('production');
  // Search Console: accept the whole <meta …content="…"> tag or just the code.
  $gsv = (string) ($s['google_site_verification'] ?? '');
  if (preg_match('/content=["\']([^"\']+)["\']/i', $gsv, $m)) { $gsv = $m[1]; }
  $gsv = preg_match('/^[A-Za-z0-9_\-]{10,100}$/', trim($gsv)) ? trim($gsv) : null;
  $alternates = \App\Support\Locale::alternates();
  $en = \App\Support\Locale::isEn();
@endphp
<!doctype html>
<html lang="{{ $en ? 'en' : 'el' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
@if($gsv)<meta name="google-site-verification" content="{{ $gsv }}">
@endif
{{-- Consent Mode v2: nothing is stored for ads/analytics until the visitor accepts. Must run before Tag Manager. --}}
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}
gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'denied',functionality_storage:'granted',security_storage:'granted',wait_for_update:500});
try{if(localStorage.getItem('vision-consent')==='all')gtag('consent','update',{ad_storage:'granted',ad_user_data:'granted',ad_personalization:'granted',analytics_storage:'granted'});}catch(e){}</script>
@if($loadGtm)
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $gtm }}');</script>
@endif
@if($loadPixel)
{{-- Meta Pixel: loads only after the visitor accepts cookies (same choice as Consent Mode above).
     window.visionTrack(event, params) sends an event once the Pixel is on; Contact is sent for phone/WhatsApp/Viber/e-mail clicks. --}}
<script>(function(){var id='{{ $pixel }}',on=false;
function load(){if(on)return;on=true;!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init',id);fbq('track','PageView');}
window.visionTrack=function(e,p){if(on)fbq('track',e,p||{});};
try{if(localStorage.getItem('vision-consent')==='all')load();}catch(e){}
document.addEventListener('click',function(e){var t=e.target.closest&&e.target.closest('[data-consent],a[href]');if(!t)return;
if(t.dataset.consent){if(t.dataset.consent==='all')load();return;}
var h=t.getAttribute('href')||'',m=/^tel:/i.test(h)?'phone':/^(https?:\/\/)?(wa\.me|api\.whatsapp\.com|web\.whatsapp\.com)\/|^whatsapp:/i.test(h)?'whatsapp':/^viber:/i.test(h)?'viber':/^mailto:/i.test(h)?'email':null;
if(m)window.visionTrack('Contact',{content_name:m});});})();</script>
@endif
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDesc }}">
<meta name="robots" content="@yield('robots', request()->has('v') ? 'noindex,follow' : 'index,follow,max-image-preview:large')">
<link rel="canonical" href="@yield('canonical', url()->current())">
@if(! request()->has('v'))@foreach($alternates as $hl => $href)<link rel="alternate" hreflang="{{ $hl }}" href="{{ $href }}">
@endforeach
@if($alternates)<link rel="alternate" hreflang="x-default" href="{{ $alternates['el'] }}">
@endif
@endif
<meta name="theme-color" content="#050506">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Vision Car Rentals Thessaloniki">
<meta property="og:locale" content="{{ $en ? 'en_GB' : 'el_GR' }}">
@if($alternates)<meta property="og:locale:alternate" content="{{ $en ? 'el_GR' : 'en_GB' }}">@endif
<meta property="og:url" content="@yield('canonical', url()->current())">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDesc }}">
<meta property="og:image" content="{{ asset('images/site/og.jpg') }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ __('Ενοικίαση αυτοκινήτου Vision στη Θεσσαλονίκη') }}">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon-64.png') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon-192.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
<link rel="preload" href="{{ asset('fonts/roboto-flex-greek-wdth-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/commissioner-greek-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}?v={{ filemtime(public_path('fonts/fonts.css')) }}">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
@stack('head')
</head>
<body>
@if($loadGtm)
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtm }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif
@yield('body')

<div class="consent" id="consent" role="dialog" aria-live="polite" aria-label="Cookies" hidden>
  <p><b>Cookies.</b> {{ __('Χρησιμοποιούμε cookies για να μετράμε την επισκεψιμότητα και την απόδοση των διαφημίσεών μας. Τα απαραίτητα για τη λειτουργία του site είναι πάντα ενεργά.') }}
    <a href="{{ lroute('privacy') }}">{{ __('Πολιτική απορρήτου') }}</a></p>
  <div class="consent-btns">
    <button type="button" class="btn btn-ghost btn-sm" data-consent="necessary">{{ __('Μόνο τα απαραίτητα') }}</button>
    <button type="button" class="btn btn-primary btn-sm" data-consent="all">{{ __('Αποδοχή όλων') }}</button>
  </div>
</div>
<script>(function(){var b=document.getElementById('consent'),k='vision-consent',v=null;try{v=localStorage.getItem(k)}catch(e){}
if(!v)b.hidden=false;
b.addEventListener('click',function(e){var t=e.target.closest('[data-consent]');if(!t)return;var c=t.dataset.consent;try{localStorage.setItem(k,c)}catch(e){}
var g=c==='all'?'granted':'denied';gtag('consent','update',{ad_storage:g,ad_user_data:g,ad_personalization:g,analytics_storage:g});dataLayer.push({event:'consent_update',consent:c});b.hidden=true;});
document.addEventListener('click',function(e){if(e.target.closest('[data-cookie-settings]')){e.preventDefault();b.hidden=false;}});})();</script>
@stack('scripts')
</body>
</html>
