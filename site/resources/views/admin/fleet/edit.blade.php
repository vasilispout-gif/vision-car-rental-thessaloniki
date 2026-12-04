@extends('admin.layout')
@section('title', $vehicle->exists ? $vehicle->name : 'Νέο όχημα')
@section('content')
<div class="top"><div><a class="crumb" href="{{ route('admin.fleet.index') }}">← Στόλος</a><h1>{{ $vehicle->exists ? $vehicle->name : 'Νέο όχημα' }}</h1></div></div>

<form class="card" method="post" action="{{ $vehicle->exists ? route('admin.fleet.update', $vehicle) : route('admin.fleet.store') }}">
  @csrf @if($vehicle->exists) @method('put') @endif
  <div class="card-head"><h2>Στοιχεία</h2>
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $vehicle->is_active))> Εμφανίζεται στο site</label></div>
  <div class="card-body form-grid">
    <div class="field"><label class="lbl" for="name">Μοντέλο</label><input class="control" id="name" name="name" value="{{ old('name', $vehicle->name) }}" required></div>
    <div class="field"><label class="lbl" for="type">Τύπος</label><select class="control" id="type" name="type">
      @foreach(\App\Models\Vehicle::TYPES as $k => $l)<option value="{{ $k }}" @selected(old('type', $vehicle->type) === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="field"><label class="lbl" for="label_el">Ετικέτα (ελληνικά)</label><input class="control" id="label_el" name="label_el" value="{{ old('label_el', $vehicle->label_el) }}" placeholder="π.χ. Οικογενειακό"></div>
    <div class="field"><label class="lbl" for="label_en">Ετικέτα (αγγλικά)</label><input class="control" id="label_en" name="label_en" value="{{ old('label_en', $vehicle->label_en) }}"></div>
    <div class="field"><label class="lbl" for="daily_rate">Τιμή / ημέρα (€)</label><input class="control num" id="daily_rate" name="daily_rate" type="number" step="0.01" min="1" value="{{ old('daily_rate', $vehicle->daily_rate) }}" placeholder="κενό = κατόπιν αιτήματος"></div>
    <div class="field"><label class="lbl" for="units">Τεμάχια στον στόλο</label><input class="control num" id="units" name="units" type="number" min="1" value="{{ old('units', $vehicle->units ?? 1) }}" required @if($vehicle->exists && $vehicle->unitsList->isNotEmpty()) readonly title="Μετράει αυτόματα τα ενεργά αυτοκίνητα παρακάτω" @endif></div>
    <div class="field"><label class="lbl" for="seats">Θέσεις</label><input class="control num" id="seats" name="seats" type="number" min="1" value="{{ old('seats', $vehicle->seats) }}" required></div>
    <div class="field"><label class="lbl" for="doors">Πόρτες</label><input class="control num" id="doors" name="doors" type="number" min="1" value="{{ old('doors', $vehicle->doors) }}"></div>
    <div class="field"><label class="lbl" for="bags">Βαλίτσες</label><input class="control num" id="bags" name="bags" type="number" min="0" value="{{ old('bags', $vehicle->bags) }}"></div>
    <div class="field"><label class="lbl" for="transmission">Κιβώτιο</label><select class="control" id="transmission" name="transmission">
      <option value="">—</option><option value="A" @selected(old('transmission', $vehicle->transmission) === 'A')>Αυτόματο</option><option value="M" @selected(old('transmission', $vehicle->transmission) === 'M')>Χειροκίνητο</option></select></div>
    <div class="field"><label class="lbl" for="fuel">Καύσιμο</label><input class="control" id="fuel" name="fuel" value="{{ old('fuel', $vehicle->fuel) }}" placeholder="π.χ. Βενζίνη"></div>
    <div class="field"><label class="lbl" for="licence">Δίπλωμα</label><input class="control" id="licence" name="licence" value="{{ old('licence', $vehicle->licence) }}" placeholder="π.χ. B ή A1"></div>
    <div class="field"><label class="lbl" for="sort_order">Σειρά εμφάνισης</label><input class="control num" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $vehicle->sort_order) }}"><span class="hint">Μικρότερος αριθμός = πιο ψηλά</span></div>
    <div class="field full"><span class="lbl">Κατηγορίες</span><div class="chips">
      @php($selected = old('categories', $vehicle->exists ? $vehicle->categories->pluck('id')->all() : []))
      @foreach($categories as $c)<label class="check" style="margin-right:1rem">@if($c->parent_id)<span class="muted">↳</span>@endif<input type="checkbox" name="categories[]" value="{{ $c->id }}" @checked(in_array($c->id, $selected))> {{ $c->name_el }}@if($c->isHidden()) <span class="muted">(κρυφή)</span>@endif</label>@endforeach
      <p class="hint" style="width:100%;margin-top:.4rem">Ένα αυτοκίνητο μπαίνει στα «Αυτοκίνητα» και σε όσες υποκατηγορίες ταιριάζουν (↳). Κάθε κατηγορία έχει δική της σελίδα στο site: <a class="btn-link" href="{{ route('admin.categories.index') }}">Κατηγορίες</a>.</p>
    </div></div>
    <div class="field full"><label class="lbl" for="description_el">Περιγραφή (ελληνικά)</label><textarea class="control" id="description_el" name="description_el">{{ old('description_el', $vehicle->description_el) }}</textarea></div>
    <div class="field full"><label class="lbl" for="description_en">Περιγραφή (αγγλικά)</label><textarea class="control" id="description_en" name="description_en">{{ old('description_en', $vehicle->description_en) }}</textarea></div>
    <div class="full"><button class="btn btn-primary" type="submit">{{ $vehicle->exists ? 'Αποθήκευση' : 'Δημιουργία οχήματος' }}</button></div>
  </div>
