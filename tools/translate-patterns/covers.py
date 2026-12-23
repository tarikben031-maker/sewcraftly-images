"""python3 covers.py src.json out_dir ID... : EN cover from the repo folder of the code -> out/<slug>-….jpg"""
import sys,json,glob,os,re
from cover import make
from build import parse,LANGS
from lib import HERE
from list import loadsrc
REPO=os.path.abspath(os.path.join(os.path.dirname(os.path.abspath(__file__)),'..','..'))
S=loadsrc(sys.argv[1]); od=sys.argv[2]
for i in sys.argv[3:]:
    p=S[i]; R=parse(i); c=p['code']; f=sorted(x for x in glob.glob('%s/%s/*'%(REPO,c)) if re.search(r'(?i)pattern-pdf-%s\.jpg$'%c,x)) or glob.glob('%s/covers-en/%s.jpg'%(HERE,c))
    if not f: print(i,c,'NO COVER'); continue
    fl=re.search(r'<strong>Level</strong>([^<]*)',p['raw']).group(1).lower()
    lv='intermediate' if 'intermediate' in fl else 'confident' if 'confident' in fl else 'advanced' if 'advanced' in fl else 'beginner'
    sz='women' if 15 in p['cat'] else 'men' if 24 in p['cat'] else 'kids'
    if sz=='women' and re.search(r'<strong>Sizes</strong> XS',p['raw']): sz='xsxl'
    for l in LANGS:
        post=json.load(open('%s/%s.%s.json'%(od,i,l))); iss=make(f[0],'%s/%s'%(od,post['_cover']),l,R[l]['cov'].split('|'),R[l].get('sub',''),c,sz,lv)
        print(i,l,post['_cover'],lv,sz,iss)
