@extends('admin.layout')
@section('title', $category->name_el)
@section('content')
<div class="top"><div><a class="crumb" href="{{ route('admin.categories.index') }}">← Κατηγορίες</a><h1>{{ $category->name_el }}</h1></div>
  <a class="btn btn-ghost" href="{{ $category->url() }}" target="_blank" rel="noopener">Δείτε τη σελίδα ↗</a></div>
<form method="post" action="{{ route('admin.categories.update', $category) }}" class="card">
  @csrf @method('put')
  <div class="card-head"><h2>Κείμενα σελίδας · {{ parse_url($category->url(), PHP_URL_PATH) }}</h2><span class="hint">{{ $category->vehicles_count }} οχήματα σε αυτή την κατηγορία</span></div>
  <div class="card-body form-grid" style="grid-template-columns:1fr;max-width:820px">
    <div class="field"><label class="lbl" for="name_el">Όνομα (στα φίλτρα και στο μενού)</label>
      <input class="control" id="name_el" name="name_el" value="{{ old('name_el', $category->name_el) }}" maxlength="80" required></div>
    <div class="field"><label class="lbl" for="h1_el">Κύριος τίτλος της σελίδας (H1)</label>
      <input class="control" id="h1_el" name="h1_el" value="{{ old('h1_el', $category->h1_el) }}" maxlength="120">
      <span class="hint">Βάλτε τη φράση που ψάχνουν οι πελάτες, π.χ. «Ενοικίαση οικογενειακού αυτοκινήτου στη Θεσσαλονίκη».</span></div>
    <div class="field"><label class="lbl" for="meta_title_el">Τίτλος στα αποτελέσματα του Google</label>
      <input class="control" id="meta_title_el" name="meta_title_el" value="{{ old('meta_title_el', $category->meta_title_el) }}" maxlength="120" data-count="60">
      <span class="hint" data-counter-for="meta_title_el"></span></div>
    <div class="field"><label class="lbl" for="meta_description_el">Περιγραφή στα αποτελέσματα του Google</label>
      <textarea class="control" id="meta_description_el" name="meta_description_el" rows="3" maxlength="200" data-count="155">{{ old('meta_description_el', $category->meta_description_el) }}</textarea>
      <span class="hint" data-counter-for="meta_description_el"></span></div>
    <div class="field"><label class="lbl" for="intro_el">Κείμενο της σελίδας</label>
      <textarea class="control" id="intro_el" name="intro_el" rows="10" maxlength="6000">{{ old('intro_el', $category->intro_el) }}</textarea>
      <span class="hint">Αφήστε μια κενή γραμμή ανάμεσα στις παραγράφους. Η πρώτη παράγραφος εμφανίζεται μεγαλύτερη, κάτω από τον τίτλο.</span></div>
    <div><button class="btn btn-primary" type="submit">Αποθήκευση</button></div>
  </div>
</form>
<script>
document.querySelectorAll('[data-count]').forEach(function (el) {
  var out = document.querySelector('[data-counter-for="' + el.id + '"]'), max = +el.dataset.count;
  function upd() { var n = el.value.length; out.textContent = n + ' χαρακτήρες' + (n > max ? ' · το Google θα κόψει ό,τι είναι μετά τους ~' + max : ''); out.style.color = n > max ? 'var(--bad)' : ''; }
  el.addEventListener('input', upd); upd();
});
</script>
@endsection
