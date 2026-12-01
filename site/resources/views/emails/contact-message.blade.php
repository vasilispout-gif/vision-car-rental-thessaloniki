@extends('emails.layout')
@section('title', 'Μήνυμα από το site')
@section('preheader', $m['name'].' · '.$m['phone'])
@section('content')
<p style="margin:0 0 6px;font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#8a6d00">Μήνυμα από τη φόρμα επικοινωνίας</p>
<h1 style="margin:0 0 16px;font-size:24px;line-height:1.25">{{ $m['name'] }}</h1>
<table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 16px;font-size:15px;line-height:1.6">
  <tr><td style="padding:2px 14px 2px 0;color:#666">Κινητό</td><td><a href="tel:{{ preg_replace('/[^\d+]/', '', $m['phone']) }}" style="color:#1b1c1e"><b>{{ $m['phone'] }}</b></a>
    · <a href="https://api.whatsapp.com/send?phone={{ preg_replace('/\D/', '', $m['phone']) }}" style="color:#1b1c1e">WhatsApp</a></td></tr>
  @if(! empty($m['email']))<tr><td style="padding:2px 14px 2px 0;color:#666">Email</td><td><a href="mailto:{{ $m['email'] }}" style="color:#1b1c1e">{{ $m['email'] }}</a></td></tr>@endif
</table>
<div style="background:#f5f5f2;border-radius:8px;padding:14px 16px;font-size:15px;line-height:1.6;white-space:pre-line">{{ $m['message'] }}</div>
<p style="margin:16px 0 0;font-size:13px;color:#666">Πατήστε «Απάντηση» για να απαντήσετε στον αποστολέα{{ empty($m['email']) ? ' (δεν έδωσε email: απαντήστε στο κινητό)' : '' }}.</p>
@endsection
