"""Rule-based Spanish for repeated sentence shapes (used by es.py). gen(s,R,p) -> text or None. R needs t (Patrón de …) and la (la falda …)."""
import re
PN={}
for x in """back=Espalda;front=Delantero;sleeve=Manga;front neck facing=Vista del escote delantero;back neck facing=Vista del escote de la espalda;skirt front=Delantero de la falda;skirt back=Trasero de la falda;waistband=Cinturilla;pocket bag=Fondo de bolsillo;pocket bags=Fondos de bolsillo;center front=Centro delantero;centre front=Centro delantero;center back=Centro de la espalda;centre back=Centro de la espalda;side front=Costado delantero;side back=Costado de la espalda;collar=Cuello;cuff=Puño;sleeve cuff=Puño;collar stand=Pie de cuello;front lining=Forro del delantero;back lining=Forro de la espalda;pants front=Delantero del pantalón;pants back=Trasero del pantalón;welt=Ribete del bolsillo;center back lining=Forro del centro de la espalda;side back lining=Forro del costado de la espalda;side front lining=Forro del costado delantero;neck binding=Tira del escote;neckband=Tira del escote;front armhole facing=Vista de la sisa delantera;back armhole facing=Vista de la sisa de la espalda;hood=Capucha;fly facing=Vista de la bragueta;fly interfacing=Entretela de la bragueta;fly shield=Tapeta interior de la bragueta;pocket lining=Forro de bolsillo;skirt front lining=Forro del delantero de la falda;skirt back lining=Forro del trasero de la falda;outer pocket bag=Fondo de bolsillo exterior;inner pocket bag=Fondo de bolsillo interior;patch pocket=Bolsillo de parche;back facing=Vista de la espalda;front facing=Vista delantera;neck facing=Vista del escote;left front button facing=Vista de botones del delantero izquierdo;right front placket=Tapeta del delantero derecho;pocket facing=Vista del bolsillo;sleeve facing=Vista de la manga;waistband interfacing=Entretela de la cinturilla;skirt center front=Centro delantero de la falda;skirt centre front=Centro delantero de la falda;skirt side front=Costado delantero de la falda;skirt center back=Centro trasero de la falda;skirt centre back=Centro trasero de la falda;skirt side back=Costado trasero de la falda;front right=Delantero derecho;front left=Delantero izquierdo;right front=Delantero derecho;left front=Delantero izquierdo;yoke=Canesú;back yoke=Canesú de la espalda;shoulder yoke=Canesú de hombros;yoke front=Delantero del canesú;yoke back=Trasero del canesú;chest pocket=Bolsillo de pecho;armhole binding=Tira de la sisa;back patch pocket=Bolsillo de parche trasero;coin pocket=Bolsillo para monedas;sleeve lining=Forro de la manga;flap=Solapa del bolsillo;peter pan collar=Cuello bebé;back pocket=Bolsillo trasero;belt=Cinturón;front bodice=Cuerpo delantero;back bodice=Cuerpo de la espalda;strap=Tirante;bias strip=Tira al bies;upper sleeve=Manga superior;lower sleeve=Manga inferior;upper sleeve lining=Forro de la manga superior;lower sleeve lining=Forro de la manga inferior;front peplum=Peplum delantero;back peplum=Peplum de la espalda;waistband front=Cinturilla delantera;waistband back=Cinturilla trasera;right center front=Centro delantero derecho;left center front=Centro delantero izquierdo;lining front=Forro del delantero;lining back=Forro de la espalda;skirt right front=Delantero derecho de la falda;skirt left front=Delantero izquierdo de la falda;skirt right back=Trasero derecho de la falda;skirt left back=Trasero izquierdo de la falda;upper flounce=Volante superior;lower flounce=Volante inferior;front placket=Tapeta delantera;small pocket bag=Fondo de bolsillo pequeño;pocket bag big=Fondo de bolsillo grande;pocket bag small=Fondo de bolsillo pequeño;pocket pouch=Fondo de bolsillo;front belt=Cinturón delantero;back belt=Cinturón trasero;top front=Delantero del top;top back=Espalda del top;top sleeve=Manga del top;skirt waistband=Cinturilla de la falda;skirt pocket bag=Fondo de bolsillo de la falda;pocket=Bolsillo;facing hood=Capucha interior;fly=Bragueta;body=Cuerpo;elastic=Goma elástica;top 1 front=Top 1 Delantero;top 2 back=Top 2 Espalda;top 3 sleeve=Top 3 Manga""".replace('\n','').split(';'):
    a,b=x.split('='); PN[a.strip()]=b.strip()
