"""Shared code: segment extraction, md-lite, dictionary, size conversion. See README.md"""
import re, json, os, html
HERE=os.path.dirname(os.path.abspath(__file__))
LANGS=('fr','de','nl'); LI={'fr':1,'de':2,'nl':3,'es':4,'it':5}  # es / it = drafts, see es.py and it.py
T={'mes':('how-to-take-body-measurements','prendre-ses-mesures','koerpermasse-richtig-messen','lichaamsmaten-opnemen'),
'size':('how-to-choose-your-sewing-pattern-size','choisir-sa-taille-patron','schnittmuster-groesse-bestimmen','juiste-patroonmaat-kiezen'),
'print':('how-to-print-and-assemble-pdf-sewing-patterns','imprimer-assembler-patron-pdf','pdf-schnittmuster-drucken','pdf-naaipatroon-printen-en-plakken'),
'read':('how-to-read-a-sewing-pattern','lire-un-patron-de-couture','schnittmuster-lesen','naaipatroon-lezen'),
'stretch':('how-to-sew-stretch-fabrics','coudre-tissu-extensible','dehnbare-stoffe-naehen','rekbare-stoffen-naaien'),
'fabric':('how-to-choose-fabric-for-sewing-patterns','choisir-tissu-couture','den-richtigen-stoff-waehlen','stof-kiezen-voor-naaipatronen'),
'zip':('how-to-sew-a-zipper','coudre-fermeture-eclair','reissverschluss-einnaehen','rits-inzetten'),
'button':('how-to-sew-buttonholes-and-buttons','coudre-boutonnieres-boutons','knopfloecher-naehen','knoopsgaten-en-knopen-naaien'),
'fuse':('how-to-use-fusible-interfacing','utiliser-entoilage-thermocollant','buegeleinlage-verwenden','vlieseline-gebruiken'),
'long':('how-to-lengthen-or-shorten-a-sewing-pattern','rallonger-raccourcir-patron','schnittmuster-verlaengern-kuerzen','naaipatroon-verlengen-of-inkorten')}
HUB={'fr':'/fr/tutoriels-couture/','de':'/de/naehanleitungen/','nl':'/nl/naaihandleidingen/'}
SITE='https://sewcraftlypatterns.com'
def units(raw):
    out=[]
    masked=re.sub(r'<style.*?</style>|<script.*?</script>|<!--.*?-->',lambda m:'\0'*len(m.group(0)),raw,flags=re.S)
    for m in re.finditer(r'<(p|li|h2|h3|h4|td|th|summary|figcaption)(?:\s[^>]*)?>([^\0]*?)</\1>',masked,re.S):
        t=m.group(2)
        if re.search(r'<(p|li|h2|h3|h4|td|th|summary|figcaption|ul|ol|table)[\s>]',t): continue
        if t.strip(): out.append((m.start(2),m.end(2),raw[m.start(2):m.end(2)],m.group(1)))
    for m in re.finditer(r'<span class="tg">([^<]*)</span>',masked): out.append((m.start(1),m.end(1),m.group(1),'tg'))
    for m in re.finditer(r'alt="([^"]*)"',masked):
        if m.group(1).strip(): out.append((m.start(1),m.end(1),m.group(1),'alt'))
    for m in re.finditer(r'<a class="wp-block-button__link[^>]*>([^<]*)</a>',masked): out.append((m.start(1),m.end(1),m.group(1),'btn'))
    out.sort(); return out
def md(t):
    """html -> md-lite"""
    t=t.replace(SITE+'/','/')
    def link(m):
        u=m.group(1); s=u.strip('/').split('/')
        for k,v in T.items():
            if s[-1]==v[0]: u='t:'+k
        else: pass
        if u.startswith('/') and u.count('/')==2: u='p:'+s[0]
        return '['+m.group(2)+']('+u+')'
    t=re.sub(r'<a [^>]*?href="([^"]+)"[^>]*>(.*?)</a>',link,t,flags=re.S)
    t=re.sub(r'</?(strong|b)>','**',t); t=re.sub(r'</?em>','_',t); t=re.sub(r'<br ?/?>',' // ',t)
    return html.unescape(t).strip()
