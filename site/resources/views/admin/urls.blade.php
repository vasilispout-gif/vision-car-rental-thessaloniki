@extends('admin.layout')
@section('title', 'Links σελίδων')
@section('content')
@php($host = preg_replace('#^https?://#', '', rtrim(url('/'), '/')))
<div class="top"><div><h1>Links σελίδων</h1>
  <p class="hint" style="margin-top:.3rem">Η διεύθυνση (URL) κάθε σελίδας στα ελληνικά και στα αγγλικά. Όταν αλλάζετε μια διεύθυνση, η παλιά οδηγεί αυτόματα (301) στη νέα, ώστε να μη χαθούν θέσεις στο Google και links που έχουν ήδη σταλεί.</p></div></div>

<details class="card urls-tips">
  <summary class="card-head"><h2>Κανόνες για καλό SEO</h2><span class="hint">πατήστε για να τους δείτε</span></summary>
  <div class="card-body"><ul>
    <li><b>Σύντομο και περιγραφικό</b>, με τις λέξεις που ψάχνει ο πελάτης: <code>oikogeneiaka-autokinita-thessaloniki</code>, όχι <code>selida-3</code>.</li>
    <li><b>Ελληνικά σε greeklish</b>, μόνο πεζά λατινικά, αριθμοί και παύλες (<code>-</code>). Χωρίς κενά, τόνους ή σύμβολα. Το κουμπί <b>Πρόταση</b> το φτιάχνει από τον τίτλο της σελίδας.</li>
    <li><b>Αγγλικά στα αγγλικά</b>: <code>family-car-rental-thessaloniki</code>. Μπαίνουν αυτόματα μετά το <code>/en/</code>.</li>
    <li><b>Μην αλλάζετε συχνά</b> μια διεύθυνση που έχει ήδη θέση στο Google. Η ανακατεύθυνση κρατά την κατάταξη, αλλά κάθε αλλαγή χρειάζεται λίγες εβδομάδες για να περάσει στο Google.</li>
    <li>Κενό πεδίο = η βασική διεύθυνση του συστήματος (π.χ. <code>/c/large</code>).</li>
    <li>Μενού, footer, sitemap, hreflang και canonical ενημερώνονται μόνα τους.</li>
  </ul></div>
</details>

<form method="post" action="{{ route('admin.urls.update') }}" class="card">
  @csrf @method('PUT')
  <div class="card-head"><h2>Σελίδες</h2>
    <div style="display:flex;gap:.5rem;flex-wrap:wrap"><button type="button" class="btn btn-ghost btn-sm" data-recommend-all>Προτεινόμενα για όλες</button><button class="btn btn-primary btn-sm" type="submit">Αποθήκευση</button></div></div>
  <div class="table-wrap"><table class="urls">
    <thead><tr><th>Σελίδα</th><th>Ελληνικά</th><th>Αγγλικά</th></tr></thead>
    <tbody>
      <tr>
        <td><b>Αρχική</b></td>
        <td><a class="num" href="{{ $home[0] }}" target="_blank" rel="noopener">{{ $host }}/ ↗</a> <span class="hint">σταθερή</span></td>
        <td><a class="num" href="{{ $home[1] }}" target="_blank" rel="noopener">{{ $host }}/en ↗</a> <span class="hint">σταθερή</span></td>
      </tr>
      @foreach($rows as $r)
        <tr data-row data-title-el="{{ $r['title_el'] }}" data-title-en="{{ $r['title_en'] }}" @if($r['recommended']) data-rec-el="{{ $r['recommended'][0] }}" data-rec-en="{{ $r['recommended'][1] }}" @endif>
          <td><b>{{ $r['label'] }}</b></td>
          @foreach(['el' => '/', 'en' => '/en/'] as $loc => $prefix)
            @php($name = "urls.{$r['page']}.{$loc}")
            <td>
              <div class="url-in">
                <span class="url-prefix">{{ $prefix }}</span>
                <input class="control num {{ $errors->has($name) ? 'is-bad' : '' }}" name="urls[{{ $r['page'] }}][{{ $loc }}]" value="{{ old("urls.{$r['page']}.{$loc}", $r[$loc]) }}" placeholder="{{ $r['builtin_'.$loc] }}" maxlength="80" spellcheck="false" autocomplete="off" data-loc="{{ $loc }}" aria-label="{{ $r['label'] }} ({{ $loc === 'el' ? 'ελληνικά' : 'αγγλικά' }})">
                <button type="button" class="btn btn-ghost btn-sm" data-suggest="{{ $loc }}" title="Φτιάχνει διεύθυνση από τον τίτλο της σελίδας">Πρόταση</button>
              </div>
              @error($name)<div class="err-text">{{ $message }}</div>@enderror
              <a class="hint num" href="{{ $r['url_'.$loc] }}" target="_blank" rel="noopener">{{ preg_replace('#^https?://#', '', $r['url_'.$loc]) }} ↗</a>
            </td>
          @endforeach
        </tr>
      @endforeach
    </tbody></table></div>
  <div class="card-body" style="display:flex;justify-content:flex-end"><button class="btn btn-primary" type="submit">Αποθήκευση</button></div>