QT=[(r'main fabric \+ fusible interfacing|main fabric (?:\+|and) interfacing|main \+ interfacing','tela principal + entretela'),(r'main fabric|\bmain\b','tela principal'),(r'fusible interfacing','entretela termoadhesiva'),(r'interfacing only','solo entretela'),(r'\bin lining\b','en forro'),(r'\blining\b','forro'),(r'\bin interfacing\b','en entretela'),(r'\binterfacing\b','entretela'),
(r'\bin rib(?: knit)?\b|^rib$','en canalé'),(r'\brib\b','canalé'),(r'\b(?:two|2) (?:mirrored )?pairs\b','2 pares en espejo'),(r'\bmirrored pairs\b|\b(?:a )?mirror(?:ed)? pair\b|\bmirrored\b|\bmirror\b','en espejo'),(r'\ba pair\b','un par'),
(r'\bon a single layer\b|\bsingle layer\b','en una sola capa'),(r'\bright side up\b','derecho hacia arriba'),(r'\bnot on (?:a|the) fold\b','sin doblez'),(r'\bon the fold\b','al doblez'),(r'\bdrawn whole\b','pieza entera'),(r'\bwhole piece\b|\bwhole\b','pieza entera'),
(r'\ba left and a right(?: piece| sleeve)?\b|\bleft and right\b|\bone left, one right\b','izquierda y derecha'),(r'\bcut (\d)',r'cortar \1'),(r'\beach\b','de cada una')]
OKW=set('tela principal entretela termoadhesiva solo en forro canalé pares espejo un par una sola capa derecho hacia arriba sin doblez al dibujado entero pieza entera izquierda y derecha cortar de cada'.split())
def piece(s):
    m=re.match(r'^(\*\*)?(\d+(?:(?: and |–|, | \+ |/)\d+)*\.? )?([^*:(,]+?)(\*\*)?((?: \(|, |: ).*)$',s)
    if not m or not re.search(r'\bcut \d',m[5]): return None
    n=PN.get(m[3].strip().lower())
    if not n: return None
    q=m[5]
    for a,b in QT: q=re.sub(a,b,q)
    if any(w not in OKW for w in re.findall(r'[A-Za-zÀ-ÿ]+',q)): return None
    return (m[1] or '')+(m[2] or '').replace(' and ',' y ')+n+(m[4] or '')+q
def de(la): return 'del '+la[3:] if la.startswith('el ') else 'de '+la
def sizes(s):
    s=s.replace('XXS–4XL','36–56 (XXS–4XL)').replace('XXS – 4XL','36 – 56 (XXS – 4XL)')
    return s
