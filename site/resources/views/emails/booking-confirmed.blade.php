@extends('emails.layout')
@section('title', 'Η κράτησή σας επιβεβαιώθηκε')
@section('preheader', "Η κράτηση {$b->reference} επιβεβαιώθηκε. Το προσυμβόλαιο είναι συνημμένο.")
@section('content')
@php $eur = fn ($n) => number_format((float) $n, 2, ',', '.').' €'; @endphp
<p style="margin:0 0 6px;font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#1b7a43">Κράτηση επιβεβαιωμένη · {{ $b->reference }}</p>
<h1 style="margin:0 0 14px;font-size:24px;line-height:1.25">Σας περιμένουμε, {{ $b->customer->first_name }}.</h1>
<p style="margin:0 0 14px">Λάβαμε την προκαταβολή σας και η κράτηση είναι πλέον επιβεβαιωμένη. Θα βρείτε συνημμένο το <b>προσυμβόλαιο</b> με όλα τα στοιχεία και τους όρους. Θα το υπογράψουμε μαζί κατά την παραλαβή.</p>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef8f1;border-radius:8px;margin:0 0 18px"><tr><td style="padding:14px 18px;font-size:15px">
  Πληρώσατε <b>{{ $eur($b->paidTotal()) }}</b> · Υπόλοιπο στην παραλαβή <b>{{ $eur($b->balance()) }}</b>
</td></tr></table>
@include('emails._details')
<p style="margin:0 0 6px"><b>Στην παραλαβή φέρτε</b></p>
<p style="margin:0 0 18px">Δίπλωμα οδήγησης σε ισχύ και ταυτότητα ή διαβατήριο του οδηγού.</p>
<p style="margin:0 0 6px">Τα λέμε στη Θεσσαλονίκη,<br><b>Η ομάδα της Vision</b></p>
@endsection
