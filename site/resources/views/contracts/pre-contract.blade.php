@php
  $eur = fn ($n) => $n === null ? '—' : number_format((float) $n, 2, ',', '.').' €';
  $when = fn ($d) => $d->locale('el')->isoFormat('dddd D MMMM YYYY, HH:mm');
  $blank = '<span class="blank"></span>';
  $paid = $b->paidTotal();
  $logo = $printable ? asset('images/logo.png') : public_path('images/logo.png');
@endphp
<!doctype html>
<html lang="el">
<head>
<meta charset="utf-8">
<title>Προσυμβόλαιο {{ $b->reference }}</title>
<style>
  @page { margin: 18mm 16mm; }
  * { box-sizing: border-box; }
  body { font-family: "DejaVu Sans", Arial, sans-serif; font-size: 10.5px; color: #1b1c1e; line-height: 1.45; margin: 0; }
  .sheet { max-width: 800px; margin: 0 auto; }
  .head { width: 100%; border-collapse: collapse; border-bottom: 3px solid #FBC601; margin-bottom: 14px; }
  .head td { vertical-align: middle; padding-bottom: 10px; }
  .logo-box { background: #0a0a0b; padding: 8px 12px; display: inline-block; }
  .logo-box img { height: 30px; }
  .head .meta { text-align: right; font-size: 10px; color: #444; }
  h1 { font-size: 17px; margin: 0 0 2px; letter-spacing: .02em; }
  h2 { font-size: 11px; text-transform: uppercase; letter-spacing: .08em; margin: 16px 0 6px; color: #5a4700; border-bottom: 1px solid #ddd; padding-bottom: 3px; }
  table.kv { width: 100%; border-collapse: collapse; }
  table.kv td { padding: 4px 6px 4px 0; vertical-align: top; border-bottom: 1px solid #eee; }
  table.kv td.k { width: 30%; color: #666; }
  .cols { width: 100%; border-collapse: collapse; }
  .cols > tbody > tr > td { width: 50%; vertical-align: top; padding-right: 12px; }
  .money { width: 100%; border-collapse: collapse; margin-top: 4px; }
  .money td { padding: 5px 6px; border-bottom: 1px solid #eee; }
  .money td.r { text-align: right; white-space: nowrap; }
  .money tr.total td { font-weight: bold; border-top: 2px solid #1b1c1e; }
  .money tr.due td { font-weight: bold; background: #fff6cc; font-size: 12px; }
  .blank { display: inline-block; min-width: 160px; border-bottom: 1px dotted #888; height: 12px; }
  .terms { font-size: 9px; color: #333; line-height: 1.4; }
  .terms h2 { font-size: 10px; margin: 8px 0 3px; color: #111; border: 0; padding: 0; text-transform: none; letter-spacing: 0; }
  .terms p { margin: 0 0 4px; }
  .terms ul { margin: 0 0 4px; padding-left: 14px; }
  .terms li { margin: 0 0 2px; }
  .sign { width: 100%; border-collapse: collapse; margin-top: 26px; }
  .sign td { width: 50%; padding-top: 34px; text-align: center; font-size: 10px; color: #444; }
  .sign span { display: block; border-top: 1px solid #1b1c1e; margin: 0 18px; padding-top: 4px; }
  .note { background: #f5f5f2; padding: 8px 10px; font-size: 10px; margin-top: 10px; }
  .toolbar { display: none; }
  @if($printable)
  @media screen {
    body { background: #e9e9e4; padding: 24px 12px; font-size: 13px; }
    .sheet { background: #fff; padding: 36px 40px; box-shadow: 0 6px 30px rgba(0,0,0,.12); }
    .toolbar { display: flex; gap: 8px; justify-content: center; margin-bottom: 14px; font-family: system-ui, sans-serif; }
    .toolbar a, .toolbar button { background: #0a0a0b; color: #FBC601; border: 0; border-radius: 6px; padding: 8px 14px; font-weight: 700; font-size: 13px; text-decoration: none; cursor: pointer; }
  }
  @media print { body { background: #fff; padding: 0; font-size: 10.5px; } .sheet { box-shadow: none; padding: 0; } .toolbar { display: none !important; } }
  @endif
</style>
</head>
<body>
@if($printable)
<div class="toolbar"><button type="button" onclick="window.print()">Εκτύπωση</button><a href="{{ route('admin.bookings.contract.pdf', $b) }}">Λήψη PDF</a><a href="{{ route('admin.bookings.show', $b) }}">← Πίσω στην κράτηση</a></div>
@endif
<div class="sheet">
  <table class="head"><tr>
    <td><span class="logo-box"><img src="{{ $logo }}" alt="Vision"></span></td>
    <td class="meta"><b>{{ $s['business_name'] ?? 'Vision Car Rentals' }}</b><br>{{ $s['address'] ?? '' }}<br>{{ $s['phone'] ?? '' }} · {{ $s['email'] ?? '' }}</td>
  </tr></table>

  <h1>ΠΡΟΣΥΜΒΟΛΑΙΟ ΕΝΟΙΚΙΑΣΗΣ · {{ $b->reference }}</h1>
  <div style="color:#666">Ημερομηνία έκδοσης {{ now()->format('d/m/Y') }}@if($b->confirmed_at) · Επιβεβαίωση κράτησης {{ $b->confirmed_at->format('d/m/Y') }}@endif</div>

  <table class="cols"><tr>
    <td>
      <h2>Μισθωτής / κύριος οδηγός</h2>
      <table class="kv">
        <tr><td class="k">Ονοματεπώνυμο</td><td><b>{{ $c->full_name }}</b></td></tr>
        <tr><td class="k">Ημ. γέννησης</td><td>{!! $c->date_of_birth ? e($c->date_of_birth->format('d/m/Y')) : $blank !!}</td></tr>
        <tr><td class="k">Ταυτότητα / διαβατήριο</td><td>{!! $c->id_number ? e($c->id_number) : $blank !!}</td></tr>
        <tr><td class="k">Αρ. διπλώματος</td><td>{!! $c->licence_number ? e($c->licence_number.($c->licence_country ? ' ('.$c->licence_country.')' : '')) : $blank !!}</td></tr>
        <tr><td class="k">Λήξη διπλώματος</td><td>{!! $c->licence_expires_on ? e($c->licence_expires_on->format('d/m/Y')) : $blank !!}</td></tr>
        <tr><td class="k">Διεύθυνση</td><td>{!! $c->address ? e($c->address) : $blank !!}</td></tr>
        <tr><td class="k">Χώρα</td><td>{{ $c->country ?: '—' }}</td></tr>
        <tr><td class="k">Κινητό</td><td>{{ trim($c->phone_prefix.' '.$c->phone) ?: '—' }}</td></tr>
        <tr><td class="k">Email</td><td>{{ $c->email ?: '—' }}</td></tr>
      </table>
    </td>
    <td>
      <h2>Όχημα &amp; ενοικίαση</h2>
      <table class="kv">
        <tr><td class="k">Όχημα</td><td><b>{{ $b->vehicle->name }}</b>@if($b->vehicle->label_el)<br><span style="color:#666">{{ $b->vehicle->label_el }}</span>@endif</td></tr>
        <tr><td class="k">Πινακίδα</td><td>{!! $blank !!}</td></tr>
        <tr><td class="k">Παραλαβή</td><td>{{ $when($b->pickup_at) }}<br>{{ $b->placeLabel('pickup') }}</td></tr>
        <tr><td class="k">Επιστροφή</td><td>{{ $when($b->return_at) }}<br>{{ $b->placeLabel('return') }}</td></tr>
        <tr><td class="k">Διάρκεια</td><td>{{ $b->days }} {{ $b->days == 1 ? 'ημέρα' : 'ημέρες' }}</td></tr>
        @if($b->travel_ref)<tr><td class="k">Πτήση / πλοίο</td><td>{{ $b->travel_ref }}</td></tr>@endif
        <tr><td class="k">Χιλιόμετρα παραλαβής</td><td>{!! $blank !!}</td></tr>
        <tr><td class="k">Καύσιμο παραλαβής</td><td>{!! $blank !!}</td></tr>
      </table>
    </td>
  </tr></table>

  <h2>Χρεώσεις</h2>
  <table class="money">
    <tr><td>Ενοικίαση {{ $b->vehicle->name }}, {{ $b->days }} {{ $b->days == 1 ? 'ημέρα' : 'ημέρες' }}</td><td class="r"></td></tr>
    @foreach($b->extras as $x)
      <tr><td>{{ $x->quantity > 1 ? $x->quantity.' × ' : '' }}{{ $x->extra->name_el }}</td><td class="r">{{ $x->line_total === null ? 'κατόπιν συμφωνίας' : ((float) $x->line_total == 0 ? 'δωρεάν' : $eur($x->line_total)) }}</td></tr>
    @endforeach
    <tr class="total"><td>Συνολικό ποσό (με ΦΠΑ)</td><td class="r">{{ $eur($b->total()) }}</td></tr>
    @foreach($b->payments->where('status', 'paid') as $p)
      <tr><td>{{ \App\Models\Payment::KINDS[$p->kind] ?? 'Πληρωμή' }} · {{ $p->paid_at?->format('d/m/Y') }} · {{ \App\Models\Payment::METHODS[$p->method] ?? '' }}</td><td class="r">− {{ $eur($p->amount) }}</td></tr>
    @endforeach
    <tr class="due"><td>Υπόλοιπο προς εξόφληση στην παραλαβή</td><td class="r">{{ $eur($b->balance()) }}</td></tr>
  </table>
  @if($b->customer_notes)<div class="note"><b>Σχόλια:</b> {{ $b->customer_notes }}</div>@endif
  <div class="note">Κατά την παραλαβή απαιτούνται: δίπλωμα οδήγησης σε ισχύ, ταυτότητα ή διαβατήριο και πρόσφατος λογαριασμός ρεύματος, νερού ή τηλεφώνου στο όνομα του κύριου οδηγού, ως απόδειξη της μόνιμης κατοικίας του. Δεν απαιτείται πιστωτική κάρτα ούτε εγγύηση. Τυχόν πρόσθετοι οδηγοί πρέπει να είναι παρόντες με το δίπλωμά τους.</div>

  <h2>Όροι &amp; προϋποθέσεις</h2>
  @if($b->terms_accepted_at)<div class="note">Ο μισθωτής αποδέχτηκε ηλεκτρονικά τους παρακάτω όρους με την κράτηση, στις {{ $b->terms_accepted_at->timezone(config('app.timezone'))->format('d/m/Y H:i') }}.</div>@endif
  <div class="terms">{!! \App\Support\Terms::html($terms) !!}</div>

  <p class="note" style="margin-top:14px"><b>Με την υπογραφή του, ο μισθωτής δηλώνει ότι διάβασε, κατανόησε και αποδέχεται όλους τους παραπάνω όρους και προϋποθέσεις, ότι τα στοιχεία που έδωσε είναι αληθή και ότι παρέλαβε το όχημα στην κατάσταση που περιγράφεται στο μισθωτήριο.</b></p>
  <table class="sign"><tr>
    <td><span>Ο μισθωτής · {{ $c->full_name }}</span></td>
    <td><span>Για τη Vision</span></td>
  </tr></table>
</div>
</body>
</html>
