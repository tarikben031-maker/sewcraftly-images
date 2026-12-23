"""Tool covers 1650x1100 (cream, screenshot of the calculator on the right): python3 tool-covers.py <shots dir> <out dir> lang ID…
<shots>/<lang>.<ID>.png = screenshot of the calculator (600x710 css px, light mode); 1727 uses 1708 1697 1716 1724."""
import sys,os,json,base64
from playwright.sync_api import sync_playwright
H=os.path.dirname(os.path.abspath(__file__))+'/'; C=json.load(open(H+'pages/tool-covers.json')); M=json.load(open(H+'pages/meta.json')); NL={'1697':'cirkelrok-calculator','1708':'stof-calculator','1712':'inch-naar-cm','1716':'naaipatroon-maat-calculator','1720':'kledingmaten-omrekenen','1724':'naadtoeslag-calculator','1727':'naaitools'}
b64=lambda f:'data:image/png;base64,'+base64.b64encode(open(f,'rb').read()).decode()
S,O,L=sys.argv[1:4]; os.makedirs(O,exist_ok=True); R=[]
CSS='''*{box-sizing:border-box;margin:0}body{width:1650px;height:1100px;background:#f7f0e8;font-family:Poppins;position:relative;overflow:hidden;color:#1f1b18}
.l{position:absolute;left:97px;top:99px;width:%dpx}.pill{display:inline-block;background:#1f1b18;color:#fff;font-weight:700;font-size:30px;letter-spacing:1.4px;line-height:73px;padding:0 31px;border-radius:40px;white-space:nowrap}
h1{font-weight:700;letter-spacing:-1px;line-height:1.06;margin-top:44px;white-space:nowrap}.s{font-weight:300;font-size:42px;line-height:1.4;color:#6d655f;margin-top:14px}
li{list-style:none;display:flex;align-items:center;gap:24px;font-weight:500;font-size:34px;height:73px}ul{padding:0;margin-top:26px}li i{flex:none;width:48px;height:48px;border-radius:50%%;background:#b4533a;display:flex;align-items:center;justify-content:center}
.c{position:absolute;background:#fff;border:2px solid #e7dfd5;border-radius:40px;overflow:hidden}.c div{overflow:hidden;border-radius:18px;height:100%%}.c img{display:block;width:100%%}
.b{position:absolute;left:0;right:0;bottom:0;height:110px;background:#1f1b18;color:#fff;font-weight:500;font-size:42px;display:flex;align-items:center;justify-content:center;gap:22px}.b img{width:62px;height:62px;border-radius:50%%}'''
with sync_playwright() as p:
    g=p.chromium.launch().new_page(viewport={'width':1650,'height':1100})
    for i in sys.argv[4:]:
        t,s,li=C['p'][i][L]; hub=i=='1727'; w=690 if hub else 730
        im=lambda k,x,y,w,h,pad,r:'<div class="c" style="left:%dpx;top:%dpx;width:%dpx;height:%dpx;padding:%dpx %dpx 0;border-radius:%dpx"><div style="border-radius:%dpx %dpx 0 0"><img src="%s"></div></div>'%(x,y,w,h,pad,pad,r,r//2,r//2,b64('%s/%s.%s.png'%(S,L,k)))
        cards=''.join(im(k,x,y,370,406,14,28) for k,x,y in zip(('1708','1697','1716','1724'),(810,1200,810,1200),(60,60,500,500))) if hub else im(i,856,78,708,822,24,40)
        g.set_content('<style>'+CSS%w+'</style><div class="l"><span class="pill">'+C['pill'][L]+'</span><h1>'+t.replace('|','<br>')+'</h1><p class="s">'+s+'</p><ul>'+''.join('<li><i><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></i><span>'+x+'</span></li>' for x in li)+'</ul></div>'+cards+'<div class="b"><img src="'+b64(H+'../../brand/sewcraftly-icon.png')+'">sewcraftlypatterns.com</div>')
        r=g.evaluate('''w=>{const l=document.querySelector('.l'),h=l.querySelector('h1'),p=l.querySelector('.pill'),s=l.querySelector('.s');let z=94;for(;z>54;z--){h.style.fontSize=z+'px';const r=document.createRange();r.selectNodeContents(h);if(r.getBoundingClientRect().width<=w)break}let q=30;while(p.offsetWidth>w&&q>20)p.style.fontSize=--q+'px';let u=42;while(s.offsetHeight>70&&u>34)s.style.fontSize=--u+'px';let v=34;const f=()=>[...l.querySelectorAll('li')].some(e=>e.querySelector('span').offsetHeight>60||e.scrollWidth>e.clientWidth);while(f()&&v>26){v--;l.querySelectorAll('li').forEach(e=>e.style.fontSize=v+'px')}return [z,q,u,v,l.offsetHeight+99]}''',w)
        slug=(NL[i] if L=='nl' else M[i][L]['slug']); fn='%s-%s.jpg'%(slug,C['file'][L]); g.wait_for_timeout(150); g.screenshot(path=O+'/'+fn,type='jpeg',quality=88)
        R.append({'id':i,'lang':L,'file':fn,'title':t.replace('-|','').replace('|',' '),'alt':t.replace('-|','').replace('|',' ')+' – '+C['alt'][L]}); print(i,L,fn,r,os.path.getsize(O+'/'+fn)//1024,'KB')
f=O+'/toolcovers.%s.json'%L; json.dump(R,open(f,'w'),ensure_ascii=False)