</form>

@if($vehicle->exists)

@if($vehicle->exists)
<section class="card" id="cars">
  <div class="card-head"><h2>Αυτοκίνητα ({{ $vehicle->unitsList->count() }})</h2><span class="hint">Πινακίδα, χιλιόμετρα, ΚΤΕΟ, ασφάλεια και σέρβις για κάθε αυτοκίνητο αυτού του μοντέλου. Ειδοποίηση {{ \App\Models\VehicleUnit::WARN_DAYS }} ημέρες πριν λήξουν.</span></div>
  <div class="card-body" style="display:grid;gap:1rem">
    @foreach($vehicle->unitsList as $u)
      @php($due = $u->dueItems())
      <div class="unit">
        <div class="unit-head">
          <b class="plate">{{ $u->plate ?: '— — —' }}</b>
          <span class="muted">{{ collect([$u->year, $u->color])->filter()->implode(' · ') }}@if($u->mileage !== null) · {{ number_format($u->mileage, 0, ',', '.') }} km @endif</span>
          @unless($u->is_active)<span class="pill st-no">Εκτός στόλου</span>@endunless
          @foreach($due as $d)<span class="pill due-{{ $d['level'] }}">{{ $d['what'] }} {{ $d['level'] === 'overdue' ? 'έληξε' : ($d['days'] !== null ? 'σε '.$d['days'].' ημ.' : 'σε '.number_format($d['km_left'], 0, ',', '.').' km') }}</span>@endforeach
        </div>
        <form class="form-grid unit-form" method="post" action="{{ route('admin.fleet.units.update', [$vehicle, $u]) }}" id="unit-{{ $u->id }}">
          @csrf @method('put')
          @include('admin.fleet._unit_fields', ['u' => $u])
        </form>
        <div class="actions" style="margin-top:.6rem">
          <button class="btn btn-ghost btn-sm" type="submit" form="unit-{{ $u->id }}">Αποθήκευση</button>
          <form method="post" action="{{ route('admin.fleet.units.destroy', [$vehicle, $u]) }}" onsubmit="return confirm('Αφαίρεση του {{ $u->label() }};')">@csrf @method('delete')<button class="btn btn-danger btn-sm" type="submit">Αφαίρεση</button></form>
        </div>
      </div>
    @endforeach
    <details class="unit" @if($vehicle->unitsList->isEmpty()) open @endif>
      <summary class="btn-link" style="cursor:pointer">+ Προσθήκη αυτοκινήτου</summary>
      <form class="form-grid unit-form" method="post" action="{{ route('admin.fleet.units.store', $vehicle) }}" style="margin-top:.8rem">
        @csrf
        @include('admin.fleet._unit_fields', ['u' => new \App\Models\VehicleUnit(['is_active' => true])])
        <div class="full"><button class="btn btn-primary btn-sm" type="submit">Προσθήκη</button></div>
      </form>
    </details>
  </div>
