"""Category / tag texts ES, IT: pages/terms-text.txt -> tmpup/terms.json [{id,tax,lang,d,t,m}] for browser-pages.js runT()"""
import json,re,os
H=os.path.dirname(os.path.abspath(__file__))+'/'; HR=json.load(open(H+'pages/href.json')); o=[]
for l in open(H+'pages/terms-text.txt',encoding='utf-8'):
    if l[0]=='#': continue
    i,g,t,m,d=l.rstrip('\n').split('|'); T={'category':{},'post_tag':{}} if i[0]=='=' else json.load(open(H+g+'-terms.json')); tax='post_tag' if i in('17','=301') else 'category'
    def f(x):
        k=x[2] if x[2][0]=='/' else '/%s-sewing-pattern/'%x[2]; return '<a href="%s">%s</a>'%(HR[g][k],x[1])
    d=re.sub(r'\[([^\]]+)\]\(([^)]+)\)',f,d).replace('\\n','\n'); t=t.replace(' - SewCraftly',' | SewCraftly')
    if len(t)>65 or len(m)>160: print('LONG',i,g,len(t),len(m))
    o.append({'id':i[1:] if i[0]=='=' else T[tax][i],'tax':tax,'lang':g,'d':d,'t':t,'m':m})
json.dump(o,open(H+'../../tmpup/terms.json','w'),ensure_ascii=False); print(len(o))
