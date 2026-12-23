// Draft pages (tutorials, tools, info) in one language. Signed-in wp-admin tab: SHA set, eval browser.js, browser-draft.js, browser-covers.js, then this file.
// runP('es',['115','117',…]) (not awaited; hub 115 first), poll LOG.join('\n')+ST.done. Reads tmpup/pg<ID>.<lang>.json (pg.py build).
// Safe to run again: a page with the same slug gets the new content + Rank Math again (status is never changed), links are checked.
window.HUB={fr:963,de:962,nl:1970};window.XT={'2421':{en:'2421',fr:'2464',de:'2465',nl:'2466'}};   // refund pages were never linked together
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
window.runT=async()=>{ST.done=0;const J=await fetch(`https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/${SHA}/tmpup/terms.json`).then(r=>r.json());for(const t of J){try{const u='/wp/v2/'+(t.tax=='category'?'categories/':'tags/')+t.id;if(t.d)await api('POST',u,{description:t.d});await api('POST','/rankmath/v1/updateMeta',{objectID:t.id,objectType:'term',meta:{rank_math_title:t.t,rank_math_description:t.m}});const v=await api('GET',u+'?context=edit');LOG.push(`term ${t.id} ${t.lang} ${v.slug} ${v.description.length}/${t.d.length} ${v.description===t.d?'OK':'DIFF'}`)}catch(e){LOG.push('ERR term '+t.id+' '+e.message)}}ST.done=1};
'loaded pages'