</section>
@endif

<section class="card">
  <div class="card-head"><h2>Φωτογραφίες ({{ $vehicle->photos->count() }})</h2><span class="hint">Με αυτή τη σειρά εμφανίζονται στο site. Η 1η είναι η κύρια. Σύρετε μια φωτογραφία ή πατήστε ← → για να αλλάξετε θέση.</span></div>
  <div class="card-body" style="display:grid;gap:1rem">
    <form id="photo-order" method="post" action="{{ route('admin.fleet.photos.order', $vehicle) }}">@csrf @method('put')</form>
    <div class="photos" id="photo-grid">
      @foreach($vehicle->photos as $p)
        <div class="photo" draggable="true" data-id="{{ $p->id }}">
          <span class="pos num">{{ $loop->iteration }}</span>
          <input type="hidden" name="order[]" value="{{ $p->id }}" form="photo-order">
          <img src="{{ asset($p->path) }}" alt="Φωτογραφία {{ $loop->iteration }}" loading="lazy" draggable="false">
          <div class="bar">
            <span class="mv">
              <button type="button" class="mv-btn" data-move="-1" aria-label="Μία θέση πίσω">←</button>
              <button type="button" class="mv-btn" data-move="1" aria-label="Μία θέση μπροστά">→</button>
              <button type="button" class="btn-link mv-first" data-move="first">1η</button>
            </span>
            <form method="post" action="{{ route('admin.fleet.photos.destroy', [$vehicle, $p]) }}" onsubmit="return confirm('Διαγραφή φωτογραφίας;')">@csrf @method('delete')<button class="btn-link" style="color:var(--bad)" type="submit">Διαγραφή</button></form>
          </div>
        </div>
      @endforeach
    </div>
    @if($vehicle->photos->count() > 1)
    <div class="order-bar" id="order-bar" hidden>
      <span>Η σειρά άλλαξε.</span>
      <span class="actions"><a class="btn btn-ghost btn-sm" href="{{ route('admin.fleet.edit', $vehicle) }}">Αναίρεση</a><button class="btn btn-primary btn-sm" type="submit" form="photo-order">Αποθήκευση σειράς</button></span>
    </div>
    @endif
    <form class="inline" method="post" enctype="multipart/form-data" action="{{ route('admin.fleet.photos.store', $vehicle) }}">
      @csrf
      <div class="field"><label class="lbl" for="photos">Προσθήκη φωτογραφιών (JPG, PNG, WebP · έως 8 MB η καθεμία)</label><input class="control" id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required></div>
      <button class="btn btn-ghost" type="submit">Ανέβασμα</button>
    </form>
  </div>
</section>

<div class="split" style="grid-template-columns:1fr 1fr">
<section class="card">
  <div class="card-head"><h2>Τιμές σεζόν</h2><span class="hint">Υπερισχύουν της βασικής τιμής στις ημερομηνίες τους. Για όλο τον στόλο μαζί: <a class="btn-link" href="{{ route('admin.pricing.index') }}">Τιμοκατάλογος</a>.</span></div>
  <div class="card-body" style="display:grid;gap:1rem">
    @forelse($vehicle->seasonalRates as $r)
      <div class="inline" style="justify-content:space-between"><span><b>{{ $r->name ?: 'Σεζόν' }}</b> · {{ $r->starts_on->format('d/m/Y') }} – {{ $r->ends_on->format('d/m/Y') }} · <b class="num">{{ number_format($r->daily_rate, 2, ',', '.') }} €</b>/ημέρα</span>
        <form method="post" action="{{ route('admin.fleet.rates.destroy', [$vehicle, $r]) }}">@csrf @method('delete')<button class="btn btn-danger btn-sm" type="submit">Διαγραφή</button></form></div>
    @empty <p class="hint">Καμία τιμή σεζόν.</p> @endforelse
    <form class="inline" method="post" action="{{ route('admin.fleet.rates.store', $vehicle) }}">
      @csrf
      <div class="field"><label class="lbl" for="rname">Όνομα</label><input class="control" id="rname" name="name" placeholder="Υψηλή σεζόν"></div>
      <div class="field"><label class="lbl" for="rfrom">Από</label><input class="control" id="rfrom" name="starts_on" type="date" required></div>
      <div class="field"><label class="lbl" for="rto">Έως</label><input class="control" id="rto" name="ends_on" type="date" required></div>
      <div class="field"><label class="lbl" for="rrate">€ / ημέρα</label><input class="control num" id="rrate" name="daily_rate" type="number" step="0.01" min="1" required></div>
      <button class="btn btn-ghost" type="submit">Προσθήκη</button>
    </form>
  </div>
