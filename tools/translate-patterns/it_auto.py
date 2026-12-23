"""Rule-based Italian for repeated sentence shapes (used by it.py). gen(s,R,p) -> text or None. R needs t (Cartamodello …) and la (la gonna … / l'abito … / i pantaloni …)."""
import re
PN={}
for x in """back=Dietro;front=Davanti;sleeve=Manica;front neck facing=Paramontura dello scollo davanti;back neck facing=Paramontura dello scollo dietro;skirt front=Davanti della gonna;skirt back=Dietro della gonna;waistband=Cinturino;pocket bag=Sacchetto tasca;pocket bags=Sacchetti tasca;center front=Centro davanti;centre front=Centro davanti;center back=Centro dietro;centre back=Centro dietro;side front=Fianchetto davanti;side back=Fianchetto dietro;collar=Colletto;cuff=Polsino;sleeve cuff=Polsino;collar stand=Listino del colletto;front lining=Fodera del davanti;back lining=Fodera del dietro;pants front=Davanti dei pantaloni;pants back=Dietro dei pantaloni;welt=Filetto della tasca;center back lining=Fodera del centro dietro;side back lining=Fodera del fianchetto dietro;side front lining=Fodera del fianchetto davanti;neck binding=Bordo dello scollo;neckband=Bordo dello scollo;front armhole facing=Paramontura del giromanica davanti;back armhole facing=Paramontura del giromanica dietro;hood=Cappuccio;fly facing=Paramontura della patta;fly interfacing=Fliselina della patta;fly shield=Contropatta;pocket lining=Fodera della tasca;skirt front lining=Fodera del davanti della gonna;skirt back lining=Fodera del dietro della gonna;outer pocket bag=Sacchetto tasca esterno;inner pocket bag=Sacchetto tasca interno;patch pocket=Tasca applicata;back facing=Paramontura dietro;front facing=Paramontura davanti;neck facing=Paramontura dello scollo;left front button facing=Paramontura dei bottoni, davanti sinistro;right front placket=Finta del davanti destro;pocket facing=Paramontura della tasca;sleeve facing=Paramontura della manica;waistband interfacing=Fliselina del cinturino;skirt center front=Centro davanti della gonna;skirt centre front=Centro davanti della gonna;skirt side front=Fianchetto davanti della gonna;skirt center back=Centro dietro della gonna;skirt centre back=Centro dietro della gonna;skirt side back=Fianchetto dietro della gonna;front right=Davanti destro;front left=Davanti sinistro;right front=Davanti destro;left front=Davanti sinistro;yoke=Sprone;back yoke=Sprone dietro;shoulder yoke=Sprone delle spalle;yoke front=Davanti dello sprone;yoke back=Dietro dello sprone;chest pocket=Taschino;armhole binding=Bordo del giromanica;back patch pocket=Tasca applicata dietro;coin pocket=Taschino portamonete;sleeve lining=Fodera della manica;flap=Pattina della tasca;peter pan collar=Colletto Peter Pan;back pocket=Tasca dietro;belt=Cintura;front bodice=Corpino davanti;back bodice=Corpino dietro;strap=Spallina;bias strip=Striscia di sbieco;upper sleeve=Sopramanica;lower sleeve=Sottomanica;upper sleeve lining=Fodera della sopramanica;lower sleeve lining=Fodera della sottomanica;front peplum=Peplum davanti;back peplum=Peplum dietro;waistband front=Cinturino davanti;waistband back=Cinturino dietro;right center front=Centro davanti destro;left center front=Centro davanti sinistro;lining front=Fodera del davanti;lining back=Fodera del dietro;skirt right front=Davanti destro della gonna;skirt left front=Davanti sinistro della gonna;skirt right back=Dietro destro della gonna;skirt left back=Dietro sinistro della gonna;upper flounce=Balza superiore;lower flounce=Balza inferiore;front placket=Finta davanti;small pocket bag=Sacchetto tasca piccolo;pocket bag big=Sacchetto tasca grande;pocket bag small=Sacchetto tasca piccolo;pocket pouch=Sacchetto tasca;front belt=Cintura davanti;back belt=Cintura dietro;top front=Davanti del top;top back=Dietro del top;top sleeve=Manica del top;skirt waistband=Cinturino della gonna;skirt pocket bag=Sacchetto tasca della gonna;pocket=Tasca;facing hood=Cappuccio interno;fly=Patta;body=Corpo;elastic=Elastico;top 1 front=Top 1 Davanti;top 2 back=Top 2 Dietro;top 3 sleeve=Top 3 Manica""".replace('\n','').split(';'):
    a,b=x.split('='); PN[a.strip()]=b.strip()
