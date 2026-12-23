import json,subprocess
U=json.load(open('ui.json'))
json.dump(U['D'],open('/tmp/d.json','w'),ensure_ascii=False)
php=r'''<?php
$d=json_decode(file_get_contents('/tmp/d.json'),true);
function ex($v,$t){ if(is_array($v)){ $o="array(\n"; $list=array_is_list($v); foreach($v as $k=>$x){$o.=str_repeat("\t",$t+1).($list?'':var_export($k,true).' => ').ex($x,$t+1).",\n";} return $o.str_repeat("\t",$t).')'; } return var_export($v,true); }
echo ex($d,2);'''
open('/tmp/g.php','w').write(php)
data=subprocess.run(['php','/tmp/g.php'],capture_output=True,text=True).stdout
q=lambda s:"'"+s.replace("'","\\'")+"'"
IDS=[127,128,117,370,378,379,565,570,571,572]
TIPS={
'nl':[('Meet voordat je print','Meet borst, taille en heupen over je ondergoed, met het meetlint aansluitend maar niet strak. Schrijf ze één keer op en elk patroon wordt makkelijker.','Zo neem je je maten'),
('Tussen twee maten in?','Kies de maat van het aansluitende deel: de borst voor een jurk, de taille voor een rok of broek. Bij de heupen kun je naar een andere maat overlopen.','Kies je maat'),
('Controleer altijd het testvierkant','Print pagina 1 op 100% (niet „aanpassen aan pagina”) en meet het vierkant van 10 cm voordat je de rest print. Dat scheelt papier en frustratie.','PDF-patroon printen en plakken'),
('Was je stof voor','Katoen, linnen en denim kunnen 3 tot 5% krimpen. Was en droog de stof zoals je het kledingstuk later wast, voordat je knipt.','De juiste stof kiezen'),
('Tricot vraagt om een rekbare steek','Gebruik een jersey- of stretchnaald en een smalle zigzag (of de stretchsteek), zodat de naden meerekken in plaats van te knappen.','Rekbare stoffen naaien'),
('Pas de lengte aan op papier','Verleng of verkort op de lijnen in het patroon, niet bij de zoom. Zo blijven de vorm en de zakken op hun plek.','Een patroon verlengen of inkorten'),
('Lees eerst de markeringen','Draadrichting, knipjes, stippen en vouwlijnen vertellen je hoe je knipt en in elkaar zet. Neem ze over voordat je het patroon losspeldt.','Een naaipatroon lezen'),
('Test je knoopsgat','Maak één knoopsgat op een restje met dezelfde lagen en vlieseline als je kledingstuk, voordat je het echt naait.','Knoopsgaten en knopen naaien'),
('Vlieseline: liever iets lichter','Kies vlieseline die iets lichter is dan je stof en druk het strijkijzer 10 tot 15 seconden aan met stoom, zonder te schuiven.','Vlieseline gebruiken'),
('Ritsen zonder stress','Rijg de naad dicht, strijk hem open en naai de rits erop: zo blijft alles recht, ook als beginner.','Een rits inzetten')],
'es':[('Mide antes de imprimir','Toma pecho, cintura y cadera sobre la ropa interior, con la cinta ajustada pero sin apretar. Apúntalas una vez y cada patrón será más fácil.','Cómo tomar tus medidas'),
('¿Entre dos tallas?','Elige la talla de la zona más ajustada de la prenda: el pecho en un vestido, la cintura en una falda o un pantalón. En la cadera puedes pasar a otra talla.','Cómo elegir tu talla'),
('Comprueba siempre el cuadrado de prueba','Imprime la página 1 al 100 % (sin «ajustar a la página») y mide el cuadrado de 10 cm antes de imprimir el resto. Ahorras papel y disgustos.','Imprimir y montar un patrón PDF'),
('Lava la tela antes de cortar','El algodón, el lino y el vaquero pueden encoger del 3 al 5 %. Lava y seca la tela igual que lavarás la prenda, antes de cortar.','Elegir la tela adecuada'),
('El punto necesita una puntada elástica','Usa una aguja de punta redonda o stretch y un zigzag estrecho (o la puntada elástica) para que las costuras cedan con la tela.','Coser telas elásticas'),
('Ajusta el largo en el papel','Alarga o acorta en las líneas marcadas, no en el dobladillo: así la forma y los bolsillos quedan en su sitio.','Alargar o acortar un patrón'),
('Lee primero las marcas','El hilo de la tela, los piquetes, los puntos y las líneas de doblez te dicen cómo cortar y unir las piezas. Pásalas a la tela antes de quitar el patrón.','Leer un patrón de costura'),
('Prueba tu ojal','Haz un ojal en un retal con las mismas capas y la misma entretela que la prenda antes de coserlo en la pieza final.','Coser ojales y botones'),
('Entretela: mejor un poco más ligera','Elige una entretela algo más ligera que tu tela y presiona la plancha con vapor de 10 a 15 segundos, sin deslizarla.','Cómo usar la entretela'),
('Cremalleras sin miedo','Hilvana la costura cerrada, ábrela con la plancha y cose la cremallera encima: todo queda recto, aunque estés empezando.','Coser una cremallera')],
'it':[('Prendi le misure prima di stampare','Misura seno, vita e fianchi sopra la biancheria, con il metro aderente ma non stretto. Segnale una volta e ogni cartamodello diventa più facile.','Come prendere le misure'),
('Tra due taglie?','Scegli la taglia della parte più aderente del capo: il seno per un abito, la vita per una gonna o i pantaloni. Sui fianchi puoi passare a un’altra taglia.','Come scegliere la taglia'),
('Controlla sempre il quadrato di prova','Stampa la pagina 1 al 100% (senza «adatta alla pagina») e misura il quadrato di 10 cm prima di stampare il resto. Risparmi carta e nervi.','Stampare e assemblare un cartamodello PDF'),
('Lava la stoffa prima di tagliare','Cotone, lino e denim possono restringersi dal 3 al 5%. Lava e asciuga la stoffa come farai con il capo finito, prima del taglio.','Scegliere la stoffa giusta'),
('La maglina vuole un punto elastico','Usa un ago a punta tonda o stretch e uno zigzag stretto (o il punto elastico), così le cuciture cedono insieme alla stoffa.','Cucire i tessuti elastici'),
('Modifica la lunghezza sulla carta','Allunga o accorcia sulle linee segnate, non all’orlo: così la forma e le tasche restano al posto giusto.','Allungare o accorciare un cartamodello'),
('Leggi prima i segni','Drittofilo, tacche, punti e linee di piega ti dicono come tagliare e unire i pezzi. Riportali prima di togliere il cartamodello.','Leggere un cartamodello'),
('Prova l’asola','Fai un’asola su un ritaglio con gli stessi strati e la stessa fliselina del capo, prima di cucirla davvero.','Cucire asole e bottoni'),
('Fliselina: meglio un po’ più leggera','Scegli una fliselina un po’ più leggera della stoffa e premi il ferro con vapore per 10–15 secondi, senza farlo scorrere.','Come usare la fliselina'),
('Cerniere senza paura','Imbastisci la cucitura chiusa, aprila con il ferro e cuci sopra la cerniera: resta tutto dritto, anche se sei alle prime armi.','Cucire una cerniera')]}
tips=''.join("\t\t%s => array(\n"%q(l)+''.join("\t\t\tarray( %s, %s, %d, %s ),\n"%(q(a),q(b),IDS[i],q(c)) for i,(a,b,c) in enumerate(v))+"\t\t),\n" for l,v in TIPS.items())
# ---- CSS
def u(s): return ''.join(c if ord(c)<128 else '\\%04X '%ord(c) for c in s)
SUB={'nl':['Hoeveel stof je koopt','Straal en stofverbruik','Vind je patroonmaat','Met breuken zoals ⅝″','US-, UK- en EU-maten','Naadtoeslag aanpassen','A4-pagina’s tot één A0'],
'es':['Cuánta tela comprar','Radio y tela necesaria','Encuentra tu talla','Con fracciones como ⅝″','Tallas US, UK y EU','Añadir o cambiar el margen','Une las hojas A4 en un A0'],
'it':['Quanta stoffa comprare','Raggio e stoffa','Trova la tua taglia','Con frazioni come ⅝″','Taglie US, UK, EU e IT','Aggiungi o cambia il margine','Unisci i fogli A4 in un A0']}
HD={'nl':('Naaitools','Gratis naaigids','Ideaal om te beginnen','Iets meer details'),'es':('Calculadoras','Guía de costura gratis','Perfecto para empezar','Un poco más de detalle'),'it':('Calcolatori','Guida di cucito gratuita','Perfetto per iniziare','Qualche dettaglio in più')}
css=''
for l in('nl','es','it'):
    h='html[lang^="%s"] '%l
    for i,s in enumerate(SUB[l]): css+=h+'li#menu-item-1730>.sub-menu>li:nth-child(%d)>a::after{content:"%s"!important}'%(i+2,u(s))
    css+=h+'body .site-navigation .menu-wrap li#menu-item-1730>.sub-menu::before{content:"%s"!important}'%u(HD[l][0])
    css+=h+'body:has(.sc-tutorial:not(.sc-tool)) .entry-title::before{content:"%s"}'%u(HD[l][1])
    for mid,i in((70,2),(71,3)): css+=h+'body .site-navigation li.menu-item-has-children>.sub-menu>li#menu-item-%d>a::after{content:"%s"!important}'%(mid,u(HD[l][i]))
