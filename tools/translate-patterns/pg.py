"""Pages (tutorials, tools, info) in ES / IT (or any language): see README "Pages".
python3 pg.py list <ID>...           -> numbered texts still to translate (number = same text on every page)
python3 pg.py build <lang> <out> <ID>...  -> <out>/pg<ID>.<lang>.json, ERR must be []
Translations: pages/tr/*.txt, lines  n|es ¦ it   (or n|text in pages/tr/*.<lang>.txt)
Links are [text](k), k = number of the link inside the text; **bold**, _italic_,  // = line break."""
import re,json,sys,os,html,glob
H=os.path.dirname(os.path.abspath(__file__)); P=H+'/pages/'
INL={'a','strong','b','em','br','sup','sub','code','mark','small','u'}
TOK=re.compile(r'(<!--.*?-->|<style\b.*?</style>|<script\b.*?</script>|<[^>]+>)',re.S)
ATT=re.compile(r'\b(alt|aria-label|title|placeholder|data-label|data-title)="([^"]*)"')
def tname(t): m=re.match(r'</?([a-zA-Z0-9:-]+)',t); return m[1].lower() if m else ''
def runs(raw):
    """[start,end] of every text run, plus attribute values"""
    out=[]; cur=[]; pos=0; toks=[]
    for t in TOK.split(raw):
        if t=='' : continue
        toks.append((pos,pos+len(t),t)); pos+=len(t)
    def flush():
        nonlocal cur
        r=cur; cur=[]
        while r:
            a=r[0]; z=r[-1]
            if not a[2].startswith('<') and not a[2].strip(): r=r[1:]; continue
            if not z[2].startswith('<') and not z[2].strip(): r=r[:-1]; continue
            if a[2].startswith('</') or a[2].startswith('<br'): r=r[1:]; continue
            if z[2].startswith('<br') or (z[2].startswith('<') and not z[2].startswith('</')): r=r[:-1]; continue
            def match(i,d):
                n=tname(r[i][2]); k=0; j=i
                while 0<=j<len(r):
                    x=r[j][2]
                    if x.startswith('<') and tname(x)==n: k+= (1 if not x.startswith('</') else -1)*d
                    if k==0: return j
                    j+=d
                return None
            if a[2].startswith('<'):
                m=match(0,1)
                if m is None: r=r[1:]; continue
                if m==len(r)-1: r=r[1:-1]; continue
            if z[2].startswith('</'):
                if match(len(r)-1,-1) is None: r=r[:-1]; continue
            break
        if r and re.search(r'[^\W\d_]',html.unescape(''.join(x[2] for x in r if not x[2].startswith('<')))):
            s,e=r[0][0],r[-1][1]; t=raw[s:e]; l=len(t)-len(t.lstrip()); q=len(t)-len(t.rstrip()); out.append((s+l,e-q,'t'))
    for s,e,t in toks:
        if t.startswith('<'):
            if t[:4]=='<!--' or t[:6]=='<style' or t[:7]=='<script' or tname(t) not in INL or (tname(t)=='b' and 'class=' in t): flush()
            else: cur.append((s,e,t)); 
            if t[:4]!='<!--' and t[:6]!='<style' and t[:7]!='<script':
                for m in ATT.finditer(t):
                    if re.search(r'[^\W\d_]{2}',html.unescape(m[2])): out.append((s+m.start(2),s+m.end(2),'a'))
        else: cur.append((s,e,t))
    flush(); out.sort(); return out
def md(t):
    k=[0]
    def l(m): k[0]+=1; return '[%s](%d)'%(m[1],k[0])
    t=re.sub(r'<a\b[^>]*>(.*?)</a>',l,t,flags=re.S)
    t=re.sub(r'</?(strong|b)>','**',t); t=re.sub(r'</?em>','_',t); t=re.sub(r'\s*<br ?/?>\s*',' // ',t)
    return re.sub(r'\s+',' ',html.unescape(t)).strip()
def back(tr,en,href,attr):
    if attr: return html.escape(tr,quote=False).replace('"','&quot;')
    A=re.findall(r'<a\b[^>]*>',en); used=[]
    t=re.sub(r'&(?![a-z]+;|#)','&amp;',tr).replace('<','&lt;') if not re.search(r'</?(sup|sub|code|mark|small|u)>',en) else re.sub(r'&(?![a-z]+;|#)','&amp;',tr)
    def l(m):
        i=int(m[2]); used.append(i); return re.sub(r'href="([^"]*)"',lambda h:'href="%s"'%href(h[1]),A[i-1])+m[1]+'</a>'
    t=re.sub(r'\[([^\]]+)\]\((\d+)\)',l,t)
    if sorted(used)!=list(range(1,len(A)+1)): raise ValueError('links %s of %d: %s'%(used,len(A),tr[:60]))
    strong='<b>' if '<b>' in en and '<strong>' not in en else '<strong>'
    t=re.sub(r'\*\*(.+?)\*\*',lambda m:strong+m[1]+strong.replace('<','</'),t); t=re.sub(r'(?<![\w])_(.+?)_(?![\w])',r'<em>\1</em>',t) if '<em>' in en else t
    return t.replace(' // ','<br>')
