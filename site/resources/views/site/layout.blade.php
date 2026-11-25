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
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600;700&family=Roboto+Flex:opsz,wdth,wght@8..144,25..151,100..1000&display=swap">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
@stack('head')
</head>
<body>
@yield('body')
@stack('scripts')
</body>
</html>