</section>
<section class="card">
  <div class="card-head"><h2>Κλειστές ημέρες</h2><span class="hint">Π.χ. σέρβις. Το όχημα δεν κλείνεται online αυτές τις μέρες.</span></div>
  <div class="card-body" style="display:grid;gap:1rem">
    @forelse($vehicle->blocks as $bl)
      <div class="inline" style="justify-content:space-between"><span>{{ $bl->starts_at->format('d/m/Y H:i') }} – {{ $bl->ends_at->format('d/m/Y H:i') }}@if($bl->reason) · {{ $bl->reason }}@endif</span>
        <form method="post" action="{{ route('admin.fleet.blocks.destroy', [$vehicle, $bl]) }}">@csrf @method('delete')<button class="btn btn-danger btn-sm" type="submit">Άνοιγμα</button></form></div>
    @empty <p class="hint">Καμία κλειστή ημέρα.</p> @endforelse
    <form class="inline" method="post" action="{{ route('admin.fleet.blocks.store', $vehicle) }}">
      @csrf
      <div class="field"><label class="lbl" for="bfrom">Από</label><input class="control" id="bfrom" name="starts_at" type="datetime-local" required></div>
      <div class="field"><label class="lbl" for="bto">Έως</label><input class="control" id="bto" name="ends_at" type="datetime-local" required></div>
      <div class="field"><label class="lbl" for="breason">Λόγος</label><input class="control" id="breason" name="reason" placeholder="Σέρβις"></div>
      <button class="btn btn-ghost" type="submit">Κλείσιμο ημερών</button>
    </form>
  </div>
</section>
</div>
@endif
<script>
(function(){
  const grid = document.getElementById('photo-grid'); if(!grid) return;
  const bar = document.getElementById('order-bar');
  const renumber = () => { [...grid.children].forEach((el,i)=>{ el.querySelector('.pos').textContent = i+1; el.querySelector('img').alt = 'Φωτογραφία '+(i+1); el.classList.toggle('is-first', i===0); }); if(bar) bar.hidden = false; };
  grid.addEventListener('click', e => {
    const b = e.target.closest('[data-move]'); if(!b) return;
    const card = b.closest('.photo'), m = b.dataset.move;
    if(m==='first') grid.prepend(card);
    else if(m==='-1' && card.previousElementSibling) grid.insertBefore(card, card.previousElementSibling);
    else if(m==='1' && card.nextElementSibling) grid.insertBefore(card.nextElementSibling, card);
    renumber(); b.focus();
  });
  let dragged = null;
  grid.addEventListener('dragstart', e => { dragged = e.target.closest('.photo'); if(dragged){ dragged.classList.add('dragging'); e.dataTransfer.effectAllowed='move'; } });
  grid.addEventListener('dragend', () => { if(dragged) dragged.classList.remove('dragging'); dragged = null; grid.querySelectorAll('.drop-before').forEach(x=>x.classList.remove('drop-before')); });
  grid.addEventListener('dragover', e => {
    if(!dragged) return; e.preventDefault();
    const over = e.target.closest('.photo'); if(!over || over===dragged) return;
    const r = over.getBoundingClientRect(); const after = (e.clientX - r.left) > r.width/2;
    grid.insertBefore(dragged, after ? over.nextElementSibling : over); renumber();
  });
  grid.addEventListener('drop', e => e.preventDefault());
  [...grid.children].forEach((el,i)=>el.classList.toggle('is-first', i===0));
})();
</script>
@endsection
