"""href.json + more.<lang>.html from meta.json, more.json, term and pattern slugs. Run again after a slug change."""
import json,re,os,glob
P=os.path.dirname(os.path.abspath(__file__))+'/'; T=P+'../'
M=json.load(open(P+'meta.json')); SRC={os.path.basename(f)[:-5]:json.load(open(f)) for f in glob.glob(P+'src/*.json')}
H={l:{'/':'/%s/'%l} for l in('es','it','fr','de','nl')}
for i,p in SRC.items():
    if i=='2279': continue
    en=('/tutorials/' if p['post_parent']=='115' else '/')+p['post_name']+'/'
    for l in('es','it'):
        H[l][en]='/%s/'%l+(M['115'][l]['slug']+'/' if p['post_parent']=='115' else '')+M[i][l]['slug']+'/'
W={'es':('mujer',dict(dresses='vestidos',skirts='faldas')),'it':('donna',dict(dresses='abiti',skirts='gonne'))}
TR=json.load(open(P+'terms-href.json'))
for l in H: H[l].update(TR.get(l,{}))
S={}
for l,f in(('es','es-slugs.txt'),('it','it-keys.txt')):
    for x in open(T+f,encoding='utf-8'):
        if x[0]!='#' and '|' in x: a=x.strip().split('|'); S.setdefault(a[0],{})[l]=a[1]
for f in glob.glob(T+'src/*.json'):
    i=os.path.basename(f)[:-5]
    if i in S:
        p=json.load(open(f)); s=p.get('slug') or p.get('post_name')
        for l in S[i]: H[l]['/%s/'%s]='/%s/%s/'%(l,S[i][l])
json.dump(H,open(P+'href.json','w'),ensure_ascii=False,indent=0)
B=open(P+'more.en.html',encoding='utf-8').read(); N=json.load(open(P+'more.json'))
EN=['Fabric yardage calculator','Circle skirt calculator','Pattern size calculator','Inches to cm converter','Clothing size converter','Seam allowance calculator','A4 to A0 pattern converter']
for l,(t,a,n) in N.items():
    b=B.replace('More free sewing tools',t).replace('See all tools →',a)
    for x,y in zip(EN,n): assert x in b,x; b=b.replace('>'+x+'<','>'+y+'<')
    b=re.sub(r'href="(/[^"]*)"',lambda m:'href="%s"'%H[l][m[1]],b); open(P+'more.%s.html'%l,'w',encoding='utf-8').write(b)
print({l:len(H[l]) for l in H})