QT=[(r'main fabric \+ fusible interfacing|main fabric (?:\+|and) interfacing|main \+ interfacing','stoffa principale + fliselina'),(r'main fabric|\bmain\b','stoffa principale'),(r'fusible interfacing','fliselina termoadesiva'),(r'interfacing only','solo fliselina'),(r'\bin lining\b','in fodera'),(r'\blining\b','fodera'),(r'\bin interfacing\b','in fliselina'),(r'\binterfacing\b','fliselina'),
(r'\bin rib(?: knit)?\b|^rib$','in costina'),(r'\brib\b','costina'),(r'\b(?:two|2) (?:mirrored )?pairs\b','2 paia speculari'),(r'\bmirrored pairs\b|\b(?:a )?mirror(?:ed)? pair\b|\bmirrored\b|\bmirror\b','speculari'),(r'\ba pair\b','un paio'),
(r'\bon a single layer\b|\bsingle layer\b','in un solo strato'),(r'\bright side up\b','dritto verso l’alto'),(r'\bnot on (?:a|the) fold\b','senza piega'),(r'\bon the fold\b','sulla piega'),(r'\bdrawn whole\b','pezzo intero'),(r'\bwhole piece\b|\bwhole\b','pezzo intero'),
(r'\ba left and a right(?: piece| sleeve)?\b|\bleft and right\b|\bone left, one right\b','sinistra e destra'),(r'\bcut (\d)',r'tagliare \1'),(r'\beach\b','di ciascuno')]
OKW=set('stoffa principale fliselina termoadesiva solo in fodera costina paia speculari un paio solo strato dritto verso l alto senza piega sulla pezzo intero sinistra e destra tagliare di ciascuno'.split())
def piece(s):
    m=re.match(r'^(\*\*)?(\d+(?:(?: and |–|, | \+ |/)\d+)*\.? )?([^*:(,]+?)(\*\*)?((?: \(|, |: ).*)$',s)
    if not m or not re.search(r'\bcut \d',m[5]): return None
    n=PN.get(m[3].strip().lower())
    if not n: return None
    q=m[5]
    for a,b in QT: q=re.sub(a,b,q)
    if any(w not in OKW for w in re.findall(r'[A-Za-zÀ-ÿ]+',q)): return None
    return (m[1] or '')+(m[2] or '').replace(' and ',' e ')+n+(m[4] or '')+q
def de(la):
    for a,b in (("l'","dell’"),("l’","dell’"),('il ','del '),('lo ','dello '),('la ','della '),('i ','dei '),('gli ','degli '),('le ','delle ')):
        if la.startswith(a): return b+la[len(a):]
    raise SystemExit('la| needs an article: '+la)
