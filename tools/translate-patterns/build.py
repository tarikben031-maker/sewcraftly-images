"""python3 build.py src.json out_dir FIRSTDATE ID [ID...]  -> out/<ID>.<lang>.json (post bodies, cover id/url as placeholders)
Dates: one pattern per day (FR, DE, NL at 3 different times). FIRSTDATE = YYYY-MM-DD of the first ID."""
import sys, json, random, datetime as dt, html, re
from lib import *
from list import todo,loadsrc
CAT={'fr':{7:74,8:148,9:144,10:150,11:146,13:152,15:76,25:344,32:346,33:351,24:364,27:368,271:273},
'de':{7:70,8:138,9:134,10:140,11:136,13:142,15:72,25:340,32:342,33:349,24:362,27:366,271:275},
'nl':{7:287,8:289,9:291,10:293,11:295,13:297,15:285,25:371,32:373,33:375,24:377,27:379,271:299}}
try:
    for l,m in json.load(open(HERE+'/extra_cats.json')).items(): CAT[l].update({int(k):v for k,v in m.items()})
except FileNotFoundError: pass
_t=[17,18,19,45,40,42,23,37,36,34,20,22,38,35,39,43,41,44,21]
TAG={'fr':dict(zip(_t,range(195,232,2))),'de':dict(zip(_t,range(233,270,2))),
'nl':{17:301,18:303,19:305,20:307,21:309,22:311,23:313,34:315,35:317,36:319,37:321,38:323,39:325,40:327,41:329,42:331,43:333,44:335,45:337}}
ROW={'fr':'FR (env.)','de':'Gr. (DE)','nl':'Maat (NL)','es':'ES (aprox.)','it':'IT (circa)'}
KOFI={'fr':'Soutenez-nous sur Ko-fi','de':'Unterstütze uns auf Ko-fi','nl':'Steun ons op Ko-fi','es':'Apóyanos en Ko-fi','it':'Sostienici su Ko-fi'}
SLOT={'fr':(9,12),'de':(13,16),'nl':(17,20)}
STATE=json.load(open(HERE+'/state.json'))
def parse(i):
    R={}; cur=None
    for n,l in enumerate(open('%s/tr/%s.txt'%(HERE,i),encoding='utf-8')):
        l=l.rstrip('\n')
        if not l.strip(): continue
        if l[0]=='@': cur=R.setdefault(l[1:].strip(),{}); continue
        k,_,v=l.partition('|'); assert k not in cur,(i,n+1,k); cur[k]=v.strip()
    return R
def tohtml(s,l,ctx,attr=False):
    h=html.escape(s,quote=False)
    if attr: return html.escape(s,quote=True)
    def link(m):
        txt,u=m.group(1),m.group(2)
        if u=='#download' or u.startswith('http'): href=u
        elif l in NOTUT and u.startswith('t:'):   # no Spanish/Italian tutorials yet: English page, said so
            return '<a href="%s">%s</a> (en inglés)'%('/tutorials/' if u=='t:hub' else '/tutorials/'+T[u[2:]][0]+'/',txt) if l=='es' else '<a href="%s">%s</a> (in inglese)'%('/tutorials/' if u=='t:hub' else '/tutorials/'+T[u[2:]][0]+'/',txt)
        elif l in NOTUT and u.startswith('p:'):
            if u[2:] not in ESLUG: ctx['err'].append('no slug: '+u); return txt
            href='/'+l+'/'+ESLUG[u[2:]]+'/'
        elif u=='t:hub': href=HUB[l]
        elif u.startswith('t:'): href=HUB[l]+T[u[2:]][LI[l]]+'/'
        elif u.startswith('p:'):
            s=u[2:]; e=STATE.get(s)
            if not e or l not in e: ctx['err'].append('link target not translated: '+s); return txt
            if e[l]['date']>=ctx['date']: ctx['err'].append('link target published later: '+s)
            href='/%s/%s/'%(l,e[l]['slug'])
        else: ctx['err'].append('bad link '+u); href=u
        return '<a href="%s">%s</a>'%(href,txt)
    h=re.sub(r'\[([^\]]+)\]\(([^)]+)\)',link,h)
    h=re.sub(r'\*\*(.+?)\*\*',r'<strong>\1</strong>',h)
    h=re.sub(r'(?<![\w/])_([^_]+)_(?!\w)',r'<em>\1</em>',h).replace(' // ','<br>')
    return h