css+='@media (min-width:769px){'+','.join('html[lang^="%s"] .site-navigation .menu-wrap>ul>li>a'%l for l in('es','it'))+'{letter-spacing:.08em!important}'+','.join('html[lang^="%s"] .site-navigation li.sc-mega>.sub-menu'%l for l in('es','it'))+'{width:1000px!important;padding:28px 36px 24px!important;column-gap:40px!important}'+','.join('html[lang^="%s"] .site-navigation li.sc-mega-2>.sub-menu'%l for l in('es','it'))+'{width:560px!important}}'
css+=''.join('html body .site-navigation li.pll-parent-menu-item.lang-item-%s>a .pll-switcher-label::after{content:"%s"}'%(l,l.upper()) for l in('es','it'))
OP={'fr':'Tous droits réservés · Site exploité par BENCHCRAFTIX LLC, 8206 Louisiana Blvd NE, Ste A #11165, Albuquerque, NM 87113, États-Unis','de':'Alle Rechte vorbehalten · Betrieben von BENCHCRAFTIX LLC, 8206 Louisiana Blvd NE, Ste A #11165, Albuquerque, NM 87113, USA','nl':'Alle rechten voorbehouden · Beheerd door BENCHCRAFTIX LLC, 8206 Louisiana Blvd NE, Ste A #11165, Albuquerque, NM 87113, VS','es':'Todos los derechos reservados · Gestionado por BENCHCRAFTIX LLC, 8206 Louisiana Blvd NE, Ste A #11165, Albuquerque, NM 87113, EE. UU.','it':'Tutti i diritti riservati · Gestito da BENCHCRAFTIX LLC, 8206 Louisiana Blvd NE, Ste A #11165, Albuquerque, NM 87113, USA'}
for l,t in OP.items(): css+='html[lang^="%s"] .site-footer .copyright::after{content:"%s"!important}'%(l,u(' · '+t))
for l,(a,b) in {'es':('Todos los patrones de hombre','Todos los patrones de niños'),'it':('Tutti i cartamodelli uomo','Tutti i cartamodelli bambini')}.items():
    for c,t in(('men',a),('kids',b)): css+='html[lang^="%s"] body .site-navigation li.sc-mega>.sub-menu>li.mm-%s>a::after{content:"%s"}'%(l,c,u(t))