def gen(s,R,p):
    t=R.get('t','Cartamodello'); la=R.get('la','il capo'); tl=t[0].lower()+t[1:]
    x=piece(s)
    if x: return x
    m=re.match(r'^\*\*Pattern code\*\* (#SC\d+)$',s)
    if m: return '**Codice del cartamodello** '+m[1]
    m=re.match(r'^Free PDF pattern · Sizes (.+?) · A4 (?:&|and) US Letter · Pattern code (#SC\d+)$',s)
    if m: return 'Cartamodello PDF gratis · Taglie %s · A4 e US Letter · Codice %s'%('40–60' if 'XXS' in m[1] else m[1],m[2])
    if re.match(r'^Design details of ',s): return 'Dettagli '+de(la)
    if re.match(r'^Design details and fit of ',s): return 'Dettagli e vestibilità '+de(la)
    if re.match(r'^How to (?:style|wear) (?:a|an|the|your|men|girls|kids|boys|wide|high|linen|pleated|culottes)',s): return 'Come abbinare '+la
    if re.match(r'^Choosing (?:the |a )?fabric for ',s): return 'Quale stoffa scegliere per '+la
    if re.match(r'^What fabric is best for ',s): return 'Qual è la stoffa migliore per '+la+'?'
    if re.match(r'^How long does it take to sew ',s): return 'Quanto tempo ci vuole per cucire '+la+'?'
    if re.match(r'^How do I lengthen or shorten ',s): return 'Come allungo o accorcio '+la+'?'
    if re.match(r'^(?:Is|Are) (?:this|these|the) .*(?:good|suitable|right|easy) for beginners\?$',s) or re.match(r'^Is (?:this|the) .* beginner[- ]friendly\?$',s): return 'Questo cartamodello è adatto a chi inizia?'
    if re.match(r'^Finished .* measurements$',s): return 'Misure del capo finito'
    m=re.match(r'^(?:Free )?.* sewing pattern (front|back) sketch$',s)
    if m: return 'Disegno tecnico %s, %s'%('davanti' if m[1]=='front' else 'dietro',tl)
    if re.match(r'^(?:Get|Buy|Download) the full printable tutorial',s): return 'Acquista il tutorial completo %s da stampare: istruzioni dettagliate passo dopo passo con illustrazioni chiare, guida alle taglie, quantità di stoffa per taglia ed elenco dell’occorrente. Il tutorial è in inglese; dopo l’acquisto puoi richiederlo in un’altra lingua.'%de(la)
    if 'printable sewing tutorial PDF with illustrated' in s: return 'Tutorial di cucito %s in PDF da stampare, istruzioni illustrate passo dopo passo, cartamodello in A4, US Letter e A0'%de(la)
    m=re.match(r'^Download the free (.*?) (?:below|here)\. Each zip (?:holds|contains|has) (?:one|a) PDF per size, from (?:US )?(\d+) to (\d+), so you only print your own size\.(.*)$',s)
    if m:
        a,b=(('40','60') if m[2]=='00' else ('US '+m[2],m[3]) if 25 in p['cat'] else (m[2],m[3])); r=m[4].strip()
        e='' if not r else ' Il margine di cucitura di 1 cm è compreso.' if re.match(r'^(?:The 1 cm[^.]*seam allowance|Seam allowance of 1 cm[^.]*) is included\.$',r) else ' Tutti i margini di cucitura e gli orli sono compresi.' if re.match(r'^All seam and hem allowances are included\.$',r) else None
        if e is not None: return 'Scarica gratis il %s qui sotto. Ogni zip contiene un PDF per taglia, dalla %s alla %s, così stampi solo la tua.%s'%(tl,a,b,e)
    m=re.match(r'^Free PDF pattern(?: in A4 and US Letter)?, (?:with )?one file per size, (.*)\. Share your make with \*\*#sewcraftly\*\*!$',s)
    if m:
        z='dalla 40 alla 60 (US 00–22)' if '00' in m[1] else 'taglie bambini US 2–18' if '18' in m[1] and '2' in m[1] and 'kid' in m[1] else 'taglie uomo 35–52 (XS–2XL)' if '35' in m[1] else None
        if z: return 'Cartamodello PDF gratis in A4 e US Letter, un file per taglia, %s. Condividi il tuo capo con **#sewcraftly**!'%z
    m=re.match(r'^The free download comes in A4 and US Letter, (?:as a printable PDF )?with one file per size, XXS to 4XL \(US 00–22\)\.$',s)
    if m: return 'Il download gratuito è in A4 e US Letter, in PDF con un file per taglia, dalla 40 alla 60 (US 00–22).'
    if (s.startswith('Letter sizes: 00/0 = XXS · 2/4 = XS') or s.startswith('Letter sizes: 00 = XXS')) and len(s)<125:
        return 'Le tabelle riportano le taglie US. Corrispondenza italiana (circa): US 00 = 40 · 0 = 40 · 2 = 42 · 4 = 44 · 6 = 44 · 8 = 46 · 10 = 48 · 12 = 50 · 14 = 52 · 16 = 54 · 18 = 56 · 20 = 58 · 22 = 60.'
    c=lambda x:re.sub(r'(?<=\d)\.(?=\d)',',',x)
    U={'00':40,'0':40,'2':42,'4':44,'6':44,'8':46,'10':48,'12':50,'14':52,'16':54,'18':56,'20':58,'22':60}
    m=re.match(r'^From ([\d.]+) m \(150 cm wide, sizes (\d+)–(\d+)\) to ([\d.]+) m \(115 cm wide, sizes (\d+)–(\d+)\)\.$',s)
    if m: return 'Da %s m (altezza 150 cm, taglie %d–%d) a %s m (altezza 115 cm, taglie %d–%d).'%(c(m[1]),U[m[2]],U[m[3]],c(m[4]),U[m[5]],U[m[6]])
    m=re.match(r'^([\d.]+(?:–[\d.]+)?) m (main fabric|fabric|lining|fusible interfacing|light fusible interfacing|knit fabric)( \(see the table\)|, 150 cm wide)?$',s)
    if m: return '%s m di %s%s'%(c(m[1]),{'main fabric':'stoffa principale','fabric':'stoffa','lining':'fodera','fusible interfacing':'fliselina termoadesiva','light fusible interfacing':'fliselina termoadesiva leggera','knit fabric':'maglina'}[m[2]],{None:'',' (see the table)':' (vedi la tabella)',', 150 cm wide':', altezza 150 cm'}[m[3]])
    m=re.match(r'^1 invisible zip(?:per)?,? (\d+(?:–\d+)?) cm(?: \([^)]*\))?$',s) or re.match(r'^Invisible zip(?:per)?,? (\d+(?:–\d+)?) cm(?: \([^)]*\))?$',s)
    if m: return '1 zip invisibile da %s cm'%m[1]
    return EX.get(s)
