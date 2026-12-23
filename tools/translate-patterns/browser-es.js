// Spanish drafts. Signed-in wp-admin tab: eval browser.js first (api, nonce, LOG, ST), then this file, then runES([ids]) (not awaited), poll LOG / ST.done
window.trs=async(post)=>{const d=new DOMParser().parseFromString(await fetch(`/wp-admin/post.php?post=${post}&action=edit`).then(r=>r.text()),'text/html');const o={};d.querySelectorAll('input[name^="post_tr_lang"]').forEach(i=>o[i.name.slice(13,15)]=i.value);return o};
window.oneES=async id=>{
 const base=`https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/${SHA}/tmpup/`;
 const p=await fetch(base+`${id}.es.json`).then(r=>{if(!r.ok)throw new Error('raw '+id+' '+r.status);return r.json()});
 let es;const ex=await api('GET',`/wp/v2/posts?slug=${p.slug}&status=publish,future,draft&_fields=id,status`);
 if(ex.length){es=ex[0].id;LOG.push('EXISTS '+p.slug+' '+es)}
 else{
  const bl=await fetch(base+p._cover).then(r=>r.blob());
  const m=await api('POST','/wp/v2/media',new Blob([bl],{type:'image/jpeg'}),{'Content-Disposition':`attachment; filename="${p._cover}"`,'Content-Type':'image/jpeg'});
  await api('POST','/wp/v2/media/'+m.id,{alt_text:p._coveralt,title:p.title});
  const body={};for(const k in p)if(k[0]!='_')body[k]=p[k];
  body.content=body.content.replaceAll('@@CID@@',m.id).replaceAll('@@CURL@@',m.source_url);body.featured_media=m.id;body.status='draft';
  const q=await api('POST','/wp/v2/posts?lang=es',body);es=q.id;
  await api('POST','/rankmath/v1/updateMeta',{objectID:q.id,objectType:'post',meta:p._rm});
  LOG.push([id,'es',q.id,q.status,q.slug,m.id].join(' '))}
 const T=await trs(id);if(T.es==es)return LOG.push('link '+id+' ALREADY');
 const h=await fetch(`/wp-admin/post.php?post=${es}&action=edit`).then(r=>r.text());const d=new DOMParser().parseFromString(h,'text/html');
 const url=JSON.parse((h.match(/_wpMetaBoxUrl\s*=\s*("[^"]+")/)||[])[1]);const fd=new FormData();
 for(const f of d.querySelectorAll('form.metabox-base-form, form.metabox-location-side, .metabox-location-side form'))for(const [k,v] of new FormData(f))fd.append(k,v);
 fd.set('post_tr_lang[en]',String(id));for(const l of ['fr','de','nl'])fd.set(`post_tr_lang[${l}]`,String(T[l]||0));
 await fetch(url,{method:'POST',body:fd});
 const V=await trs(id);
 LOG.push(`link ${id}: es=${V.es} ${V.es==es&&['fr','de','nl'].every(l=>V[l]==T[l])?'OK':'FAILED '+JSON.stringify([T,V])}`)};
window.runES=async ids=>{ST.done=0;try{window.N=await fetch('/wp-admin/admin-ajax.php?action=rest-nonce').then(r=>r.text());for(const id of ids)await oneES(id)}catch(e){LOG.push('ERR '+e.message)}ST.done=1};
'loaded es'
