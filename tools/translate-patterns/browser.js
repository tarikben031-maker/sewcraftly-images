// Run in a signed-in wp-admin tab of sewcraftlypatterns.com:
//   window.SHA='<commit>'; eval(await fetch(`https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/${SHA}/tools/translate-patterns/browser.js`).then(r=>r.text()));
//   run([2735,3751]);            // not awaited: one JS call times out after 45 s
//   JSON.stringify([ST.done, LOG]) // poll
window.LOG=[];window.RES={};window.ST={};
window.nonce=async()=>{window.N=await fetch('/wp-admin/admin-ajax.php?action=rest-nonce').then(r=>r.text());return N.length};
window.api=async(m,u,b,h={})=>{const r=await fetch('/wp-json'+u,{method:m,headers:{'X-WP-Nonce':N,...(b&&!(b instanceof Blob)?{'Content-Type':'application/json'}:{}),...h},body:b?(b instanceof Blob?b:JSON.stringify(b)):undefined});const j=await r.json().catch(()=>({}));if(!r.ok)throw new Error(u.slice(0,60)+' '+r.status+' '+JSON.stringify(j).slice(0,200));return j};
window.imp=async(id,l)=>{ // cover + post + Rank Math; skips a slug that already exists
 const base=`https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/${SHA}/tmpup/`;
 const p=await fetch(base+`${id}.${l}.json`).then(r=>{if(!r.ok)throw new Error('raw '+r.status);return r.json()});
 const R=RES[id]=RES[id]||{};
 const ex=await api('GET',`/wp/v2/posts?slug=${p.slug}&status=publish,future,draft&_fields=id,link,status`);
 if(ex.length){LOG.push(`EXISTS ${p.slug} ${ex[0].id}`);return R[l]=ex[0].id}
 const bl=await fetch(base+p._cover).then(r=>r.blob());
 const m=await api('POST','/wp/v2/media',new Blob([bl],{type:'image/jpeg'}),{'Content-Disposition':`attachment; filename="${p._cover}"`,'Content-Type':'image/jpeg'});
 await api('POST','/wp/v2/media/'+m.id,{alt_text:p._coveralt,title:p.title});
 const body={};for(const k in p)if(k[0]!='_')body[k]=p[k];
 body.content=body.content.replaceAll('@@CID@@',m.id).replaceAll('@@CURL@@',m.source_url);body.featured_media=m.id;
 const q=await api('POST','/wp/v2/posts?lang='+l,body);
 await api('POST','/rankmath/v1/updateMeta',{objectID:q.id,objectType:'post',meta:p._rm});
 R[l]=q.id;LOG.push([id,l,q.id,q.status,q.date,m.id].join(' '))};
window.link=async id=>{ // Polylang: saved from the FR post, so the English post is not touched
 const R=RES[id];const h=await fetch(`/wp-admin/post.php?post=${R.fr}&action=edit`).then(r=>r.text());const d=new DOMParser().parseFromString(h,'text/html');
 const url=JSON.parse((h.match(/_wpMetaBoxUrl\s*=\s*("[^"]+")/)||[])[1]);const fd=new FormData();
 for(const f of d.querySelectorAll('form.metabox-base-form, form.metabox-location-side, .metabox-location-side form'))for(const [k,v] of new FormData(f))fd.append(k,v);
 for(const [k,v] of [['en',id],['de',R.de],['nl',R.nl]])fd.set(`post_tr_lang[${k}]`,String(v));
 await fetch(url,{method:'POST',body:fd});
 const h2=await fetch(`/wp-admin/post.php?post=${R.de}&action=edit`).then(r=>r.text());const d2=new DOMParser().parseFromString(h2,'text/html');
 const got=[...d2.querySelectorAll('input[name^="post_tr_lang"]')].map(i=>i.name.slice(13,15)+'='+i.value).join(' ');
 LOG.push(`link ${id}: ${got} ${got.includes('en='+id)&&got.includes('fr='+R.fr)&&got.includes('nl='+R.nl)?'OK':'FAILED'}`)};
window.run=async ids=>{ST.done=0;try{await nonce();for(const id of ids){for(const l of ['fr','de','nl'])await imp(id,l);await link(id)}}catch(e){LOG.push('ERR '+e.message)}ST.done=1};
'loaded'
