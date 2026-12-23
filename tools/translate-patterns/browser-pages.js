// Draft pages (tutorials, tools, info) in one language. Signed-in wp-admin tab: SHA set, eval browser.js, browser-draft.js, browser-covers.js, then this file.
// runP('es',['115','117',…]) (not awaited; hub 115 first), poll LOG.join('\n')+ST.done. Reads tmpup/pg<ID>.<lang>.json (pg.py build).
// Safe to run again: a page with the same slug gets the new content + Rank Math again (status is never changed), links are checked.
window.HUB={fr:963,de:962,nl:1970,es:5785,it:5852};window.XT={'2421':{en:'2421',fr:'2464',de:'2465',nl:'2466'}};   // refund pages were never linked together
window.oneP=async(L,id)=>{
 const p=await fetch(`https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/${SHA}/tmpup/pg${id}.${L}.json`).then(r=>{if(!r.ok)throw new Error('raw '+r.status);return r.json()});
 let c=p.content,fm=0;
 if(id=='115'){fm=3374;for(const k of Object.keys(CV.p)){const m=await api('GET','/wp/v2/media/'+await cvUp(k,L,p._slugs[k])+'?_fields=source_url,media_details');const en=CI[k].src.split('/').pop().replace('.jpg','');const u=(m.media_details.sizes.medium_large||{}).source_url||m.source_url;c=c.replace(new RegExp('https?://[^"\\s]*'+en+'(-768x403)?\\.jpg','g'),u)}}
 else if(CV.p[id])fm=await cvUp(id,L,p.slug);
 const body={title:p.title,slug:p.slug,content:c,comment_status:'closed',ping_status:'closed'};if(p.excerpt)body.excerpt=p.excerpt;if(fm)body.featured_media=fm;
 if(p._parent=='115'){if(!HUB[L])throw new Error('no hub '+L);body.parent=HUB[L]}
 const ex=(await api('GET',`/wp/v2/pages?slug=${p.slug}&status=publish,future,draft,private&_fields=id,status,slug`)).find(x=>x.slug==p.slug);if(ex&&ex.status!='draft'&&(await trs(id))[L]!=ex.id)throw new Error('SLUG TAKEN by '+ex.id+' '+p.slug);let q;   // never touch a page of another language
 if(ex)q=await api('POST','/wp/v2/pages/'+ex.id,body);else q=await api('POST','/wp/v2/pages?lang='+L,{...body,status:'draft'});
 if(id=='115')HUB[L]=q.id;
 const rm={};for(const k in p._rm)if(p._rm[k]&&p._rm[k].length)rm[k]=p._rm[k];await api('POST','/rankmath/v1/updateMeta',{objectID:q.id,objectType:'post',meta:rm});
 LOG.push([id,L,q.id,q.status,q.slug,q.parent,q.featured_media,ex?'UPDATED':'NEW'].join(' '));
 const T={...(XT[id]||{}),...await trs(id)};for(const k in XT[id]||{})if(!T[k]||T[k]=='0')T[k]=XT[id][k];if(T[L]==q.id&&!XT[id])return LOG.push('link '+id+' '+L+' ALREADY');
 const h=await fetch(`/wp-admin/post.php?post=${q.id}&action=edit`).then(r=>r.text());const d=new DOMParser().parseFromString(h,'text/html');
 const url=JSON.parse((h.match(/_wpMetaBoxUrl\s*=\s*("[^"]+")/)||[])[1]);const fd=new FormData();
 for(const f of d.querySelectorAll('form.metabox-base-form, form.metabox-location-side, .metabox-location-side form'))for(const [k,v] of new FormData(f))fd.append(k,v);
 const lc=fd.get('post_lang_choice');fd.set('post_tr_lang[en]',String(id));const O=Object.keys(T).filter(l=>l!=L&&l!='en');for(const l of O)fd.set(`post_tr_lang[${l}]`,String(T[l]||0));
 await fetch(url,{method:'POST',body:fd});const V=await trs(id);
 LOG.push(`link ${id}: ${L}=${V[L]} lang ${lc} ${V[L]==q.id&&O.every(l=>(V[l]||0)==(T[l]||0))?'OK':'FAILED '+JSON.stringify([T,V])}`)};
window.runP=async(L,ids)=>{ST.done=0;for(const id of ids)for(let k=0;k<3;k++){const n=LOG.length;try{window.N=await fetch('/wp-admin/admin-ajax.php?action=rest-nonce').then(r=>r.text());await oneP(L,id)}catch(e){LOG.push('ERR '+id+' '+e.message)}
 if(LOG.slice(n).some(x=>/ OK$|ALREADY/.test(x)))break;await new Promise(r=>setTimeout(r,15000))}ST.done=1};
// category + tag texts: runT() after terms-text.py; writes description + Rank Math title / description
window.runT=async()=>{ST.done=0;const J=await fetch(`https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/${SHA}/tmpup/terms.json`).then(r=>r.json());for(const t of J){try{const u='/wp/v2/'+(t.tax=='category'?'categories/':'tags/')+t.id;if(t.d)await api('POST',u,{description:t.d});await api('POST','/rankmath/v1/updateMeta',{objectID:t.id,objectType:'term',meta:{rank_math_title:t.t,...(t.m?{rank_math_description:t.m}:{})}});const v=await api('GET',u+'?context=edit');LOG.push(`term ${t.id} ${t.lang} ${v.slug} ${v.description.length}/${t.d.length} ${!t.d||v.description===t.d?'OK':'DIFF'}`)}catch(e){LOG.push('ERR term '+t.id+' '+e.message)}}ST.done=1};
// ES / IT pattern posts: English tutorial / tool links -> links of the same language, "(en inglés)" removed. runL('es')
window.runL=async L=>{ST.done=0;const B=`https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/${SHA}/tools/translate-patterns/`;const HR=(await fetch(B+'pages/href.json').then(r=>r.json()))[L];
 const sl=(await fetch(B+(L=='es'?'es-slugs.txt':'it-keys.txt')).then(r=>r.text())).split('\n').filter(l=>l&&l[0]!='#').map(l=>l.split('|')[1]);const miss=new Set();let ok=0,same=0;
 for(let k=0;k<sl.length;k+=8){try{window.N=await fetch('/wp-admin/admin-ajax.php?action=rest-nonce').then(r=>r.text());const P=await api('GET','/wp/v2/posts?context=edit&per_page=20&status=draft,publish,future&_fields=id,slug,content&slug='+sl.slice(k,k+8).join(','));
  for(const p of P){const o=p.content.raw;const f=(m,h,a)=>{if(HR[h])return `href="${HR[h]}${a||''}"`;if(!/^\/(es|it|wp-content)\//.test(h))miss.add(h);return m};
   let c=o.replace(/<a href="(\/(?!es\/|it\/)[^"#]*)(#[^"]*)?">((?:(?!<\/a>)[\s\S])*)<\/a> \((?:en inglés|in inglese)\)/g,(m,h,a,t)=>HR[h]?`<a href="${HR[h]}${a||''}">${t}</a>`:m);c=c.replace(/href="(\/[^"#]*)(#[^"]*)?"/g,f);
   if(c===o){same++;continue}const q=await api('POST','/wp/v2/posts/'+p.id+'?context=edit',{content:c});if(q.content.raw===c)ok++;else LOG.push('DIFF '+p.id+' '+p.slug)}}catch(e){LOG.push('ERR relink '+k+' '+e.message)}ST.k=k}
 LOG.push(`relink ${L}: ${ok} changed, ${same} already right of ${sl.length}, unknown links: ${[...miss].join(' ')}`);ST.done=1};
// tool covers (tmpup/<file>.jpg + toolcovers.<lang>.json from tool-covers.py) -> featured image. ids: {'1697':pageId,…}
window.runC=async(L,ids)=>{ST.done=0;const B=`https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/${SHA}/tmpup/`;for(const c of await fetch(B+`toolcovers.${L}.json`).then(r=>r.json())){try{let m=(await api('GET','/wp/v2/media?per_page=20&_fields=id,source_url&search='+encodeURIComponent(c.file.replace('.jpg','')))).find(x=>x.source_url.endsWith('/'+c.file));
 if(!m){const b=await fetch(B+c.file).then(r=>r.blob());m=await api('POST','/wp/v2/media',new Blob([b],{type:'image/jpeg'}),{'Content-Disposition':`attachment; filename="${c.file}"`,'Content-Type':'image/jpeg'});await api('POST','/wp/v2/media/'+m.id,{alt_text:c.alt,title:c.title})}
 const q=await api('POST','/wp/v2/pages/'+ids[c.id],{featured_media:m.id});LOG.push(`cover ${c.id} ${L} page ${q.id} ${q.status} media ${q.featured_media}`)}catch(e){LOG.push('ERR cover '+c.id+' '+e.message)}}ST.done=1};
'loaded pages'
