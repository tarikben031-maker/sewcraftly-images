"""python3 list.py src.json ID [ID...] -> segments still to translate (idx|md-lite)"""
import sys, json, re
from lib import *
def todo(p,freeze=False):
    """segments to translate; frozen in tr/<ID>.seg.json once listed, so later dictionary additions never shift the numbers"""
    f='%s/tr/%s.seg.json'%(HERE,p['id'])
    if os.path.exists(f): return [tuple(x) for x in json.load(open(f))]
    women=15 in p['cat']; seen={}; out=[]
    for a,b,t,k in units(p['raw']):
        s=md(t)
        if s in seen or s in D: continue
        if k in('td','th') and cell(t,'fr',women) is not None: continue
        seen[s]=1; out.append((len(out)+1,k,s))
    if freeze: json.dump(out,open(f,'w'),ensure_ascii=False)
    return out
def loadsrc(d):
    """src/ folder (one JSON per EN post) or a single JSON file"""
    if os.path.isdir(d): return {f[:-5]:json.load(open(os.path.join(d,f))) for f in os.listdir(d) if f.endswith('.json')}
    return json.load(open(d))
if __name__=='__main__':
    S=loadsrc(sys.argv[1])
    for i in sys.argv[2:]:
        p=S[i]; print('#####',i,p['title'],'|',p['slug'],'| kw:',p.get('kw')); print('EXC',p['ex'])
        TM=load_tm(i); c=[]
        for n,k,s in todo(p,True):
            if s in TM or s in D or re.match(r'Get the full printable tutorial for .*list of materials you need\.$',s) or 'printable sewing tutorial PDF with illustrated' in s: c.append(str(n))
            else: print('%d|%s'%(n,s))
        print('FILLED BY MEMORY (leave out):',','.join(c))
