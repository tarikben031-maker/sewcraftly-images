/* SewCraftly: Spanish and Italian interface (Dec 2026)
   - Texts used by snippet 945 (sc_i18n) on /es/ and /it/: theme, sidebar, footer, forms, emails.
   - Weekly tip in Dutch, Spanish and Italian (used by 1229 and 4021).
   - Small menu labels made with CSS, in Dutch, Spanish and Italian; footer line and "no result" texts in every language.
   - Builds the Spanish and Italian menus from the English one: signed in, /wp-admin/?sc_ix_menus=<REST nonce> (safe to run again, it rebuilds them).
   Spanish and Italian stay hidden from visitors by snippet 5041 until launch. */
if ( ! defined( 'SC_IX_LOADED' ) ) {
define( 'SC_IX_LOADED', true );

function sc_ix_data( $k, $l ) {
	static $D = null;
	if ( null === $D ) {
		$D = array(
			'es' => array(
				'texts' => array(
					'Skip to content' => 'Ir al contenido',
					'Search patterns' => 'Buscar patrones',
					'Search patterns…' => 'Buscar patrones…',
					'Search patterns and tutorials…' => 'Buscar patrones y tutoriales…',
					'Dress, shorts, top…' => 'Vestido, falda, top…',
					'Search' => 'Buscar',
					'Menu' => 'Menú',
					'Open menu' => 'Abrir menú',
					'Close menu' => 'Cerrar menú',
					'Show Menu' => 'Mostrar menú',
					'Close' => 'Cerrar',
					'Back To Top' => 'Volver arriba',
					'View all →' => 'Ver todo →',
					'Posted on' => 'Publicado el',
					'Posted in' => 'Categoría',
					'Author' => 'Autora',
					'Tagged:' => 'Etiquetas:',
					'Leave a Reply' => 'Deja un comentario',
					'Search Results for:' => 'Resultados de búsqueda:',
					'All posts in' => 'Todas las entradas de',
					'Page' => 'Página',
					'Next →' => 'Siguiente →',
					'← Previous' => '← Anterior',
					'Browse patterns' => 'Ver patrones',
					'Free sewing patterns, made with love' => 'Patrones de costura gratis, hechos con cariño',
					'Hi, welcome!' => '¡Hola y bienvenida!',
					'We share free sewing patterns with clear size charts and easy steps, for beginners and seasoned sewists alike. We hope you find your next make here.' => 'Compartimos patrones de costura gratis con tablas de tallas claras y pasos sencillos, tanto si empiezas como si ya tienes práctica. Esperamos que encuentres aquí tu próximo proyecto.',
					'Free PDF patterns' => 'Patrones PDF gratis',
					'Clear size charts' => 'Tablas de tallas claras',
					'Step-by-step instructions' => 'Instrucciones paso a paso',
					'Happy sewing!' => '¡Feliz costura!',
					'More about us →' => 'Más sobre nosotros →',
					'Buy us a coffee' => 'Invítanos a un café',
					'Help us keep every pattern free ♡' => 'Ayúdanos a que todos los patrones sigan siendo gratis ♡',
					'Recent Patterns' => 'Últimos patrones',
					'Free gift' => 'Regalo gratis',
					'Sew with confidence from the very first stitch' => 'Cose con confianza desde la primera puntada',
					'Get our' => 'Llévate nuestro',
					'Sewist’s Handbook + Sewing Planner' => 'Manual de costura + Planificador',
					'free: everything we wish we’d known when we started.' => 'gratis: todo lo que nos habría gustado saber cuando empezamos.',
					'Find your true size in minutes' => 'Encuentra tu talla real en unos minutos',
					'Quick fixes for the most common fit problems' => 'Soluciones rápidas para los ajustes más comunes',
					'The right fabric for every pattern' => 'La tela adecuada para cada patrón',
					'A printable planner to organise your makes' => 'Un planificador para imprimir y organizar tus proyectos',
					'Free gift: our' => 'Regalo gratis: nuestro',
					', with size chart, fit fixes, fabric guide and printable planner. Enter your email and it’s yours.' => ', con tabla de tallas, ajustes, guía de telas y planificador para imprimir. Escribe tu e-mail y es tuyo.',
					'Email address' => 'Correo electrónico',
					'Your email address' => 'Tu correo electrónico',
					'Send me the handbook' => 'Enviarme el manual',
					'No spam, unsubscribe anytime. By subscribing you agree to our' => 'Sin spam, puedes darte de baja cuando quieras. Al suscribirte aceptas nuestra',
					'Privacy Policy' => 'Política de privacidad',
					'Free PDF sewing patterns with size charts and step-by-step instructions.' => 'Patrones de costura en PDF gratis con tablas de tallas e instrucciones paso a paso.',
					'About Us' => 'Quiénes somos',
					'Terms of Service' => 'Términos de uso',
					'Disclaimer' => 'Descargo de responsabilidad',
					'Help' => 'Ayuda',
					'Contact Us' => 'Contacto',
					'Privacy & Cookies' => 'Privacidad y cookies',
					'Sewing Tutorials' => 'Tutoriales de costura',
					'Customize' => 'Personalizar',
					'Reject All' => 'Rechazar todo',
					'Accept All' => 'Aceptar todo',
					'Save My Preferences' => 'Guardar mis preferencias',
					'Cookie Consent' => 'Consentimiento de cookies',
					'Featured' => 'Destacados',
					'Previous slide' => 'Diapositiva anterior',
					'Next slide' => 'Diapositiva siguiente',
					'100% free · PDF' => '100 % gratis · PDF',
					'Free PDF Sewing Patterns & Tutorials' => 'Patrones de costura PDF gratis y tutoriales',
					'Sew Something' => 'Cose algo',
					'You\'ll Love' => 'que te encante',
					'Discover our newest free sewing patterns' => 'Descubre nuestros nuevos patrones de costura gratis',
					'· Sizes XXS–4XL · A4 & US Letter' => '· Tallas XXS–4XL · A4 y US Letter',
					'Free tutorials' => 'Tutoriales gratis',
					'Learn to Sew,' => 'Aprende a coser,',
					'Step by Step' => 'paso a paso',
					'Illustrated guides' => 'Guías ilustradas',
					'for beginners: measurements, fabric, zippers and more' => 'para principiantes: medidas, telas, cremalleras y más',
					'Start learning' => 'Empezar a aprender',
					'New for autumn' => 'Novedad de otoño',
					'Jackets & Coats' => 'Chaquetas y abrigos',
					'to Sew' => 'para coser',
					'Free patterns' => 'Patrones gratis',
					'for cozy layers, from blazers to hooded coats' => 'para capas calentitas, de la blazer al abrigo con capucha',
					'See jackets' => 'Ver chaquetas',
					'Woman wearing a handmade terracotta puff sleeve midi dress sewn from a free PDF sewing pattern' => 'Mujer con un vestido midi terracota de mangas abullonadas cosido con un patrón de costura PDF gratis',
					'Hands placing a printed PDF sewing pattern on fabric with tape measure, scissors and pins' => 'Manos colocando un patrón de costura PDF impreso sobre la tela, con cinta métrica, tijeras y alfileres',
					'Woman in a handmade brown corduroy jacket sewn from a free jacket sewing pattern in an autumn park' => 'Mujer con una chaqueta marrón de pana cosida con un patrón de chaqueta gratis en un parque en otoño',
					'Shop by category' => 'Busca por categoría',
					'Find your next' => 'Encuentra tu próximo',
					'make' => 'proyecto',
					'Dresses' => 'Vestidos',
					'Tops' => 'Tops y blusas',
					'Pants' => 'Pantalones',
					'Skirts' => 'Faldas',
					'More patterns' => 'Más patrones',
					'Tutorials' => 'Tutoriales',
					'Kids' => 'Niños',
					'Men' => 'Hombre',
					'Sewing tools' => 'Calculadoras de costura',
					'Dresses sewing patterns' => 'Patrones de vestidos',
					'Tops sewing patterns' => 'Patrones de tops y blusas',
					'Pants sewing patterns' => 'Patrones de pantalones',
					'Skirts sewing patterns' => 'Patrones de faldas',
					'Shorts sewing patterns' => 'Patrones de shorts',
					'Jackets & Coats sewing patterns' => 'Patrones de chaquetas y abrigos',
					'Free printable' => 'Gratis · para imprimir',
					'The Sewist’s Handbook' => 'El manual de costura',
					'+ Sewing Planner' => '+ Planificador',
					'Size chart, fit fixes, fabric & yardage guides, machine settings and a 10-page printable planner. Free when you join the SewCraftly newsletter, plus every new free pattern in your inbox.' => 'Tabla de tallas, ajustes, guías de telas y metraje, ajustes de la máquina y un planificador de 10 páginas para imprimir. Gratis al suscribirte a la newsletter de SewCraftly, con cada nuevo patrón gratis en tu correo.',
					'Get the free handbook' => 'Quiero el manual gratis',
					'Printable PDF' => 'PDF para imprimir',
					'FREE PRINTABLE' => 'GRATIS · PARA IMPRIMIR',
					'Size chart, fit fixes, fabric & yardage guides, machine settings, a sewing glossary and a 10-page planner, all ready to print. Tell us where to send it, and get every new free pattern too.' => 'Tabla de tallas, ajustes, guías de telas y metraje, ajustes de la máquina, un glosario de costura y un planificador de 10 páginas, listos para imprimir. Dinos dónde te lo enviamos y recibe también cada nuevo patrón gratis.',
					'Free Sewist’s Handbook' => 'Gratis: manual de costura',
					'Size chart, fit fixes & sewing planner' => 'Tabla de tallas, ajustes y planificador',
					'Get it' => 'Lo quiero',
					'Send the pattern to your email' => 'Recibe el patrón en tu e-mail',
					'Get the A4 + US Letter links in your inbox and open them later on your computer to print.' => 'Te enviamos los enlaces A4 y US Letter para que los abras después en el ordenador e imprimas.',
					'Email me the pattern' => 'Enviarme el patrón',
					'Bonus: confirm your email to also get our free Sewist’s Handbook. No spam, unsubscribe anytime.' => 'Extra: confirma tu e-mail y recibe también nuestro manual de costura gratis. Sin spam, te das de baja cuando quieras.',
					'Privacy' => 'Privacidad',
					'You might also like' => 'También te puede gustar',
					'Browse more free patterns' => 'Más patrones gratis',
					'Measurement units' => 'Unidades de medida',
					'Jump to' => 'Ir a',
					'Free PDF pattern' => 'Patrón PDF gratis',
					'Don’t lose this pattern!' => '¡No pierdas este patrón!',
					'Save it for your next make ♡' => 'Guárdalo para tu próximo proyecto ♡',
					'Save it on Pinterest' => 'Guardar en Pinterest',
					'Follow us' => 'Síguenos',
					'SewCraftly Team' => 'Equipo SewCraftly',
					'Refund & Delivery Policy' => 'Reembolsos y entrega',
					'Post navigation' => 'Navegación de entradas',
					'Posts pagination' => 'Paginación',
					'Posts' => 'Entradas',
					'Breadcrumb' => 'Ruta de navegación',
					'Main menu' => 'Menú principal',
					'Nothing Found' => 'No hemos encontrado nada',
					'Sorry, but nothing matched your search criteria. Make sure all words are spelled correctly or try again with some different keywords.' => 'No hay resultados para tu búsqueda. Revisa la ortografía o prueba con otras palabras.',
					'Search for:' => 'Buscar:',
					'Search …' => 'Buscar…',
					'Pattern code' => 'Código del patrón',
					'Previous' => 'Anterior',
					'Next' => 'Siguiente',
					'| Theme by' => '| Tema de',
					'Sewing pattern guides shop' => 'Tienda de tutoriales de costura',
					'Necessary Cookies' => 'Cookies necesarias',
					'Always Active' => 'Siempre activas',
					'Necessary cookies enable essential site features like secure log-ins and consent preference adjustments. They do not store personal data.' => 'Las cookies necesarias permiten funciones básicas del sitio, como el inicio de sesión seguro o los ajustes de consentimiento. No guardan datos personales.',
					'None' => 'Ninguna',
					'Functional Cookies' => 'Cookies funcionales',
					'Functional cookies support features like content sharing on social media, collecting feedback, and enabling third-party tools.' => 'Las cookies funcionales permiten compartir contenido en redes sociales, recoger opiniones y usar herramientas de terceros.',
					'Analytical Cookies' => 'Cookies analíticas',
					'Analytical cookies track visitor interactions, providing insights on metrics like visitor count, bounce rate, and traffic sources.' => 'Las cookies analíticas miden cómo se usa el sitio: número de visitas, porcentaje de rebote y origen del tráfico.',
					'Advertisement Cookies' => 'Cookies publicitarias',
					'Advertisement cookies deliver personalized ads based on your previous visits and analyze the effectiveness of ad campaigns.' => 'Las cookies publicitarias muestran anuncios personalizados según tus visitas anteriores y miden la eficacia de las campañas.',
					'Unclassified Cookies' => 'Cookies sin clasificar',
					'Unclassified cookies are cookies that we are in the process of classifying, together with the providers of individual cookies.' => 'Las cookies sin clasificar son las que todavía estamos clasificando junto con sus proveedores.',
					'Re-consent' => 'Cambiar consentimiento',
					'SewCraftly on Instagram' => 'SewCraftly en Instagram',
					'SewCraftly on Facebook' => 'SewCraftly en Facebook',
					'SewCraftly on TikTok' => 'SewCraftly en TikTok',
					'SewCraftly on YouTube' => 'SewCraftly en YouTube',
					'SewCraftly on Pinterest' => 'SewCraftly en Pinterest',
				),
				'raw' => array(
					'\'Please enter a valid email address.\'' => '\'Escribe un correo electrónico válido.\'',
					'\'Sending...\'' => '\'Enviando…\'',
					'\'Sending…\'' => '\'Enviando…\'',
					'\'Almost there! Check your inbox to confirm.\'' => '\'¡Casi está! Confirma tu suscripción en tu correo.\'',
					'\'Something went wrong, please try again.\'' => '\'Algo ha fallado, inténtalo de nuevo.\'',
					'\'Network error, please try again.\'' => '\'Error de red, inténtalo de nuevo.\'',
					'\'Send me my free handbook\'' => '\'Enviarme mi manual gratis\'',
					'\'Enter your best email\'' => '\'Tu correo electrónico\'',
					'On your phone? Send the pattern to your email' => '¿Estás en el móvil? Recibe el patrón en tu e-mail',
					'↓ Free PDF pattern · A4 & US Letter' => '↓ Patrón PDF gratis · A4 y US Letter',
					'/download/i.test(a.textContent)' => '/download|descargar/i.test(a.textContent)',
					'/get the pattern/i' => '/get the pattern|descargar/i',
					'body:JSON.stringify({email:email,website:' => 'body:JSON.stringify({lang:\'es\',email:email,website:',
					'body:JSON.stringify({email:email,post:PID' => 'body:JSON.stringify({lang:\'es\',email:email,post:PID',
					'[\'Download\',dl],[\'Size chart\',h2(/sizing guide/i)],[\'Materials\',h2(/^\\s*materials/i)],[\'Sewing steps\',h2(/sewing steps/i)],[\'FAQ\',h2(/^\\s*(questions|faq)/i)]' => '[\'Descargar\',dl],[\'Tallas\',h2(/guía de tallas|sizing guide/i)],[\'Materiales\',h2(/^\\s*materiales/i)],[\'Pasos\',h2(/pasos de costura|sewing steps/i)],[\'Preguntas\',h2(/^\\s*(preguntas|questions|faq)/i)]',
					'\'Jump to:\'' => '\'Ir a:\'',
					'\'Jump to\'' => '\'Ir a\'',
					'\'Step \'+(i+1)' => '\'Paso \'+(i+1)',
					'indexOf(\'Expand\')===0' => 'indexOf(\'Abrir\')===0',
					'\'Expand all steps\'' => '\'Abrir todos los pasos\'',
					'\'Collapse all steps\'' => '\'Cerrar todos los pasos\'',
					'\'Slide \'+(k+1)' => '\'Diapositiva \'+(k+1)',
					'>inches</button>' => '>pulgadas</button>',
					'/fabric|lining/i' => '/fabric|lining|tela|forro/i',
					'var home=\'/\';' => 'var home=\'/es/\';',
					'action="/"' => 'action="/es/"',
					'View all &rarr;' => 'Ver todo &rarr;',
					's.textContent=\'NEW\'' => 's.textContent=\'NUEVO\'',
					'<p class="e">Free in your inbox</p><h3>Never miss a new <em>free pattern</em></h3><p class="s">Join the SewCraftly newsletter and get the free Sewist&rsquo;s Handbook + Sewing Planner.</p><button type="button">Join free ' => '<p class="e">Gratis en tu correo</p><h3>No te pierdas ningún <em>patrón gratis</em></h3><p class="s">Suscríbete a la newsletter de SewCraftly y recibe gratis el manual de costura + planificador.</p><button type="button">Suscribirme gratis ',
					'\'aria-label\',\'Patterns pages\'' => '\'aria-label\',\'Páginas de patrones\'',
					'\'Previous page\':\'Next page\'' => '\'Página anterior\':\'Página siguiente\'',
				),
				'msgs' => array(
					'Sent! Check your inbox (and the spam folder) for the A4 and US Letter links.' => '¡Enviado! Mira tu correo (y la carpeta de spam): allí están los enlaces A4 y US Letter.',
					'Please enter a valid email address.' => 'Escribe un correo electrónico válido.',
					'This pattern has no files to send.' => 'Este patrón no tiene archivos para enviar.',
					'Too many requests, please try again later.' => 'Demasiadas solicitudes, inténtalo más tarde.',
					'Too many attempts, please try again later.' => 'Demasiados intentos, inténtalo más tarde.',
					'We could not send the email right now. Please try again in a few minutes.' => 'Ahora mismo no podemos enviar el e-mail. Inténtalo de nuevo en unos minutos.',
					'Almost there! Click the confirmation link we just emailed you (peek in your spam folder too) and your free Sewist\'s Handbook + Sewing Planner will land in your inbox a few minutes later.' => '¡Casi está! Haz clic en el enlace de confirmación que acabamos de enviarte (mira también en spam). Unos minutos después recibirás gratis nuestro manual de costura + planificador.',
					'Subscription is temporarily unavailable.' => 'La suscripción no está disponible en este momento.',
					'We could not send the confirmation email. Please try again later.' => 'No hemos podido enviar el e-mail de confirmación. Inténtalo más tarde.',
				),
				'mail' => array(
					'Want every step illustrated? ' => '¿Quieres ver cada paso ilustrado? ',
					'>Get the printable step-by-step tutorial</a>' => '>Consigue el tutorial paso a paso para imprimir</a>',
					'Here are your download links. Each ZIP holds one PDF per size. Open them on a computer, print page 1 at 100% (no scaling) and check the test square before printing the rest.' => 'Aquí tienes tus enlaces de descarga. Cada ZIP contiene un PDF por talla. Ábrelos en un ordenador, imprime la página 1 al 100 % (sin escalar) y comprueba el cuadrado de prueba antes de imprimir el resto.',
					'>Open the pattern page</a> for the size chart, materials and sewing steps.' => '>Abre la página del patrón</a> para ver la tabla de tallas, los materiales y los pasos de costura.',
					'You asked for this pattern on sewcraftlypatterns.com. Happy sewing! The SewCraftly Team' => 'Has pedido este patrón en sewcraftlypatterns.com. ¡Feliz costura! El equipo de SewCraftly',
					'>Your free gift</p>' => '>Tu regalo</p>',
					'>Welcome to SewCraftly!</h1>' => '>¡Te damos la bienvenida a SewCraftly!</h1>',
					'Thank you for joining us. Here is your free <strong>Sewist&rsquo;s Handbook + Sewing Planner</strong>: a printable guide with our size chart, fit fixes, fabric and yardage guides, machine settings, a sewing glossary and a complete sewing planner.' => '¡Gracias por suscribirte! Aquí tienes gratis tu <strong>manual de costura + planificador</strong> (en inglés): una guía para imprimir con tabla de tallas, ajustes, guías de telas y metraje, ajustes de la máquina, glosario de costura y un planificador completo.',
					'>Download my handbook (PDF)</a>' => '>Descargar mi manual (PDF)</a>',
					'Tip: print it in A4 or US Letter and keep the planner pages in a binder next to your sewing machine.' => 'Consejo: imprímelo en A4 y guarda las páginas del planificador en una carpeta junto a tu máquina de coser.',
					'>Ready for your next make?</p>' => '>¿Lista para tu próximo proyecto?</p>',
					'Browse all our free sewing patterns &rarr;' => 'Ver todos nuestros patrones de costura gratis &rarr;',
					'You are receiving this email because you subscribed on sewcraftlypatterns.com. You can unsubscribe anytime with the link in our newsletters.' => 'Recibes este e-mail porque te has suscrito en sewcraftlypatterns.com. Puedes darte de baja cuando quieras con el enlace de nuestras newsletters.',
				),
				'conf' => array(
					'sub' => 'Confirma tu suscripción a SewCraftly',
					'eye' => 'Solo falta un clic',
					'h' => '¡Casi está!',
					'p' => 'Confirma tu correo electrónico. Después te enviaremos gratis nuestro manual de costura + planificador y cada nuevo patrón gratis.',
					'btn' => 'Confirmar mi suscripción',
					'small' => '¿No te has suscrito? Ignora este e-mail: sin confirmación no recibirás nada de nosotros.',
				),
				'home' => array(
					'SewCraftly – Patrones de costura gratis en PDF y tutoriales',
					'Patrones de costura gratis en PDF para mujer: vestidos, tops, pantalones, faldas y chaquetas de la talla 36 a la 56, en A4 y US Letter, con instrucciones paso a paso.',
				),
				'mailre' => array(
					array(
						'#>Your free (.+?) pattern</h1>#u',
						'>Tu patrón gratis: $1</h1>',
					),
					array(
						'#^Your free (.+) sewing pattern \\(A4 \\+ US Letter\\)$#u',
						'Tu patrón de costura gratis: $1 (A4 + US Letter)',
					),
					'Tu manual de costura gratis (Sewist’s Handbook)',
				),
			),
			'it' => array(
				'texts' => array(
					'Skip to content' => 'Vai al contenuto',
					'Search patterns' => 'Cerca cartamodelli',
					'Search patterns…' => 'Cerca cartamodelli…',
					'Search patterns and tutorials…' => 'Cerca cartamodelli e tutorial…',
					'Dress, shorts, top…' => 'Abito, gonna, top…',
					'Search' => 'Cerca',
					'Menu' => 'Menu',
					'Open menu' => 'Apri il menu',
					'Close menu' => 'Chiudi il menu',
					'Show Menu' => 'Mostra il menu',
					'Close' => 'Chiudi',
					'Back To Top' => 'Torna su',
					'View all →' => 'Vedi tutto →',
					'Posted on' => 'Pubblicato il',
					'Posted in' => 'Categoria',
					'Author' => 'Autrice',
					'Tagged:' => 'Tag:',
					'Leave a Reply' => 'Lascia un commento',
					'Search Results for:' => 'Risultati della ricerca:',
					'All posts in' => 'Tutti gli articoli in',
					'Page' => 'Pagina',
					'Next →' => 'Avanti →',
					'← Previous' => '← Indietro',
					'Browse patterns' => 'Sfoglia i cartamodelli',
					'Free sewing patterns, made with love' => 'Cartamodelli gratuiti, fatti con amore',
					'Hi, welcome!' => 'Ciao e benvenuta!',
					'We share free sewing patterns with clear size charts and easy steps, for beginners and seasoned sewists alike. We hope you find your next make here.' => 'Condividiamo cartamodelli gratuiti con tabelle taglie chiare e passaggi semplici, per chi inizia e per chi cuce da anni. Speriamo che qui trovi il tuo prossimo progetto.',
					'Free PDF patterns' => 'Cartamodelli PDF gratis',
					'Clear size charts' => 'Tabelle taglie chiare',
					'Step-by-step instructions' => 'Istruzioni passo dopo passo',
					'Happy sewing!' => 'Buon cucito!',
					'More about us →' => 'Scopri chi siamo →',
					'Buy us a coffee' => 'Offrici un caffè',
					'Help us keep every pattern free ♡' => 'Aiutaci a tenere gratis tutti i cartamodelli ♡',
					'Recent Patterns' => 'Ultimi cartamodelli',
					'Free gift' => 'Regalo per te',
					'Sew with confidence from the very first stitch' => 'Cuci con sicurezza fin dal primo punto',
					'Get our' => 'Ricevi il nostro',
					'Sewist’s Handbook + Sewing Planner' => 'Manuale di cucito + Planner',
					'free: everything we wish we’d known when we started.' => 'gratis: tutto quello che avremmo voluto sapere all’inizio.',
					'Find your true size in minutes' => 'Trova la tua vera taglia in pochi minuti',
					'Quick fixes for the most common fit problems' => 'Soluzioni rapide ai problemi di vestibilità più comuni',
					'The right fabric for every pattern' => 'La stoffa giusta per ogni cartamodello',
					'A printable planner to organise your makes' => 'Un planner da stampare per organizzare i tuoi progetti',
					'Free gift: our' => 'In regalo: il nostro',
					', with size chart, fit fixes, fabric guide and printable planner. Enter your email and it’s yours.' => ', con tabella taglie, modifiche, guida alle stoffe e planner da stampare. Scrivi la tua e-mail ed è tuo.',
					'Email address' => 'Indirizzo e-mail',
					'Your email address' => 'La tua e-mail',
					'Send me the handbook' => 'Inviami il manuale',
					'No spam, unsubscribe anytime. By subscribing you agree to our' => 'Niente spam, puoi disiscriverti quando vuoi. Iscrivendoti accetti la nostra',
					'Privacy Policy' => 'Informativa sulla privacy',
					'Free PDF sewing patterns with size charts and step-by-step instructions.' => 'Cartamodelli PDF gratuiti con tabelle taglie e istruzioni passo dopo passo.',
					'About Us' => 'Chi siamo',
					'Terms of Service' => 'Termini di utilizzo',
					'Disclaimer' => 'Esclusione di responsabilità',
					'Help' => 'Aiuto',
					'Contact Us' => 'Contatti',
					'Privacy & Cookies' => 'Privacy e cookie',
					'Sewing Tutorials' => 'Tutorial di cucito',
					'Customize' => 'Personalizza',
					'Reject All' => 'Rifiuta tutto',
					'Accept All' => 'Accetta tutto',
					'Save My Preferences' => 'Salva le mie preferenze',
					'Cookie Consent' => 'Consenso ai cookie',
					'Featured' => 'In evidenza',
					'Previous slide' => 'Diapositiva precedente',
					'Next slide' => 'Diapositiva successiva',
					'100% free · PDF' => '100% gratis · PDF',
					'Free PDF Sewing Patterns & Tutorials' => 'Cartamodelli PDF gratis e tutorial',
					'Sew Something' => 'Cuci qualcosa',
					'You\'ll Love' => 'che amerai',
					'Discover our newest free sewing patterns' => 'Scopri i nostri nuovi cartamodelli gratuiti',
					'· Sizes XXS–4XL · A4 & US Letter' => '· Taglie XXS–4XL · A4 e US Letter',
					'Free tutorials' => 'Tutorial gratuiti',
					'Learn to Sew,' => 'Impara a cucire,',
					'Step by Step' => 'passo dopo passo',
					'Illustrated guides' => 'Guide illustrate',
					'for beginners: measurements, fabric, zippers and more' => 'per principianti: misure, stoffe, cerniere e altro',
					'Start learning' => 'Inizia a imparare',
					'New for autumn' => 'Novità d’autunno',
					'Jackets & Coats' => 'Giacche e cappotti',
					'to Sew' => 'da cucire',
					'Free patterns' => 'Cartamodelli gratuiti',
					'for cozy layers, from blazers to hooded coats' => 'per strati caldi, dal blazer al cappotto con cappuccio',
					'See jackets' => 'Vedi le giacche',
					'Woman wearing a handmade terracotta puff sleeve midi dress sewn from a free PDF sewing pattern' => 'Donna con un abito midi terracotta con maniche a sbuffo cucito con un cartamodello PDF gratuito',
					'Hands placing a printed PDF sewing pattern on fabric with tape measure, scissors and pins' => 'Mani che appoggiano un cartamodello PDF stampato sulla stoffa, con metro, forbici e spilli',
					'Woman in a handmade brown corduroy jacket sewn from a free jacket sewing pattern in an autumn park' => 'Donna con una giacca marrone in velluto a coste cucita con un cartamodello giacca gratuito in un parco d’autunno',
					'Shop by category' => 'Scegli per categoria',
					'Find your next' => 'Trova il tuo prossimo',
					'make' => 'progetto',
					'Dresses' => 'Abiti',
					'Tops' => 'Top e bluse',
					'Pants' => 'Pantaloni',
					'Skirts' => 'Gonne',
					'More patterns' => 'Altri cartamodelli',
					'Tutorials' => 'Tutorial',
					'Kids' => 'Bambini',
					'Men' => 'Uomo',
					'Sewing tools' => 'Calcolatori per cucito',
					'Dresses sewing patterns' => 'Cartamodelli abiti',
					'Tops sewing patterns' => 'Cartamodelli top e bluse',
					'Pants sewing patterns' => 'Cartamodelli pantaloni',
					'Skirts sewing patterns' => 'Cartamodelli gonne',
					'Shorts sewing patterns' => 'Cartamodelli shorts',
					'Jackets & Coats sewing patterns' => 'Cartamodelli giacche e cappotti',
					'Free printable' => 'Gratis · da stampare',
					'The Sewist’s Handbook' => 'Il manuale di cucito',
					'+ Sewing Planner' => '+ Planner',
					'Size chart, fit fixes, fabric & yardage guides, machine settings and a 10-page printable planner. Free when you join the SewCraftly newsletter, plus every new free pattern in your inbox.' => 'Tabella taglie, modifiche, guide a stoffe e quantità, impostazioni della macchina e un planner di 10 pagine da stampare. Gratis con la newsletter di SewCraftly, insieme a ogni nuovo cartamodello gratuito.',
					'Get the free handbook' => 'Voglio il manuale gratis',
					'Printable PDF' => 'PDF da stampare',
					'FREE PRINTABLE' => 'GRATIS · DA STAMPARE',
					'Size chart, fit fixes, fabric & yardage guides, machine settings, a sewing glossary and a 10-page planner, all ready to print. Tell us where to send it, and get every new free pattern too.' => 'Tabella taglie, modifiche, guide a stoffe e quantità, impostazioni della macchina, un glossario di cucito e un planner di 10 pagine, pronti da stampare. Dicci dove inviarlo e ricevi anche ogni nuovo cartamodello gratuito.',
					'Free Sewist’s Handbook' => 'Gratis: manuale di cucito',
					'Size chart, fit fixes & sewing planner' => 'Tabella taglie, modifiche e planner',
					'Get it' => 'Lo voglio',
					'Send the pattern to your email' => 'Ricevi il cartamodello via e-mail',
					'Get the A4 + US Letter links in your inbox and open them later on your computer to print.' => 'Ti mandiamo i link A4 e US Letter: li apri più tardi dal computer e stampi.',
					'Email me the pattern' => 'Inviami il cartamodello',
					'Bonus: confirm your email to also get our free Sewist’s Handbook. No spam, unsubscribe anytime.' => 'In più: conferma la tua e-mail e ricevi anche il nostro manuale di cucito gratuito. Niente spam, ti disiscrivi quando vuoi.',
					'Privacy' => 'Privacy',
					'You might also like' => 'Potrebbe piacerti anche',
					'Browse more free patterns' => 'Altri cartamodelli gratuiti',
					'Measurement units' => 'Unità di misura',
					'Jump to' => 'Vai a',
					'Free PDF pattern' => 'Cartamodello PDF gratis',
					'Don’t lose this pattern!' => 'Non perdere questo cartamodello!',
					'Save it for your next make ♡' => 'Salvalo per il tuo prossimo progetto ♡',
					'Save it on Pinterest' => 'Salva su Pinterest',
					'Follow us' => 'Seguici',
					'SewCraftly Team' => 'Il team di SewCraftly',
					'Refund & Delivery Policy' => 'Rimborsi e consegna',
					'Post navigation' => 'Navigazione articoli',
					'Posts pagination' => 'Paginazione',
					'Posts' => 'Articoli',
					'Breadcrumb' => 'Percorso di navigazione',
					'Main menu' => 'Menu principale',
					'Nothing Found' => 'Nessun risultato',
					'Sorry, but nothing matched your search criteria. Make sure all words are spelled correctly or try again with some different keywords.' => 'Nessun risultato per la tua ricerca. Controlla l’ortografia o prova con altre parole.',
					'Search for:' => 'Cerca:',
					'Search …' => 'Cerca…',
					'Pattern code' => 'Codice del cartamodello',
					'Previous' => 'Indietro',
					'Next' => 'Avanti',
					'| Theme by' => '| Tema di',
					'Sewing pattern guides shop' => 'Negozio di tutorial di cucito',
					'Necessary Cookies' => 'Cookie necessari',
					'Always Active' => 'Sempre attivi',
					'Necessary cookies enable essential site features like secure log-ins and consent preference adjustments. They do not store personal data.' => 'I cookie necessari permettono le funzioni di base del sito, come l’accesso sicuro e la gestione del consenso. Non salvano dati personali.',
					'None' => 'Nessuno',
					'Functional Cookies' => 'Cookie funzionali',
					'Functional cookies support features like content sharing on social media, collecting feedback, and enabling third-party tools.' => 'I cookie funzionali permettono di condividere contenuti sui social, raccogliere opinioni e usare strumenti di terze parti.',
					'Analytical Cookies' => 'Cookie analitici',
					'Analytical cookies track visitor interactions, providing insights on metrics like visitor count, bounce rate, and traffic sources.' => 'I cookie analitici misurano come viene usato il sito: numero di visite, frequenza di rimbalzo e origine del traffico.',
					'Advertisement Cookies' => 'Cookie pubblicitari',
					'Advertisement cookies deliver personalized ads based on your previous visits and analyze the effectiveness of ad campaigns.' => 'I cookie pubblicitari mostrano annunci personalizzati in base alle visite precedenti e misurano l’efficacia delle campagne.',
					'Unclassified Cookies' => 'Cookie non classificati',
					'Unclassified cookies are cookies that we are in the process of classifying, together with the providers of individual cookies.' => 'I cookie non classificati sono quelli che stiamo ancora classificando insieme ai loro fornitori.',
					'Re-consent' => 'Modifica consenso',
					'SewCraftly on Instagram' => 'SewCraftly su Instagram',
					'SewCraftly on Facebook' => 'SewCraftly su Facebook',
					'SewCraftly on TikTok' => 'SewCraftly su TikTok',
					'SewCraftly on YouTube' => 'SewCraftly su YouTube',
					'SewCraftly on Pinterest' => 'SewCraftly su Pinterest',
				),
				'raw' => array(
					'\'Please enter a valid email address.\'' => '\'Inserisci un indirizzo e-mail valido.\'',
					'\'Sending...\'' => '\'Invio in corso…\'',
					'\'Sending…\'' => '\'Invio in corso…\'',
					'\'Almost there! Check your inbox to confirm.\'' => '\'Ci siamo quasi! Conferma l’iscrizione nella tua casella e-mail.\'',
					'\'Something went wrong, please try again.\'' => '\'Qualcosa è andato storto, riprova.\'',
					'\'Network error, please try again.\'' => '\'Errore di rete, riprova.\'',
					'\'Send me my free handbook\'' => '\'Inviami il manuale gratis\'',
					'\'Enter your best email\'' => '\'La tua e-mail\'',
					'On your phone? Send the pattern to your email' => 'Sei al telefono? Ricevi il cartamodello via e-mail',
					'↓ Free PDF pattern · A4 & US Letter' => '↓ Cartamodello PDF gratis · A4 e US Letter',
					'/download/i.test(a.textContent)' => '/download|scarica/i.test(a.textContent)',
					'/get the pattern/i' => '/get the pattern|scarica/i',
					'body:JSON.stringify({email:email,website:' => 'body:JSON.stringify({lang:\'it\',email:email,website:',
					'body:JSON.stringify({email:email,post:PID' => 'body:JSON.stringify({lang:\'it\',email:email,post:PID',
					'[\'Download\',dl],[\'Size chart\',h2(/sizing guide/i)],[\'Materials\',h2(/^\\s*materials/i)],[\'Sewing steps\',h2(/sewing steps/i)],[\'FAQ\',h2(/^\\s*(questions|faq)/i)]' => '[\'Scarica\',dl],[\'Taglie\',h2(/guida alle taglie|sizing guide/i)],[\'Occorrente\',h2(/^\\s*occorrente/i)],[\'Istruzioni\',h2(/istruzioni di cucito|sewing steps/i)],[\'Domande\',h2(/^\\s*(domande|questions|faq)/i)]',
					'\'Jump to:\'' => '\'Vai a:\'',
					'\'Jump to\'' => '\'Vai a\'',
					'\'Step \'+(i+1)' => '\'Passaggio \'+(i+1)',
					'indexOf(\'Expand\')===0' => 'indexOf(\'Apri\')===0',
					'\'Expand all steps\'' => '\'Apri tutti i passaggi\'',
					'\'Collapse all steps\'' => '\'Chiudi tutti i passaggi\'',
					'\'Slide \'+(k+1)' => '\'Diapositiva \'+(k+1)',
					'>inches</button>' => '>pollici</button>',
					'/fabric|lining/i' => '/fabric|lining|stoffa|tessuto|fodera/i',
					'var home=\'/\';' => 'var home=\'/it/\';',
					'action="/"' => 'action="/it/"',
					'View all &rarr;' => 'Vedi tutto &rarr;',
					's.textContent=\'NEW\'' => 's.textContent=\'NOVITÀ\'',
					'<p class="e">Free in your inbox</p><h3>Never miss a new <em>free pattern</em></h3><p class="s">Join the SewCraftly newsletter and get the free Sewist&rsquo;s Handbook + Sewing Planner.</p><button type="button">Join free ' => '<p class="e">Gratis nella tua casella</p><h3>Non perderti nessun <em>cartamodello gratuito</em></h3><p class="s">Iscriviti alla newsletter di SewCraftly e ricevi gratis il manuale di cucito + planner.</p><button type="button">Iscriviti gratis ',
					'\'aria-label\',\'Patterns pages\'' => '\'aria-label\',\'Pagine dei cartamodelli\'',
					'\'Previous page\':\'Next page\'' => '\'Pagina precedente\':\'Pagina successiva\'',
				),
				'msgs' => array(
					'Sent! Check your inbox (and the spam folder) for the A4 and US Letter links.' => 'Inviato! Controlla la tua casella (e la cartella spam): trovi i link A4 e US Letter.',
					'Please enter a valid email address.' => 'Inserisci un indirizzo e-mail valido.',
					'This pattern has no files to send.' => 'Questo cartamodello non ha file da inviare.',
					'Too many requests, please try again later.' => 'Troppe richieste, riprova più tardi.',
					'Too many attempts, please try again later.' => 'Troppi tentativi, riprova più tardi.',
					'We could not send the email right now. Please try again in a few minutes.' => 'Al momento non riusciamo a inviare l’e-mail. Riprova tra qualche minuto.',
					'Almost there! Click the confirmation link we just emailed you (peek in your spam folder too) and your free Sewist\'s Handbook + Sewing Planner will land in your inbox a few minutes later.' => 'Ci siamo quasi! Clicca sul link di conferma che ti abbiamo appena inviato (guarda anche nello spam). Qualche minuto dopo riceverai gratis il nostro manuale di cucito + planner.',
					'Subscription is temporarily unavailable.' => 'L’iscrizione non è disponibile in questo momento.',
					'We could not send the confirmation email. Please try again later.' => 'Non siamo riusciti a inviare l’e-mail di conferma. Riprova più tardi.',
				),
				'mail' => array(
					'Want every step illustrated? ' => 'Vuoi vedere ogni passaggio illustrato? ',
					'>Get the printable step-by-step tutorial</a>' => '>Scarica il tutorial passo dopo passo da stampare</a>',
					'Here are your download links. Each ZIP holds one PDF per size. Open them on a computer, print page 1 at 100% (no scaling) and check the test square before printing the rest.' => 'Ecco i tuoi link per il download. Ogni ZIP contiene un PDF per taglia. Aprili da un computer, stampa la pagina 1 al 100% (senza ridimensionare) e controlla il quadrato di prova prima di stampare il resto.',
					'>Open the pattern page</a> for the size chart, materials and sewing steps.' => '>Apri la pagina del cartamodello</a> per la tabella taglie, l’occorrente e le istruzioni di cucito.',
					'You asked for this pattern on sewcraftlypatterns.com. Happy sewing! The SewCraftly Team' => 'Hai richiesto questo cartamodello su sewcraftlypatterns.com. Buon cucito! Il team di SewCraftly',
					'>Your free gift</p>' => '>Il tuo regalo</p>',
					'>Welcome to SewCraftly!</h1>' => '>Benvenuta su SewCraftly!</h1>',
					'Thank you for joining us. Here is your free <strong>Sewist&rsquo;s Handbook + Sewing Planner</strong>: a printable guide with our size chart, fit fixes, fabric and yardage guides, machine settings, a sewing glossary and a complete sewing planner.' => 'Grazie per l’iscrizione! Ecco gratis il tuo <strong>manuale di cucito + planner</strong> (in inglese): una guida da stampare con tabella taglie, modifiche, guide a stoffe e quantità, impostazioni della macchina, un glossario di cucito e un planner completo.',
					'>Download my handbook (PDF)</a>' => '>Scarica il mio manuale (PDF)</a>',
					'Tip: print it in A4 or US Letter and keep the planner pages in a binder next to your sewing machine.' => 'Consiglio: stampalo in A4 e tieni le pagine del planner in un raccoglitore accanto alla macchina da cucire.',
					'>Ready for your next make?</p>' => '>Pronta per il prossimo progetto?</p>',
					'Browse all our free sewing patterns &rarr;' => 'Sfoglia tutti i nostri cartamodelli gratuiti &rarr;',
					'You are receiving this email because you subscribed on sewcraftlypatterns.com. You can unsubscribe anytime with the link in our newsletters.' => 'Ricevi questa e-mail perché ti sei iscritta su sewcraftlypatterns.com. Puoi disiscriverti quando vuoi con il link nelle nostre newsletter.',
				),
				'conf' => array(
					'sub' => 'Conferma la tua iscrizione a SewCraftly',
					'eye' => 'Manca solo un clic',
					'h' => 'Ci siamo quasi!',
					'p' => 'Conferma il tuo indirizzo e-mail. Poi ti invieremo gratis il nostro manuale di cucito + planner e ogni nuovo cartamodello gratuito.',
					'btn' => 'Conferma l’iscrizione',
					'small' => 'Non ti sei iscritta? Ignora questa e-mail: senza conferma non riceverai nulla da noi.',
				),
				'home' => array(
					'SewCraftly – Cartamodelli gratis PDF e tutorial di cucito',
					'Cartamodelli gratis in PDF da donna: abiti, top, pantaloni, gonne e giacche dalla taglia 40 alla 60, in A4 e US Letter, con istruzioni passo dopo passo.',
				),
				'mailre' => array(
					array(
						'#>Your free (.+?) pattern</h1>#u',
						'>Il tuo cartamodello gratuito: $1</h1>',
					),
					array(
						'#^Your free (.+) sewing pattern \\(A4 \\+ US Letter\\)$#u',
						'Il tuo cartamodello gratuito: $1 (A4 + US Letter)',
					),
					'Il tuo manuale di cucito gratis (Sewist’s Handbook)',
				),
			),
		);
	}
	return isset( $D[ $l ][ $k ] ) ? $D[ $l ][ $k ] : null;
}

function sc_ix_tips( $l ) {
	$T = array(
		'nl' => array(
			array( 'Meet voordat je print', 'Meet borst, taille en heupen over je ondergoed, met het meetlint aansluitend maar niet strak. Schrijf ze één keer op en elk patroon wordt makkelijker.', 127, 'Zo neem je je maten' ),
			array( 'Tussen twee maten in?', 'Kies de maat van het aansluitende deel: de borst voor een jurk, de taille voor een rok of broek. Bij de heupen kun je naar een andere maat overlopen.', 128, 'Kies je maat' ),
			array( 'Controleer altijd het testvierkant', 'Print pagina 1 op 100% (niet „aanpassen aan pagina”) en meet het vierkant van 10 cm voordat je de rest print. Dat scheelt papier en frustratie.', 117, 'PDF-patroon printen en plakken' ),
			array( 'Was je stof voor', 'Katoen, linnen en denim kunnen 3 tot 5% krimpen. Was en droog de stof zoals je het kledingstuk later wast, voordat je knipt.', 370, 'De juiste stof kiezen' ),
			array( 'Tricot vraagt om een rekbare steek', 'Gebruik een jersey- of stretchnaald en een smalle zigzag (of de stretchsteek), zodat de naden meerekken in plaats van te knappen.', 378, 'Rekbare stoffen naaien' ),
			array( 'Pas de lengte aan op papier', 'Verleng of verkort op de lijnen in het patroon, niet bij de zoom. Zo blijven de vorm en de zakken op hun plek.', 379, 'Een patroon verlengen of inkorten' ),
			array( 'Lees eerst de markeringen', 'Draadrichting, knipjes, stippen en vouwlijnen vertellen je hoe je knipt en in elkaar zet. Neem ze over voordat je het patroon losspeldt.', 565, 'Een naaipatroon lezen' ),
			array( 'Test je knoopsgat', 'Maak één knoopsgat op een restje met dezelfde lagen en vlieseline als je kledingstuk, voordat je het echt naait.', 570, 'Knoopsgaten en knopen naaien' ),
			array( 'Vlieseline: liever iets lichter', 'Kies vlieseline die iets lichter is dan je stof en druk het strijkijzer 10 tot 15 seconden aan met stoom, zonder te schuiven.', 571, 'Vlieseline gebruiken' ),
			array( 'Ritsen zonder stress', 'Rijg de naad dicht, strijk hem open en naai de rits erop: zo blijft alles recht, ook als beginner.', 572, 'Een rits inzetten' ),
		),
		'es' => array(
			array( 'Mide antes de imprimir', 'Toma pecho, cintura y cadera sobre la ropa interior, con la cinta ajustada pero sin apretar. Apúntalas una vez y cada patrón será más fácil.', 127, 'Cómo tomar tus medidas' ),
			array( '¿Entre dos tallas?', 'Elige la talla de la zona más ajustada de la prenda: el pecho en un vestido, la cintura en una falda o un pantalón. En la cadera puedes pasar a otra talla.', 128, 'Cómo elegir tu talla' ),
			array( 'Comprueba siempre el cuadrado de prueba', 'Imprime la página 1 al 100 % (sin «ajustar a la página») y mide el cuadrado de 10 cm antes de imprimir el resto. Ahorras papel y disgustos.', 117, 'Imprimir y montar un patrón PDF' ),
			array( 'Lava la tela antes de cortar', 'El algodón, el lino y el vaquero pueden encoger del 3 al 5 %. Lava y seca la tela igual que lavarás la prenda, antes de cortar.', 370, 'Elegir la tela adecuada' ),
			array( 'El punto necesita una puntada elástica', 'Usa una aguja de punta redonda o stretch y un zigzag estrecho (o la puntada elástica) para que las costuras cedan con la tela.', 378, 'Coser telas elásticas' ),
			array( 'Ajusta el largo en el papel', 'Alarga o acorta en las líneas marcadas, no en el dobladillo: así la forma y los bolsillos quedan en su sitio.', 379, 'Alargar o acortar un patrón' ),
			array( 'Lee primero las marcas', 'El hilo de la tela, los piquetes, los puntos y las líneas de doblez te dicen cómo cortar y unir las piezas. Pásalas a la tela antes de quitar el patrón.', 565, 'Leer un patrón de costura' ),
			array( 'Prueba tu ojal', 'Haz un ojal en un retal con las mismas capas y la misma entretela que la prenda antes de coserlo en la pieza final.', 570, 'Coser ojales y botones' ),
			array( 'Entretela: mejor un poco más ligera', 'Elige una entretela algo más ligera que tu tela y presiona la plancha con vapor de 10 a 15 segundos, sin deslizarla.', 571, 'Cómo usar la entretela' ),
			array( 'Cremalleras sin miedo', 'Hilvana la costura cerrada, ábrela con la plancha y cose la cremallera encima: todo queda recto, aunque estés empezando.', 572, 'Coser una cremallera' ),
		),
		'it' => array(
			array( 'Prendi le misure prima di stampare', 'Misura seno, vita e fianchi sopra la biancheria, con il metro aderente ma non stretto. Segnale una volta e ogni cartamodello diventa più facile.', 127, 'Come prendere le misure' ),
			array( 'Tra due taglie?', 'Scegli la taglia della parte più aderente del capo: il seno per un abito, la vita per una gonna o i pantaloni. Sui fianchi puoi passare a un’altra taglia.', 128, 'Come scegliere la taglia' ),
			array( 'Controlla sempre il quadrato di prova', 'Stampa la pagina 1 al 100% (senza «adatta alla pagina») e misura il quadrato di 10 cm prima di stampare il resto. Risparmi carta e nervi.', 117, 'Stampare e assemblare un cartamodello PDF' ),
			array( 'Lava la stoffa prima di tagliare', 'Cotone, lino e denim possono restringersi dal 3 al 5%. Lava e asciuga la stoffa come farai con il capo finito, prima del taglio.', 370, 'Scegliere la stoffa giusta' ),
			array( 'La maglina vuole un punto elastico', 'Usa un ago a punta tonda o stretch e uno zigzag stretto (o il punto elastico), così le cuciture cedono insieme alla stoffa.', 378, 'Cucire i tessuti elastici' ),
			array( 'Modifica la lunghezza sulla carta', 'Allunga o accorcia sulle linee segnate, non all’orlo: così la forma e le tasche restano al posto giusto.', 379, 'Allungare o accorciare un cartamodello' ),
			array( 'Leggi prima i segni', 'Drittofilo, tacche, punti e linee di piega ti dicono come tagliare e unire i pezzi. Riportali prima di togliere il cartamodello.', 565, 'Leggere un cartamodello' ),
			array( 'Prova l’asola', 'Fai un’asola su un ritaglio con gli stessi strati e la stessa fliselina del capo, prima di cucirla davvero.', 570, 'Cucire asole e bottoni' ),
			array( 'Fliselina: meglio un po’ più leggera', 'Scegli una fliselina un po’ più leggera della stoffa e premi il ferro con vapore per 10–15 secondi, senza farlo scorrere.', 571, 'Come usare la fliselina' ),
			array( 'Cerniere senza paura', 'Imbastisci la cucitura chiusa, aprila con il ferro e cuci sopra la cerniera: resta tutto dritto, anche se sei alle prime armi.', 572, 'Cucire una cerniera' ),
		),
	);
	if ( ! isset( $T[ $l ] ) ) {
		return array();
	}
	return array_map( function ( $t ) use ( $l ) {
		$tid = function_exists( 'pll_get_post' ) ? (int) pll_get_post( $t[2], $l ) : 0;
		$id  = ( $tid && 'publish' === get_post_status( $tid ) ) ? $tid : $t[2];
		return array( $t[0], $t[1], get_permalink( $id ), $t[3] );
	}, $T[ $l ] );
}

add_action( 'wp_head', function () {
	$l = function_exists( 'pll_current_language' ) ? pll_current_language() : 'en';
	if ( in_array( $l, array( 'fr', 'de', 'nl', 'es', 'it' ), true ) ) {
		echo '<style id="sc-ix-css">html[lang^="nl"] li#menu-item-1730>.sub-menu>li:nth-child(2)>a::after{content:"Hoeveel stof je koopt"!important}html[lang^="nl"] li#menu-item-1730>.sub-menu>li:nth-child(3)>a::after{content:"Straal en stofverbruik"!important}html[lang^="nl"] li#menu-item-1730>.sub-menu>li:nth-child(4)>a::after{content:"Vind je patroonmaat"!important}html[lang^="nl"] li#menu-item-1730>.sub-menu>li:nth-child(5)>a::after{content:"Met breuken zoals \\215D \\2033 "!important}html[lang^="nl"] li#menu-item-1730>.sub-menu>li:nth-child(6)>a::after{content:"US-, UK- en EU-maten"!important}html[lang^="nl"] li#menu-item-1730>.sub-menu>li:nth-child(7)>a::after{content:"Naadtoeslag aanpassen"!important}html[lang^="nl"] li#menu-item-1730>.sub-menu>li:nth-child(8)>a::after{content:"A4-pagina\\2019 s tot \\00E9 \\00E9 n A0"!important}html[lang^="nl"] body .site-navigation .menu-wrap li#menu-item-1730>.sub-menu::before{content:"Naaitools"!important}html[lang^="nl"] body:has(.sc-tutorial:not(.sc-tool)) .entry-title::before{content:"Gratis naaigids"}html[lang^="nl"] body .site-navigation li.menu-item-has-children>.sub-menu>li#menu-item-70>a::after{content:"Ideaal om te beginnen"!important}html[lang^="nl"] body .site-navigation li.menu-item-has-children>.sub-menu>li#menu-item-71>a::after{content:"Iets meer details"!important}html[lang^="es"] li#menu-item-1730>.sub-menu>li:nth-child(2)>a::after{content:"Cu\\00E1 nta tela comprar"!important}html[lang^="es"] li#menu-item-1730>.sub-menu>li:nth-child(3)>a::after{content:"Radio y tela necesaria"!important}html[lang^="es"] li#menu-item-1730>.sub-menu>li:nth-child(4)>a::after{content:"Encuentra tu talla"!important}html[lang^="es"] li#menu-item-1730>.sub-menu>li:nth-child(5)>a::after{content:"Con fracciones como \\215D \\2033 "!important}html[lang^="es"] li#menu-item-1730>.sub-menu>li:nth-child(6)>a::after{content:"Tallas US, UK y EU"!important}html[lang^="es"] li#menu-item-1730>.sub-menu>li:nth-child(7)>a::after{content:"A\\00F1 adir o cambiar el margen"!important}html[lang^="es"] li#menu-item-1730>.sub-menu>li:nth-child(8)>a::after{content:"Une las hojas A4 en un A0"!important}html[lang^="es"] body .site-navigation .menu-wrap li#menu-item-1730>.sub-menu::before{content:"Calculadoras"!important}html[lang^="es"] body:has(.sc-tutorial:not(.sc-tool)) .entry-title::before{content:"Gu\\00ED a de costura gratis"}html[lang^="es"] body .site-navigation li.menu-item-has-children>.sub-menu>li#menu-item-70>a::after{content:"Perfecto para empezar"!important}html[lang^="es"] body .site-navigation li.menu-item-has-children>.sub-menu>li#menu-item-71>a::after{content:"Un poco m\\00E1 s de detalle"!important}html[lang^="it"] li#menu-item-1730>.sub-menu>li:nth-child(2)>a::after{content:"Quanta stoffa comprare"!important}html[lang^="it"] li#menu-item-1730>.sub-menu>li:nth-child(3)>a::after{content:"Raggio e stoffa"!important}html[lang^="it"] li#menu-item-1730>.sub-menu>li:nth-child(4)>a::after{content:"Trova la tua taglia"!important}html[lang^="it"] li#menu-item-1730>.sub-menu>li:nth-child(5)>a::after{content:"Con frazioni come \\215D \\2033 "!important}html[lang^="it"] li#menu-item-1730>.sub-menu>li:nth-child(6)>a::after{content:"Taglie US, UK, EU e IT"!important}html[lang^="it"] li#menu-item-1730>.sub-menu>li:nth-child(7)>a::after{content:"Aggiungi o cambia il margine"!important}html[lang^="it"] li#menu-item-1730>.sub-menu>li:nth-child(8)>a::after{content:"Unisci i fogli A4 in un A0"!important}html[lang^="it"] body .site-navigation .menu-wrap li#menu-item-1730>.sub-menu::before{content:"Calcolatori"!important}html[lang^="it"] body:has(.sc-tutorial:not(.sc-tool)) .entry-title::before{content:"Guida di cucito gratuita"}html[lang^="it"] body .site-navigation li.menu-item-has-children>.sub-menu>li#menu-item-70>a::after{content:"Perfetto per iniziare"!important}html[lang^="it"] body .site-navigation li.menu-item-has-children>.sub-menu>li#menu-item-71>a::after{content:"Qualche dettaglio in pi\\00F9 "!important}@media (min-width:769px){html[lang^="es"] .site-navigation .menu-wrap>ul>li>a,html[lang^="it"] .site-navigation .menu-wrap>ul>li>a{letter-spacing:.08em!important}html[lang^="es"] .site-navigation li.sc-mega>.sub-menu,html[lang^="it"] .site-navigation li.sc-mega>.sub-menu{width:1000px!important;padding:28px 36px 24px!important;column-gap:40px!important}html[lang^="es"] .site-navigation li.sc-mega-2>.sub-menu,html[lang^="it"] .site-navigation li.sc-mega-2>.sub-menu{width:560px!important}}html body .site-navigation li.pll-parent-menu-item.lang-item-es>a .pll-switcher-label::after{content:"ES"}html body .site-navigation li.pll-parent-menu-item.lang-item-it>a .pll-switcher-label::after{content:"IT"}html[lang^="fr"] .site-footer .copyright::after{content:" \\00B7  Tous droits r\\00E9 serv\\00E9 s \\00B7  Site exploit\\00E9  par BENCHCRAFTIX LLC, 8206 Louisiana Blvd NE, Ste A #11165, Albuquerque, NM 87113, \\00C9 tats-Unis"!important}html[lang^="de"] .site-footer .copyright::after{content:" \\00B7  Alle Rechte vorbehalten \\00B7  Betrieben von BENCHCRAFTIX LLC, 8206 Louisiana Blvd NE, Ste A #11165, Albuquerque, NM 87113, USA"!important}html[lang^="nl"] .site-footer .copyright::after{content:" \\00B7  Alle rechten voorbehouden \\00B7  Beheerd door BENCHCRAFTIX LLC, 8206 Louisiana Blvd NE, Ste A #11165, Albuquerque, NM 87113, VS"!important}html[lang^="es"] .site-footer .copyright::after{content:" \\00B7  Todos los derechos reservados \\00B7  Gestionado por BENCHCRAFTIX LLC, 8206 Louisiana Blvd NE, Ste A #11165, Albuquerque, NM 87113, EE. UU."!important}html[lang^="it"] .site-footer .copyright::after{content:" \\00B7  Tutti i diritti riservati \\00B7  Gestito da BENCHCRAFTIX LLC, 8206 Louisiana Blvd NE, Ste A #11165, Albuquerque, NM 87113, USA"!important}html[lang^="es"] body .site-navigation li.sc-mega>.sub-menu>li.mm-men>a::after{content:"Todos los patrones de hombre"}html[lang^="es"] body .site-navigation li.sc-mega>.sub-menu>li.mm-kids>a::after{content:"Todos los patrones de ni\\00F1 os"}html[lang^="it"] body .site-navigation li.sc-mega>.sub-menu>li.mm-men>a::after{content:"Tutti i cartamodelli uomo"}html[lang^="it"] body .site-navigation li.sc-mega>.sub-menu>li.mm-kids>a::after{content:"Tutti i cartamodelli bambini"}</style>';
	}
}, 99 );

/* "No result" texts of the theme (no language pack for FR, DE, ES, IT) */
add_filter( 'gettext', function ( $t, $text ) {
	static $X = array(
		'Nothing Found' => array( 'fr' => 'Aucun résultat', 'de' => 'Nichts gefunden', 'nl' => 'Niets gevonden', 'es' => 'No hemos encontrado nada', 'it' => 'Nessun risultato' ),
		'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.' => array( 'fr' => 'Il n’y a pas encore de patron ici. Essayez la recherche ou les autres catégories.', 'de' => 'Hier gibt es noch kein Schnittmuster. Versuche es mit der Suche oder einer anderen Kategorie.', 'nl' => 'Hier staat nog geen patroon. Probeer de zoekfunctie of een andere categorie.', 'es' => 'Aquí todavía no hay ningún patrón. Prueba con el buscador o con otra categoría.', 'it' => 'Qui non c’è ancora nessun cartamodello. Prova con la ricerca o con un’altra categoria.' ),
		'Sorry, but nothing matched your search criteria. Make sure all words are spelled correctly or try again with some different keywords.' => array( 'fr' => 'Aucun patron ne correspond à votre recherche. Vérifiez l’orthographe ou essayez d’autres mots.', 'de' => 'Zu deiner Suche gibt es kein Schnittmuster. Prüf die Schreibweise oder versuche es mit anderen Wörtern.', 'nl' => 'Er is geen patroon gevonden voor je zoekopdracht. Controleer de spelling of probeer andere woorden.', 'es' => 'No hay ningún patrón para tu búsqueda. Revisa la ortografía o prueba con otras palabras.', 'it' => 'Nessun cartamodello corrisponde alla tua ricerca. Controlla l’ortografia o prova con altre parole.' ),
	);
	if ( ! isset( $X[ $text ] ) || is_admin() || ! function_exists( 'pll_current_language' ) ) {
		return $t;
	}
	$l = pll_current_language();
	return isset( $X[ $text ][ $l ] ) ? $X[ $text ][ $l ] : $t;
}, 20, 2 );

/* ---------- Menus ---------- */
function sc_ix_menu_labels() {
	return array(
		29 => array( 'Inicio', 'Home' ),
		31 => array( 'Patrones', 'Cartamodelli' ),
		79 => array( 'Mujer', 'Donna' ),
		85 => array( 'Vestidos', 'Abiti' ),
		309 => array( 'Tops y blusas', 'Top e bluse' ),
		308 => array( 'Faldas', 'Gonne' ),
		1208 => array( 'Conjuntos', 'Completi' ),
		299 => array( 'Pantalones', 'Pantaloni' ),
		88 => array( 'Shorts', 'Shorts' ),
		91 => array( 'Chaquetas y abrigos', 'Giacche e cappotti' ),
		2471 => array( 'Más patrones', 'Altri cartamodelli' ),
		1923 => array( 'Hombre', 'Uomo' ),
		1669 => array( 'Niños', 'Bambini' ),
		2472 => array( 'Todos los patrones de mujer', 'Tutti i cartamodelli donna' ),
		80 => array( 'Nivel', 'Livello' ),
		70 => array( 'Fácil', 'Facile' ),
		71 => array( 'Intermedio', 'Intermedio' ),
		116 => array( 'Tutoriales', 'Tutorial' ),
		573 => array( 'Para principiantes', 'Per iniziare' ),
		574 => array( 'Telas y ajuste', 'Stoffe e vestibilità' ),
		581 => array( 'Técnicas de costura', 'Tecniche di cucito' ),
		582 => array( 'Usar la entretela', 'Usare la fliselina' ),
		583 => array( 'Coser ojales y botones', 'Cucire asole e bottoni' ),
		2260 => array( 'Rematar las costuras', 'Rifinire le cuciture' ),
		584 => array( 'Coser una cremallera', 'Cucire una cerniera' ),
		129 => array( 'Tomar tus medidas', 'Prendere le misure' ),
		130 => array( 'Elegir tu talla', 'Scegliere la taglia' ),
		372 => array( 'Elegir la tela', 'Scegliere la stoffa' ),
		383 => array( 'Coser telas elásticas', 'Cucire tessuti elastici' ),
		384 => array( 'Alargar o acortar un patrón', 'Allungare o accorciare un cartamodello' ),
		119 => array( 'Imprimir y montar un patrón PDF', 'Stampare e assemblare un PDF' ),
		580 => array( 'Leer un patrón de costura', 'Leggere un cartamodello' ),
		2429 => array( 'Todos los tutoriales', 'Tutti i tutorial' ),
		1730 => array( 'Calculadoras', 'Calcolatori' ),
		1731 => array( 'Todas las calculadoras', 'Tutti i calcolatori' ),
		1732 => array( 'Calculadora de tela', 'Calcolatore stoffa' ),
		1733 => array( 'Falda de capa', 'Gonna a ruota' ),
		1734 => array( 'Talla del patrón', 'Taglia del cartamodello' ),
		1735 => array( 'Pulgadas a cm', 'Pollici in cm' ),
		1736 => array( 'Conversor de tallas', 'Conversione taglie' ),
		1737 => array( 'Margen de costura', 'Margine di cucitura' ),
		2980 => array( 'Patrón A4 a A0', 'Cartamodello A4 in A0' ),
		3040 => array( 'Quiénes somos', 'Chi siamo' ),
		2459 => array( 'Tienda', 'Negozio' ),
	);
}

function sc_ix_build_menu( $l, $i ) {
	$name = 'es' === $l ? 'Menú principal ES' : 'Menu principale IT';
	$m    = wp_get_nav_menu_object( $name );
	$mid  = $m ? (int) $m->term_id : wp_create_nav_menu( $name );
	if ( is_wp_error( $mid ) ) {
		return $l . ': ' . $mid->get_error_message();
	}
	foreach ( (array) wp_get_nav_menu_items( $mid, array( 'post_status' => 'any' ) ) as $o ) {
		wp_delete_post( $o->ID, true );
	}
	$items = wp_get_nav_menu_items( 16, array( 'post_status' => 'publish' ) );
	usort( $items, function ( $a, $b ) { return $a->menu_order - $b->menu_order; } );
	$labels = sc_ix_menu_labels();
	$map    = array();
	$pos    = 1;
	$log    = array();
	$term   = function ( $slug, $tax ) use ( $l ) {
		$t = get_terms( array( 'taxonomy' => $tax, 'slug' => $slug, 'hide_empty' => false, 'lang' => '' ) );
		$x = ( $t && ! is_wp_error( $t ) ) ? (int) pll_get_term( $t[0]->term_id, $l ) : 0;
		return $x;
	};
	foreach ( $items as $it ) {
		$src  = (int) $it->ID;
		$type = get_post_meta( $src, '_menu_item_type', true );
		$obj  = get_post_meta( $src, '_menu_item_object', true );
		$oid  = (int) get_post_meta( $src, '_menu_item_object_id', true );
		$url  = (string) get_post_meta( $src, '_menu_item_url', true );
		$cls  = array_filter( (array) get_post_meta( $src, '_menu_item_classes', true ) );
		$ppar = (int) get_post_meta( $src, '_menu_item_menu_item_parent', true );
		$sw   = '#pll_switcher' === $url;
		if ( $ppar && ! isset( $map[ $ppar ] ) ) {
			$log[] = 'skip child ' . $src;
			continue;
		}
		if ( ! $sw && ! isset( $labels[ $src ] ) ) {
			$log[] = 'no label ' . $src . ' ' . $it->title;
			continue;
		}
		$args = array(
			'menu-item-title'     => $sw ? $it->title : $labels[ $src ][ $i ],
			'menu-item-status'    => 'publish',
			'menu-item-position'  => $pos,
			'menu-item-classes'   => implode( ' ', $cls ),
			'menu-item-target'    => get_post_meta( $src, '_menu_item_target', true ),
			'menu-item-parent-id' => $ppar ? $map[ $ppar ] : 0,
		);
		if ( 'post_type' === $type || 'taxonomy' === $type ) {
			$tid = 'post_type' === $type ? (int) pll_get_post( $oid, $l ) : (int) pll_get_term( $oid, $l );
			if ( ! $tid ) {
				$log[] = 'no ' . $l . ' ' . $obj . ' for ' . $src . ' ' . $it->title;
				continue;
			}
			$args += array( 'menu-item-type' => $type, 'menu-item-object' => $obj, 'menu-item-object-id' => $tid );
		} else {
			$path = (string) wp_parse_url( $url, PHP_URL_PATH );
			$tid  = 0;
			$tax  = '';
			if ( preg_match( '#/category/(?:.*/)?([^/]+)/?$#', $path, $m2 ) ) {
				$tax = 'category';
				$tid = $term( $m2[1], $tax );
			} elseif ( preg_match( '#/tag/([^/]+)/?$#', $path, $m2 ) ) {
				$tax = 'post_tag';
				$tid = $term( $m2[1], $tax );
			}
			if ( $tid ) {
				$args += array( 'menu-item-type' => 'taxonomy', 'menu-item-object' => $tax, 'menu-item-object-id' => $tid );
			} elseif ( false !== strpos( $path, '/tutorials' ) ) {
				$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => (int) pll_get_post( 115, $l ) );
			} else {
				$home  = ! $sw && ( '/' === $path || '' === $path ) && 0 !== strpos( $url, '#' );
				$args += array( 'menu-item-type' => 'custom', 'menu-item-url' => $home ? pll_home_url( $l ) : $url );
			}
		}
		$new = wp_update_nav_menu_item( $mid, 0, $args );
		if ( is_wp_error( $new ) || ! $new ) {
			$log[] = 'fail ' . $src;
			continue;
		}
		if ( $sw ) {
			update_post_meta( $new, '_pll_menu_item', get_post_meta( $src, '_pll_menu_item', true ) );
		} else {
			update_post_meta( $new, '_sc_src_item', $src );
		}
		$map[ $src ] = $new;
		$pos++;
	}
	return $l . ' menu ' . $mid . ': ' . count( $map ) . ' items' . ( $log ? ' | ' . implode( '; ', $log ) : '' );
}

add_action( 'admin_init', function () {
	if ( empty( $_GET['sc_ix_menus'] ) || ! wp_verify_nonce( (string) $_GET['sc_ix_menus'], 'wp_rest' ) || ! current_user_can( 'manage_options' ) || ! function_exists( 'pll_get_post' ) ) {
		return;
	}
	wp_die( esc_html( sc_ix_build_menu( 'es', 0 ) . ' // ' . sc_ix_build_menu( 'it', 1 ) ), 'SewCraftly menus', array( 'response' => 200 ) );
} );
}
