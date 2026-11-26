<!doctype html>
<html lang="el">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', 'Vision Car Rentals Μύκονος · Αυτοκίνητα, ATV & Transfers')</title>
<meta name="description" content="@yield('description', 'Ενοικίαση αυτοκινήτων, ATV, buggy και scooter στη Μύκονο. Παράδοση στο αεροδρόμιο, στα λιμάνια και στη βίλα σας. Κράτηση online χωρίς κάρτα.')">
<meta name="theme-color" content="#050506">
<meta property="og:type" content="website">
<meta property="og:title" content="@yield('title', 'Vision Car Rentals Μύκονος')">
<meta property="og:description" content="@yield('description', 'Αυτοκίνητα, ATV, buggy και scooter με παράδοση όπου βρίσκεστε στη Μύκονο.')">
<meta property="og:image" content="{{ asset('images/site/h-sunset.jpg') }}">
<link rel="canonical" href="{{ url()->current() }}">
<link rel="icon" href="{{ asset('images/logo.png') }}">
<link rel="preload" href="{{ asset('fonts/roboto-flex-greek-wdth-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/commissioner-greek-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}?v={{ filemtime(public_path('fonts/fonts.css')) }}">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
@stack('head')
</head>
<body>
@yield('body')
@stack('scripts')
</body>
</html>