</form>

<div class="card">
  <div class="card-head"><h2>Ανακατευθύνσεις (301)</h2><span class="hint">Παλιές διευθύνσεις που οδηγούν σε νέες. Φτιάχνονται μόνες τους όταν αλλάζετε link· μπορείτε να προσθέσετε και δικές σας.</span></div>
  <form method="post" action="{{ route('admin.urls.redirects.store') }}" class="card-body redir-form">
    @csrf
    <div class="field"><label for="from_path">Από (παλιά διεύθυνση)</label><input class="control num {{ $errors->has('from_path') ? 'is-bad' : '' }}" id="from_path" name="from_path" value="{{ old('from_path') }}" placeholder="/palia-selida" required>@error('from_path')<div class="err-text">{{ $message }}</div>@enderror</div>
    <div class="field"><label for="to_path">Προς</label><input class="control num {{ $errors->has('to_path') ? 'is-bad' : '' }}" id="to_path" name="to_path" value="{{ old('to_path') }}" placeholder="/oikogeneiaka-autokinita-thessaloniki" required>@error('to_path')<div class="err-text">{{ $message }}</div>@enderror</div>
    <div class="field"><label for="code">Τύπος</label><select class="control" id="code" name="code"><option value="301">301 · μόνιμη</option><option value="302" @selected(old('code') === '302')>302 · προσωρινή</option></select></div>
    <div class="field" style="justify-content:flex-end"><button class="btn btn-primary" type="submit">Προσθήκη</button></div>
  </form>
  <div class="table-wrap"><table>
    <thead><tr><th>Από</th><th>Προς</th><th>Τύπος</th><th class="r">Επισκέψεις</th><th>Τελευταία</th><th></th></tr></thead>
    <tbody>
    @forelse($redirects as $x)
      <tr>
        <td class="num">/{{ $x->from_path }} @if($x->note)<span class="hint">· {{ $x->note }}</span>@endif @if($x->live)<br><span class="hint">ανενεργή: σε αυτή τη διεύθυνση είναι τώρα σελίδα</span>@endif</td>
        <td class="num"><a href="{{ preg_match('#^https?://#', $x->to_path) ? $x->to_path : url($x->to_path) }}" target="_blank" rel="noopener">{{ $x->to_path }} ↗</a></td>
        <td>{{ $x->code }}</td>
        <td class="r num">{{ $x->hits }}</td>
        <td class="muted">{{ $x->last_hit_at ? \Carbon\Carbon::parse($x->last_hit_at)->format('d/m/Y') : '·' }}</td>
        <td class="r"><form method="post" action="{{ route('admin.urls.redirects.destroy', $x->id) }}" onsubmit="return confirm('Διαγραφή της ανακατεύθυνσης /{{ $x->from_path }};')">@csrf @method('DELETE')<button class="btn-link" type="submit">Διαγραφή</button></form></td>
      </tr>
    @empty
      <tr><td colspan="6" class="muted">Δεν υπάρχουν ανακατευθύνσεις.</td></tr>
    @endforelse
    </tbody></table></div>
