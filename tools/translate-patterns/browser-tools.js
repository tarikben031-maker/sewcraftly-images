// Adds Spanish and Italian to the calculators (reusable blocks). Needs TL (tmpup/es.js + it.js), N (nonce), obj().
window.addTool=async id=>{
 const get=async()=>(await fetch('/wp-json/wp/v2/blocks/'+id+'?context=edit',{headers:{'X-WP-Nonce':N}}).then(r=>r.json())).content.raw;
 let c=await get();const c0=c;if(/[,{]es:\{/.test(c)||/lang\^=es\]/.test(c)||/\n\s*es: \{ dress/.test(c))return id+' ALREADY';
 const one=(a,b)=>{const n=c.split(a).length-1;if(n!==1)throw new Error(id+' '+n+'x '+a.slice(0,40));c=c.replace(a,()=>b)};
 if(id===1823){const a=c.match(/html\[lang\^=nl\] body:has\(\.sc-tool\) \.entry-title::before\{content:"Gratis naaitool"\}/)[0];one(a,a+'\nhtml[lang^=es] body:has(.sc-tool) .entry-title::before{content:"Herramienta de costura gratis"}\nhtml[lang^=it] body:has(.sc-tool) .entry-title::before{content:"Strumento di cucito gratuito"}')}
 else if(id===2658){const m=c.match(/nl: \{ dress: 287[^}]*\}/)[0];one(m,m+',\n  es: { dress: 523, skirt: 531, pants: 527, shorts: 529, shirt: 525, tee: 525, jacket: 535, jump: 517, vest: 535, coat: 535 },\n  it: { dress: 598, skirt: 606, pants: 602, shorts: 604, shirt: 600, tee: 600, jacket: 610, jump: 592, vest: 610, coat: 610 }')}
 else{
  const i=c.search(/[,}]nl:\{title:"/);if(i<0)throw new Error(id+' no nl');const s=c.indexOf('{',i+1);const o=obj(c,s);const e=s+o.length;
  c=c.slice(0,e)+',es:'+JSON.stringify(TL.es[id])+',it:'+JSON.stringify(TL.it[id])+c.slice(e);
  if(c.includes('["en","fr","de","nl"]'))one('["en","fr","de","nl"]','["en","fr","de","nl","es","it"]');
  const p='nl:"Printen / PDF opslaan"}';if(c.includes(p))one(p,'nl:"Printen / PDF opslaan",es:'+JSON.stringify(TL.es.P)+',it:'+JSON.stringify(TL.it.P)+'}');
  const f=c.match(/nl:\["[^\]]*"\]/);if(f)one(f[0],f[0]+',es:'+JSON.stringify(TL.es.F)+',it:'+JSON.stringify(TL.it.F));
  if(id===1719)one('"fr"===n?3:2','"fr"===n||"es"===n?3:"it"===n?4:2');
 }
 for(const m of c.matchAll(/<script[^>]*text\/plain[^>]*>([\s\S]*?)<\/script>/g))new Function(m[1].replace(/ǂ/g,'&')); // syntax check only, nothing runs (& is stored as ǂ in these blocks)
 const r=await fetch('/wp-json/wp/v2/blocks/'+id,{method:'POST',headers:{'X-WP-Nonce':N,'Content-Type':'application/json'},body:JSON.stringify({content:c})});if(!r.ok)throw new Error(id+' save '+r.status);
 const v=await get();return id+' '+(v===c?'SAVED':'DIFFERENT')+' '+c0.length+'->'+c.length};
'loaded tools'