def template(s,l,tr):
    """sentences that only differ by the garment: uses obj (FR de ce haut, DE für das Oberteil, NL van de top) and nom (robe midi, Midikleid, midi-jurk)"""
    if re.match(r'(Get|Buy|Download) the full printable tutorial for .*list of materials you need\.$',s) and 'obj' in tr:
        return {'fr':'Recevez le tutoriel complet à imprimer %s : instructions détaillées pas à pas avec illustrations claires, guide des tailles, métrage par taille et liste des fournitures. Le tutoriel est en anglais ; une autre langue est possible sur demande après l’achat.',
        'de':'Hol dir die komplette Nähanleitung zum Ausdrucken %s: ausführliche Schritte mit klaren Illustrationen, Größentabelle, Stoffbedarf pro Größe und Materialliste. Die Anleitung ist auf Englisch; eine andere Sprache bekommst du nach dem Kauf auf Anfrage.',
        'nl':'Koop de complete naaihandleiding %s om te printen: uitgebreide stappen met duidelijke illustraties, maattabel, stofverbruik per maat en materiaallijst. De handleiding is in het Engels; een andere taal is na aankoop op aanvraag mogelijk.',
        'es':'Consigue el tutorial completo %s para imprimir: instrucciones detalladas paso a paso con ilustraciones claras, guía de tallas, cantidad de tela por talla y lista de materiales. El tutorial está en inglés; puedes pedir otro idioma después de la compra.',
        'it':'Acquista il tutorial completo %s da stampare: istruzioni dettagliate passo dopo passo con illustrazioni chiare, guida alle taglie, quantità di stoffa per taglia ed elenco dell’occorrente. Il tutorial è in inglese; dopo l’acquisto puoi richiederlo in un’altra lingua.'}[l]%tr['obj']
    if re.search(r'printable sewing tutorial PDF with illustrated step-by-step instructions',s) and 'nom' in tr:
        return {'fr':'Tutoriel de couture %s en PDF à imprimer, instructions illustrées pas à pas, patron en A4, US Letter et A0',
        'de':'%s Nähanleitung als druckbares PDF mit bebilderten Schritten, Schnittmuster in A4, US Letter und A0',
        'nl':'Naaihandleiding %s als PDF om te printen met geïllustreerde stappen, patroon in A4, US Letter en A0',
        'es':'Tutorial de costura %s en PDF para imprimir, instrucciones ilustradas paso a paso, patrón en A4, US Letter y A0',
        'it':'Tutorial di cucito %s in PDF da stampare, istruzioni illustrate passo dopo passo, cartamodello in A4, US Letter e A0'}[l]%tr['nom']
    return None
TM=load_tm(); ESLUG={}; NOTUT=('es','it')
NOTE={'fr':(' Le tutoriel est en anglais ; une autre langue est possible sur demande après l’achat.','anglais'),'de':(' Die Anleitung ist auf Englisch; eine andere Sprache bekommst du nach dem Kauf auf Anfrage.','Englisch'),'nl':(' De handleiding is in het Engels; een andere taal is na aankoop op aanvraag mogelijk.','Engels'),'es':(' El tutorial está en inglés; puedes pedir otro idioma después de la compra.','inglés'),'it':(' Il tutorial è in inglese; dopo l’acquisto puoi richiederlo in un’altra lingua.','inglese')}
def nums(s):
    s=re.sub(r'\([^()]*(?:″|"|\bin\b|yd|ft)[^()]*\)','',s); s=re.sub(r'\]\([^)]*\)','',s)
    return sorted(set(x.replace(',','.') for x in re.findall(r'\d+(?:[.,]\d+)?',s)))