def gen(s,R,p):
    t=R.get('t','Patrón'); la=R.get('la','la prenda'); tl=t[0].lower()+t[1:]
    x=piece(s)
    if x: return x
    m=re.match(r'^\*\*Pattern code\*\* (#SC\d+)$',s)
    if m: return '**Código del patrón** '+m[1]
    m=re.match(r'^Free PDF pattern · Sizes (.+?) · A4 (?:&|and) US Letter · Pattern code (#SC\d+)$',s)
    if m: return 'Patrón PDF gratis · Tallas %s · A4 y US Letter · Código %s'%('36–56' if 'XXS' in m[1] else m[1],m[2])
    if re.match(r'^Design details of ',s): return 'Detalles '+de(la)
    if re.match(r'^Design details and fit of ',s): return 'Detalles y ajuste '+de(la)
    if re.match(r'^How to (?:style|wear) (?:a|an|the|your|men|girls|kids|boys|wide|high|linen|pleated|culottes)',s): return 'Cómo combinar '+la
    if re.match(r'^Choosing (?:the |a )?fabric for ',s): return 'Qué tela elegir para '+la
    if re.match(r'^What fabric is best for ',s): return '¿Qué tela va mejor para '+la+'?'
    if re.match(r'^How long does it take to sew ',s): return '¿Cuánto se tarda en coser '+la+'?'
    if re.match(r'^How do I lengthen or shorten ',s): return '¿Cómo alargo o acorto '+la+'?'
    if re.match(r'^(?:Is|Are) (?:this|these|the) .*(?:good|suitable|right|easy) for beginners\?$',s) or re.match(r'^Is (?:this|the) .* beginner[- ]friendly\?$',s): return '¿Este patrón es apto para principiantes?'
    m=re.match(r'^Finished .* measurements$',s)
    if m: return 'Medidas de la prenda terminada'
    m=re.match(r'^(?:Free )?.* sewing pattern (front|back) sketch$',s)
    if m: return 'Dibujo %s del %s'%('delantero' if m[1]=='front' else 'de la parte de atrás',tl)
    if re.match(r'^(?:Get|Buy|Download) the full printable tutorial',s): return 'Consigue el tutorial completo %s para imprimir: instrucciones detalladas paso a paso con ilustraciones claras, guía de tallas, cantidad de tela por talla y lista de materiales. El tutorial está en inglés; puedes pedir otro idioma después de la compra.'%de(la)
    if 'printable sewing tutorial PDF with illustrated' in s: return 'Tutorial de costura %s en PDF para imprimir, instrucciones ilustradas paso a paso, patrón en A4, US Letter y A0'%de(la)
    m=re.match(r'^Download the free (.*?) (?:below|here)\. Each zip (?:holds|contains|has) (?:one|a) PDF per size, from (?:US )?(\d+) to (\d+), so you only print your own size\.(.*)$',s)
    if m:
        a,b=(('36','56') if m[2]=='00' else ('US '+m[2],m[3]) if 25 in p['cat'] else (m[2],m[3])); r=m[4].strip()
        e='' if not r else ' El margen de costura de 1 cm está incluido.' if re.match(r'^(?:The 1 cm[^.]*seam allowance|Seam allowance of 1 cm[^.]*) is included\.$',r) else ' Todos los márgenes de costura y dobladillo están incluidos.' if re.match(r'^All seam and hem allowances are included\.$',r) else None
        if e is not None: return 'Descarga gratis el %s aquí abajo. Cada zip contiene un PDF por talla, de la %s a la %s, así imprimes solo la tuya.%s'%(tl,a,b,e)
    m=re.match(r'^Free PDF pattern(?: in A4 and US Letter)?, (?:with )?one file per size, (.*)\. Share your make with \*\*#sewcraftly\*\*!$',s)
    if m:
        z='de la 36 a la 56 (US 00 a 22)' if '00' in m[1] else 'tallas infantiles US 2 a 18' if '18' in m[1] and '2' in m[1] and 'kid' in m[1] else 'tallas de hombre 35 a 52 (XS a 2XL)' if '35' in m[1] else None
        if z: return 'Patrón PDF gratis en A4 y US Letter, un archivo por talla, %s. ¡Comparte tu prenda con **#sewcraftly**!'%z
    m=re.match(r'^The free download comes in A4 and US Letter, (?:as a printable PDF )?with one file per size, XXS to 4XL \(US 00–22\)\.$',s)
    if m: return 'La descarga gratis está en A4 y US Letter, en PDF con un archivo por talla, de la 36 a la 56 (US 00 a 22).'
    if s.startswith('Letter sizes: 00/0 = XXS · 2/4 = XS') or s.startswith('Letter sizes: 00 = XXS'):
        if len(s)<125: return 'Las tablas llevan las tallas US. Equivalencia española (aprox.): US 00 = 36 · 0 = 36 · 2 = 38 · 4 = 40 · 6 = 40 · 8 = 42 · 10 = 44 · 12 = 46 · 14 = 48 · 16 = 50 · 18 = 52 · 20 = 54 · 22 = 56.'
    c=lambda x:re.sub(r'(?<=\d)\.(?=\d)',',',x)
    U={'00':36,'0':36,'2':38,'4':40,'6':40,'8':42,'10':44,'12':46,'14':48,'16':50,'18':52,'20':54,'22':56}
    m=re.match(r'^From ([\d.]+) m \(150 cm wide, sizes (\d+)–(\d+)\) to ([\d.]+) m \(115 cm wide, sizes (\d+)–(\d+)\)\.$',s)
    if m: return 'De %s m (150 cm de ancho, tallas %d–%d) a %s m (115 cm de ancho, tallas %d–%d).'%(c(m[1]),U[m[2]],U[m[3]],c(m[4]),U[m[5]],U[m[6]])
    m=re.match(r'^([\d.]+(?:–[\d.]+)?) m (main fabric|fabric|lining|fusible interfacing|light fusible interfacing|knit fabric)( \(see the table\)|, 150 cm wide)?$',s)
    if m: return '%s m de %s%s'%(c(m[1]),{'main fabric':'tela principal','fabric':'tela','lining':'forro','fusible interfacing':'entretela termoadhesiva','light fusible interfacing':'entretela termoadhesiva ligera','knit fabric':'tela de punto'}[m[2]],{None:'',' (see the table)':' (ver la tabla)',', 150 cm wide':' de 150 cm de ancho'}[m[3]])
    m=re.match(r'^1 invisible zip(?:per)?,? (\d+(?:–\d+)?) cm(?: \([^)]*\))?$',s) or re.match(r'^Invisible zip(?:per)?,? (\d+(?:–\d+)?) cm(?: \([^)]*\))?$',s)
    if m: return '1 cremallera invisible de %s cm'%m[1]
    return EX.get(s)
