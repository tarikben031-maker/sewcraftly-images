"""Italian drafts (user, 23 Dec 2026): every pattern post in IT, kept as DRAFT until AdSense accepts the site. Same as es.py; see README, section Italian.
python3 it.py list ID…            texts to translate -> write tr/<ID>.it.txt (n|text, plus meta lines la desc cov sub)
python3 it.py build OUT ID…       OUT/<ID>.it.json + cover jpg   (slug, title and focus keywords come from it-keys.txt)
python3 it.py todo                IDs still to translate, biggest Italian search demand first (it-order.txt)"""
import sys,json,glob,os,re
import build as B
from lib import *
from list import todo,loadsrc
from it_auto import gen,de
KEY={x[0]:x[1:] for x in (l.strip().split('|') for l in open(HERE+'/it-keys.txt',encoding='utf-8') if '|' in l and l[0]!='#')}; SLUG={i:v[0] for i,v in KEY.items()}
TERMS=json.load(open(HERE+'/it-terms.json')) if os.path.exists(HERE+'/it-terms.json') else {'category':{},'post_tag':{}}
S=loadsrc(HERE+'/src')
B.ESLUG.update({p['slug']:SLUG[i] for i,p in S.items() if i in SLUG})
B.CAT['it']={int(k):v for k,v in TERMS['category'].items()}; B.TAG['it']={int(k):v for k,v in TERMS['post_tag'].items()}
def parse(i):
    R={}
    for n,l in enumerate(open('%s/tr/%s.it.txt'%(HERE,i),encoding='utf-8')):
        l=l.rstrip('\n')
        if not l.strip() or l[0]=='@': continue
        k,_,v=l.partition('|'); assert k not in R,(i,n+1,k); R[k]=typo(v.strip())
    R['slug'],t,kw=KEY[i]; t=R['t']=typo(R.get('t',t)); R.setdefault('kw',kw); w='40–60' if 15 in S[i]['cat'] or 271 in S[i]['cat'] else 'US 2–18' if 25 in S[i]['cat'] else '35–52'
    if re.search(r'<strong>Sizes</strong> XS',S[i]['raw']) and w=='40–60': w='XS–XL'
    R.setdefault('title',t+' – PDF gratis'); R.setdefault('exc',R['desc'])
    R.setdefault('seot',next((x for x in (t+' gratis – PDF taglie '+w,t+' gratis – PDF '+w,t+' gratis – PDF',t+' gratis',t) if len(x)<=65),t))
    R['obj']=de(R['la']); R['nom']=R['obj']; return R
def tm(skip=None):
    M={}
    for x in sorted(glob.glob(HERE+'/tr/*.it.txt')):
        i=os.path.basename(x)[:-7]
        if i==str(skip): continue
        R=parse(i)
        for n,k,s in json.load(open('%s/tr/%s.seg.json'%(HERE,i))):
            if '(p:' in s or k=='alt' or len(s)<3: continue
            if str(n) in R: M[s]=R[str(n)]
    return M
def auto(s,p=None): return gen(s,{},p or {'cat':[15]})
if __name__=='__main__':
    if sys.argv[1]=='list':
        for i in sys.argv[2:]:
            p=S[i]; M=tm(i); c=[]
            print('#####',i,p['code'],p['title'],'|',p['date'][:10],'|',SLUG[i],'| cat',p['cat'])
            for n,k,s in todo(p,True):
                if s in M or s in D or auto(s,p): c.append(str(n))
                else: print('%d|%s'%(n,s))
            print('MEMORY:',','.join(c))
    elif sys.argv[1]=='todo': print(' '.join(i for i in (lambda o:o+[x for x in sorted(S,key=int) if x not in o])(open(HERE+'/it-order.txt').read().split()) if i in S and not os.path.exists('%s/tr/%s.it.txt'%(HERE,i))))
    else:
        od=sys.argv[2]; os.makedirs(od,exist_ok=True); from cover import make; bad=0
        REPO=os.path.abspath(HERE+'/../..')
        for i in sys.argv[3:]:
            p=S[i]; R=parse(i); M=tm(i); B.TM.clear(); B.TM.update({s:{'it':v} for s,v in M.items()})
            for n,k,s in todo(p):   # repeated sentence shapes
                if str(n) not in R and s not in D:
                    v=gen(s,R,p)
                    if v: R[str(n)]=v
            post,ctx=B.build(p,'it',R,'')
            post['status']='draft'; del post['date']; post['_en']=p['id']
            json.dump(post,open('%s/%s.it.json'%(od,i),'w'),ensure_ascii=False)
            c=p['code']; f=sorted(x for x in glob.glob('%s/%s/*'%(REPO,c)) if re.search(r'(?i)pattern-pdf-%s\.jpg$'%c,x)) or glob.glob('%s/covers-en/%s.jpg'%(HERE,c))
            fl=re.search(r'<strong>Level</strong>([^<]*)',p['raw']).group(1).lower()
            lv='intermediate' if 'intermediate' in fl else 'confident' if 'confident' in fl else 'advanced' if 'advanced' in fl else 'beginner'
            sz='women' if 15 in p['cat'] else 'men' if 24 in p['cat'] else 'kids' if 25 in p['cat'] else 'women'
            if sz=='women' and re.search(r'<strong>Sizes</strong> XS',p['raw']): sz='xsxl'
            iss=make(f[0],'%s/%s'%(od,post['_cover']),'it',R['cov'].split('|'),R.get('sub',''),c,sz,lv) if f else ['NO COVER']
            print(i,c,len(post['content']),'ERR',ctx['err'],'WARN',ctx['warn'],post['_cover'],lv,sz,iss); bad+=len(ctx['err'])
        sys.exit(1 if bad else 0)
