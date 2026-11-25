<!doctype html>
<html lang="el">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>@yield('title', 'Admin') · Vision</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600;700&family=Roboto+Flex:opsz,wdth,wght@8..144,25..151,100..1000&display=swap">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
@php($newCount = \App\Models\Booking::where('status', 'new')->count())
@php($curBooking = request()->route('booking'))
@php($inPre = request()->routeIs('admin.prebookings.*') || request()->routeIs('admin.bookings.create') || ($curBooking instanceof \App\Models\Booking && $curBooking->isPre()))
@php($dueCount = auth()->user()->isAdmin() ? \App\Models\VehicleUnit::allDue()->count() : 0)
<div class="admin">
  <aside class="side">
    <a href="{{ route('admin.prebookings.index') }}"><img class="logo" src="{{ asset('images/logo.png') }}" alt="Vision"></a>
    <nav aria-label="Admin">
      <a href="{{ route('admin.prebookings.index') }}" class="{{ $inPre ? 'on' : '' }}">
        <svg class="icon" viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="16" rx="2"/><path d="M8 3v4M16 3v4M4 10h16"/><path d="M12 13v3l2 1"/></svg>Προκρατήσεις
        @if($newCount)<span class="count">{{ $newCount }}</span>@endif
      </a>
      <a href="{{ route('admin.bookings.index') }}" class="{{ !$inPre && request()->routeIs('admin.bookings.*') ? 'on' : '' }}">
        <svg class="icon" viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="16" rx="2"/><path d="M8 3v4M16 3v4M4 10h16"/><path d="M9 15l2 2 4-4"/></svg>Κρατήσεις
      </a>
      <a href="{{ route('admin.schedule') }}" class="{{ request()->routeIs('admin.schedule') ? 'on' : '' }}">
        <svg class="icon" viewBox="0 0 24 24"><path d="M9 5h11M9 12h11M9 19h11"/><circle cx="4.5" cy="5" r="1.3"/><circle cx="4.5" cy="12" r="1.3"/><circle cx="4.5" cy="19" r="1.3"/></svg>Πρόγραμμα ημέρας
      </a>
      <a href="{{ route('admin.calendar') }}" class="{{ request()->routeIs('admin.calendar') ? 'on' : '' }}">
        <svg class="icon" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 13h4M8 17h8"/></svg>Ημερολόγιο στόλου
      </a>
      <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'on' : '' }}">
        <svg class="icon" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18.5 14.5A6.5 6.5 0 0 1 21.5 20"/></svg>Πελατολόγιο
      </a>
      @can('admin')
      <a href="{{ route('admin.fleet.index') }}" class="{{ request()->routeIs('admin.fleet.*', 'admin.pricing.*') ? 'on' : '' }}">
        <svg class="icon" viewBox="0 0 24 24"><path d="M5 16l1.5-5A2 2 0 0 1 8.4 9.5h7.2a2 2 0 0 1 1.9 1.5L19 16"/><path d="M3 16h18v3H3z"/></svg>Στόλος &amp; τιμές
        @if($dueCount)<span class="count" title="Υπενθυμίσεις ΚΤΕΟ / ασφάλειας / σέρβις" style="background:var(--warn)">{{ $dueCount }}</span>@endif
      </a>
      <a href="{{ route('admin.stats') }}" class="{{ request()->routeIs('admin.stats*') ? 'on' : '' }}">
        <svg class="icon" viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg>Στατιστικά
      </a>
      <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'on' : '' }}">
        <svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/></svg>Ρυθμίσεις
      </a>
      <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'on' : '' }}">
        <svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>Χρήστες
      </a>
      @endcan
    </nav>
    <div class="me">
      <span><b>{{ auth()->user()->name }}</b>{{ auth()->user()->isAdmin() ? 'Διαχειριστής' : 'Υπάλληλος' }}</span>
      <a class="btn-link" href="{{ route('admin.account.edit') }}">Ο λογαριασμός μου</a>
      <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-ghost btn-sm" type="submit">Αποσύνδεση</button></form>
    </div>
  </aside>
  <main class="main">
    @if(session('status'))<div class="flash ok" role="status">{{ session('status') }}</div>@endif
    @if($errors->any())
      <div class="flash err" role="alert">Δεν αποθηκεύτηκε. Διορθώστε τα παρακάτω:
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
  </main>
</div>
</body>
</html>