def typo(s): return re.sub(r"(?<=\w)'",'’',s)   # Italian apostrophes
def load_dict():
    D={}; ES={}
    for x in ('es','it'):   # Spanish and Italian columns: <line number>|text
        for f in ('dict.txt','cells.txt'):
            for l in open(os.path.join(HERE,x+'-'+f),encoding='utf-8'):
                if l[0]!='#' and '|' in l: a,_,b=l.rstrip('\n').partition('|'); ES[(x,f,int(a))]=typo(b) if x=='it' else b
    for f in ('dict.txt','cells.txt'):
        for n,l in enumerate(open(os.path.join(HERE,f),encoding='utf-8')):
            l=l.rstrip('\n')
            if not l or l[0]=='#': continue
            p=[x.strip() for x in l.split(' ¦ ')]
            assert len(p)==4,(f,n+1,l[:80]); D[p[0]]=p; p+=[ES.get((x,f,n+1)) for x in ('es','it')]
    return D
D=load_dict()
US=['00','0','2','4','6','8','10','12','14','16','18','20','22']
EU={'de':[34,34,36,38,38,40,42,44,46,48,50,52,54]}; EU['nl']=EU['de']; EU['fr']=[x+2 for x in EU['de']]; EU['es']=EU['fr']; EU['it']=[x+4 for x in EU['fr']]
SZ={'fr':'T.','de':'Gr.','nl':'Mt.','es':'T.','it':'Tg.'}
LETTER=re.compile(r'^(\d?X{0,3}[SL]|M)(/(\d?X{0,3}[SL]|M))?(\s?[–-]\s?(\d?X{0,3}[SL]|M)(/(\d?X{0,3}[SL]|M))?)?$')
def dec(s,l): return re.sub(r'(?<=\d)\.(?=\d)',',',s)
def cell(t,l,women):
    """rule based translation of table cells; None if unknown"""
    s=html.unescape(re.sub(r'</?strong>','',t)).strip(); i=LI[l]
    if s in D: return D[s][i]
    if LETTER.match(s): return s
    if not re.search(r'[A-Za-z]{2}',re.sub(r'\b(cm|m|yd|in)\b','',s)):
        s=re.sub(r'\s*\((?:[\d /–]+)\s?(?:yd|in|"|″)\)','',s); return dec(s,l)
    m=re.match(r'^(?:US|Sizes) (\d+)[–-](\d+)$',s)
    if m:
        a,b=m.groups()
        if women and a in US and b in US:
            e=EU[l]; return '%s %d–%d'%(SZ[l],e[US.index(a)],e[US.index(b)])
        return '%s %s–%s'%(SZ[l],a,b)
    m=re.match(r'^(.+?),? (\d[\d–]*)(?: |-)cm(?: \(\d+\s?(?:in|"|″)\))?( wide)?( \((?:m|cm)\))?$',s)
    if m and m.group(1) in D:
        w={'fr':'%s cm de large','de':'%s cm breit','nl':'%s cm breed','es':'%s cm de ancho','it':'altezza %s cm'}[l]%m.group(2)
        return D[m.group(1)][i]+', '+w+(m.group(4) or '')
    return None

def load_tm(skip=None):
    """translation memory: EN segment -> {fr,de,nl} from the finished tr/<ID>.txt (exact match, no pattern links)"""
    import glob,json as _j
    M={}
    for f in sorted(glob.glob(os.path.join(HERE,'tr','*.seg.json'))):
        i=os.path.basename(f)[:-9]; x=os.path.join(HERE,'tr',i+'.txt')
        if i==str(skip) or not os.path.exists(x): continue
        cur=None; R={}
        for l in open(x,encoding='utf-8'):
            l=l.rstrip('\n')
            if l.startswith('@'): cur=R.setdefault(l[1:].strip(),{}); continue
            k,s,v=l.partition('|')
            if s and cur is not None: cur[k]=v.strip()
        for n,k,s in _j.load(open(f)):
            if '(p:' in s or k=='alt' or len(s)<3: continue
            if all(str(n) in R.get(l,{}) for l in ('fr','de','nl')): M[s]={l:R[l][str(n)] for l in ('fr','de','nl')}
    return M