EX={'Printable PDF, instant download':'PDF da stampare, download immediato','Size charts, finished measurements and fabric amounts per size':'Tabelle taglie, misure del capo finito e quantità di stoffa per taglia','Fabric requirements':'Quantità di stoffa','Fabric and notions':'Stoffa e merceria','Difficulty and sewing time':'Difficoltà e tempo di cucito','Variations to try':'Varianti da provare',
'**1 cm (3/8″) seam allowance · 2 cm (3/4″) hem allowance included**':'**Margine di cucitura di 1 cm · orlo di 2 cm compreso**','**1 cm (3/8″) seam allowance · 2 cm (3/4″) hem included**':'**Margine di cucitura di 1 cm · orlo di 2 cm compreso**','Is the jacket lined?':'La giacca è foderata?','Difficulty and what to know before you start':'Difficoltà e cosa sapere prima di iniziare','Illustrated diagrams for every step':'Disegni illustrati per ogni passaggio','Do I need shoulder pads?':'Mi servono le spalline imbottite?','Can I add pockets?':'Posso aggiungere le tasche?','Knee':'Ginocchio','Sizing guide and fabric table per size':'Guida alle taglie e tabella della stoffa per taglia','**Level** Easy · confident beginner':'**Livello** Facile · principiante con un po’ di pratica','Can I use a fabric without stretch?':'Posso usare una stoffa non elastica?',
'Twelve men\'s sizes named after the chest measurement in inches: 35, 36, 37, 38, 39, 40, 42, 44, 46, 48, 50 and 52, from XS to 2XL.':'Dodici taglie da uomo, che prendono il nome dal giro torace in pollici: 35, 36, 37, 38, 39, 40, 42, 44, 46, 48, 50 e 52, da XS a 2XL.','Main, 150 cm wide':'Principale, altezza 150 cm','Main, 115 cm wide':'Principale, altezza 115 cm','150 cm wide':'Altezza 150 cm','115 cm wide':'Altezza 115 cm','Pocket bags (lining)':'Sacchetti tasca (fodera)','Can I sew it in a knit?':'Posso cucirlo in maglina?','Can I sew it in linen?':'Posso cucirlo in lino?'}
