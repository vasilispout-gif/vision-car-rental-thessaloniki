@php
  $row = 'padding:9px 0;border-bottom:1px solid #ececea;vertical-align:top';
  $lbl = $row.';color:#6b6f73;width:130px;font-size:14px';
  $when = fn ($d) => $d->locale('el')->isoFormat('dddd D MMMM YYYY, HH:mm');
@endphp
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;margin:6px 0 18px">
  <tr><td style="{{ $lbl }}">Όχημα</td><td style="{{ $row }}"><b>{{ $b->vehicle->name }}</b>@if($b->vehicle->label_el)<br><span style="color:#6b6f73;font-size:13px">{{ $b->vehicle->label_el }}</span>@endif</td></tr>
  <tr><td style="{{ $lbl }}">Παραλαβή</td><td style="{{ $row }}">{{ $when($b->pickup_at) }}<br><span style="color:#6b6f73">{{ $b->placeLabel('pickup') }}</span></td></tr>
  <tr><td style="{{ $lbl }}">Επιστροφή</td><td style="{{ $row }}">{{ $when($b->return_at) }}<br><span style="color:#6b6f73">{{ $b->placeLabel('return') }}</span></td></tr>
  <tr><td style="{{ $lbl }}">Διάρκεια</td><td style="{{ $row }}">{{ $b->days }} {{ $b->days === 1 ? 'ημέρα' : 'ημέρες' }}</td></tr>
  @if($b->travel_ref)<tr><td style="{{ $lbl }}">Πτήση / πλοίο</td><td style="{{ $row }}">{{ $b->travel_ref }}</td></tr>@endif
  @if($b->extras->isNotEmpty())
  <tr><td style="{{ $lbl }}">Πρόσθετα</td><td style="{{ $row }}">
    @foreach($b->extras as $x){{ $x->quantity > 1 ? $x->quantity.' × ' : '' }}{{ $x->extra->name_el }}<span style="color:#6b6f73"> · {{ $x->line_total === null ? 'κατόπιν αιτήματος' : ((float) $x->line_total == 0 ? 'δωρεάν' : number_format($x->line_total, 2, ',', '.').' €') }}</span>@if(!$loop->last)<br>@endif @endforeach
  </td></tr>
  @endif
  @if($b->customer_notes)<tr><td style="{{ $lbl }}">Σχόλια</td><td style="{{ $row }}">{!! nl2br(e($b->customer_notes)) !!}</td></tr>@endif
  <tr><td style="{{ $lbl }};border-bottom:0">{{ $b->estimated_total === null ? 'Τιμή' : 'Εκτίμηση' }}</td><td style="{{ $row }};border-bottom:0">
    @if($b->estimated_total === null)<b>Κατόπιν αιτήματος</b>@else<b style="font-size:18px">{{ number_format($b->estimated_total, 2, ',', '.') }} €</b> <span style="color:#6b6f73;font-size:13px">{{ (\App\Models\Setting::get('prices_plus_vat') === '1') ? '+ ΦΠΑ' : 'με ΦΠΑ' }}</span>@endif
  </td></tr>
</table>
