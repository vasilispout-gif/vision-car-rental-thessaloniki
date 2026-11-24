@extends('admin.layout')
@section('title', 'Χρήστες')
@section('content')
<div class="top"><h1>Χρήστες</h1></div>
<section class="card">
  <div class="card-head"><h2>Λογαριασμοί admin</h2><span class="hint">Ο «Διαχειριστής» βλέπει τα πάντα. Ο «Υπάλληλος» μόνο κρατήσεις και πελάτες.</span></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Όνομα</th><th>Email</th><th>Ρόλος</th><th>Ενεργός</th><th>Τελευταία είσοδος</th><th></th></tr></thead>
    <tbody>@foreach($users as $u)
      <tr>
        <td><b>{{ $u->name }}</b>@if($u->is(auth()->user())) <span class="muted">(εσείς)</span>@endif</td>
        <td>{{ $u->email }}</td>
        <td><select form="usr-{{ $u->id }}" class="control" name="role" aria-label="Ρόλος"><option value="admin" @selected($u->role === 'admin')>Διαχειριστής</option><option value="staff" @selected($u->role === 'staff')>Υπάλληλος</option></select></td>
        <td><input form="usr-{{ $u->id }}" type="hidden" name="is_active" value="0"><label class="switch"><input form="usr-{{ $u->id }}" type="checkbox" name="is_active" value="1" @checked($u->is_active) aria-label="Ενεργός"><span></span></label></td>
        <td class="num">{{ $u->last_login_at?->format('d/m/Y H:i') ?? '—' }}</td>
        <td><form id="usr-{{ $u->id }}" method="post" action="{{ route('admin.users.update', $u) }}">@csrf @method('put')<button class="btn btn-ghost btn-sm" type="submit">Αποθήκευση</button></form></td>
      </tr>
    @endforeach</tbody></table></div>
</section>
<form class="card" method="post" action="{{ route('admin.users.store') }}">
  @csrf
  <div class="card-head"><h2>Νέος χρήστης</h2></div>
  <div class="card-body form-grid">
    <div class="field"><label class="lbl" for="u-name">Όνομα</label><input class="control" id="u-name" name="name" value="{{ old('name') }}" required></div>
    <div class="field"><label class="lbl" for="u-email">Email</label><input class="control" id="u-email" name="email" type="email" value="{{ old('email') }}" required></div>
    <div class="field"><label class="lbl" for="u-role">Ρόλος</label><select class="control" id="u-role" name="role"><option value="staff">Υπάλληλος</option><option value="admin">Διαχειριστής</option></select></div>
    <div class="field"><label class="lbl" for="u-pass">Αρχικός κωδικός</label><input class="control" id="u-pass" name="password" type="text" autocomplete="new-password" required><span class="hint">Τουλάχιστον 10 χαρακτήρες, με γράμματα και αριθμούς.</span></div>
    <div class="full"><button class="btn btn-primary" type="submit">Δημιουργία χρήστη</button></div>
  </div>
</form>
@endsection