</div>

<style>
.urls td{vertical-align:top;min-width:15rem}
.urls td:first-child{min-width:10rem}
.url-in{display:flex;align-items:center;gap:.35rem}
.url-prefix{color:var(--muted);font-size:.85rem;white-space:nowrap}
.url-in .control{flex:1;min-width:8rem}
.url-in + .err-text, .urls .err-text{color:var(--bad);font-size:.8rem;margin-top:.25rem}
.urls td > a.hint{display:inline-block;margin-top:.3rem;word-break:break-all}
.control.is-bad{border-color:var(--bad)}
.urls-tips summary{cursor:pointer;list-style:none}
.urls-tips summary::-webkit-details-marker{display:none}
.urls-tips ul{margin:0;padding-left:1.1rem;display:grid;gap:.4rem;font-size:.9rem}
.urls-tips code,.urls code{background:var(--sunk);padding:.05rem .35rem;border-radius:4px}
.redir-form{display:grid;grid-template-columns:2fr 2fr 1fr auto;gap:.7rem;align-items:start;border-bottom:1px solid var(--line)}
.redir-form .err-text{color:var(--bad);font-size:.8rem;margin-top:.25rem}
@media (max-width:760px){.redir-form{grid-template-columns:1fr}}
</style>
<script>
(function(){
  // Same rules as App\Support\PageUrls::slugify (Greek → Greeklish, a-z 0-9 and dashes).
  var pairs = [['ου','ou'],['αι','ai'],['ει','ei'],['οι','oi'],['αυ','av'],['ευ','ev'],['γγ','ng'],['γκ','gk'],['θ','th'],['χ','ch'],['ψ','ps'],['ξ','x']];
  var single = {'α':'a','β':'v','γ':'g','δ':'d','ε':'e','ζ':'z','η':'i','ι':'i','κ':'k','λ':'l','μ':'m','ν':'n','ο':'o','π':'p','ρ':'r','σ':'s','ς':'s','τ':'t','υ':'y','φ':'f','ω':'o','&':' '};
  function slugify(t){
    t = (t||'').normalize('NFD').replace(/[̀-ͯ]/g,'').toLowerCase();
    pairs.forEach(function(p){ t = t.split(p[0]).join(p[1]); });
    t = t.replace(/./g, function(c){ return single[c] !== undefined ? single[c] : c; });
    return t.replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'').slice(0,80);
  }
  document.querySelectorAll('[data-suggest]').forEach(function(b){
    b.addEventListener('click', function(){
      var row = b.closest('[data-row]'), loc = b.dataset.suggest, input = b.parentNode.querySelector('input');
      input.value = row.dataset['rec' + (loc==='el'?'El':'En')] || slugify(row.dataset['title' + (loc==='el'?'El':'En')]);
      input.focus();
    });
  });
  document.querySelector('[data-recommend-all]').addEventListener('click', function(){
    document.querySelectorAll('[data-row]').forEach(function(row){
      row.querySelectorAll('input[data-loc]').forEach(function(input){
        var k = input.dataset.loc==='el'?'El':'En';
        input.value = row.dataset['rec'+k] || slugify(row.dataset['title'+k]);
      });
    });
  });
  // Typing: keep the address clean as it is written.
  document.querySelectorAll('input[data-loc]').forEach(function(input){
    input.addEventListener('blur', function(){ if(input.value) input.value = slugify(input.value); });
  });
})();
</script>
@endsection
