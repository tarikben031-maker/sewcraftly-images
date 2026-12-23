// Tutorial covers in any language, drawn over the English cover (icon and bottom bar stay). Signed-in wp-admin tab, window.N = REST nonce, window.SHA set.
// await cvInit(); cvDraw('2256','de') -> canvas; await cvUp('2256','de',slug) -> media id (kept if the file name exists already)
window.CB=`https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/${SHA}/tools/translate-patterns/pages/`;
window.cvInit=async()=>{window.CV=await fetch(CB+'covers.json').then(r=>r.json());window.CI={};
 for(const [w,f] of [[700,'Bold'],[600,'SemiBold'],[500,'Medium'],[400,'Regular'],[300,'Light']]){const x=new FontFace('PopC','url('+CB+'fonts/Poppins-'+f+'.woff2)',{weight:String(w)});await x.load();document.fonts.add(x)}
 const m=await fetch('/wp-json/wp/v2/media?per_page=50&_fields=id,source_url&include='+Object.values(CV.p).map(p=>p.m).join(','),{headers:{'X-WP-Nonce':N}}).then(r=>r.json());
 for(const [k,p] of Object.entries(CV.p)){const i=new Image();i.src=m.find(x=>x.id==p.m).source_url;await i.decode();CI[k]=i}return Object.keys(CI).length};
window.cvDraw=(k,l,txt)=>{const p=CV.p[k],[t,s]=txt||p[l],L=t.split('|');const c=document.createElement('canvas');c.width=1200;c.height=630;const x=c.getContext('2d');x.drawImage(CI[k],0,0);
 x.fillStyle='#fff';x.fillRect(0,0,780,530);x.fillRect(780,0,420,96);
 let z=60;const f=(w,q)=>`${w} ${q}px PopC`;x.letterSpacing='-0.6px';for(;z>40;z--){x.font=f(700,z);if(Math.max(...L.map(q=>x.measureText(q).width))<=640)break}
 const lh=z*1.08,H=46+34+lh*L.length+16+36+22+4;let y=269-H/2;
 x.fillStyle='#111214';x.font=f(700,18);x.letterSpacing='2.9px';const pw=x.measureText(CV.pill[l]).width-2.9;x.beginPath();x.roundRect(80,y,pw+44,46,23);x.fill();x.fillStyle='#fff';x.textBaseline='alphabetic';x.fillText(CV.pill[l],102,y+29.5);y+=46+34;
 x.fillStyle='#111214';x.font=f(700,z);x.letterSpacing='-0.6px';for(const q of L){x.fillText(q,78,y+lh*.8);y+=lh}
 y+=16;x.fillStyle='#55565a';x.letterSpacing='0px';let u=25;for(;u>18;u--){x.font=f(400,u);if(x.measureText(s).width<=640)break}x.fillText(s,80,y+25);y+=36+22;x.fillStyle='#111214';x.fillRect(80,y,64,3);
 x.fillStyle='#9a9b9f';x.font=f(700,14);x.letterSpacing='3.4px';const e=CV.sec[p.s][l],ew=x.measureText(e).width-3.4;x.fillText(e,1142-ew,55);return c};
window.cvUp=async(k,l,slug)=>{const H={'X-WP-Nonce':N},fn=slug+'-'+CV.file[l]+'.jpg';let m=(await fetch('/wp-json/wp/v2/media?per_page=20&_fields=id,source_url&search='+encodeURIComponent(fn.replace('.jpg','')),{headers:H}).then(r=>r.json())).find(x=>x.source_url.endsWith('/'+fn));if(m)return m.id;
 const b=await new Promise(r=>cvDraw(k,l).toBlob(r,'image/jpeg',.9));m=await fetch('/wp-json/wp/v2/media',{method:'POST',headers:{...H,'Content-Disposition':`attachment; filename="${fn}"`,'Content-Type':'image/jpeg'},body:b}).then(r=>r.json());
 const t=CV.p[k][l][0].replace('|',' ');await fetch('/wp-json/wp/v2/media/'+m.id,{method:'POST',headers:{...H,'Content-Type':'application/json'},body:JSON.stringify({alt_text:t+' – '+CV.alt[l],title:t})});return m.id};
'loaded covers'
