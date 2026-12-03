@extends('emails.layout')
@section('title', 'Λάβαμε την προκράτησή σας')
@section('preheader', "Κωδικός {$b->reference}. Θα σας στείλουμε σύντομα την προκαταβολή.")
@section('content')
<p style="margin:0 0 6px;font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#8a6d00">Κωδικός προκράτησης {{ $b->reference }}</p>
<h1 style="margin:0 0 14px;font-size:24px;line-height:1.25">Ευχαριστούμε, {{ $b->customer->first_name }}.</h1>
<p style="margin:0 0 14px">Λάβαμε την προκράτησή σας και κρατάμε το όχημα για εσάς. Σύντομα θα λάβετε νέο email με {{ $b->estimated_total === null ? 'την τελική τιμή και ' : '' }}την προκαταβολή που χρειάζεται για να επιβεβαιωθεί η κράτηση. Το υπόλοιπο εξοφλείται στην παραλαβή.</p>
@include('emails._details')
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fff8da;border-radius:8px;margin:0 0 18px"><tr><td style="padding:14px 16px;font-size:14px;line-height:1.55">
  <b>Τι ακολουθεί</b><br>
  1. Σας στέλνουμε email με το ποσό της προκαταβολής.<br>
  2. Πληρώνετε την προκαταβολή και λαμβάνετε την επιβεβαίωση με το προσυμβόλαιο.<br>
  3. Εξοφλείτε το υπόλοιπο και σας παραδίδουμε το όχημα {{ $b->pickupLocation?->is_custom ? 'στην τοποθεσία σας' : 'στο σημείο που επιλέξατε' }}.<br><br>
  <b>Φέρτε μαζί σας στην παραλαβή:</b> δίπλωμα οδήγησης, ταυτότητα ή διαβατήριο και πρόσφατο λογαριασμό ρεύματος, νερού ή τηλεφώνου με τη διεύθυνση μόνιμης κατοικίας σας. Πιστωτική κάρτα δεν χρειάζεται.
</td></tr></table>
<p style="margin:0 0 18px">Για οποιαδήποτε αλλαγή, απαντήστε σε αυτό το email ή καλέστε μας. Αναφέρετε τον κωδικό <b>{{ $b->reference }}</b>.</p>
<p style="margin:0 0 6px">Τα λέμε στη Θεσσαλονίκη,<br><b>Η ομάδα της Vision</b></p>
@endsection
