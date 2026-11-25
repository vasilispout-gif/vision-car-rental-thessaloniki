@extends('emails.layout')
@section('title', 'Λάβαμε την κράτησή σας')
@section('preheader', "Κωδικός {$b->reference}. Θα σας στείλουμε σύντομα το link πληρωμής.")
@section('content')
<p style="margin:0 0 6px;font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#8a6d00">Κωδικός κράτησης {{ $b->reference }}</p>
<h1 style="margin:0 0 14px;font-size:24px;line-height:1.25">Ευχαριστούμε, {{ $b->customer->first_name }}.</h1>
<p style="margin:0 0 14px">Λάβαμε την κράτησή σας. Ελέγχουμε τη διαθεσιμότητα και σύντομα θα λάβετε νέο email με {{ $b->estimated_total === null ? 'την τελική τιμή και ' : '' }}ένα ασφαλές link πληρωμής μέσω Viva Wallet. Δεν χρειάζεται να κάνετε τίποτα μέχρι τότε.</p>
@include('emails._details')
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fff8da;border-radius:8px;margin:0 0 18px"><tr><td style="padding:14px 16px;font-size:14px;line-height:1.55">
  <b>Τι ακολουθεί</b><br>
  1. Σας στέλνουμε email με το ποσό και το link πληρωμής.<br>
  2. Πληρώνετε με κάρτα, Apple Pay ή Google Pay και η κράτηση οριστικοποιείται.<br>
  3. Σας παραδίδουμε το όχημα {{ $b->pickupLocation?->is_custom ? 'στην τοποθεσία σας' : 'στο σημείο που επιλέξατε' }}.
</td></tr></table>
<p style="margin:0 0 18px">Για οποιαδήποτε αλλαγή, απαντήστε σε αυτό το email ή καλέστε μας. Αναφέρετε τον κωδικό <b>{{ $b->reference }}</b>.</p>
<p style="margin:0 0 6px">Τα λέμε στη Μύκονο,<br><b>Η ομάδα της Vision</b></p>
@endsection