EX={'Printable PDF, instant download':'PDF para imprimir, descarga inmediata','Size charts, finished measurements and fabric amounts per size':'Tablas de tallas, medidas terminadas y cantidad de tela por talla','Fabric requirements':'Cantidad de tela','Fabric and notions':'Tela y mercería','Difficulty and sewing time':'Dificultad y tiempo de costura','Variations to try':'Variaciones para probar',
'**1 cm (3/8″) seam allowance · 2 cm (3/4″) hem allowance included**':'**Margen de costura de 1 cm · dobladillo de 2 cm incluido**','**1 cm (3/8″) seam allowance · 2 cm (3/4″) hem included**':'**Margen de costura de 1 cm · dobladillo de 2 cm incluido**','Is the jacket lined?':'¿La chaqueta lleva forro?','Difficulty and what to know before you start':'Dificultad y qué saber antes de empezar','Illustrated diagrams for every step':'Dibujos ilustrados de cada paso','Do I need shoulder pads?':'¿Necesito hombreras?','Can I add pockets?':'¿Puedo añadir bolsillos?','Knee':'Rodilla','Sizing guide and fabric table per size':'Guía de tallas y tabla de tela por talla','**Level** Easy · confident beginner':'**Nivel** Fácil · principiante con práctica','Can I use a fabric without stretch?':'¿Puedo usar una tela sin elasticidad?',
'Twelve men\'s sizes named after the chest measurement in inches: 35, 36, 37, 38, 39, 40, 42, 44, 46, 48, 50 and 52, from XS to 2XL.':'Doce tallas de hombre, con el nombre del contorno de pecho en pulgadas: 35, 36, 37, 38, 39, 40, 42, 44, 46, 48, 50 y 52, de XS a 2XL.','Main, 150 cm wide':'Principal, 150 cm de ancho','Main, 115 cm wide':'Principal, 115 cm de ancho','150 cm wide':'150 cm de ancho','115 cm wide':'115 cm de ancho','Pocket bags (lining)':'Fondos de bolsillo (forro)','Can I sew it in a knit?':'¿Puedo coserlo en punto?','Can I sew it in linen?':'¿Puedo coserlo en lino?'}
