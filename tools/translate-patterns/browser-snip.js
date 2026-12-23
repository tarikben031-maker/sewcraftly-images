// Edit WPCode snippets from small patch files, in the real editor screen (hidden iframe), one after the other.
// Signed-in wp-admin tab: window.SHA='<commit>'; eval(this file); runS([945,2801]) (not awaited); poll SL.join('\n')+' '+SS.done
// tmpup/p<ID>.json = {id, p:[[old,new,count]...], sha:<sha256 of the new code>}. Nothing is saved unless the result has exactly that sha.
window.SL=[];window.SS={};
window.hex=async s=>[...new Uint8Array(await crypto.subtle.digest('SHA-256',new TextEncoder().encode(s)))].map(b=>b.toString(16).padStart(2,'0')).join('');
window.fr=async url=>{let f=document.getElementById('sc-fr');if(f)f.remove();f=document.createElement('iframe');f.id='sc-fr';f.style='position:fixed;right:0;bottom:0;width:1200px;height:700px;z-index:99999;background:#fff';document.body.appendChild(f);await new Promise((r,j)=>{f.onload=r;f.src=url;setTimeout(()=>j(new Error('iframe timeout')),60000)});return f};
window.ready=async f=>{for(let i=0;i<60;i++){const d=f.contentDocument;const t=d&&d.querySelector('#wpcode_snippet_code');const c=d&&d.querySelector('.CodeMirror');if(t&&c&&c.CodeMirror)return{d,t,cm:c.CodeMirror};await new Promise(r=>setTimeout(r,500))}throw new Error('no editor')};
window.act=d=>{const c=d.querySelector('input[name="wpcode_active"]');return c?c.checked:null};
window.oneS=async id=>{
 const p=await fetch(`https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/${SHA}/tmpup/p${id}.json`).then(r=>{if(!r.ok)throw new Error('raw '+r.status);return r.json()});
 let f=await fr(`/wp-admin/admin.php?page=wpcode-snippet-manager&snippet_id=${id}`),e=await ready(f);
 let s=e.cm.getValue().replace(/\r\n/g,'\n');if(await hex(s)===p.sha||await hex(s.trimEnd())===p.sha)return SL.push(id+' ALREADY active='+act(e.d));
 for(const [a,b,n] of p.p){const c=s.split(a).length-1;if(c!==n)throw new Error(id+' count '+c+'/'+n+' '+a.slice(0,50));s=s.split(a).join(b)}
 const h=await hex(s);if(h!==p.sha)throw new Error(id+' sha differs');
 const was=act(e.d);e.cm.setValue(s);e.cm.save();
 const btn=[...e.d.querySelectorAll('button[type=submit],input[type=submit]')].find(b=>/update|save/i.test((b.textContent||'')+(b.value||'')));if(!btn)throw new Error(id+' no button');
 const w=new Promise((r,j)=>{f.onload=r;setTimeout(()=>j(new Error(id+' save timeout')),60000)});btn.click();await w;
 e=await ready(f);const v=await hex(e.cm.getValue().replace(/\r\n/g,'\n'));const n=[...e.d.querySelectorAll('.wpcode-notice,.notice,.wpcode-alert')].map(x=>x.textContent.trim().replace(/\s+/g,' ')).join(' / ').slice(0,120);
 SL.push(`${id} ${v===p.sha?'SAVED':'DIFFERENT'} active ${was}->${act(e.d)} ${n}`)};
window.runS=async ids=>{SS.done=0;for(const id of ids){try{await oneS(id)}catch(x){SL.push('ERR '+id+' '+x.message);break}}SS.done=1};
'loaded snippets'
