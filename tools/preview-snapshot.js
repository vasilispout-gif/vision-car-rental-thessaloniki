// Usage: php artisan serve --port=8765 (with demo data), then
//   ADMIN_PASSWORD=... node tools/preview-snapshot.js <out-dir>
// Saves a clickable copy of the site and admin for the preview in Claude (nothing is saved there).
// Crawl the running Laravel app and save a clickable static copy (no saving of data).
const {chromium}=require('playwright'); const fs=require('fs'); const path=require('path');
const B='http://127.0.0.1:8765', OUT=process.argv[2];
const tomorrow=(()=>{const d=new Date();d.setDate(d.getDate()+1);return d.toISOString().slice(0,10)})();
const nextYear=String(new Date().getFullYear()+1);
function norm(u){ // returns canonical path+query or null if not crawlable
  let x; try{ x=new URL(u,B);}catch(e){return null}
  if(x.origin!==B) return null;
  let p=x.pathname.replace(/\/+$/,'')||'/';
  if(/\/(logout|export)/.test(p)) return null;
  if(/\/(css|js|images|video)\//.test(p)) return null;
  const q=x.searchParams, keep=new URLSearchParams();
  const allow={ '/admin':['status','when','page'], '/admin/bookings':['status','when','page'], '/admin/customers':['page'], '/admin/calendar':['days'], '/admin/schedule':['date'], '/admin/pricing':['year'], '/admin/stats':['period'] };
  for(const k of (allow[p]||[])) if(q.get(k)) keep.set(k,q.get(k));
  if(p==='/admin/schedule' && keep.get('date') && keep.get('date')!==tomorrow) return null;
  if(p==='/admin/calendar' && q.get('start')) return null;
  if(p==='/admin/pricing' && keep.get('year') && ![nextYear,String(new Date().getFullYear())].includes(keep.get('year'))) return null;
  if(p==='/admin/stats' && keep.get('period')==='custom') return null;
  if((p==='/admin'||p==='/admin/bookings') && keep.get('page') && Number(keep.get('page'))>4) return null;
  if(/\/contract\.pdf$/.test(p)) return null;
  if(p==='/admin/bookings/create') return p;
  const s=keep.toString(); return p+(s?'?'+s:'');
}
function fileOf(key){ if(key==='/') return 'site.html'; return key.replace(/^\//,'').replace(/[\/?=&]+/g,'-').replace(/-+$/,'')+'.html'; }
(async()=>{
  const b=await chromium.launch(); const ctx=await b.newContext(); const p=await ctx.newPage();
  await p.goto(B+'/admin/login'); const loginHtml=await p.content();
  await p.fill('#email','admin@vision.local'); await p.fill('#password',process.env.ADMIN_PASSWORD||''); await p.click('button[type=submit]'); await p.waitForLoadState();
  const start=['/', '/oroi', '/aporrito', '/admin', '/admin/bookings', '/admin/bookings/1/contract', '/admin/schedule', '/admin/schedule?date='+tomorrow, '/admin/calendar', '/admin/customers', '/admin/fleet', '/admin/pricing?year='+nextYear, '/admin/stats', '/admin/settings', '/admin/users', '/admin/account', '/admin/bookings/create'];
  const seen=new Map(); const queue=start.map(norm); const pages={}; const counts={};
  while(queue.length && seen.size<600){
    const key=queue.shift(); if(!key||seen.has(key)) continue;
    const caps=[[/^\/admin\/bookings\/\d+$/,90],[/^\/admin\/customers\/\d+$/,50],[/^\/admin\/bookings\/\d+\/edit$/,10],[/^\/admin\?/,9],[/^\/admin\/bookings\?/,9],[/^\/admin\/bookings\/\d+\/contract$/,12],[/^\/admin\/customers\?page/,2]];
    const cap=caps.find(c=>c[0].test(key)); if(cap){ cap.n=(counts[cap[0]]=(counts[cap[0]]||0)+1); if(counts[cap[0]]>cap[1]) continue; }
    seen.set(key,fileOf(key));
    const r=await ctx.request.get(B+key); if(r.status()!==200){ seen.delete(key); continue; }
    const html=await r.text(); pages[key]=html;
    for(const m of html.matchAll(/href="([^"#]+)/g)){ const k=norm(m[1].replace(/&amp;/g,'&')); if(k && !seen.has(k)) queue.push(k); }
  }
  pages['/admin/login']=loginHtml; seen.set('/admin/login','admin-login.html');
  const topbar=(key)=>{const isAdmin=key.startsWith('/admin');return `<div style="background:#FBC601;color:#161200;font:500 14px Commissioner,system-ui,sans-serif;position:relative;z-index:100"><div style="max-width:1400px;margin:0 auto;display:flex;flex-wrap:wrap;gap:.4rem 1rem;align-items:center;justify-content:space-between;padding:.45rem max(16px,env(safe-area-inset-right,0px)) .45rem max(16px,env(safe-area-inset-left,0px))"><span><b>Δοκιμαστική προβολή.</b> Το κανονικό σύστημα με δοκιμαστικά δεδομένα· οι αλλαγές δεν αποθηκεύονται.</span><nav style="display:flex;gap:.3rem"><a href="index.html" style="text-decoration:none;font-weight:700;padding:.2rem .7rem;border-radius:99px;color:${isAdmin?'#161200':'#FBC601'};background:${isAdmin?'transparent':'#161200'};box-shadow:${isAdmin?'inset 0 0 0 1.5px rgba(0,0,0,.35)':'none'}">Ιστοσελίδα</a><a href="admin.html" style="text-decoration:none;font-weight:700;padding:.2rem .7rem;border-radius:99px;color:${isAdmin?'#FBC601':'#161200'};background:${isAdmin?'#161200':'transparent'};box-shadow:${isAdmin?'none':'inset 0 0 0 1.5px rgba(0,0,0,.35)'}">Admin panel</a></nav></div></div>`;};
  const banner=`<div id="demo-bar" style="position:fixed;left:50%;bottom:16px;transform:translateX(-50%);z-index:9999;background:#FBC601;color:#161200;font:600 14px Commissioner,system-ui,sans-serif;padding:.6rem 1rem;border-radius:8px;box-shadow:0 6px 24px rgba(0,0,0,.4);display:none;max-width:calc(100% - 32px)"></div>
<script>(function(){var bar=document.getElementById('demo-bar'),t;function say(m){bar.textContent=m;bar.style.display='block';clearTimeout(t);t=setTimeout(function(){bar.style.display='none'},3200)}
document.addEventListener('submit',function(e){var f=e.target;e.preventDefault();
 if(/admin\\/login/.test(location.pathname)||f.querySelector('#password')&&f.querySelector('#email')){location.href='admin.html';return}
 if(/logout/.test(f.getAttribute('action')||'')){location.href='admin-login.html';return}
 if((f.getAttribute('method')||'get').toLowerCase()==='get'){say('Στη δοκιμαστική προβολή τα φίλτρα και η αναζήτηση δεν λειτουργούν. Δοκιμάστε τις έτοιμες επιλογές.');return}
 say('Δοκιμαστική προβολή: οι αλλαγές δεν αποθηκεύονται. Στο κανονικό σύστημα εδώ θα γινόταν η αποθήκευση.')},true);
document.addEventListener('click',function(e){var a=e.target.closest('a[data-demo-missing]');if(a){e.preventDefault();say('Αυτή η σελίδα δεν περιλαμβάνεται στη δοκιμαστική προβολή.')}},true);
window.confirm=function(){return true};})();</script>`;
  const fetchShim=`<script>(function(){var f=window.fetch;window.fetch=function(u,o){u=String(u);
 if(/availability/.test(u))return Promise.resolve(new Response(JSON.stringify({unavailable:[]}),{status:200,headers:{'Content-Type':'application/json'}}));
 if(/booking/.test(u)&&o&&o.method==='POST')return new Promise(function(r){setTimeout(function(){r(new Response(JSON.stringify({reference:'VSN-DEMO'}),{status:201,headers:{'Content-Type':'application/json'}}))},600)});
 return f.apply(this,arguments)}})();</script>`;
  const rewrite=(html,key)=>{
    html=html.replace(/(href|action)="([^"]*)"/g,(all,attr,u)=>{
      const raw=u.replace(/&amp;/g,'&'); if(!raw.startsWith(B)&&!raw.startsWith('/')) return all;
      const x=new URL(raw,B); if(/^\/(css|js|images|video)\//.test(x.pathname)) return `${attr}="${x.pathname.slice(1)}${x.search}"`;
      if(attr==='action') return `action="${x.pathname}"`;
      if(/\/logout/.test(x.pathname)) return `href="admin-login.html"`;
      const k=norm(raw); const hash=x.hash||'';
      if(k&&seen.has(k)) return `href="${seen.get(k)}${hash}"`;
      if(x.pathname.replace(/\/+$/,'')==='/admin/login') return 'href="admin-login.html"';
      return `href="#" data-demo-missing="1"`;
    });
    html=html.replace(/location\.href='([^']+)'/g,(all,u)=>{ const k=norm(u.replace(/&amp;/g,'&')); return k&&seen.has(k)?`location.href='${seen.get(k)}'`:`void 0`; });
    html=html.replace(new RegExp(B.replace(/[.]/g,'\\.')+'/(css|js|images|video)/','g'),'$1/');
    html=html.replace(/(src|poster|srcset|data-src)="\/(css|js|images|video)\//g,'$1="$2/');
    html=html.replace(/"(media|video|bookingUrl|availabilityUrl|termsUrl|privacyUrl)":"[^"]*"/g,(m,k)=>({media:'"media":"images/site/"',video:'"video":"video/"',bookingUrl:'"bookingUrl":"booking"',availabilityUrl:'"availabilityUrl":"availability"',termsUrl:'"termsUrl":"oroi.html"',privacyUrl:'"privacyUrl":"aporrito.html"'}[k]));
    html=html.replace(/https?:\\\/\\\/127\.0\.0\.1:8765\\\/images\\\//g,'images\\/');
    if(key==='/') html=html.replace('<script src="js/','\n'+fetchShim+'\n<script src="js/');
    html=html.replace(/<body([^>]*)>/,(m)=>m+topbar(key));
    html=html.replace('</body>',banner+'</body>');
    html=html.replace(/"url":"http:\\?\/\\?\/127\.0\.0\.1:8765"/,'"url":""');
    return html;
  };
  for(const [key,html] of Object.entries(pages)) fs.writeFileSync(path.join(OUT,seen.get(key)),rewrite(html,key));
  console.log('pages',Object.keys(pages).length);
  await b.close();
})();
