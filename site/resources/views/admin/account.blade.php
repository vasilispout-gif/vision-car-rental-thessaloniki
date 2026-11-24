@extends('admin.layout')
@section('title', 'Ο λογαριασμός μου')
@section('content')
<div class="top"><h1>Ο λογαριασμός μου</h1></div>
<form class="card" method="post" action="{{ route('admin.account.update') }}" style="max-width:640px">
  @csrf @method('put')
  <div class="card-head"><h2>Στοιχεία &amp; κωδικός</h2></div>
  <div class="card-body form-grid">
    <div class="field"><label class="lbl" for="a-name">Όνομα</label><input class="control" id="a-name" name="name" value="{{ old('name', $user->name) }}" required></div>
    <div class="field"><label class="lbl" for="a-email">Email</label><input class="control" id="a-email" name="email" type="email" value="{{ old('email', $user->email) }}" required></div>
    <div class="field"><label class="lbl" for="a-new">Νέος κωδικός</label><input class="control" id="a-new" name="password" type="password" autocomplete="new-password"><span class="hint">Αφήστε κενό για να μην αλλάξει. Τουλάχιστον 10 χαρακτήρες, με γράμματα και αριθμούς.</span></div>
    <div class="field"><label class="lbl" for="a-new2">Επανάληψη νέου κωδικού</label><input class="control" id="a-new2" name="password_confirmation" type="password" autocomplete="new-password"></div>
    <div class="field full"><label class="lbl" for="a-cur">Τρέχων κωδικός (για επιβεβαίωση)</label><input class="control" id="a-cur" name="current_password" type="password" autocomplete="current-password" required></div>
    <div class="full"><button class="btn btn-primary" type="submit">Αποθήκευση</button></div>
  </div>
</form>
@endsection