YD=True   # cells like 1½ yd -> metres
AUTO=re.compile(r'^[\d\s.,/×x–\-+%″"()≈=:·½¼¾⅛⅜⅝⅞→←✓cminydUSEKA0-9]*$')
def auto(s):
    """number cells, size letters: decimal comma only"""
    if re.fullmatch(r'(\d?X{0,3}[SL]|M|US|EU|UK|cm|mm|m|in|yd|PDF|A4|A0|US Letter|FAQ|TikTok|Instagram|Pinterest|YouTube|Facebook|SewCraftly|in/cm|S M L|sewcraftlypatterns\.com|contact@sewcraftlypatterns\.com|#sewcraftly)',s): return s
    if re.fullmatch(r'\[sc_[a-z_]+[^\]]*\]',s): return s
    m=re.fullmatch(r'(\*\*)?([\d ⅛¼⅜½⅝¾⅞]+) yd(\*\*)?<small>([\d.]+) m</small>',s)
    if m: return '%s%s m%s<small>%s yd</small>'%(m[1] or '',m[4].replace('.',','),m[3] or '',m[2])
    m=re.fullmatch(r'([\d]*)([⅛¼⅜½⅝¾⅞]?) yd',s)
    if m and YD: return ('%.1f m'%((int(m[1] or 0)+dict(zip('⅛¼⅜½⅝¾⅞',(.125,.25,.375,.5,.625,.75,.875))).get(m[2],0))*.9144)).replace('.',',')
    if re.fullmatch(r'[\d\s.,/×x–\-+%″"()≈=:·½¼¾⅛⅜⅝⅞→←]*(cm|mm|m|in|yd)?\.?',s) or re.fullmatch(r'[\d.,\s×–/-]+ ?(cm|mm|m)( ?[×x–-] ?[\d.,]+ ?(cm|mm|m))*',s): return re.sub(r'(?<=\d)\.(?=\d)',',',s)
    return None
def num(): 
    f=P+'numbers.json'; return json.load(open(f)) if os.path.exists(f) else {}
def ldstr(o,f,key=''):
    if isinstance(o,dict): return {k:(v if k in('@context','@type','url','@id','thumbnailUrl','contentUrl','embedUrl','uploadDate','duration','totalTime','applicationCategory','operatingSystem','price','priceCurrency','inLanguage','logo','image') and not isinstance(v,(dict,list)) else ldstr(v,f,k)) for k,v in o.items()}
    if isinstance(o,list): return [ldstr(x,f,key) for x in o]
    return f(o) if isinstance(o,str) and re.search(r'[^\W\d_]{2}',o) and not re.match(r'https?:|/|\d{4}-',o) else o
def plain(s): return re.sub(r'\s+',' ',html.unescape(re.sub(r'<[^>]+>','',s))).strip()
def mdplain(s): return re.sub(r'\s+',' ',re.sub(r'(?<!\w)_|_(?!\w)','',re.sub(r'\[([^\]]+)\]\(\d+\)',r'\1',s).replace('**','')).replace(' // ',' ')).strip()
def segs(i):
    p=json.load(open(P+'src/%s.json'%i)); raw=p['post_content']; o=[]; S=set()
    for a,b,k in runs(raw):
        s=md(raw[a:b]); 
        if s not in S: S.add(s); o.append((k,s))
    pl={mdplain(s) for k,s in o}
    for m in re.finditer(r'<script type="application/ld\+json">(.*?)</script>',raw,re.S):
        def f(x):
            y=plain(x)
            if y not in pl and y not in S: S.add(y); o.append(('ld',y))
            return x
        ldstr(json.loads(m[1]),f)
    return p,o
def tr(lang):
    T={}
    for f in sorted(glob.glob(P+'tr/*.txt')):
        b=os.path.basename(f).split('.')
        if len(b)==3 and b[1]!=lang: continue
        for l in open(f,encoding='utf-8'):
            l=l.rstrip('\n')
            if not l or l[0]=='#': continue
            n,_,v=l.partition('|')
            if len(b)==2:
                if lang not in('es','it'): continue
                q=v.split(' ¦ '); assert len(q)==2,(f,l[:80]); v=q[0 if lang=='es' else 1]
            T[n.strip()]=re.sub(r"(?<=\w)'(?=\w)",'’',v.strip()) if lang in('it','fr') else v.strip()
    return T