LAB={ # EN menu item id => es, it
29:('Inicio','Home'),31:('Patrones','Cartamodelli'),79:('Mujer','Donna'),85:('Vestidos','Abiti'),309:('Tops y blusas','Top e bluse'),308:('Faldas','Gonne'),1208:('Conjuntos','Completi'),299:('Pantalones','Pantaloni'),88:('Shorts','Shorts'),91:('Chaquetas y abrigos','Giacche e cappotti'),2471:('Más patrones','Altri cartamodelli'),1923:('Hombre','Uomo'),1669:('Niños','Bambini'),2472:('Todos los patrones de mujer','Tutti i cartamodelli donna'),80:('Nivel','Livello'),70:('Fácil','Facile'),71:('Intermedio','Intermedio'),
116:('Tutoriales','Tutorial'),573:('Para principiantes','Per iniziare'),574:('Telas y ajuste','Stoffe e vestibilità'),581:('Técnicas de costura','Tecniche di cucito'),582:('Usar la entretela','Usare la fliselina'),583:('Coser ojales y botones','Cucire asole e bottoni'),2260:('Rematar las costuras','Rifinire le cuciture'),584:('Coser una cremallera','Cucire una cerniera'),129:('Tomar tus medidas','Prendere le misure'),130:('Elegir tu talla','Scegliere la taglia'),372:('Elegir la tela','Scegliere la stoffa'),383:('Coser telas elásticas','Cucire tessuti elastici'),384:('Alargar o acortar un patrón','Allungare o accorciare un cartamodello'),119:('Imprimir y montar un patrón PDF','Stampare e assemblare un PDF'),580:('Leer un patrón de costura','Leggere un cartamodello'),2429:('Todos los tutoriales','Tutti i tutorial'),
1730:('Calculadoras','Calcolatori'),1731:('Todas las calculadoras','Tutti i calcolatori'),1732:('Calculadora de tela','Calcolatore stoffa'),1733:('Falda de capa','Gonna a ruota'),1734:('Talla del patrón','Taglia del cartamodello'),1735:('Pulgadas a cm','Pollici in cm'),1736:('Conversor de tallas','Conversione taglie'),1737:('Margen de costura','Margine di cucitura'),2980:('Patrón A4 a A0','Cartamodello A4 in A0'),3040:('Quiénes somos','Chi siamo'),2459:('Tienda','Negozio')}
lab=''.join("\t\t%d => array( %s, %s ),\n"%(k,q(a),q(b)) for k,(a,b) in LAB.items())
TPL=open('ix.tpl.php').read()
out=TPL.replace('@@DATA@@',data).replace('@@TIPS@@',tips).replace('@@CSS@@',css.replace('\\','\\\\').replace("'","\\'")).replace('@@LAB@@',lab)
open('ix.php','w').write(out)
open('/tmp/l.php','w').write('<?php\n'+out)
print(len(out),subprocess.run(['php','-l','/tmp/l.php'],capture_output=True,text=True).stdout)
