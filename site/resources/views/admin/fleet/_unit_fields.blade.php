@php($k = $u->id ?: 'new')
<div class="field"><label class="lbl" for="plate-{{ $k }}">Πινακίδα</label><input class="control" id="plate-{{ $k }}" name="plate" value="{{ $u->plate }}" placeholder="ΕΜΧ-1234" style="text-transform:uppercase"></div>
<div class="field"><label class="lbl" for="year-{{ $k }}">Έτος</label><input class="control num" id="year-{{ $k }}" name="year" type="number" min="1980" max="{{ date('Y') + 1 }}" value="{{ $u->year }}"></div>
<div class="field"><label class="lbl" for="color-{{ $k }}">Χρώμα</label><input class="control" id="color-{{ $k }}" name="color" value="{{ $u->color }}"></div>
<div class="field"><label class="lbl" for="mileage-{{ $k }}">Χιλιόμετρα</label><input class="control num" id="mileage-{{ $k }}" name="mileage" type="number" min="0" value="{{ $u->mileage }}"></div>
<div class="field"><label class="lbl" for="kteo-{{ $k }}">ΚΤΕΟ έως</label><input class="control" id="kteo-{{ $k }}" name="kteo_until" type="date" value="{{ $u->kteo_until?->toDateString() }}"></div>
<div class="field"><label class="lbl" for="ins-{{ $k }}">Ασφάλεια έως</label><input class="control" id="ins-{{ $k }}" name="insurance_until" type="date" value="{{ $u->insurance_until?->toDateString() }}"></div>
<div class="field"><label class="lbl" for="insco-{{ $k }}">Ασφαλιστική</label><input class="control" id="insco-{{ $k }}" name="insurance_company" value="{{ $u->insurance_company }}"></div>
<div class="field"><label class="lbl" for="svd-{{ $k }}">Επόμενο σέρβις (ημ/νία)</label><input class="control" id="svd-{{ $k }}" name="service_due_on" type="date" value="{{ $u->service_due_on?->toDateString() }}"></div>
<div class="field"><label class="lbl" for="svk-{{ $k }}">Επόμενο σέρβις (km)</label><input class="control num" id="svk-{{ $k }}" name="service_due_km" type="number" min="0" value="{{ $u->service_due_km }}"></div>
<div class="field"><label class="lbl" for="vin-{{ $k }}">Αρ. πλαισίου</label><input class="control" id="vin-{{ $k }}" name="vin" value="{{ $u->vin }}"></div>
<div class="field full"><label class="lbl" for="notes-{{ $k }}">Σημειώσεις</label><input class="control" id="notes-{{ $k }}" name="notes" value="{{ $u->notes }}" placeholder="π.χ. γρατζουνιά πίσω δεξιά"></div>
<label class="check full"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked($u->is_active)><span>Ενεργό στον στόλο</span></label>
