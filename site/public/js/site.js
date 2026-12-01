/* Vision public site. Data comes from window.VISION (rendered by Laravel). */
(function(){

/* ---------- Data ---------- */
const V = window.VISION;
/* Translations: Greek text is the key; on /en the dictionary in js/i18n/en.js is loaded first. */
const DICT = V.lang==='en' ? (window.VISION_EN || {}) : {};
const __ = (s, v) => { let r = DICT[s] ?? s; if(v) r = r.replace(/\{(\w+)\}/g, (m,k)=>v[k] ?? m); return r; };
const LOCALE = V.lang==='en' ? 'en-GB' : 'el-GR';
const M = V.media, VID = V.video;
const LOCS = V.locations;
const CATS = V.categories; // {id, name, parent}: "cars" has sub-categories (small, medium, ...)
const CARS = V.vehicles;
const EXTRAS = V.extras;
/* Daily rate for a date: a seasonal rate wins over the base rate; null = on request */
function rateFor(c, d){
  const day = iso(d); const len = x => (Date.parse(x.to) - Date.parse(x.from));
  const s = (c.seasons||[]).filter(x=>x.from<=day && x.to>=day).sort((a,b)=>len(a)-len(b) || (a.from<b.from?1:-1))[0];
  return s ? s.rate : c.rate;
}
const curRate = c => rateFor(c, trip().pick);
const SLIDES = [
  {id:'mykonos', tab:__('Μύκονος'), desk:'h-sunset', mob:'m-windmill', video:'reel-1', phone:'reel-1', eyebrow:'Vision · Car rentals, ATVs & transfers',
   title:__('Η Μύκονος <span class="mark">στον δικό σας ρυθμό.</span>'),
   text:__('Αυτοκίνητα, ATV, buggy και scooter με παράδοση στο αεροδρόμιο, στα λιμάνια ή στη βίλα σας. Κράτηση online χωρίς κάρτα.'),
   cta:[{t:__('Κάντε κράτηση'), go:'book', primary:true},{t:__('Δείτε τον στόλο'), go:'fleet'}]},
  {id:'windmills', tab:__('Ανεμόμυλοι'), desk:'h-windmill', mob:'m-windmill2', eyebrow:'Jeep Wrangler Unlimited',
   title:__('Από τους ανεμόμυλους <span class="mark">ως τη θάλασσα.</span>'),
   text:__('Ανοιχτή οροφή, όλη η παρέα μαζί και οι πιο όμορφες διαδρομές του νησιού.'),
   cta:[{t:__('Δείτε το Jeep'), qv:'wrangler', primary:true},{t:__('Όλα τα 4x4'), go:'fleet', cat:'4x4'}]},
  {id:'atv', tab:'ATV & Buggy', desk:'h-atv', mob:'m-atv', phone:'reel-2', eyebrow:'ATV & Buggy',
   title:__('Κάθε παραλία, <span class="mark">κάθε χωματόδρομος.</span>'),
   text:__('ATV CFMOTO και Polaris RZR για να φτάσετε στις πιο κρυφές παραλίες της Μυκόνου. Κράνη μαζί.'),
   cta:[{t:__('Δείτε τα ATV & buggy'), type:'atv', primary:true}]},
  {id:'transfers', tab:'Transfers', desk:'h-airport', mob:'m-driver', eyebrow:'Transfers',
   title:__('Σας περιμένουμε <span class="mark">στις αφίξεις.</span>'),
   text:__('Mercedes V-Class και Range Rover με επαγγελματία οδηγό από το αεροδρόμιο και τα λιμάνια προς όλο το νησί.'),
   cta:[{t:__('Κλείστε transfer'), go:'book', pick:'airport', chauffeur:true, primary:true},{t:__('Υπηρεσίες'), go:'services'}]},
  {id:'sunset', tab:__('Ηλιοβασίλεμα'), desk:'h-lighthouse', mob:'m-lighthouse', eyebrow:__('Φάρος του Αρμενιστή'),
   title:__('Ηλιοβασίλεμα <span class="mark">με θέα το Αιγαίο.</span>'),
   text:__('Range Rover Sport και Jeep για βραδινές διαδρομές προς τα πιο όμορφα σημεία του νησιού.'),
   cta:[{t:__('Δείτε το Range Rover'), qv:'rrsport', primary:true},{t:__('Η Μύκονος σε βίντεο'), go:'reels'}]}
];
const REELS = [
  {id:'reel-1', cap:__('Τα νερά της Μυκόνου')}, {id:'reel-2', cap:__('ATV για κάθε παραλία')}, {id:'reel-3', cap:__('Scooter για τη Χώρα')},
  {id:'reel-4', cap:__('Άφιξη με στυλ')}, {id:'reel-5', cap:__('Το κατάστημα στον Ορνό')}
];
const GALLERY = [
  [156,__('Jeep Wrangler στους ανεμόμυλους')],[163,__('Mini Cabrio στα σοκάκια της Χώρας')],[133,__('Polaris RZR στους λόφους')],[300,__('Range Rover Sport στο ηλιοβασίλεμα')],
  [146,__('Jeep Wrangler στη Χώρα')],[128,__('Ζευγάρι σε ATV CFMOTO')],[283,__('Range Rover στον φάρο του Αρμενιστή')],[164,__('Mini Cabrio με θέα τη θάλασσα')],
  [141,__('Jeep Wrangler με ανοιχτή οροφή')],[308,__('Range Rover και Jeep στο ηλιοβασίλεμα')],[152,__('Jeep στους ανεμόμυλους')],[126,__('Polaris RZR στον δρόμο')],
  [148,__('Jeep στα στενά της Χώρας')],[320,__('ATV στο σούρουπο')]
];
const COUNTRIES = [__('Ελλάδα'),__('Ηνωμένο Βασίλειο'),__('ΗΠΑ'),__('Γερμανία'),__('Ιταλία'),__('Γαλλία'),__('Ολλανδία'),__('Ελβετία'),__('Ισπανία'),__('Ηνωμένα Αραβικά Εμιράτα'),__('Ισραήλ'),__('Βραζιλία'),__('Άλλη')];
const PREFIXES = ['+30','+44','+1','+49','+39','+33','+31','+41','+34','+971','+972','+55'];

/* ---------- Helpers ---------- */
const $ = (s, r=document) => r.querySelector(s);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const eur = n => new Intl.NumberFormat(LOCALE,{style:'currency',currency:'EUR',maximumFractionDigits:0}).format(n);
const dFmt = new Intl.DateTimeFormat(LOCALE,{weekday:'short', day:'numeric', month:'short'});
const dShort = new Intl.DateTimeFormat(LOCALE,{day:'2-digit', month:'2-digit'});
const tFmt = d => String(d.getHours()).padStart(2,'0')+':'+String(d.getMinutes()).padStart(2,'0');
const iso = d => d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');
const addDays = (d,n) => { const x=new Date(d); x.setDate(x.getDate()+n); return x; };
const at = (dateStr, time) => { const [y,m,dd]=dateStr.split('-').map(Number); const [h,mi]=time.split(':').map(Number); return new Date(y,m-1,dd,h,mi); };
const loc = id => LOCS.find(l=>l.id===id) || {};
const place = (id, addr, full) => id==='custom' && addr ? addr : (full ? loc(id).name : loc(id).short);
const carById = id => CARS.find(c=>c.id===id);
const img = (c, i=0) => c.imgs[i] || c.imgs[0] || M+'soon.webp';
const thumb = (c, i=0) => (c.th && (c.th[i] || c.th[0])) || img(c,i);
const photo = (c, extra='', i=0, big=false) => `<img src="${big?img(c,i):thumb(c,i)}" alt="${esc(c.name)}" loading="lazy" style="object-position:${c.pos||'50% 55%'}"${extra}>${c.soon?__('<span class="soon">Φωτογραφία σύντομα</span>'):''}`;
const dw = n => n===1 ? __('ημέρα') : __('ημέρες');
const TYPE_NAME = {car:__('Αυτοκίνητο'), atv:'ATV / Buggy', moto:'Scooter'};
const TODAY = new Date(); TODAY.setHours(0,0,0,0);
const relDate = (n, time) => { const d=addDays(TODAY,n); const [h,m]=time.split(':').map(Number); d.setHours(h,m,0,0); return d; };
const ICONS = {
  seat:'<circle cx="12" cy="7" r="3"/><path d="M6 20v-1.5a6 6 0 0 1 12 0V20"/>',
  door:'<path d="M5 21V9l6-6h8v18z"/><path d="M15 13h2"/>',
  bag:'<rect x="5" y="8" width="14" height="12" rx="2"/><path d="M9 8V5h6v3"/>',
  gear:'<circle cx="6" cy="6" r="1.8"/><circle cx="12" cy="6" r="1.8"/><circle cx="18" cy="6" r="1.8"/><circle cx="6" cy="18" r="1.8"/><circle cx="12" cy="18" r="1.8"/><path d="M6 8v8M12 8v8M18 8v4H6"/>',
  helmet:'<path d="M4 15a8 8 0 0 1 16 0v2H4z"/><path d="M12 7v4M4 17h16"/>',
  sun:'<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
  plane:'<path d="M2 16l20-6-2-3-7 2-5-6H6l2 7-4 1-2-2H1l1 5z"/><path d="M3 21h18"/>',
  ship:'<path d="M3 17l2 4h14l2-4-9-3z"/><path d="M6 15V9h12v6"/><path d="M12 9V4"/><path d="M9 4h6"/>',
  anchor:'<circle cx="12" cy="5" r="2"/><path d="M12 7v14M5 13a7 7 0 0 0 14 0M8 11h8"/>',
  office:'<path d="M4 21V5l8-3 8 3v16"/><path d="M9 21v-5h6v5"/><path d="M8 8h2M14 8h2M8 12h2M14 12h2"/>',
  pin:'<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
  hotel:'<path d="M3 21V10l9-6 9 6v11"/><path d="M8 21v-6h8v6"/><circle cx="12" cy="10.5" r="1.5"/>',
  arrow:'<path d="M5 12h14M13 6l6 6-6 6"/>', back:'<path d="M19 12H5M11 6l-6 6 6 6"/>',
  lock:'<rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>', check:'<path d="M5 12.5l4.5 4.5L19 7.5"/>',
  play:'<path d="M8 5l11 7-11 7z" fill="currentColor"/>'
};
const icon = (n, extra='') => `<svg class="icon" viewBox="0 0 24 24" aria-hidden="true" ${extra}>${ICONS[n]}</svg>`;

/* ---------- State ---------- */
function noExtras(){ return Object.fromEntries(EXTRAS.map(x=>[x.id,0])); }
const state = {
  s:{ pick:'airport', ret:'same', pd:iso(addDays(TODAY,7)), pt:'10:00', rd:iso(addDays(TODAY,10)), rt:'10:00', pickAddr:'', retAddr:'' },
  homeCat:'all', resCat:'all', carId:null, extras:noExtras(), unavail:new Set(), availKey:'',
  c:{ first:'', last:'', email:'', prefix:'+30', phone:'', country:__('Ελλάδα'), flight:'', address:'', notes:'', lic:false, terms:false, mkt:false },
  done:null
};
function trip(){
  const pick = at(state.s.pd, state.s.pt), ret = at(state.s.rd, state.s.rt);
  const days = Math.max(1, Math.ceil((ret - pick) / 864e5 - 0.0417));
  const retLoc = state.s.ret === 'same' ? state.s.pick : state.s.ret;
  return { pick, ret, days, pickLoc: state.s.pick, retLoc, pickAddr: state.s.pickAddr||'', retAddr: state.s.ret==='same' ? (state.s.pickAddr||'') : (state.s.retAddr||'') };
}
const extrasFor = car => EXTRAS.filter(x=>x.types.includes(car.type));
function quote(car, opts){
  const o = Object.assign({ extras:state.extras }, opts||{});
  const d = (o.trip || trip()).days;
  const rate = rateFor(car, (o.trip || trip()).pick);
  const lines = []; let req = rate == null;
  lines.push(req ? {label:`${__('Ενοικίαση')} ${d} ${dw(d)}`, req:true} : {label:`${d} ${dw(d)} × ${eur(rate)}`, amt:rate*d});
  const t0 = o.trip || trip(); const pl = loc(t0.pickLoc), rl = loc(t0.retLoc);
  if(pl.fee>0) lines.push({label:__('Παράδοση: ')+pl.short, amt:pl.fee});
  if(rl.fee>0) lines.push({label:__('Παραλαβή: ')+rl.short, amt:rl.fee});
  extrasFor(car).forEach(x=>{ const q=o.extras[x.id]||0; if(!q) return;
    if(x.onReq){ lines.push({label:x.name, req:true}); req = true; return; }
    if(x.free){ lines.push({label:x.name, amt:0, free:true}); return; }
    lines.push({label:(q>1?q+' × ':'')+x.name, amt:(x.flat!=null ? x.flat : Math.min(x.perDay*d, x.cap ?? Infinity))*q}); });
  const known = lines.reduce((s,l)=>s+(l.amt||0),0);
  return { days:d, lines, req, total: req ? null : known, known };
}
const lineAmt = l => l.req ? __('<span class="muted">κατόπιν αιτήματος</span>') : l.free ? __('Δωρεάν') : eur(l.amt);

/* ---------- Shared bits ---------- */
function specs(c){
  if(c.type==='car') return `<div class="specs"><span>${icon('seat')}${c.seats} ${__('θέσεις')}</span><span>${icon('door')}${c.doors} ${__('πόρτες')}</span>
    <span>${icon('bag')}${c.bags} ${c.bags===1?__('βαλίτσα'):__('βαλίτσες')}</span><span>${icon('gear')}${c.trans==='A'?__('Αυτόματο'):__('Χειροκίνητο')}</span></div>`;
  return `<div class="specs"><span>${icon('seat')}${__('έως')} ${c.seats} ${__('άτομα')}</span><span>${icon('helmet')}${__('Κράνη μαζί')}</span><span>${icon('sun')}${c.type==='moto'?__('Ιδανικό για τη Χώρα'):__('Για παραλίες & χωματόδρομους')}</span></div>`;
}
const inCat = (c, cat) => cat==='all' || (cat.startsWith('type:') ? c.type===cat.slice(5) : c.cats.includes(cat));
function chips(el, current, onPick){
  const parentOf = id => (CATS.find(c=>c.id===id)||{}).parent || null;
  const on = id => id===current || parentOf(current)===id || (current==='type:atv' && (id==='atv'||id==='buggies'));
  const chip = (id, name, pressed) => `<button type="button" class="chip" data-cat="${id}" aria-pressed="${pressed}">${esc(name)}</button>`;
  const top = [{id:'all', name:__('Όλα')}].concat(CATS.filter(c=>!c.parent));
  const open = top.find(t=>t.id!=='all' && CATS.some(c=>c.parent===t.id) && on(t.id));
  el.innerHTML = top.map(t=>chip(t.id, t.name, on(t.id))).join('')
    + (open ? `<div class="chips-sub">${chip(open.id, __('Όλα τα ')+open.name.toLowerCase(), current===open.id)}${CATS.filter(c=>c.parent===open.id).map(c=>chip(c.id, c.name, current===c.id)).join('')}</div>` : '');
  el.onclick = e => { const b=e.target.closest('.chip'); if(b) onPick(b.dataset.cat); };
}
const priceFoot = c => c.from!=null ? `<div class="from">${__('από')}<b class="num">${eur(c.from)}</b>${__('την ημέρα')}</div>` : `<div class="from">${__('Τιμή')}<b class="req">${__('κατόπιν αιτήματος')}</b></div>`;

/* ---------- Search ---------- */
function timeOptions(sel){ let h=''; for(let i=0;i<48;i++){ const t=String(Math.floor(i/2)).padStart(2,'0')+':'+(i%2?'30':'00'); h+=`<option${t===sel?' selected':''}>${t}</option>`; } return h; }
function initSearch(){
  $('#s-pick').innerHTML = LOCS.map(l=>`<option value="${l.id}">${esc(l.name)}</option>`).join('');
  $('#s-ret').innerHTML = `<option value="same">${__('Ίδιο με παραλαβή')}</option>` + LOCS.map(l=>`<option value="${l.id}">${esc(l.name)}</option>`).join('');
  $('#s-pt').innerHTML = timeOptions(state.s.pt); $('#s-rt').innerHTML = timeOptions(state.s.rt);
  $('#s-pd').min = iso(TODAY); $('#s-rd').min = iso(TODAY);
  setupAC('pick'); setupAC('ret');
  $('#s-pick').addEventListener('change', updateAddr); $('#s-ret').addEventListener('change', updateAddr);
  syncSearch();
  $('#s-pd').addEventListener('change', e=>{ const v=e.target.value; if(v && $('#s-rd').value <= v){ $('#s-rd').value = iso(addDays(at(v,'00:00'),3)); } $('#s-rd').min = v || iso(TODAY); });
  $('#search').addEventListener('submit', e=>{
    e.preventDefault();
    const s = { pick:$('#s-pick').value, ret:$('#s-ret').value, pd:$('#s-pd').value, pt:$('#s-pt').value, rd:$('#s-rd').value, rt:$('#s-rt').value, pickAddr:$('#s-pick-addr').value.trim(), retAddr:$('#s-ret-addr').value.trim() };
    const err = $('#search-err');
    if(s.pick==='custom' && !s.pickAddr){ err.textContent=__('Γράψτε την τοποθεσία παραλαβής, π.χ. το ξενοδοχείο ή τη βίλα σας.'); err.hidden=false; $('#s-pick-addr').focus(); return; }
    if(s.ret==='custom' && !s.retAddr){ err.textContent=__('Γράψτε την τοποθεσία επιστροφής.'); err.hidden=false; $('#s-ret-addr').focus(); return; }
    if(!s.pd || !s.rd){ err.textContent=__('Συμπληρώστε ημερομηνίες παραλαβής και επιστροφής.'); err.hidden=false; return; }
    const p = at(s.pd,s.pt), r = at(s.rd,s.rt);
    if(p < new Date()){ err.textContent=__('Η παραλαβή πρέπει να είναι μελλοντική ημερομηνία.'); err.hidden=false; return; }
    if(r - p < 36e5*4){ err.textContent=__('Η επιστροφή πρέπει να είναι τουλάχιστον 4 ώρες μετά την παραλαβή.'); err.hidden=false; return; }
    err.hidden = true; state.s = s; state.carId = null; location.hash = 'cars';
  });
}
function syncSearch(){ $('#s-pick').value=state.s.pick; $('#s-ret').value=state.s.ret; $('#s-pd').value=state.s.pd; $('#s-rd').value=state.s.rd; $('#s-pt').value=state.s.pt; $('#s-rt').value=state.s.rt;
  $('#s-pick-addr').value=state.s.pickAddr||''; $('#s-ret-addr').value=state.s.retAddr||''; updateAddr(); }

/* ---------- Custom location search (prototype: Mykonos places list; final site: Google Places Autocomplete) ---------- */
const PLACES = [
  [__('Χώρα Μυκόνου'),__('Κέντρο')],[__('Μικρή Βενετία'),__('Χώρα')],[__('Ανεμόμυλοι (Κάτω Μύλοι)'),__('Χώρα')],[__('Ορνός'),__('Παραλία')],[__('Άγιος Ιωάννης'),__('Παραλία')],[__('Πλατύς Γιαλός'),__('Παραλία')],
  [__('Ψαρού'),__('Παραλία')],[__('Παράγκα'),__('Παραλία')],['Paradise',__('Παραλία')],['Super Paradise',__('Παραλία')],[__('Καλό Λιβάδι'),__('Παραλία')],[__('Ελιά'),__('Παραλία')],[__('Καλαφάτης'),__('Παραλία')],
  [__('Αγράρι'),__('Παραλία')],[__('Άγιος Στέφανος'),__('Παραλία')],[__('Τούρλος'),__('Περιοχή')],[__('Άνω Μερά'),__('Χωριό')],[__('Φτελιά'),__('Παραλία')],[__('Πάνορμος'),__('Παραλία')],[__('Άγιος Σώστης'),__('Παραλία')],
  [__('Λια'),__('Παραλία')],[__('Αγία Άννα'),__('Παραλία')],[__('Καλό Λιβάδι'),__('Παραλία')],[__('Φάρος Αρμενιστή'),__('Αξιοθέατο')],[__('Μαρίνα Μυκόνου'),__('Τούρλος')]
].filter((p,i,a)=>a.findIndex(q=>q[0]===p[0])===i);
const norm = t => t.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
const GR = {α:'a',β:'v',γ:'g',δ:'d',ε:'e',ζ:'z',η:'i',θ:'th',ι:'i',κ:'k',λ:'l',μ:'m',ν:'n',ξ:'x',ο:'o',π:'p',ρ:'r',σ:'s',ς:'s',τ:'t',υ:'y',φ:'f',χ:'ch',ψ:'ps',ω:'o'};
const latin = t => norm(t).replace(/[α-ω]/g, c=>GR[c]||c);
const hit = (name, q) => { const n=norm(name), l=latin(name), ql=latin(q); return n.includes(norm(q)) || l.includes(ql) || l.replace(/y/g,'u').includes(ql.replace(/y/g,'u')); };
const mapsUrl = q => 'https://www.google.com/maps/search/?api=1&query='+encodeURIComponent(q+', Mykonos, Greece');
function updateAddr(){
  const p=$('#s-pick').value==='custom', r=$('#s-ret').value==='custom';
  $('#addr-pick-wrap').hidden=!p; $('#addr-ret-wrap').hidden=!r; $('#addr-row').hidden=!(p||r);
  [['pick',p],['ret',r]].forEach(([k,on])=>{ const v=$('#s-'+k+'-addr').value.trim(); const a=$('#map-'+k); a.hidden=!(on&&v); if(v) a.href=mapsUrl(v); });
}
function setupAC(k){
  const inp=$('#s-'+k+'-addr'), list=$('#ac-'+k); let items=[], cur=-1;
  const close=()=>{ list.hidden=true; inp.setAttribute('aria-expanded','false'); cur=-1; };
  const choose=v=>{ inp.value=v; state.s[k+'Addr']=v; close(); updateAddr(); };
  const render=()=>{
    const q=norm(inp.value.trim());
    const m=PLACES.filter(([n,t])=>!q || hit(n,q) || hit(t,q)).slice(0,6);
    items=m.map(([n,t])=>({v:n, t}));
    if(inp.value.trim() && !m.some(([n])=>norm(n)===q)) items.push({v:inp.value.trim(), t:__('Χρήση αυτής της διεύθυνσης'), typed:true});
    list.innerHTML = items.map((it,i)=>`<li role="option" id="ac-${k}-${i}" data-i="${i}" aria-selected="${i===cur}">${icon('pin')}<span>${esc(it.v)}<small>${esc(it.t)}${it.typed?'':__(' · Μύκονος')}</small></span></li>`).join('');
    list.hidden=!items.length; inp.setAttribute('aria-expanded',String(!list.hidden));
  };
  inp.addEventListener('focus',render);
  inp.addEventListener('input',()=>{ cur=-1; state.s[k+'Addr']=inp.value; render(); updateAddr(); });
  inp.addEventListener('keydown',e=>{
    if(list.hidden) return;
    if(e.key==='ArrowDown'||e.key==='ArrowUp'){ e.preventDefault(); cur=(cur+(e.key==='ArrowDown'?1:-1)+items.length)%items.length; render(); inp.setAttribute('aria-activedescendant','ac-'+k+'-'+cur); }
    else if(e.key==='Enter' && cur>=0){ e.preventDefault(); choose(items[cur].v); }
    else if(e.key==='Escape') close();
  });
  list.addEventListener('mousedown',e=>{ const li=e.target.closest('li[data-i]'); if(li){ e.preventDefault(); choose(items[Number(li.dataset.i)].v); } });
  inp.addEventListener('blur',()=>setTimeout(close,120));
}

/* ---------- Home ---------- */
function renderHome(){
  chips($('#home-chips'), state.homeCat, cat=>{ state.homeCat=cat; renderHome(); });
  const list = CARS.filter(c=>c.on && inCat(c,state.homeCat));
  $('#home-tiles').innerHTML = list.length ? list.map(c=>`
    <article class="tile" data-qv="${c.id}">
      <div class="ph"><span class="tag-cat">${c.catName}</span>${photo(c)}</div>
      <div class="tile-body"><h3 class="tile-name">${esc(c.name)}</h3>${specs(c)}
        <div class="tile-foot">${priceFoot(c)}<button class="btn btn-light btn-sm" type="button" data-qv="${c.id}">${__('Λεπτομέρειες')}</button></div></div>
    </article>`).join('') : `<p class="empty">${__('Δεν υπάρχουν διαθέσιμα οχήματα σε αυτή την κατηγορία.')}</p>`;
  $('#home-tiles').onclick = e => { const t=e.target.closest('[data-qv]'); if(t) openQV(t.dataset.qv); };
  $('#locs').innerHTML = LOCS.map(l=>`<div class="loc">${icon(l.icon)}<h3>${esc(l.name)}</h3><p>${esc(l.note)}</p></div>`).join('');
  renderFinder();
}
function initStatic(){
  $('#reel-list').innerHTML = REELS.map((r,i)=>`<button type="button" class="reel" data-reel="${i}" aria-label="${__('Βίντεο:')} ${esc(r.cap)}">
    <img src="${VID}${r.id}.webp" alt="" loading="lazy"><video muted loop playsinline preload="none" poster="${VID}${r.id}.webp" data-src="${VID}${r.id}-loop.mp4"></video>
    <span class="play">${icon('play','style="width:22px;height:22px"')}</span><span class="cap">${esc(r.cap)}</span></button>`).join('');
  const canHover = matchMedia('(hover:hover)').matches;
  document.querySelectorAll('.reel').forEach(el=>{
    const v=el.querySelector('video');
    if(canHover){
      el.addEventListener('mouseenter',()=>{ if(!v.src) v.src=v.dataset.src; v.play().then(()=>el.classList.add('playing')).catch(()=>{}); });
      el.addEventListener('mouseleave',()=>{ v.pause(); el.classList.remove('playing'); });
    }
    el.addEventListener('click',()=>openLB('reel', Number(el.dataset.reel)));
  });
}

/* ---------- Slider ---------- */
const PAUSE_I = '<svg class="icon" viewBox="0 0 24 24"><path d="M9 5v14M15 5v14"/></svg>';
const PLAY_I = '<svg class="icon" viewBox="0 0 24 24"><path d="M8 5l11 7-11 7z"/></svg>';
const isMobile = () => matchMedia('(max-width:860px)').matches;
function initSlider(){
  const root=$('#slider'), wrap=$('#slides'), tabs=$('#slide-tabs'), pauseBtn=$('#sl-pause');
  wrap.innerHTML = SLIDES.map((s,i)=>`<article class="slide" id="slide-${s.id}" role="tabpanel" aria-roledescription="slide" aria-labelledby="tab-${s.id}">
    <picture class="${s.video?'desk-only':''}"><source media="(max-width:860px)" ${i?'data-':''}srcset="${M}${s.mob}.webp"><img class="slide-img" ${i?'data-':''}src="${M}${s.desk}.webp" alt="" ${i?'':'fetchpriority="high"'}></picture>
    ${s.video?`<video class="slide-img mob-only" muted loop playsinline preload="none" ${i?'data-':''}poster="${M}${s.mob}.webp" data-src="${VID}${s.video}-loop.mp4"></video>`:''}
    <div class="wrap slide-inner"><div class="slide-copy"><p class="eyebrow">${s.eyebrow}</p><h2 class="disp slide-title">${s.title}</h2><p class="slide-text">${s.text}</p>
      <div class="slide-cta">${s.cta.map(c=>`<button type="button" class="btn ${c.primary?'btn-primary':'btn-line'}" ${c.qv?`data-qv="${c.qv}"`:c.type?`data-type="${c.type}"`:`data-go="${c.go}"`}${c.pick?` data-pick-loc="${c.pick}"`:''}${c.cat?` data-cat="${c.cat}"`:''}${c.chauffeur?' data-chauffeur="1"':''}>${c.t}</button>`).join('')}</div></div>
      ${s.phone?`<div class="phone" aria-hidden="true"><video muted loop playsinline preload="none" ${i?'data-':''}poster="${VID}${s.phone}.webp" data-src="${VID}${s.phone}-loop.mp4"></video><span class="ig">${icon('play','style="width:14px;height:14px"')}@vision_car_rental</span></div>`:''}
    </div></article>`).join('');
  tabs.innerHTML = SLIDES.map(s=>`<button type="button" class="slide-tab" role="tab" id="tab-${s.id}" aria-controls="slide-${s.id}" aria-selected="false" tabindex="-1"><span class="bar"><i></i></span><span class="t">${s.tab}</span></button>`).join('');
  const slides=[...wrap.children], tbs=[...tabs.children];
  let cur=0, userPaused=matchMedia('(prefers-reduced-motion: reduce)').matches, holdPaused=false;
  function videosOf(el){ return [...el.querySelectorAll('video')].filter(v=> v.closest('.phone') ? !isMobile() : v.classList.contains('mob-only') ? isMobile() : true); }
  // Photos of the other slides load only when that slide (or the one before it) is shown.
  function hydrate(el){ el.querySelectorAll('[data-srcset]').forEach(x=>{ x.srcset=x.dataset.srcset; x.removeAttribute('data-srcset'); });
    el.querySelectorAll('img[data-src]').forEach(x=>{ x.src=x.dataset.src; x.removeAttribute('data-src'); });
    el.querySelectorAll('video[data-poster]').forEach(x=>{ x.poster=x.dataset.poster; x.removeAttribute('data-poster'); }); }
  function show(i){
    cur=(i+SLIDES.length)%SLIDES.length;
    hydrate(slides[cur]);
    if(!userPaused) setTimeout(()=>hydrate(slides[(cur+1)%slides.length]), 2500);
    slides.forEach((el,j)=>{ const on=j===cur; el.classList.toggle('is-active',on); el.setAttribute('aria-hidden',String(!on)); el.inert=!on;
      el.querySelectorAll('video').forEach(v=>v.pause());
      if(on){ el.querySelectorAll('.slide-img').forEach(im=>{ im.style.animation='none'; void im.offsetWidth; im.style.animation=''; });
        if(!userPaused) videosOf(el).forEach(v=>{ if(!v.src) v.src=v.dataset.src; v.play().catch(()=>{}); }); } });
    tbs.forEach((t,j)=>{ const on=j===cur; t.setAttribute('aria-selected',String(on)); t.tabIndex=on?0:-1; const bar=t.querySelector('i'); bar.style.animation='none'; void bar.offsetWidth; bar.style.animation=''; });
  }
  function setPaused(){ root.classList.toggle('paused', userPaused||holdPaused); pauseBtn.innerHTML = userPaused?PLAY_I:PAUSE_I; pauseBtn.setAttribute('aria-label', userPaused?__('Αυτόματη εναλλαγή'):__('Παύση')); }
  tbs.forEach((t,j)=>{ t.onclick=()=>show(j); t.querySelector('i').addEventListener('animationend',()=>{ if(j===cur && !userPaused) show(cur+1); }); });
  tabs.addEventListener('keydown', e=>{ if(e.key==='ArrowRight'||e.key==='ArrowLeft'){ e.preventDefault(); show(cur+(e.key==='ArrowRight'?1:-1)); tbs[cur].focus(); } });
  $('#sl-prev').onclick=()=>show(cur-1); $('#sl-next').onclick=()=>show(cur+1);
  pauseBtn.onclick=()=>{ userPaused=!userPaused; setPaused(); const vs=videosOf(slides[cur]); vs.forEach(v=>{ if(userPaused) v.pause(); else { if(!v.src) v.src=v.dataset.src; v.play().catch(()=>{}); } }); };
  root.addEventListener('mouseenter',()=>{ holdPaused=true; setPaused(); });
  root.addEventListener('mouseleave',()=>{ holdPaused=root.contains(document.activeElement); setPaused(); });
  root.addEventListener('focusin',()=>{ holdPaused=true; setPaused(); });
  root.addEventListener('focusout',e=>{ if(!root.contains(e.relatedTarget)){ holdPaused=root.matches(':hover'); setPaused(); } });
  let x0=null;
  wrap.addEventListener('pointerdown',e=>{ x0=e.clientX; });
  wrap.addEventListener('pointerup',e=>{ if(x0===null) return; const dx=e.clientX-x0; x0=null; if(Math.abs(dx)>50) show(cur+(dx<0?1:-1)); });
  show(0); setPaused();
}
function go(el){
  if(el.dataset.qv){ openQV(el.dataset.qv); return; }
  if(el.dataset.type){ state.homeCat={car:'cars', moto:'scooters', atv:'type:atv'}[el.dataset.type] || 'all'; if(location.hash==='#fleet') route(); else location.hash='fleet'; return; }
  const h=el.dataset.go;
  if(el.dataset.pickLoc){ state.s.pick=el.dataset.pickLoc; state.s.ret='same'; }
  if(el.dataset.cat){ state.homeCat=el.dataset.cat; }
  if(el.dataset.chauffeur){ state.extras.chauffeur=1; toast('Το «Οδηγός (σοφέρ)» προστέθηκε στα πρόσθετα'); }
  if(location.hash==='#'+h) route(); else location.hash=h;
}

/* ---------- Quick view ---------- */
let qv = { car:null, days:3, back:null, i:0 };
function openQV(id){
  qv.car=carById(id); qv.days=Math.min(21,trip().days); qv.back=document.activeElement; qv.i=0; const c=qv.car;
  $('#qv-body').innerHTML = `<div class="qv-grid">
    <div class="gallery"><div class="ph">${photo(c,' id="qv-img"',0,true)}
      ${c.imgs.length>1?`<button type="button" class="round g-nav g-prev" id="g-prev" aria-label="${__('Προηγούμενη φωτογραφία')}"><svg class="icon" viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></svg></button><button type="button" class="round g-nav g-next" id="g-next" aria-label="${__('Επόμενη φωτογραφία')}"><svg class="icon" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg></button>`:''}</div>
      ${c.imgs.length>1?`<div class="thumbs" id="thumbs">${c.imgs.map((k,i)=>`<button type="button" data-i="${i}" aria-label="${__('Φωτογραφία')} ${i+1}" aria-current="${i===0}"><img src="${(c.th&&c.th[i])||k}" alt="" loading="lazy"></button>`).join('')}</div>`:''}</div>
    <div class="qv-info">
      <p class="eyebrow">${TYPE_NAME[c.type]} · ${c.catName}</p>
      <h2 id="qv-title">${esc(c.name)}</h2>
      ${c.desc?`<p class="qv-desc">${esc(c.desc)}</p>`:''}
      ${specs(c)}
      <ul class="qv-feats"><li>${icon('check')}${__('Οδική βοήθεια 24/7')}</li><li>${icon('check')}${__('Παράδοση όπου βρίσκεστε')}</li><li>${icon('check')}${__('Κράτηση χωρίς κάρτα')}</li><li>${icon('check')}${c.type==='car'?__('Πλήρες ρεζερβουάρ'):__('Κράνη μαζί')}</li></ul>
      <div class="calc">
        <div class="calc-row"><label class="flabel" for="qv-days">${__('Πόσες ημέρες;')}</label><output class="calc-days num" id="qv-days-out" for="qv-days"></output></div>
        <input type="range" id="qv-days" min="1" max="21" value="${qv.days}">
        ${curRate(c)!=null?`<div class="calc-row"><span class="muted">${__('Τιμή ανά ημέρα')}</span><span class="num">${eur(curRate(c))}</span></div>`:''}
        <div class="calc-row" style="align-items:end"><span>${__('Σύνολο')}</span><span id="qv-total"></span></div>
      </div>
      <button type="button" class="btn btn-primary" id="qv-book"></button>
    </div></div>`;
  updateQV();
  $('#qv-days').addEventListener('input', e=>{ qv.days=Number(e.target.value); updateQV(); });
  $('#qv-book').onclick = ()=>bookCar(c.id, qv.days);
  const setImg = i => { qv.i=(i+c.imgs.length)%c.imgs.length; const im=$('#qv-img'); im.style.opacity=.2; setTimeout(()=>{ im.src=img(c,qv.i); im.style.objectPosition='50% 50%'; im.style.opacity=1; },120);
    document.querySelectorAll('#thumbs button').forEach((b,j)=>b.setAttribute('aria-current',String(j===qv.i))); };
  if(c.imgs.length>1){ $('#g-prev').onclick=()=>setImg(qv.i-1); $('#g-next').onclick=()=>setImg(qv.i+1); $('#thumbs').onclick=e=>{ const b=e.target.closest('[data-i]'); if(b) setImg(Number(b.dataset.i)); }; }
  $('#qv').hidden=false; document.body.style.overflow='hidden'; $('#qv-close').focus();
}
function updateQV(){
  const c=qv.car;
  $('#qv-days-out').textContent = qv.days+' '+dw(qv.days);
  $('#qv-total').innerHTML = curRate(c)!=null ? `<span class="calc-total num">${eur(curRate(c)*qv.days)}</span>` : `<span class="calc-req">${__('Κατόπιν αιτήματος')}<br><span class="hint" style="font-weight:500">${__('Θα σας στείλουμε την τιμή με το link πληρωμής')}</span></span>`;
  $('#qv-book').innerHTML = `${curRate(c)!=null?__('Κράτηση'):__('Αίτημα κράτησης')} ${__('για')} ${qv.days} ${dw(qv.days)}${icon('arrow')}`;
}
function closeModal(id, silent){ const m=$('#'+id); if(m.hidden) return; m.hidden=true; document.body.style.overflow=''; m.querySelectorAll('video').forEach(v=>v.pause()); if(!silent && modalBack && modalBack.focus) modalBack.focus(); }
let modalBack=null;
const closeQV = s => { modalBack=qv.back; closeModal('qv', s); };
function bookCar(id, days){
  if(at(state.s.pd, state.s.pt) < new Date()) state.s.pd = iso(addDays(TODAY,1));
  state.s.rd = iso(addDays(at(state.s.pd,'00:00'), days)); state.s.rt = state.s.pt;
  state.carId = id; closeQV(true);
  loadAvail().then(()=>{ if(state.unavail.has(id)){ state.carId=null; toast('Το όχημα δεν είναι διαθέσιμο για αυτές τις ημερομηνίες. Δείτε τις άλλες επιλογές.'); location.hash='cars'; } else location.hash='extras'; });
}

/* ---------- Lightbox (gallery + reels) ---------- */
let lb = { kind:'gallery', i:0 };
function openLB(kind, i){ lb={kind,i}; modalBack=document.activeElement; renderLB(); $('#lb').hidden=false; document.body.style.overflow='hidden'; $('#lb-close').focus(); }
function renderLB(){
  const list = lb.kind==='reel' ? REELS : GALLERY; lb.i=(lb.i+list.length)%list.length;
  const m=$('#lb-media');
  if(lb.kind==='reel'){ const r=REELS[lb.i]; m.innerHTML=`<video src="${VID}${r.id}.mp4" poster="${VID}${r.id}.webp" controls autoplay playsinline loop></video><p class="lb-cap">${esc(r.cap)} · <a href="https://www.instagram.com/vision_car_rental/" target="_blank" rel="noopener">@vision_car_rental</a></p>`; }
  else { const [n,alt]=GALLERY[lb.i]; m.innerHTML=`<img src="${M}g-${n}.webp" alt="${esc(alt)}"><p class="lb-cap">${esc(alt)} · ${lb.i+1} / ${GALLERY.length}</p>`; }
}
function initModals(){
  $('#qv-close').onclick=()=>closeQV();
  $('#qv').addEventListener('click', e=>{ if(e.target.id==='qv') closeQV(); });
  $('#lb-close').onclick=()=>closeModal('lb');
  $('#lb').addEventListener('click', e=>{ if(e.target.id==='lb' || e.target.classList.contains('lb')) closeModal('lb'); });
  $('#lb-prev').onclick=()=>{ lb.i--; renderLB(); }; $('#lb-next').onclick=()=>{ lb.i++; renderLB(); };
  document.addEventListener('keydown', e=>{
    const open = !$('#qv').hidden ? 'qv' : !$('#lb').hidden ? 'lb' : null; if(!open) return;
    if(e.key==='Escape'){ open==='qv'?closeQV():closeModal('lb'); return; }
    if(open==='lb' && (e.key==='ArrowRight'||e.key==='ArrowLeft')){ lb.i+= e.key==='ArrowRight'?1:-1; renderLB(); return; }
    if(e.key==='Tab'){ const f=[...$('#'+open).querySelectorAll('button,input,video[controls],a')]; const first=f[0], last=f[f.length-1];
      if(e.shiftKey && document.activeElement===first){ e.preventDefault(); last.focus(); } else if(!e.shiftKey && document.activeElement===last){ e.preventDefault(); first.focus(); } }
  });
}

/* ---------- Finder ---------- */
const finder = { vtype:'car', ppl:2, bags:1, days:3 };
function initFinder(){
  const f=$('#finder-form');
  f.addEventListener('input', ()=>{
    finder.vtype=f.vtype.value; finder.ppl=Number(f.ppl.value); finder.bags=Number(f.bags.value); finder.days=Number($('#fd').value);
    $('#fd-out').textContent=finder.days; $('#fs-bags').hidden = finder.vtype!=='car'; renderFinder();
  });
  $('#finder-res').addEventListener('click', e=>{ const b=e.target.closest('[data-book]'); if(b){ bookCar(b.dataset.book, finder.days); return; } const p=e.target.closest('[data-qv]'); if(p) openQV(p.dataset.qv); });
}
function renderFinder(){
  const list=CARS.filter(c=>c.on && c.type===finder.vtype && c.seats>=finder.ppl && (c.type!=='car' || c.bags>=finder.bags))
    .sort((a,b)=>(a.seats-finder.ppl)-(b.seats-finder.ppl) || (a.bags||0)-(b.bags||0)).slice(0,3);
  $('#finder-res').innerHTML = list.length ? list.map((c,i)=>`
    <article class="match ${i===0?'best':''}" style="animation-delay:${i*.07}s">
      <div class="ph" data-qv="${c.id}">${photo(c)}</div>
      <div style="min-width:0">${i===0?__('<span class="tag">Καλύτερη επιλογή</span>'):''}<h3>${esc(c.name)}</h3>${specs(c)}</div>
      <div class="match-price"><div>${curRate(c)!=null?`<b class="num">${eur(curRate(c)*finder.days)}</b><span class="hint">${finder.days} ${dw(finder.days)} · ${eur(curRate(c))} ${__('/ ημέρα')}</span>`:`<b class="req">${__('Κατόπιν αιτήματος')}</b><span class="hint">${finder.days} ${dw(finder.days)}</span>`}</div>
        <button type="button" class="btn btn-primary btn-sm" data-book="${c.id}">${__('Κράτηση')}</button></div>
    </article>`).join('')
    : `<p class="empty">${finder.vtype!=='car' && finder.ppl>2 ? __('Τα ATV, τα buggy και τα scooter είναι για έως 2 άτομα. Για μεγαλύτερη παρέα δείτε τα Jeep και τα 7θέσια ή κλείστε περισσότερα οχήματα.') : __('Δεν βρέθηκε όχημα με αυτούς τους συνδυασμούς. Δοκιμάστε άλλη επιλογή ή στείλτε μας μήνυμα στο WhatsApp.')}</p>`;
}

/* ---------- Booking flow ---------- */
const STEPS = [{id:'cars',t:__('Όχημα')},{id:'extras',t:__('Πρόσθετα')},{id:'details',t:__('Στοιχεία οδηγού')},{id:'done',t:__('Επιβεβαίωση')}];
function renderTripBar(){
  const t = trip();
  $('#trip-bar').innerHTML = `<div class="wrap">
    <div class="seg"><small>${__('Παραλαβή')}</small><span>${esc(place(t.pickLoc,t.pickAddr))} · ${dFmt.format(t.pick)}, ${tFmt(t.pick)}</span></div>
    <span class="arrow" aria-hidden="true">→</span>
    <div class="seg"><small>${__('Επιστροφή')}</small><span>${esc(place(t.retLoc,t.retAddr))} · ${dFmt.format(t.ret)}, ${tFmt(t.ret)}</span></div>
    <span class="days">${t.days} ${dw(t.days)}</span><a class="btn btn-ghost btn-sm" href="#book">${__('Αλλαγή')}</a></div>`;
}
function renderStepper(cur){
  const idx = STEPS.findIndex(s=>s.id===cur);
  $('#stepper').innerHTML = STEPS.map((s,i)=>`<li class="${i<idx?'done':i===idx?'now':''}"${i===idx?' aria-current="step"':''}><span>${__('Βήμα')} ${i+1}</span>${s.t}</li>`).join('');
}
function totalBlock(q){
  return q.req
    ? `<div class="sum-total"><span>${__('Σύνολο')}</span><b class="req">${__('Θα σας σταλεί')}<br><span class="hint" style="font-weight:500">${__('μαζί με την προκαταβολή')}</span></b></div>${q.known?`<p class="hint">${__('Γνωστές χρεώσεις μέχρι τώρα:')} ${eur(q.known)}</p>`:''}`
    : `<div class="sum-total"><span>${__('Σύνολο')}</span><b class="num">${eur(q.total)}</b></div><p class="hint">${__('Περιλαμβάνεται ΦΠΑ')}</p>`;
}
function renderSummary(step){
  const car = carById(state.carId); const side = $('#flow-side'); const bar = $('#mobile-bar');
  if(!car){ side.innerHTML = `<div class="summary"><div class="sum-body"><h3>${__('Η κράτησή σας')}</h3><p class="muted" style="margin-top:.5rem;font-size:.92rem">${__('Επιλέξτε όχημα για να δείτε τη σύνοψη.')}</p>
    <div class="sum-note">${icon('check')}<span>${__('Χωρίς πιστωτική κάρτα και χωρίς εγγύηση.')}</span></div><div class="sum-note">${icon('check')}<span>${__('Παράδοση όπου βρίσκεστε στη Μύκονο.')}</span></div></div></div>`;
    bar.hidden = true; return; }
  const q = quote(car);
  const next = step==='extras' ? {href:'#details', t:__('Συνέχεια στα στοιχεία')} : step==='details' ? {form:true, t:__('Αποστολή προκράτησης')} : null;
  side.innerHTML = `<div class="summary"><div class="ph">${photo(car)}</div>
    <div class="sum-body"><h3>${esc(car.name)}</h3><p class="muted" style="font-size:.85rem">${TYPE_NAME[car.type]} · ${car.catName}</p>
      <ul class="sum-lines num">${q.lines.map(l=>`<li><span>${esc(l.label)}</span><span>${lineAmt(l)}</span></li>`).join('')}</ul>
      ${totalBlock(q)}
      <div class="sum-note">${icon('lock')}<span>${__('Δεν πληρώνετε τώρα. Θα σας στείλουμε email για μια μικρή προκαταβολή· το υπόλοιπο στην παραλαβή.')}</span></div>
      ${next ? `<div class="sum-actions">${next.form ? `<button class="btn btn-primary" type="submit" form="details-form">${next.t}</button>` : `<a class="btn btn-primary" href="${next.href}">${next.t}${icon('arrow')}</a>`}</div>` : ''}
    </div></div>`;
  if(next){ bar.hidden=false; bar.innerHTML = `<div><small>${q.days} ${dw(q.days)} · ${esc(car.name)}</small><b class="num">${q.req?__('Κατόπιν αιτήματος'):eur(q.total)}</b></div>${next.form ? `<button class="btn btn-primary" type="submit" form="details-form">${__('Αποστολή')}</button>` : `<a class="btn btn-primary" href="${next.href}">${__('Συνέχεια')}</a>`}`; }
  else bar.hidden = true;
}
function renderCars(){
  const t = trip();
  const list = CARS.filter(c=>c.on && inCat(c,state.resCat)).sort((a,b)=>state.unavail.has(a.id)-state.unavail.has(b.id));
  const nFree = list.filter(c=>!state.unavail.has(c.id)).length;
  $('#flow-main').innerHTML = `
    <div class="flow-head"><div><h1 class="disp flow-title">${__('Διαθέσιμα οχήματα')}</h1><p class="muted">${nFree} ${__('διαθέσιμες επιλογές για')} ${t.days} ${dw(t.days)}${__(', από')} ${esc(place(t.pickLoc,t.pickAddr,true))}.</p></div></div>
    <div class="chips" id="res-chips" role="group" aria-label="${__('Κατηγορία')}" style="margin-bottom:1.1rem"></div>
    <div id="res-list">${list.length ? list.map(c=>`
      <article class="car-row${state.unavail.has(c.id)?' is-off':''}">
        <div class="ph" data-qv="${c.id}"><span class="tag-cat">${c.catName}</span>${photo(c)}</div>
        <div class="car-main"><h3>${esc(c.name)}</h3>${specs(c)}
          <div class="perks"><span class="perk">${__('Οδική βοήθεια 24/7')}</span><span class="perk">${__('Παράδοση όπου βρίσκεστε')}</span></div>
          <button type="button" class="linkish" data-qv="${c.id}">${__('Φωτογραφίες &amp; λεπτομέρειες')}</button></div>
        <div class="car-price">
          ${curRate(c)!=null ? `<div><span class="per num">${eur(curRate(c))} ${__('/ ημέρα')}</span><div class="total num" style="margin-top:.35rem">${eur(curRate(c)*t.days)}<small>${__('σύνολο για')} ${t.days} ${dw(t.days)}</small></div></div>`
            : `<div class="req">${__('Τιμή κατόπιν αιτήματος')}<small>${__('Θα σας στείλουμε την τιμή με το link πληρωμής')}</small></div>`}
          ${state.unavail.has(c.id) ? `<span class="off-note">${__('Μη διαθέσιμο για αυτές τις ημερομηνίες')}</span>` : `<button class="btn btn-primary" type="button" data-car="${c.id}">${__('Επιλογή')}</button>`}
        </div>
      </article>`).join('') : `<p class="empty">${__('Δεν βρέθηκαν διαθέσιμα οχήματα σε αυτή την κατηγορία.')}</p>`}</div>`;
  chips($('#res-chips'), state.resCat, cat=>{ state.resCat=cat; renderCars(); });
  $('#res-list').onclick = e => { const b=e.target.closest('[data-car]'); if(b){ state.carId=b.dataset.car; location.hash='extras'; return; } const q=e.target.closest('[data-qv]'); if(q) openQV(q.dataset.qv); };
  renderSummary('cars');
}
function renderExtras(){
  const car = carById(state.carId);
  $('#flow-main').innerHTML = `
    <div class="flow-head"><div><h1 class="disp flow-title">${__('Πρόσθετα &amp; υπηρεσίες')}</h1><p class="muted">${__('Προσθέστε ό,τι χρειάζεστε για το')} ${esc(car.name)}${__('. Η σύνοψη ενημερώνεται αμέσως.')}</p></div>
      <a class="btn btn-ghost btn-sm" href="#cars">${icon('back')}${__('Αλλαγή οχήματος')}</a></div>
    <section class="panel">
      ${extrasFor(car).map(x=>{ const q=state.extras[x.id]; const price = x.onReq ? __('Τιμή κατόπιν αιτήματος') : x.free ? __('Δωρεάν') : x.flat!=null ? eur(x.flat) : `${eur(x.perDay)} ${__('/ ημέρα')}${x.cap!=null?` ${__('· έως')} ${eur(x.cap)}`:''}`;
        return `<div class="extra"><div><b>${x.name}</b><small>${x.desc} · ${price}</small></div>
          ${x.max===1 ? `<label class="switch"><input type="checkbox" data-x="${x.id}" ${q?'checked':''} aria-label="${x.name}"><span></span></label>`
            : `<div class="qty" role="group" aria-label="${x.name}"><button type="button" data-dec="${x.id}" ${q<=0?'disabled':''} aria-label="${__('Λιγότερα')}">−</button><output class="num" aria-live="polite">${q}</output><button type="button" data-inc="${x.id}" ${q>=x.max?'disabled':''} aria-label="${__('Περισσότερα')}">+</button></div>`}
        </div>`; }).join('')}
    </section>`;
  const main = $('#flow-main');
  main.onclick = e => {
    const inc=e.target.closest('[data-inc]'), dec=e.target.closest('[data-dec]');
    if(inc){ const x=EXTRAS.find(z=>z.id===inc.dataset.inc); state.extras[x.id]=Math.min(x.max,state.extras[x.id]+1); }
    else if(dec){ state.extras[dec.dataset.dec]=Math.max(0,state.extras[dec.dataset.dec]-1); }
    else return;
    const y=window.scrollY; renderExtras(); window.scrollTo(0,y);
  };
  main.querySelectorAll('[data-x]').forEach(cb=>cb.onchange=()=>{ state.extras[cb.dataset.x]=cb.checked?1:0; renderSummary('extras'); });
  renderSummary('extras');
}
function renderDetails(){
  const c = state.c; const t = trip(); const car = carById(state.carId);
  const needsAddr = false;
  const travelLbl = t.pickLoc==='airport' ? __('Αριθμός πτήσης') : t.pickLoc==='newport' ? __('Πλοίο / δρομολόγιο') : __('Αριθμός πτήσης ή πλοίου');
  const opt = __('<span class="muted" style="text-transform:none;letter-spacing:0;font-weight:500">(προαιρετικό)</span>');
  $('#flow-main').innerHTML = `
    <div class="flow-head"><div><h1 class="disp flow-title">${__('Στοιχεία οδηγού')}</h1><p class="muted">${__('Δεν χρειάζεται λογαριασμός. Θα σας στείλουμε την επιβεβαίωση και το link πληρωμής στο email σας.')}</p></div>
      <a class="btn btn-ghost btn-sm" href="#extras">${icon('back')}${__('Πίσω')}</a></div>
    <form id="details-form" novalidate>
      <div class="form-msg" id="form-msg" role="alert" hidden></div>
      <div class="hp" aria-hidden="true"><label for="f-website">Website</label><input id="f-website" tabindex="-1" autocomplete="off"></div>
      <section class="panel"><h2 class="panel-title" style="margin-bottom:1rem">${__('Κύριος οδηγός')}</h2>
        <div class="form-grid">
          <div class="field"><label for="f-first">${__('Όνομα')}</label><input class="control" id="f-first" autocomplete="given-name" value="${esc(c.first)}" required></div>
          <div class="field"><label for="f-last">${__('Επώνυμο')}</label><input class="control" id="f-last" autocomplete="family-name" value="${esc(c.last)}" required></div>
          <div class="field"><label for="f-email">Email</label><input class="control" id="f-email" type="email" autocomplete="email" value="${esc(c.email)}" required><span class="hint">${__('Εδώ θα λάβετε το link πληρωμής.')}</span></div>
          <div class="field"><label for="f-phone">${__('Κινητό')}</label><div class="phone-in"><select class="control" id="f-prefix" aria-label="${__('Κωδικός χώρας')}">${PREFIXES.map(p=>`<option${p===c.prefix?' selected':''}>${p}</option>`).join('')}</select><input class="control" id="f-phone" type="tel" autocomplete="tel-national" value="${esc(c.phone)}" required></div></div>
          <div class="field full"><label for="f-country">${__('Χώρα διαμονής')}</label><select class="control" id="f-country">${COUNTRIES.map(x=>`<option${x===c.country?' selected':''}>${x}</option>`).join('')}</select></div>
        </div></section>
      <section class="panel"><h2 class="panel-title" style="margin-bottom:1rem">${__('Άφιξη &amp; παράδοση')}</h2>
        <div class="form-grid">
          <div class="field ${needsAddr?'':'full'}"><label for="f-flight">${travelLbl} ${opt}</label><input class="control" id="f-flight" value="${esc(c.flight)}" placeholder="${__('π.χ. A3 360 ή Seajets')}"><span class="hint">${__('Παρακολουθούμε τις καθυστερήσεις ώστε να σας περιμένουμε.')}</span></div>
          ${needsAddr?`<div class="field"><label for="f-address">${__('Ξενοδοχείο ή βίλα')}</label><input class="control" id="f-address" value="${esc(c.address)}" required></div>`:''}
          <div class="field full"><label for="f-notes">${__('Σχόλια')} ${opt}</label><textarea class="control" id="f-notes" placeholder="${__('π.χ. φτάνουμε με το τελευταίο πλοίο της ημέρας')}">${esc(c.notes)}</textarea></div>
        </div></section>
      <section class="panel" style="display:grid;gap:.8rem">
        <label class="check"><input type="checkbox" id="f-lic" ${c.lic?'checked':''}><span>${__('Ο οδηγός έχει δίπλωμα σε ισχύ για')} ${car.type==='moto'?__('μοτοσικλέτα'):__('αυτοκίνητο')}.</span></label>
        <label class="check"><input type="checkbox" id="f-terms" ${c.terms?'checked':''}><span>${__('Διάβασα και αποδέχομαι τους')} <a href="${V.termsUrl}" target="_blank">${__('όρους και προϋποθέσεις ενοικίασης')}</a> ${__('(προϋποθέσεις οδηγού, έγγραφα παραλαβής, ακύρωση, ασφάλεια) και την')} <a href="${V.privacyUrl}" target="_blank">${__('πολιτική απορρήτου')}</a>.</span></label>
        <label class="check"><input type="checkbox" id="f-mkt" ${c.mkt?'checked':''}><span>${__('Θέλω να λαμβάνω προσφορές από τη Vision με email.')} <span class="muted">${__('Μπορείτε να διαγραφείτε οποιαδήποτε στιγμή.')}</span></span></label>
      </section>
    </form>`;
  const f = $('#details-form');
  const read = () => { Object.assign(state.c, { first:$('#f-first').value.trim(), last:$('#f-last').value.trim(), email:$('#f-email').value.trim(), prefix:$('#f-prefix').value, phone:$('#f-phone').value.trim(), country:$('#f-country').value, flight:$('#f-flight').value.trim(), address:$('#f-address')?$('#f-address').value.trim():'', notes:$('#f-notes').value.trim(), lic:$('#f-lic').checked, terms:$('#f-terms').checked, mkt:$('#f-mkt').checked }); };
  f.addEventListener('input', read);
  f.addEventListener('submit', e=>{
    e.preventDefault(); read();
    const bad = [];
    const mark = (id, ok) => { const el=$('#'+id); if(el) el.setAttribute('aria-invalid', ok?'false':'true'); if(!ok) bad.push(id); };
    mark('f-first', !!state.c.first); mark('f-last', !!state.c.last);
    mark('f-email', /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(state.c.email));
    mark('f-phone', state.c.phone.replace(/\D/g,'').length >= 6);
    if(needsAddr) mark('f-address', !!state.c.address);
    const msg = $('#form-msg');
    if(bad.length){ msg.textContent=__('Συμπληρώστε σωστά τα πεδία που έχουν σημειωθεί.'); msg.hidden=false; $('#'+bad[0]).focus(); return; }
    if(!state.c.lic){ msg.textContent=__('Η ενοικίαση απαιτεί οδηγό με δίπλωμα σε ισχύ.'); msg.hidden=false; $('#f-lic').focus(); return; }
    if(!state.c.terms){ msg.textContent=__('Για να σταλεί η κράτηση, αποδεχτείτε τους όρους ενοικίασης.'); msg.hidden=false; $('#f-terms').focus(); return; }
    msg.hidden = true; createBooking();
  });
  renderSummary('details');
}
async function createBooking(){
  const t = trip(); const c = state.c; const car = carById(state.carId);
  const ex = {}; extrasFor(car).forEach(x=>{ if(state.extras[x.id]) ex[x.id]=state.extras[x.id]; });
  const msg = $('#form-msg'); const btns = document.querySelectorAll('[form="details-form"]');
  btns.forEach(b=>{ b.disabled=true; b.dataset.t=b.textContent; b.textContent=__('Αποστολή…'); });
  try{
    const r = await fetch(V.bookingUrl, { method:'POST', headers:{'Content-Type':'application/json', 'Accept':'application/json', 'X-CSRF-TOKEN':V.csrf},
      body: JSON.stringify({ vehicle:car.id, pickup_location:t.pickLoc, pickup_address:t.pickAddr, return_location:t.retLoc, return_address:t.retAddr,
        pickup_at:state.s.pd+' '+state.s.pt, return_at:state.s.rd+' '+state.s.rt, extras:ex,
        first_name:c.first, last_name:c.last, email:c.email, phone_prefix:c.prefix, phone:c.phone, country:c.country,
        travel_ref:c.flight, notes:c.notes, licence:c.lic, terms:c.terms, marketing:c.mkt, lang:V.lang, website:($('#f-website')||{}).value||'' }) });
    const d = await r.json().catch(()=>({}));
    if(!r.ok){
      if(r.status===409){ state.unavail.add(car.id); }
      msg.textContent = d.message || __('Κάτι πήγε στραβά. Δοκιμάστε ξανά ή καλέστε μας στο ')+V.phone+'.';
      msg.hidden = false; msg.scrollIntoView({block:'center', behavior:'smooth'}); return;
    }
    state.done = { ref:d.reference, first:c.first, email:c.email, carId:car.id, trip:t, q:quote(car) };
    // Conversion for Google Tag Manager / Google Ads (no personal data).
    (window.dataLayer=window.dataLayer||[]).push({event:'booking_request', booking_ref:d.reference, vehicle:car.name, vehicle_type:car.type,
      rental_days:state.done.q.days, value:state.done.q.total ?? undefined, currency:'EUR'});
    state.extras = noExtras(); state.c.notes = ''; state.availKey = '';
    location.hash = 'done';
  } catch(err){
    msg.textContent = __('Δεν ήταν δυνατή η σύνδεση. Ελέγξτε το internet σας και δοκιμάστε ξανά.'); msg.hidden = false;
  } finally {
    btns.forEach(b=>{ b.disabled=false; if(b.dataset.t) b.textContent=b.dataset.t; });
  }
}
function renderDone(){
  const b = state.done;
  if(!b){ location.hash='home'; return; }
  const car = carById(b.carId); const t = b.trip; const q = b.q;
  $('#flow-main').innerHTML = `
    <div class="done-hero"><img src="${M}h-windmill.webp" alt=""><div>
      <p class="eyebrow">${__('Λάβαμε την προκράτησή σας')}</p>
      <h1 class="disp">${__('Ευχαριστούμε,')} ${esc(b.first)}.</h1>
      <p>${__('Κρατάμε το όχημα για εσάς. Σύντομα θα λάβετε στο')} <b style="color:#fff">${esc(b.email)}</b> ${__('email με')} ${q.req?__('την τελική τιμή και '):''}${__('την προκαταβολή που επιβεβαιώνει την κράτηση.')}</p>
      <span class="ref">${__('Κωδικός προκράτησης')} ${esc(b.ref)}</span></div>
    </div>
    <section class="panel" style="margin-top:1rem"><h2 class="panel-title">${__('Τι ακολουθεί')}</h2>
      <ol class="timeline">
        <li class="ok"><span class="dot">${icon('check','style="width:16px;height:16px"')}</span><div><b>${__('Η προκράτηση καταχωρήθηκε')}</b><p>${esc(car.name)} ${__('από')} ${dFmt.format(t.pick)}.</p></div></li>
        <li class="next"><span class="dot">2</span><div><b>${__('Προκαταβολή')}</b><p>${__('Θα σας στείλουμε email με')} ${q.req?__('την τελική τιμή και '):__('το σύνολο και ')}${__('την προκαταβολή, με ασφαλή πληρωμή μέσω Viva Wallet.')}</p></div></li>
        <li><span class="dot">3</span><div><b>${__('Επιβεβαίωση &amp; προσυμβόλαιο')}</b><p>${__('Μόλις λάβουμε την προκαταβολή, η κράτηση επιβεβαιώνεται και σας στέλνουμε το προσυμβόλαιο.')}</p></div></li>
        <li><span class="dot">4</span><div><b>${__('Παράδοση')}</b><p>${__('Εξοφλείτε το υπόλοιπο και παραλαμβάνετε:')} ${esc(place(t.pickLoc,t.pickAddr,true))}, ${dFmt.format(t.pick)} ${__('στις')} ${tFmt(t.pick)}.</p><p><b>${__('Φέρτε μαζί σας:')}</b> ${__('δίπλωμα οδήγησης, ταυτότητα ή διαβατήριο και πρόσφατο λογαριασμό ρεύματος, νερού ή τηλεφώνου με τη διεύθυνση μόνιμης κατοικίας σας. Πιστωτική κάρτα δεν χρειάζεται.')}</p></div></li>
      </ol>
      <p class="hint" style="margin-top:.6rem">${__('Για οποιαδήποτε αλλαγή, καλέστε μας στο')} <a href="tel:${esc(V.phoneTel)}">${esc(V.phone)}</a> ${__('ή στείλτε μας στο WhatsApp με τον κωδικό της κράτησης.')}</p>
    </section>`;
  $('#mobile-bar').hidden = true;
  $('#flow-side').innerHTML = `<div class="summary"><div class="ph">${photo(car)}</div><div class="sum-body"><h3>${esc(car.name)}</h3>
    <ul class="sum-lines num">${q.lines.map(l=>`<li><span>${esc(l.label)}</span><span>${lineAmt(l)}</span></li>`).join('')}</ul>
    ${totalBlock(q)}</div></div>`;
}
/* ---------- Availability for the chosen dates ---------- */
async function loadAvail(){
  const key = state.s.pd+state.s.pt+state.s.rd+state.s.rt;
  if(key===state.availKey) return false;
  state.availKey = key;
  try{
    const r = await fetch(V.availabilityUrl+'?'+new URLSearchParams({from:state.s.pd+' '+state.s.pt, to:state.s.rd+' '+state.s.rt}), {headers:{'Accept':'application/json'}});
    if(!r.ok) return false;
    const d = await r.json(); state.unavail = new Set(d.unavailable||[]); return true;
  } catch(e){ return false; }
}

let toastT;
function toast(msg){ const t=$('#toast'); t.textContent=msg; t.hidden=false; clearTimeout(toastT); toastT=setTimeout(()=>t.hidden=true, 2800); }
const HOME_ANCHORS = ['book','types','fleet','finder','reels','services','how','locations','faq','contact'];
function route(){
  const h = (location.hash||'').replace('#','') || 'home';
  closeQV(true); closeModal('lb', true);
  document.body.classList.remove('in-flow');
  if(STEPS.some(s=>s.id===h)){
    if((h==='extras'||h==='details') && !state.carId){ location.replace('#cars'); return; }
    if(h==='done' && !state.done){ location.replace('#home'); return; }
    $('#view-home').hidden = true; $('#view-flow').hidden = false; document.body.classList.add('in-flow');
    renderTripBar(); renderStepper(h);
    if(h==='cars'){ renderCars(); loadAvail().then(ch=>{ if(ch && location.hash==='#cars') renderCars(); }); } else if(h==='extras') renderExtras(); else if(h==='details') renderDetails(); else renderDone();
    window.scrollTo(0,0); return;
  }
  $('#view-home').hidden = false; $('#view-flow').hidden = true; $('#mobile-bar').hidden = true;
  renderHome(); syncSearch();
  if(HOME_ANCHORS.includes(h)){
    const target = h==='book' ? $('#search') : $('#'+h);
    requestAnimationFrame(()=>{ const y = target.getBoundingClientRect().top + window.scrollY - 84; window.scrollTo({top: Math.max(0,y), behavior:'smooth'}); if(h==='book') $('#s-pick').focus({preventScroll:true}); });
  } else window.scrollTo(0,0);
}
document.addEventListener('click', e=>{
  const g = e.target.closest('[data-go],[data-type],[data-qv-link],#slides [data-qv]');
  if(!g || g.closest('#home-tiles,#finder-res,#res-list,#finder-form')) return;
  if(g.dataset.qvLink){ e.preventDefault(); openQV(g.dataset.qvLink); return; }
  go(g);
});
initSearch(); initStatic(); initSlider(); initModals(); initFinder();
window.addEventListener('hashchange', route);
route();
// Links from the category pages: /?v=wrangler opens that vehicle.
(()=>{ const v=new URLSearchParams(location.search).get('v'); if(v && CARS.some(c=>c.id===v && c.on)) openQV(v); })();
})();
