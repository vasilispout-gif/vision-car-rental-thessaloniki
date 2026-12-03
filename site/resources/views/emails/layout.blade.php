<!doctype html>
<html lang="el">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<title>@yield('title')</title>
</head>
<body style="margin:0;padding:0;background:#f2f2ef;font-family:-apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1b1c1e;-webkit-text-size-adjust:100%">
@hasSection('preheader')<div style="display:none;max-height:0;overflow:hidden;opacity:0">@yield('preheader')</div>@endif
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f2f2ef">
  <tr><td align="center" style="padding:24px 12px">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden">
      <tr><td style="background:#0a0a0b;padding:22px 28px;border-bottom:4px solid #fbc601">
        <img src="{{ asset('images/logo.png') }}" alt="Vision Thessaloniki" height="36" style="display:block;height:36px;width:auto;border:0">
      </td></tr>
      <tr><td style="padding:28px 28px 8px;font-size:15px;line-height:1.6">
        @yield('content')
      </td></tr>
      <tr><td style="padding:20px 28px 26px;font-size:13px;line-height:1.6;color:#6b6f73;border-top:1px solid #ececea">
        <b style="color:#1b1c1e">{{ $s['business_name'] ?? 'Vision Car Rentals' }}</b><br>
        {{ $s['address'] ?? 'Θεσσαλονίκη' }}<br>
        <a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone'] ?? '') }}" style="color:#1b1c1e">{{ $s['phone'] ?? '' }}</a>
        @if(!empty($s['phone2'])) · <a href="tel:{{ preg_replace('/[^\d+]/', '', $s['phone2']) }}" style="color:#1b1c1e">{{ $s['phone2'] }}</a>@endif
        @if(!empty($s['whatsapp'])) · <a href="https://api.whatsapp.com/send?phone={{ $s['whatsapp'] }}" style="color:#1b1c1e">WhatsApp</a>@endif
        @if(!empty($s['email'])) · <a href="mailto:{{ $s['email'] }}" style="color:#1b1c1e">{{ $s['email'] }}</a>@endif
      </td></tr>
    </table>
  </td></tr>
</table>
</body>
</html>
