<!doctype html>
<html lang="el">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Σύνδεση · Vision Admin</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=1">
</head>
<body>
<div class="login-wrap">
  <form class="login" method="post" action="{{ route('admin.login.attempt') }}">
    @csrf
    <img src="{{ asset('images/logo.png') }}" alt="Vision">
    <h1>Σύνδεση στο admin</h1>
    @if($errors->any())<div class="flash err" role="alert">{{ $errors->first() }}</div>@endif
    <div class="field"><label class="lbl" for="email">Email</label>
      <input class="control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus></div>
    <div class="field"><label class="lbl" for="password">Κωδικός</label>
      <input class="control" id="password" name="password" type="password" autocomplete="current-password" required></div>
    <label class="check"><input type="checkbox" name="remember" value="1"> Να με θυμάσαι σε αυτή τη συσκευή</label>
    <button class="btn btn-primary" type="submit">Σύνδεση</button>
  </form>
</div>
</body>
</html>
