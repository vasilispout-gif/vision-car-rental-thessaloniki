@extends('emails.layout')
@section('title', 'Προκαταβολή κράτησης')
@section('preheader', "Προκαταβολή ".number_format((float) $b->deposit_amount, 2, ',', '.')." € για την κράτηση {$b->reference}")
@section('content')
@php $eur = fn ($n) => number_format((float) $n, 2, ',', '.').' €'; @endphp
<p style="margin:0 0 6px;font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#8a6d00">Προκράτηση {{ $b->reference }}</p>
<h1 style="margin:0 0 14px;font-size:24px;line-height:1.25">Το όχημά σας είναι διαθέσιμο, {{ $b->customer->first_name }}.</h1>
<p style="margin:0 0 14px">Για να κλειδώσει η κράτησή σας, χρειάζεται μια προκαταβολή. Μόλις τη λάβουμε, θα σας στείλουμε την επιβεβαίωση με το προσυμβόλαιο. Το υπόλοιπο το εξοφλείτε κατά την παραλαβή.</p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fff8da;border-radius:8px;margin:0 0 18px"><tr><td style="padding:16px 18px">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px">
    <tr><td style="padding:3px 0;color:#6b6f73">Συνολικό ποσό</td><td style="padding:3px 0;text-align:right">{{ $eur($b->total()) }}</td></tr>
    <tr><td style="padding:3px 0;font-weight:700">Προκαταβολή τώρα</td><td style="padding:3px 0;text-align:right;font-weight:700;font-size:20px">{{ $eur($b->deposit_amount) }}</td></tr>
    <tr><td style="padding:3px 0;color:#6b6f73">Υπόλοιπο στην παραλαβή</td><td style="padding:3px 0;text-align:right">{{ $eur($b->total() - $b->deposit_amount) }}</td></tr>
  </table>
</td></tr></table>
<p style="margin:0 0 6px"><b>Πώς πληρώνετε</b></p>
<p style="margin:0 0 18px">{!! nl2br(e($s['deposit_instructions'] ?? 'Θα σας στείλουμε σύντομα ασφαλές link πληρωμής μέσω Viva Wallet. Μπορείτε επίσης να μας καλέσετε για πληρωμή με κάρτα.')) !!}</p>
@include('emails._details')
<p style="margin:0 0 6px">Για οποιαδήποτε ερώτηση, απαντήστε σε αυτό το email και αναφέρετε τον κωδικό <b>{{ $b->reference }}</b>.</p>
@endsection
