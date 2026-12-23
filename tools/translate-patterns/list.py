"""python3 list.py src.json ID [ID...] -> segments still to translate (idx|md-lite)"""
import sys, json
from lib import *
def todo(p):
    women=15 in p['cat']; seen={}; out=[]
    for a,b,t,k in units(p['raw']):
        s=md(t)
        if s in seen or s in D: continue
        if k in('td','th') and cell(t,'fr',women) is not None: continue
        seen[s]=1; out.append((len(out)+1,k,s))
    return out
if __name__=='__main__':
    S=json.load(open(sys.argv[1]))
    for i in sys.argv[2:]:
        p=S[i]; print('#####',i,p['title'],'|',p['slug'],'| kw:',p.get('kw')); print('EXC',p['ex'])
        for n,k,s in todo(p): print('%d|%s'%(n,s))