def build(p,l,tr,date):
    raw=p['raw']; women=15 in p['cat']; ctx={'err':[],'date':date,'warn':[]}
    td={s:n for n,k,s in todo(p)}
    for s,n in td.items():
        if str(n) not in tr:
            v=D[s][LI[l]] if s in D else template(s,l,tr)
            if not v and s in TM: v=TM[s][l]
            if v: tr[str(n)]=v
            else: ctx['err'].append('missing %d'%n)
    for s,n in td.items():   # the paid tutorial is in English: always say so
        if re.match(r'(Get|Buy|Download) the full printable tutorial',s) and str(n) in tr and NOTE[l][1] not in tr[str(n)]: tr[str(n)]+=NOTE[l][0]
    out=raw
    for a,b,t,k in reversed(units(raw)):
        s=md(t)
        if k in('td','th') and cell(t,l,women) is not None: v=html.escape(cell(t,l,women),quote=False)
        elif s in D and not (s in td and str(td[s]) in tr): v=tohtml(D[s][LI[l]],l,ctx,k=='alt')
        elif s in td:
            x=tr.get(str(td[s]),''); v=tohtml(x,l,ctx,k=='alt')
            d=[y for y in nums(s) if y not in nums(x)]
            if d: ctx['warn'].append('%d: %s'%(td[s],','.join(d)))
        else: ctx['err'].append('?? '+s[:60]); v=t
        if '<td><strong>' in out[a-12:a+9] and k=='td' and '<strong>' in t: v='<strong>'+v+'</strong>'
        out=out[:a]+v+out[b:]
    # local size row in the women size tables
    if women:
        def tab(m):
            t=m.group(0); hd=re.findall(r'<th[^>]*>(.*?)</th>',t)
            if hd[1:] and all(x in US for x in hd[1:]):
                r='<tr><td>'+ROW[l]+'</td>'+''.join('<td>%d</td>'%EU[l][US.index(x)] for x in hd[1:])+'</tr>'
                t=t.replace('<tbody>','<tbody>'+r,1)
            else:  # letter-size header with a "US size" row at the bottom: add the local sizes under it
                m2=re.search(r'<tr><td>[^<]*(?:US|Amerik)[^<]*</td>((?:<td>[\d–]+</td>)+)</tr>',t)
                c2=[x.split('–') for x in re.findall(r'<td>([\d–]+)</td>',m2[1])] if m2 else []
                if c2 and all(y in US for x in c2 for y in x):
                    r='<tr><td>'+ROW[l]+'</td>'+''.join('<td>'+'–'.join(dict.fromkeys(str(EU[l][US.index(y)]) for y in x))+'</td>' for x in c2)+'</tr>'
                    t=t.replace(m2[0],m2[0]+r,1)
            return t
        out=re.sub(r'<table.*?</table>',tab,out,flags=re.S)
    # FAQ schema
    q=re.findall(r'<details class="wp-block-details pp-faq"[^>]*><summary>(.*?)</summary>(.*?)</details>',out,re.S)
    tx=lambda s:re.sub(r'\s+',' ',html.unescape(re.sub('<.*?>','',s))).strip()
    ld=json.dumps({"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":tx(a),"acceptedAnswer":{"@type":"Answer","text":tx(b)}} for a,b in q]},ensure_ascii=False)
    out,n=re.subn(r'<script type="application/ld\+json">.*?</script>',lambda m:'<script type="application/ld+json">'+ld+'</script>',out,flags=re.S)
    if n!=1: ctx['err'].append('ld+json x%d'%n)
    out=out.replace('Support me on Ko-fi',KOFI[l])
    # cover placeholders
    m=re.search(r'<!-- wp:image \{"id":(\d+)[^>]*pp-cover.*?<!-- /wp:image -->',out,re.S); blk=m.group(0); cid=m.group(1)
    nb=blk.replace(cid,'@@CID@@'); nb=re.sub(r'src="[^"]+"','src="@@CURL@@"',nb); out=out.replace(blk,nb,1)
    # leftover English check
    vis=re.sub(r'<style.*?</style>|<script.*?</script>|<!--.*?-->','',out,flags=re.S); vis=re.sub('<[^>]+>','\n',vis)
    for w in re.findall(r'\b(?:the|with|and|your|sewing|fabric|size|sizes)\b.*',vis):
        if 'the ' in w or 'your' in w: ctx['warn'].append('EN? '+w[:60])
    for k,mx in (('seot',65),('desc',158)):
        if len(html.unescape(tr[k]))>mx: ctx['warn'].append('%s %d>%d'%(k,len(tr[k]),mx))
    cats=[]; 
    for c in p['cat']:
        if c in CAT[l]: cats.append(CAT[l][c])
        else: ctx['err'].append('no category for %d'%c)
    tags=[TAG[l][t] for t in p['tags'] if t in TAG[l]]
    return dict(title=tr['title'],slug=tr['slug'],content=out,excerpt=tr['exc'],categories=cats,tags=tags,status='future',date=date,
        meta={'jetpack_publicize_feature_enabled':False},
        _lang=l,_en=p['id'],_cover=tr['slug']+{'fr':'-gratuit-','de':'-kostenlos-','nl':'-gratis-','es':'-gratis-','it':'-gratis-'}[l]+p['code']+'.jpg',_coveralt=tr['1'],
        _rm={'rank_math_title':tr['seot'],'rank_math_description':tr['desc'],'rank_math_focus_keyword':tr['kw']}),ctx
if __name__=='__main__':
    S=loadsrc(sys.argv[1]); od=sys.argv[2]; os.makedirs(od,exist_ok=True); day=dt.date.fromisoformat(sys.argv[3]); bad=0
    for i in sys.argv[4:]:
        p=S[i]; R=parse(i); rnd=random.Random(i+'x')
        ent={'en':p['id']}
        for l in LANGS:
            a,b=SLOT[l]; mm=rnd.choice([x for x in range(3,58) if x%15]); date='%sT%02d:%02d:00'%(day,rnd.randint(a,b-1),mm)
            post,ctx=build(p,l,R[l],date); json.dump(post,open('%s/%s.%s.json'%(od,i,l),'w'),ensure_ascii=False)
            ent[l]={'id':0,'slug':R[l]['slug'],'date':date}
            print(i,l,date,len(post['content']),'ERR',ctx['err'],'WARN',ctx['warn']); bad+=len(ctx['err'])
        STATE[p['slug']]=ent; day+=dt.timedelta(1)
    json.dump(STATE,open(HERE+'/state.json','w'),ensure_ascii=False,indent=0)
    sys.exit(1 if bad else 0)