if __name__=='__main__':
    N=num(); c=sys.argv[1]
    if c=='list':
        T=tr('es')
        for i in sys.argv[2:]:
            p,o=segs(i); print('#####',i,p['post_title'],'|',p['post_name'])
            for k,s in o:
                if auto(s) is not None: continue
                if s not in N: N[s]=len(N)+1
                if str(N[s]) not in T: print('%d%s|%s'%(N[s],{'t':'','a':'@','ld':'%'}[k],s))
        json.dump(N,open(P+'numbers.json','w'),ensure_ascii=False,indent=0)
    else:
        lang,out=sys.argv[2:4]; T=tr(lang); M=json.load(open(P+'meta.json')); HR=json.load(open(P+'href.json'))[lang]; os.makedirs(out,exist_ok=True)
        for i in sys.argv[4:]:
            p,o=segs(i); raw=p['post_content']; err=[]; used=set()
            def href(u):
                h,_,f=u.partition('#'); path=re.sub(r'^https://sewcraftlypatterns\.com','',h)
                if not path.startswith('/') or path=='' or re.search(r'\.\w{2,4}$',path): return u
                k=path.rstrip('/')+'/'
                if k in HR: return HR[k]+('#'+f if f else '')
                err.append('href '+u); return u
            def get(s):
                a=auto(s)
                if a is not None: return a
                n=str(N.get(s)); v=T.get(n)
                if v is None: err.append('missing %s %s'%(n,s[:50])); return s
                return v
            pos=0; buf=[]
            for a,b,k in runs(raw):
                x=raw[a:b]; s=md(x)
                try: y=back(get(s),x,href,k=='a')
                except ValueError as e: err.append(str(e)); y=x
                buf+= [raw[pos:a],y]; pos=b
            r=''.join(buf)+raw[pos:]
            # links around whole blocks (cards, buttons) and lone wrapped links
            r=re.sub(r'(<a\b[^>]*?href=")(/[^"]*|https://sewcraftlypatterns\.com[^"]*)"',lambda m:m[1]+(href(m[2]) if not re.match(r'(https://sewcraftlypatterns\.com)?/%s/'%lang,m[2]) else m[2])+'"',r)
            PL={mdplain(s):s for k,s in o}
            def ld(m):
                def f(x):
                    y=plain(x); s=PL.get(y,y); return mdplain(get(s))
                j=ldstr(json.loads(m[1]),f); t=json.dumps(j,ensure_ascii=False)
                t=re.sub(r'https://sewcraftlypatterns\.com(/[a-z0-9/-]*/)(?=")',lambda q:'https://sewcraftlypatterns.com'+href(q[1]),t)
                return '<script type="application/ld+json">'+t.replace('</','<\\/')+'</script>'
            r=re.sub(r'<script type="application/ld\+json">(.*?)</script>',ld,r,flags=re.S)
            if i in ('1697','1708','1712','1716','1720','1724','2973'): r=re.sub(r'<!-- wp:block \{"ref":1847\} /-->',lambda m:open(P+'more.%s.html'%lang).read().strip(),r)
            if i=='1708': r=r.replace('<!-- wp:block {"ref":2658} /-->','<!-- wp:html -->\n<script>window.SCT2_I18N=Object.assign(window.SCT2_I18N||{},{'+lang+':'+open(P+'fabric.%s.json'%lang).read().strip()+'});</script>\n<!-- /wp:html -->\n\n<!-- wp:block {"ref":2658} /-->')
            m=M[i][lang]; j={'id':i,'lang':lang,'title':m['title'],'slug':m['slug'],'content':r,'_rm':{'rank_math_title':m['seot'],'rank_math_description':m['desc'],'rank_math_focus_keyword':m['kw']},'_parent':p['post_parent']}
            if p.get('post_excerpt') and m['desc']: j['excerpt']=m['desc']
            if i=='115': j['_slugs']={k:M[k][lang]['slug'] for k in M if lang in M[k]}
            if i=='701': j['_rm']['rank_math_robots']=['noindex','nofollow']
            if i=='2421': j['_rm']['rank_math_robots']=['noindex']
            if len(m['seot'])>65 or len(m['desc'])>158: err.append('long seo %d %d'%(len(m['seot']),len(m['desc'])))
            json.dump(j,open('%s/pg%s.%s.json'%(out,i,lang),'w'),ensure_ascii=False)
            print(i,lang,m['slug'],len(r),'ERR',sorted(set(err)))
