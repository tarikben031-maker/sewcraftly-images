// Drafts in any extra language (it, es…). Signed-in wp-admin tab: eval browser.js first (api, LOG, ST), then this file, then runD('it',[ids]) (not awaited), poll LOG / ST.done.
// Creates cover + draft + Rank Math, links it in Polylang to every existing version, retries 4 times. Safe to run again (EXISTS / ALREADY, Rank Math is written again).
window.trs=async(post)=>{const d=new DOMParser().parseFromString(await fetch(`/wp-admin/post.php?post=${post}&action=edit`).then(r=>r.text()),'text/html');const o={};d.querySelectorAll('input[name^="post_tr_lang"]').forEach(i=>o[i.name.slice(13,15)]=i.value);return o};
window.oneD=async (LX,id)=>{
 const base=`https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/${SHA}/tmpup/`;
 const p=await fetch(base+`${id}.${LX}.json`).then(r=>{if(!r.ok)throw new Error('raw '+LX+id+' '+r.status);return r.json()});
 let es;const ex=await api('GET',`/wp/v2/posts?slug=${p.slug}&status=publish,future,draft&_fields=id,status`);
 if(ex.length){es=ex[0].id;await api('POST','/rankmath/v1/updateMeta',{objectID:es,objectType:'post',meta:p._rm});LOG.push('EXISTS '+p.slug+' '+es)}
 else{
  const stem=p._cover.replace('.jpg','');let m=(await api('GET','/wp/v2/media?per_page=20&_fields=id,source_url&search='+encodeURIComponent(stem))).find(x=>x.source_url.endsWith('/'+p._cover));   // upload kept from a failed try
  const bl=m?null:await fetch(base+p._cover).then(r=>r.blob());
  if(!m)m=await api('POST','/wp/v2/media',new Blob([bl],{type:'image/jpeg'}),{'Content-Disposition':`attachment; filename="${p._cover}"`,'Content-Type':'image/jpeg'});
  await api('POST','/wp/v2/media/'+m.id,{alt_text:p._coveralt,title:p.title});
  const body={};for(const k in p)if(k[0]!='_')body[k]=p[k];
  body.content=body.content.replaceAll('@@CID@@',m.id).replaceAll('@@CURL@@',m.source_url);body.featured_media=m.id;body.status='draft';
  const q=await api('POST','/wp/v2/posts?lang='+LX,body);es=q.id;
  await api('POST','/rankmath/v1/updateMeta',{objectID:q.id,objectType:'post',meta:p._rm});
  LOG.push([id,LX,q.id,q.status,q.slug,m.id].join(' '))}
 const T=await trs(id);if(T[LX]==es)return LOG.push('link '+id+' ALREADY');
 const h=await fetch(`/wp-admin/post.php?post=${es}&action=edit`).then(r=>r.text());const d=new DOMParser().parseFromString(h,'text/html');
 const url=JSON.parse((h.match(/_wpMetaBoxUrl\s*=\s*("[^"]+")/)||[])[1]);const fd=new FormData();
 for(const f of d.querySelectorAll('form.metabox-base-form, form.metabox-location-side, .metabox-location-side form'))for(const [k,v] of new FormData(f))fd.append(k,v);
 fd.set('post_tr_lang[en]',String(id));const O=Object.keys(T).filter(l=>l!=LX);for(const l of O)fd.set(`post_tr_lang[${l}]`,String(T[l]||0));
 await fetch(url,{method:'POST',body:fd});
 const V=await trs(id);
 LOG.push(`link ${id}: ${LX}=${V[LX]} ${V[LX]==es&&O.every(l=>V[l]==T[l])?'OK':'FAILED '+JSON.stringify([T,V])}`)};
window.runD=async (LX,ids)=>{ST.done=0;for(const id of ids)for(let k=0;k<4;k++){const n=LOG.length;try{window.N=await fetch('/wp-admin/admin-ajax.php?action=rest-nonce').then(r=>r.text());await oneD(LX,id)}catch(e){LOG.push('ERR '+id+' '+e.message)}
 if(LOG.slice(n).some(x=>/ OK$|ALREADY/.test(x)))break;await new Promise(r=>setTimeout(r,20000))}ST.done=1};
'loaded drafts'
