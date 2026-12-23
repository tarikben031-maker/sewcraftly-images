/**
 * SewCraftly: German, French and Dutch interface (Spanish and Italian: texts in the snippet "SewCraftly: Spanish and Italian interface").
 * On /de/ and /fr/ pages, translates the theme, sidebar, footer, home hero and snippet texts,
 * and points internal links (categories, patterns, home) to the same language.
 * Post content is translated in the posts themselves; this only covers the interface around it.
 */
if ( ! defined( 'SC_I18N_LOADED' ) ) {
define( 'SC_I18N_LOADED', true );

function sc_i18n_lang() {
	if ( ! function_exists( 'pll_current_language' ) ) {
		return '';
	}
	$l = pll_current_language();
	return in_array( $l, sc_i18n_langs(), true ) ? $l : '';
}

/* Languages with interface texts. Spanish and Italian texts live in the snippet "SewCraftly: Spanish and Italian interface" (sc_ix_data). */
function sc_i18n_langs() {
	return function_exists( 'sc_ix_data' ) ? array( 'de', 'fr', 'nl', 'es', 'it' ) : array( 'de', 'fr', 'nl' );
}
function sc_i18n_ix( $k, $l ) {
	return ( ( 'es' === $l || 'it' === $l ) && function_exists( 'sc_ix_data' ) ) ? sc_ix_data( $k, $l ) : null;
}

/* Exact texts (text between tags, and placeholder / aria-label / title / alt). English => array( German, French ) */
function sc_i18n_texts() {
	return array(
		// Header, menu, search
		'Skip to content'                 => array( 'Zum Inhalt springen', 'Aller au contenu' ),
		'Search patterns'                 => array( 'Schnittmuster suchen', 'Rechercher un patron' ),
		'Search patterns…'                => array( 'Schnittmuster suchen…', 'Rechercher un patron…' ),
		'Search patterns and tutorials…'  => array( 'Schnittmuster & Anleitungen suchen…', 'Rechercher patrons et tutoriels…' ),
		'Dress, shorts, top…'             => array( 'Kleid, Shorts, Top…', 'Robe, short, haut…' ),
		'Search'                          => array( 'Suchen', 'Rechercher' ),
		'Menu'                            => array( 'Menü', 'Menu' ),
		'Open menu'                       => array( 'Menü öffnen', 'Ouvrir le menu' ),
		'Close menu'                      => array( 'Menü schließen', 'Fermer le menu' ),
		'Show Menu'                       => array( 'Menü anzeigen', 'Afficher le menu' ),
		'Close'                           => array( 'Schließen', 'Fermer' ),
		'Back To Top'                     => array( 'Nach oben', 'Haut de page' ),
		'View all →'                      => array( 'Alle ansehen →', 'Tout voir →' ),
		// Post meta, archives, pagination
		'Posted on'                       => array( 'Veröffentlicht am', 'Publié le' ),
		'Posted in'                       => array( 'Kategorie', 'Catégorie' ),
		'Author'                          => array( 'Autor', 'Auteur' ),
		'Tagged:'                         => array( 'Schlagwörter:', 'Mots-clés :' ),
		'Leave a Reply'                   => array( 'Schreibe einen Kommentar', 'Laisser un commentaire' ),
		'Search Results for:'             => array( 'Suchergebnisse für:', 'Résultats de recherche pour :' ),
		'All posts in'                    => array( 'Alle Beiträge in', 'Tous les articles dans' ),
		'Page'                            => array( 'Seite', 'Page' ),
		'Next →'                          => array( 'Weiter →', 'Suivant →' ),
		'← Previous'                      => array( '← Zurück', '← Précédent' ),
		// Sidebar
		'Browse patterns'                 => array( 'Schnittmuster entdecken', 'Parcourir les patrons' ),
		'Free sewing patterns, made with love' => array( 'Kostenlose Schnittmuster, mit Liebe gemacht', 'Des patrons gratuits, faits avec amour' ),
		'Hi, welcome!'                    => array( 'Hallo und willkommen!', 'Bonjour et bienvenue !' ),
		'We share free sewing patterns with clear size charts and easy steps, for beginners and seasoned sewists alike. We hope you find your next make here.' => array(
			'Wir teilen kostenlose Schnittmuster mit klaren Größentabellen und einfachen Schritten – für Anfängerinnen genauso wie für erfahrene Näherinnen. Wir hoffen, du findest hier dein nächstes Nähprojekt.',
			'Nous partageons des patrons de couture gratuits, avec des tableaux de tailles clairs et des étapes simples, pour les débutantes comme pour les couturières confirmées. Nous espérons que vous trouverez ici votre prochain projet.',
		),
		'Free PDF patterns'               => array( 'Kostenlose PDF-Schnittmuster', 'Patrons PDF gratuits' ),
		'Clear size charts'               => array( 'Klare Größentabellen', 'Tableaux de tailles clairs' ),
		'Step-by-step instructions'       => array( 'Schritt-für-Schritt-Anleitungen', 'Instructions pas à pas' ),
		'Happy sewing!'                   => array( 'Viel Spaß beim Nähen!', 'Bonne couture !' ),
		'More about us →'                 => array( 'Mehr über uns →', 'En savoir plus sur nous →' ),
		'Buy us a coffee'                 => array( 'Spendier uns einen Kaffee', 'Offrez-nous un café' ),
		'Help us keep every pattern free ♡' => array( 'Hilf uns, alle Schnittmuster kostenlos zu halten ♡', 'Aidez-nous à garder tous nos patrons gratuits ♡' ),
		'Recent Patterns'                 => array( 'Neueste Schnittmuster', 'Derniers patrons' ),
		'Free gift'                       => array( 'Gratis-Geschenk', 'Cadeau offert' ),
		'Sew with confidence from the very first stitch' => array( 'Näh mit Selbstvertrauen – vom ersten Stich an', 'Cousez en confiance dès le premier point' ),
		'Get our'                         => array( 'Hol dir unser', 'Recevez notre' ),
		'Sewist’s Handbook + Sewing Planner' => array( 'Nähhandbuch + Nähplaner', 'guide de couture + planner' ),
		'free: everything we wish we’d known when we started.' => array( 'gratis: alles, was wir am Anfang gern gewusst hätten.', 'gratuit : tout ce que nous aurions aimé savoir à nos débuts.' ),
		'Find your true size in minutes'  => array( 'Finde in wenigen Minuten deine richtige Größe', 'Trouvez votre vraie taille en quelques minutes' ),
		'Quick fixes for the most common fit problems' => array( 'Schnelle Lösungen für die häufigsten Passformprobleme', 'Des solutions rapides aux problèmes d’ajustement courants' ),
		'The right fabric for every pattern' => array( 'Der richtige Stoff für jedes Schnittmuster', 'Le bon tissu pour chaque patron' ),
		'A printable planner to organise your makes' => array( 'Ein Planer zum Ausdrucken für deine Nähprojekte', 'Un planner à imprimer pour organiser vos projets' ),
		'Free gift: our'                  => array( 'Gratis-Geschenk: unser', 'Cadeau offert : notre' ),
		'Sewist’s Handbook + Sewing Planner' => array( 'Nähhandbuch + Nähplaner', 'guide de couture + planner' ),
		', with size chart, fit fixes, fabric guide and printable planner. Enter your email and it’s yours.' => array(
			', mit Größentabelle, Passform-Tipps, Stoffratgeber und Planer zum Ausdrucken. Gib deine E-Mail-Adresse ein und es gehört dir.',
			', avec tableau des tailles, retouches d’ajustement, guide des tissus et planner à imprimer. Entrez votre e-mail et il est à vous.',
		),
		'Email address'                   => array( 'E-Mail-Adresse', 'Adresse e-mail' ),
		'Your email address'              => array( 'Deine E-Mail-Adresse', 'Votre adresse e-mail' ),
		'Send me the handbook'            => array( 'Handbuch zuschicken', 'Recevoir le guide' ),
		'No spam, unsubscribe anytime. By subscribing you agree to our' => array( 'Kein Spam, jederzeit abbestellbar. Mit der Anmeldung akzeptierst du unsere', 'Pas de spam, désinscription à tout moment. En vous inscrivant, vous acceptez notre' ),
		'Privacy Policy'                  => array( 'Datenschutzerklärung', 'politique de confidentialité' ),
		// Footer
		'Free PDF sewing patterns with size charts and step-by-step instructions.' => array( 'Kostenlose PDF-Schnittmuster mit Größentabellen und Schritt-für-Schritt-Anleitungen.', 'Patrons de couture PDF gratuits, avec tableaux de tailles et instructions pas à pas.' ),
		'About Us'                        => array( 'Über uns', 'À propos' ),
		'Terms of Service'                => array( 'Nutzungsbedingungen', 'Conditions d’utilisation' ),
		'Disclaimer'                      => array( 'Haftungsausschluss', 'Avertissement' ),
		'Help'                            => array( 'Hilfe', 'Aide' ),
		'Contact Us'                      => array( 'Kontakt', 'Contact' ),
		'Privacy & Cookies'               => array( 'Datenschutz & Cookies', 'Confidentialité & cookies' ),
		'Sewing Tutorials'                => array( 'Nähanleitungen', 'Tutoriels couture' ),
		// Cookie banner
		'Customize'                       => array( 'Anpassen', 'Personnaliser' ),
		'Reject All'                      => array( 'Alle ablehnen', 'Tout refuser' ),
		'Accept All'                      => array( 'Alle akzeptieren', 'Tout accepter' ),
		'Save My Preferences'             => array( 'Einstellungen speichern', 'Enregistrer mes préférences' ),
		'Cookie Consent'                  => array( 'Cookie-Einstellungen', 'Gestion des cookies' ),
		// Home hero slider
		'Featured'                        => array( 'Highlights', 'À la une' ),
		'Previous slide'                  => array( 'Vorherige Folie', 'Diapositive précédente' ),
		'Next slide'                      => array( 'Nächste Folie', 'Diapositive suivante' ),
		'100% free · PDF'                 => array( '100 % kostenlos · PDF', '100 % gratuit · PDF' ),
		'Free PDF Sewing Patterns & Tutorials' => array( 'Kostenlose PDF-Schnittmuster & Anleitungen', 'Patrons de couture PDF gratuits & tutoriels' ),
		'Sew Something'                   => array( 'Näh dir etwas,', 'Cousez des pièces' ),
		'You\'ll Love'                    => array( 'das du liebst', 'que vous adorerez' ),
		'Discover our newest free sewing patterns' => array( 'Entdecke unsere neuesten kostenlosen Schnittmuster', 'Découvrez nos nouveaux patrons de couture gratuits' ),
		'· Sizes XXS–4XL · A4 & US Letter' => array( '· Größen XXS–4XL · A4 & US Letter', '· Tailles XXS–4XL · A4 & US Letter' ),
		'Free tutorials'                  => array( 'Kostenlose Anleitungen', 'Tutoriels gratuits' ),
		'Learn to Sew,'                   => array( 'Nähen lernen,', 'Apprenez à coudre,' ),
		'Step by Step'                    => array( 'Schritt für Schritt', 'pas à pas' ),
		'Illustrated guides'              => array( 'Illustrierte Anleitungen', 'Des guides illustrés' ),
		'for beginners: measurements, fabric, zippers and more' => array( 'für Anfängerinnen: Maße, Stoffe, Reißverschlüsse und mehr', 'pour débutantes : mesures, tissus, fermetures éclair et plus' ),
		'Start learning'                  => array( 'Jetzt lernen', 'Commencer' ),
		'New for autumn'                  => array( 'Neu im Herbst', 'Nouveau cet automne' ),
		'Jackets & Coats'                 => array( 'Jacken & Mäntel', 'Vestes & manteaux' ),
		'to Sew'                          => array( 'zum Selbernähen', 'à coudre' ),
		'Free patterns'                   => array( 'Kostenlose Schnittmuster', 'Des patrons gratuits' ),
		'for cozy layers, from blazers to hooded coats' => array( 'für gemütliche Lagen, vom Blazer bis zum Kapuzenmantel', 'pour des tenues douillettes, du blazer au manteau à capuche' ),
		'See jackets'                     => array( 'Jacken ansehen', 'Voir les vestes' ),
		'Woman wearing a handmade terracotta puff sleeve midi dress sewn from a free PDF sewing pattern' => array( 'Frau in einem selbstgenähten terrakottafarbenen Midikleid mit Puffärmeln nach einem kostenlosen PDF-Schnittmuster', 'Femme portant une robe midi terracotta à manches bouffantes cousue avec un patron PDF gratuit' ),
		'Hands placing a printed PDF sewing pattern on fabric with tape measure, scissors and pins' => array( 'Hände legen ein ausgedrucktes PDF-Schnittmuster mit Maßband, Schere und Stecknadeln auf Stoff', 'Mains posant un patron PDF imprimé sur du tissu avec mètre ruban, ciseaux et épingles' ),
		'Woman in a handmade brown corduroy jacket sewn from a free jacket sewing pattern in an autumn park' => array( 'Frau in einer selbstgenähten braunen Cordjacke nach einem kostenlosen Jacken-Schnittmuster im Herbstpark', 'Femme dans une veste en velours côtelé marron cousue avec un patron de veste gratuit, dans un parc en automne' ),
		// Home category band
		'Shop by category'                => array( 'Nach Kategorie stöbern', 'Parcourir par catégorie' ),
		'Find your next'                  => array( 'Finde dein nächstes', 'Trouvez votre prochain' ),
		'make'                            => array( 'Nähprojekt', 'projet couture' ),
		'Dresses'                         => array( 'Kleider', 'Robes' ),
		'Tops'                            => array( 'Oberteile', 'Hauts' ),
		'Pants'                           => array( 'Hosen', 'Pantalons' ),
		'Skirts'                          => array( 'Röcke', 'Jupes' ),
		'More patterns'                   => array( 'Mehr Schnittmuster', 'Plus de patrons' ),
		'Tutorials'                       => array( 'Anleitungen', 'Tutoriels' ),
		'Kids'                            => array( 'Kinder', 'Enfants' ),
		'Men' => array( 'Herren', 'Hommes' ),
		'Sewing tools'                    => array( 'Näh-Rechner', 'Outils couture' ),
		'Dresses sewing patterns'         => array( 'Schnittmuster für Kleider', 'Patrons de robes' ),
		'Tops sewing patterns'            => array( 'Schnittmuster für Oberteile', 'Patrons de hauts' ),
		'Pants sewing patterns'           => array( 'Schnittmuster für Hosen', 'Patrons de pantalons' ),
		'Skirts sewing patterns'          => array( 'Schnittmuster für Röcke', 'Patrons de jupes' ),
		'Shorts sewing patterns'          => array( 'Schnittmuster für Shorts', 'Patrons de shorts' ),
		'Jackets & Coats sewing patterns' => array( 'Schnittmuster für Jacken & Mäntel', 'Patrons de vestes & manteaux' ),
		// Newsletter band, popup, mobile gift bar
		'Free printable'          => array( 'Gratis · zum Ausdrucken', 'Offert · à imprimer' ),
		'The Sewist’s Handbook'           => array( 'Das Nähhandbuch', 'Le guide de couture' ),
		'+ Sewing Planner'                => array( '+ Nähplaner', '+ planner couture' ),
		'Size chart, fit fixes, fabric & yardage guides, machine settings and a 10-page printable planner. Free when you join the SewCraftly newsletter, plus every new free pattern in your inbox.' => array(
			'Größentabelle, Passform-Tipps, Stoff- und Mengenratgeber, Maschineneinstellungen und ein 10-seitiger Planer zum Ausdrucken. Gratis mit dem SewCraftly-Newsletter – dazu jedes neue kostenlose Schnittmuster direkt in dein Postfach.',
			'Tableau des tailles, retouches d’ajustement, guides des tissus et métrages, réglages de la machine et un planner de 10 pages à imprimer. Offert avec la newsletter SewCraftly, en plus de chaque nouveau patron gratuit dans votre boîte mail.',
		),
		'Get the free handbook'           => array( 'Gratis-Handbuch holen', 'Recevoir le guide offert' ),
		'Printable PDF'                  => array( 'PDF zum Ausdrucken', 'PDF à imprimer' ),
		'FREE PRINTABLE'          => array( 'GRATIS · ZUM AUSDRUCKEN', 'OFFERT · À IMPRIMER' ),
		'Size chart, fit fixes, fabric & yardage guides, machine settings, a sewing glossary and a 10-page planner, all ready to print. Tell us where to send it, and get every new free pattern too.' => array(
			'Größentabelle, Passform-Tipps, Stoff- und Mengenratgeber, Maschineneinstellungen, ein Näh-Glossar und ein 10-seitiger Planer – alles zum Ausdrucken. Sag uns, wohin wir es schicken sollen, und erhalte auch jedes neue kostenlose Schnittmuster.',
			'Tableau des tailles, retouches d’ajustement, guides des tissus et métrages, réglages de la machine, un glossaire de couture et un planner de 10 pages, prêts à imprimer. Dites-nous où l’envoyer et recevez aussi chaque nouveau patron gratuit.',
		),
		'Free Sewist’s Handbook'  => array( 'Gratis: Nähhandbuch', 'Offert : guide de couture' ),
		'Size chart, fit fixes & sewing planner' => array( 'Größentabelle, Passform-Tipps & Nähplaner', 'Tailles, ajustements & planner couture' ),
		'Get it'                          => array( 'Holen', 'Je le veux' ),
		// "Send the pattern to your email" box under the download buttons
		'Send the pattern to your email'  => array( 'Schnittmuster per E-Mail schicken', 'Recevoir le patron par e-mail' ),
		'Get the A4 + US Letter links in your inbox and open them later on your computer to print.' => array( 'Erhalte die Links für A4 und US Letter per E-Mail und öffne sie später am Computer zum Ausdrucken.', 'Recevez les liens A4 et US Letter par e-mail et ouvrez-les plus tard sur votre ordinateur pour imprimer.' ),
		'Email me the pattern'            => array( 'Schnittmuster zuschicken', 'M’envoyer le patron' ),
		'Bonus: confirm your email to also get our free Sewist’s Handbook. No spam, unsubscribe anytime.' => array( 'Bonus: Bestätige deine E-Mail-Adresse und erhalte zusätzlich unser kostenloses Nähhandbuch. Kein Spam, jederzeit abbestellbar.', 'Bonus : confirmez votre e-mail pour recevoir aussi notre guide de couture gratuit. Pas de spam, désinscription à tout moment.' ),
		'Privacy'                         => array( 'Datenschutz', 'Confidentialité' ),
		// Pattern posts: related cards, browse block, unit toggle, jump chips, Pinterest box
		'You might also like'             => array( 'Das könnte dir auch gefallen', 'Vous aimerez aussi' ),
		'Browse more free patterns'       => array( 'Weitere kostenlose Schnittmuster', 'Plus de patrons gratuits' ),
		'Measurement units'               => array( 'Maßeinheiten', 'Unités de mesure' ),
		'Jump to'                         => array( 'Springe zu', 'Aller à' ),
		'Free PDF pattern'                => array( 'Kostenloses PDF-Schnittmuster', 'Patron PDF gratuit' ),
		'Don’t lose this pattern!'        => array( 'Verlier dieses Schnittmuster nicht!', 'Ne perdez pas ce patron !' ),
		'Save it for your next make ♡'    => array( 'Merk es dir für dein nächstes Projekt ♡', 'Gardez-le pour votre prochain projet ♡' ),
		'Save it on Pinterest'            => array( 'Auf Pinterest merken', 'Enregistrer sur Pinterest' ),
	);
}

/* Exact source snippets inside scripts (strings, regexes, URLs), replaced as they are. */
function sc_i18n_raw( $l ) {
	$de = 'de' === $l;
	return array(
		"'Please enter a valid email address.'" => $de ? "'Bitte gib eine gültige E-Mail-Adresse ein.'" : "'Veuillez saisir une adresse e-mail valide.'",
		"'Sending...'"                          => $de ? "'Wird gesendet…'" : "'Envoi…'",
		"'Sending…'"                            => $de ? "'Wird gesendet…'" : "'Envoi…'",
		"'Almost there! Check your inbox to confirm.'" => $de ? "'Fast geschafft! Bitte bestätige die E-Mail in deinem Postfach.'" : "'Presque fini ! Confirmez votre inscription dans votre boîte mail.'",
		"'Something went wrong, please try again.'" => $de ? "'Da ist etwas schiefgelaufen, bitte versuch es noch einmal.'" : "'Une erreur est survenue, veuillez réessayer.'",
		"'Network error, please try again.'"    => $de ? "'Netzwerkfehler, bitte versuch es noch einmal.'" : "'Erreur réseau, veuillez réessayer.'",
		"'Send me my free handbook'"            => $de ? "'Schick mir mein Handbuch'" : "'Envoyez-moi mon guide'",
		"'Enter your best email'"               => $de ? "'Deine E-Mail-Adresse'" : "'Votre adresse e-mail'",
		'On your phone? Send the pattern to your email' => $de ? 'Am Handy? Schick dir das Schnittmuster per E-Mail' : 'Sur mobile ? Recevez le patron par e-mail',
		'↓ Free PDF pattern · A4 & US Letter'   => $de ? '↓ Kostenloses PDF-Schnittmuster · A4 & US Letter' : '↓ Patron PDF gratuit · A4 & US Letter',
		'/download/i.test(a.textContent)'       => '/download|herunterladen|télécharger/i.test(a.textContent)',
		'/get the pattern/i'                    => '/get the pattern|herunterladen|télécharger/i',
		'body:JSON.stringify({email:email,website:' => "body:JSON.stringify({lang:'" . $l . "',email:email,website:",
		'body:JSON.stringify({email:email,post:PID' => "body:JSON.stringify({lang:'" . $l . "',email:email,post:PID",
		// Jump-to chips and step accordions (post layout snippet)
		"['Download',dl],['Size chart',h2(/sizing guide/i)],['Materials',h2(/^\\s*materials/i)],['Sewing steps',h2(/sewing steps/i)],['FAQ',h2(/^\\s*(questions|faq)/i)]" => $de
			? "['Download',dl],['Größentabelle',h2(/größentabelle|sizing guide/i)],['Material',h2(/^\\s*material/i)],['Nähanleitung',h2(/nähanleitung|sewing steps/i)],['FAQ',h2(/^\\s*(häufige fragen|questions|faq)/i)]"
			: "['Télécharger',dl],['Tailles',h2(/guide des tailles|sizing guide/i)],['Fournitures',h2(/^\\s*fournitures/i)],['Étapes',h2(/étapes de couture|sewing steps/i)],['FAQ',h2(/^\\s*(questions|faq)/i)]",
		"'Jump to:'"                            => $de ? "'Springe zu:'" : "'Aller à :'",
		"'Jump to'"                             => $de ? "'Springe zu'" : "'Aller à'",
		"'Step '+(i+1)"                         => $de ? "'Schritt '+(i+1)" : "'Étape '+(i+1)",
		"indexOf('Expand')===0"                 => $de ? "indexOf('Alle Schritte auf')===0" : "indexOf('Tout dé')===0",
		"'Expand all steps'"                    => $de ? "'Alle Schritte aufklappen'" : "'Tout déplier'",
		"'Collapse all steps'"                  => $de ? "'Alle Schritte zuklappen'" : "'Tout replier'",
		"'Slide '+(k+1)"                        => $de ? "'Folie '+(k+1)" : "'Diapositive '+(k+1)",
		// cm / inches toggle
		'>inches</button>'                      => $de ? '>Zoll</button>' : '>pouces</button>',
		'/fabric|lining/i'                      => '/fabric|lining|stoff|futter|tissu|doublure/i',
		// Mobile menu: home link and search forms stay in the language
		"var home='/';"                         => "var home='/" . $l . "/';",
		'action="/"'                            => 'action="/' . $l . '/"',
		'View all &rarr;'                       => $de ? 'Alle ansehen &rarr;' : 'Tout voir &rarr;',
		's.textContent=\'NEW\'' => $de ? 's.textContent=\'NEU\'' : 's.textContent=\'NOUVEAU\'',
		'<p class="e">Free in your inbox</p><h3>Never miss a new <em>free pattern</em></h3><p class="s">Join the SewCraftly newsletter and get the free Sewist&rsquo;s Handbook + Sewing Planner.</p><button type="button">Join free ' => $de ? '<p class="e">Kostenlos in dein Postfach</p><h3>Verpass kein neues <em>Gratis-Schnittmuster</em></h3><p class="s">Melde dich für den SewCraftly-Newsletter an und erhalte kostenlos unser Nähhandbuch + Nähplaner.</p><button type="button">Kostenlos anmelden ' : '<p class="e">Gratuit, par e-mail</p><h3>Ne manquez aucun <em>patron gratuit</em></h3><p class="s">Inscrivez-vous à la newsletter SewCraftly et recevez notre guide de couture + planner offert.</p><button type="button">S’inscrire gratuitement ',
		'\'aria-label\',\'Patterns pages\'' => $de ? '\'aria-label\',\'Seiten mit Schnittmustern\'' : '\'aria-label\',\'Pages de patrons\'',
		'\'Previous page\':\'Next page\'' => $de ? '\'Vorherige Seite\':\'Nächste Seite\'' : '\'Page précédente\':\'Page suivante\'',
	);
}

/* Internal link => same page in the current language (categories, patterns, home). */
function sc_i18n_url( $url, $l ) {
	static $cache = array();
	$key = $l . '|' . $url;
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$out  = $url;
	$sc_fixed = array( '/sewing-tools/' => array( 'de' => '/de/naeh-rechner/', 'fr' => '/fr/outils-couture/' ), '/tutorials/' => array( 'de' => '/de/naehanleitungen/', 'fr' => '/fr/tutoriels-couture/' ) );
	$sc_p = wp_parse_url( $url, PHP_URL_PATH );
	if ( $sc_p && isset( $sc_fixed[ $sc_p ][ $l ] ) && false === strpos( $url, '?' ) ) {
		$cache[ $key ] = home_url( $sc_fixed[ $sc_p ][ $l ] );
		return $cache[ $key ];
	}
	$p    = wp_parse_url( html_entity_decode( $url, ENT_QUOTES, 'UTF-8' ) );
	$host = isset( $p['host'] ) ? $p['host'] : '';
	$path = isset( $p['path'] ) ? $p['path'] : '';
	$frag = isset( $p['fragment'] ) ? '#' . $p['fragment'] : '';
	if ( ( '' === $host || 'sewcraftlypatterns.com' === $host ) && '' !== $path && '/' === $path[0]
		&& empty( $p['query'] ) && ! preg_match( '#^/(de|fr|nl|es|it)(/|$)|^/(wp-|cdn-cgi|feed|tag/|author/)|\.\w{2,4}$#', $path ) ) {
		if ( '/' === $path ) {
			$out = pll_home_url( $l ) . $frag;
		} elseif ( preg_match( '#^/category/(?:.+/)?([^/]+)/?$#', $path, $m ) ) {
			$terms = get_terms( array( 'taxonomy' => 'category', 'slug' => $m[1], 'hide_empty' => false, 'lang' => '' ) );
			if ( $terms && ! is_wp_error( $terms ) ) {
				$tid = pll_get_term( $terms[0]->term_id, $l );
				if ( $tid ) {
					$link = get_term_link( (int) $tid, 'category' );
					if ( ! is_wp_error( $link ) ) {
						$out = $link . $frag;
					}
				}
			}
		} else {
			/* Looked up by slug: url_to_postid() finds nothing here (this runs when the page is sent), so footer links stayed English. */
			global $wpdb;
			$pid = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_name = %s AND post_type IN ('page','post') AND post_status = 'publish' ORDER BY ID ASC LIMIT 1", sanitize_title( basename( untrailingslashit( $path ) ) ) ) );
			if ( $pid ) {
				$tid = pll_get_post( $pid, $l );
				/* A translation that is still a draft is never linked for visitors. */
				if ( $tid && (int) $tid !== (int) $pid && ( 'publish' === get_post_status( $tid ) || ( null !== sc_i18n_ix( 'texts', $l ) && is_user_logged_in() ) ) ) {
					$out = get_permalink( $tid ) . $frag;
				}
			}
		}
	}
	$cache[ $key ] = $out;
	return $out;
}

function sc_i18n_ob( $html ) {
	$l = sc_i18n_lang();
	if ( ! $l || strlen( $html ) < 500 || false === stripos( $html, '<html' ) ) {
		return $html;
	}
	if ( 'nl' === $l ) {
		$T   = sc_i18n_texts_nl();
		$raw = sc_i18n_raw_nl();
	} elseif ( null !== sc_i18n_ix( 'texts', $l ) ) {
		$T   = sc_i18n_ix( 'texts', $l );
		$raw = sc_i18n_ix( 'raw', $l );
	} else {
		$i   = 'de' === $l ? 0 : 1;
		$all = sc_i18n_texts();
		$T   = array();
		foreach ( $all as $en => $tr ) {
			$T[ $en ] = $tr[ $i ];
		}
		$raw = sc_i18n_raw( $l );
	}
	if ( is_front_page() || is_home() ) {
		$t_en = 'SewCraftly - Free Sewing Patterns PDF & Step-by-Step Sewing Guides';
		$d_en = 'Free PDF sewing patterns for women: dresses, tops, pants, skirts and jackets in sizes XXS–4XL, A4 and US Letter, with step-by-step sewing instructions.';
		$t_tr = 'de' === $l ? 'SewCraftly – Kostenlose Schnittmuster als PDF & Nähanleitungen' : 'SewCraftly – Patrons de couture gratuits en PDF & tutoriels';
		$d_tr = 'de' === $l
			? 'Kostenlose Schnittmuster für Damen als PDF: Kleider, Oberteile, Hosen, Röcke und Jacken in Gr. 34–54, A4 und US Letter, mit Schritt-für-Schritt-Nähanleitung.'
			: 'Patrons de couture gratuits pour femme en PDF : robes, hauts, pantalons, jupes et vestes du 36 au 56, en A4 et US Letter, avec explications pas à pas.';
		if ( 'nl' === $l ) {
			$t_tr = 'SewCraftly – Gratis naaipatronen als PDF & naaihandleidingen';
			$d_tr = 'Gratis naaipatronen voor dames als PDF: jurken, tops, broeken, rokken en jassen in maat 34–54, A4 en US Letter, met stap-voor-stap naaihandleiding.';
		}
		$ix_home = sc_i18n_ix( 'home', $l );
		if ( $ix_home ) {
			list( $t_tr, $d_tr ) = $ix_home;
		}
		$hm = array( $t_en => $t_tr, $d_en => $d_tr );
		// The home title now used in English (Rank Math), so a change there never leaves the English title on the other languages.
		if ( ! is_paged() && preg_match( '#<title>([^<]{10,})</title>#', $html, $tm ) ) {
			$hm[ html_entity_decode( $tm[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ] = $t_tr;
		}
		foreach ( $hm as $en => $tr ) {
			$raw[ $en ] = $tr;
			$raw[ str_replace( '&', '&amp;', $en ) ] = str_replace( '&', '&amp;', $tr );
			$raw[ str_replace( '–', '&#8211;', $en ) ] = $tr;
		}
	}
	$html = strtr( $html, $raw );

	// placeholder / aria-label / title / alt
	$r = preg_replace_callback( '/\b(placeholder|aria-label|title|alt)="([^"<>]*)"/u', function ( $m ) use ( $T ) {
		$k = trim( html_entity_decode( $m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		return isset( $T[ $k ] ) ? $m[1] . '="' . esc_attr( $T[ $k ] ) . '"' : $m[0];
	}, $html );
	if ( null !== $r ) {
		$html = $r;
	}

	// Text between tags (exact match, a leading emoji or symbol is kept)
	$r = preg_replace_callback( '/>([^<>]*[A-Za-z][^<>]*)</u', function ( $m ) use ( $T ) {
		$raw = $m[1];
		if ( strlen( $raw ) > 600 ) {
			return $m[0];
		}
		$txt = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( $raw, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
		$pre = '';
		$suf = '';
		if ( ! isset( $T[ $txt ] ) ) {
			// keep a leading symbol (arrow, emoji) and a trailing emoji around the known text
			if ( preg_match( '/^([^\p{L}\p{N}]*)(.+?)([\s\p{So}\p{Sk}\p{Cs}\x{FE0F}\x{200D}]*)$/u', $txt, $x ) && isset( $T[ $x[2] ] ) ) {
				$pre = $x[1];
				$txt = $x[2];
				$suf = $x[3];
			} else {
				return $m[0];
			}
		}
		preg_match( '/^\s*/u', $raw, $a );
		preg_match( '/\s*$/u', $raw, $b );
		return '>' . $a[0] . esc_html( $pre . $T[ $txt ] . $suf ) . $b[0] . '<';
	}, $html );
	if ( null !== $r ) {
		$html = $r;
	}

	// Links (the language switcher and hreflang links are left alone)
	$r = preg_replace_callback( '/<a\b[^>]*>/i', function ( $m ) use ( $l ) {
		$tag = $m[0];
		if ( false !== stripos( $tag, 'hreflang' ) ) {
			return $tag;
		}
		$n = preg_replace_callback( '/\bhref=(["\'])([^"\']+)\1/i', function ( $h ) use ( $l ) {
			$u = sc_i18n_url( $h[2], $l );
			return $u === $h[2] ? $h[0] : 'href=' . $h[1] . esc_url( $u ) . $h[1];
		}, $tag );
		return null === $n ? $tag : $n;
	}, $html );
	if ( null !== $r ) {
		$html = $r;
	}
	return $html;
}

/* Dates in the local format (28. Oktober 2026 / 28 octobre 2026) */
add_filter( 'option_date_format', function ( $f ) {
	if ( is_admin() ) {
		return $f;
	}
	$l = sc_i18n_lang();
	if ( 'es' === $l || 'it' === $l ) {
		return 'es' === $l ? 'j \d\e F \d\e Y' : 'j F Y';
	}
	return 'de' === $l ? 'j. F Y' : ( ( 'fr' === $l || 'nl' === $l ) ? 'j F Y' : $f );
} );

add_action( 'template_redirect', function () {
	if ( is_admin() || wp_doing_ajax() || is_feed() || is_robots() || is_embed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	if ( preg_match( '#sitemap|\.xml|\.txt#i', $uri ) || ! sc_i18n_lang() ) {
		return;
	}
	ob_start( 'sc_i18n_ob' );
}, 1 );

/* ---------- Form answers (REST) and emails in the visitor's language ---------- */
function sc_i18n_msgs() {
	return array(
		'Sent! Check your inbox (and the spam folder) for the A4 and US Letter links.' => array( 'Gesendet! Schau in dein Postfach (und in den Spam-Ordner): Dort findest du die Links für A4 und US Letter.', 'Envoyé ! Consultez votre boîte mail (et le dossier spam) pour trouver les liens A4 et US Letter.' ),
		'Please enter a valid email address.' => array( 'Bitte gib eine gültige E-Mail-Adresse ein.', 'Veuillez saisir une adresse e-mail valide.' ),
		'This pattern has no files to send.' => array( 'Für dieses Schnittmuster gibt es keine Dateien zum Versenden.', 'Ce patron n’a aucun fichier à envoyer.' ),
		'Too many requests, please try again later.' => array( 'Zu viele Anfragen, bitte versuch es später noch einmal.', 'Trop de demandes, veuillez réessayer plus tard.' ),
		'Too many attempts, please try again later.' => array( 'Zu viele Versuche, bitte versuch es später noch einmal.', 'Trop de tentatives, veuillez réessayer plus tard.' ),
		'We could not send the email right now. Please try again in a few minutes.' => array( 'Die E-Mail konnte gerade nicht gesendet werden. Bitte versuch es in ein paar Minuten noch einmal.', 'Impossible d’envoyer l’e-mail pour le moment. Veuillez réessayer dans quelques minutes.' ),
		'Almost there! Click the confirmation link we just emailed you (peek in your spam folder too) and your free Sewist\'s Handbook + Sewing Planner will land in your inbox a few minutes later.' => array(
			'Fast geschafft! Klick auf den Bestätigungslink, den wir dir gerade geschickt haben (schau auch im Spam-Ordner nach). Wenige Minuten später kommt dein kostenloses Nähhandbuch + Nähplaner in deinem Postfach an.',
			'Presque fini ! Cliquez sur le lien de confirmation que nous venons de vous envoyer (regardez aussi dans les spams). Quelques minutes plus tard, vous recevrez notre guide de couture gratuit + planner.',
		),
		'Subscription is temporarily unavailable.' => array( 'Die Anmeldung ist vorübergehend nicht verfügbar.', 'L’inscription est momentanément indisponible.' ),
		'We could not send the confirmation email. Please try again later.' => array( 'Die Bestätigungs-E-Mail konnte nicht gesendet werden. Bitte versuch es später noch einmal.', 'Impossible d’envoyer l’e-mail de confirmation. Veuillez réessayer plus tard.' ),
	);
}

add_filter( 'rest_pre_dispatch', function ( $res, $server, $req ) {
	if ( 0 === strpos( $req->get_route(), '/sewcraftly/v1/' ) ) {
		$l = (string) $req->get_param( 'lang' );
		if ( in_array( $l, sc_i18n_langs(), true ) ) {
			$GLOBALS['sc_i18n_req_lang'] = $l;
		}
	}
	return $res;
}, 10, 3 );

add_filter( 'rest_post_dispatch', function ( $resp, $server, $req ) {
	$l = isset( $GLOBALS['sc_i18n_req_lang'] ) ? $GLOBALS['sc_i18n_req_lang'] : '';
	if ( ! $l || ! ( $resp instanceof WP_REST_Response ) || 0 !== strpos( $req->get_route(), '/sewcraftly/v1/' ) ) {
		return $resp;
	}
	$d = $resp->get_data();
	if ( is_array( $d ) && isset( $d['message'] ) ) {
		$M = sc_i18n_msgs();
		if ( isset( $M[ $d['message'] ] ) ) {
			if ( 'nl' === $l ) {
				$N = sc_i18n_msgs_nl();
				$d['message'] = isset( $N[ $d['message'] ] ) ? $N[ $d['message'] ] : $d['message'];
			} elseif ( null !== sc_i18n_ix( 'msgs', $l ) ) {
				$N = sc_i18n_ix( 'msgs', $l );
				$d['message'] = isset( $N[ $d['message'] ] ) ? $N[ $d['message'] ] : $d['message'];
			} else {
				$d['message'] = $M[ $d['message'] ][ 'de' === $l ? 0 : 1 ];
			}
			$resp->set_data( $d );
		}
	}
	// Remember the language of this address, so the handbook email is sent in it later.
	if ( $resp->get_status() < 300 ) {
		$e = strtolower( sanitize_email( (string) $req->get_param( 'email' ) ) );
		if ( $e ) {
			$map = get_option( 'sc_i18n_sub_lang', array() );
			if ( ! is_array( $map ) ) {
				$map = array();
			}
			$map[ md5( $e ) ] = $l;
			if ( count( $map ) > 5000 ) {
				$map = array_slice( $map, -5000, null, true );
			}
			update_option( 'sc_i18n_sub_lang', $map, false );
		}
	}
	return $resp;
}, 10, 3 );

add_filter( 'wp_mail', function ( $a ) {
	if ( ! empty( $GLOBALS['sc_i18n_skip_mail_filter'] ) || empty( $a['message'] ) || false === strpos( (string) $a['message'], 'SewCraftly' ) ) {
		return $a;
	}
	$l = isset( $GLOBALS['sc_i18n_req_lang'] ) ? $GLOBALS['sc_i18n_req_lang'] : '';
	if ( ! $l ) {
		$to  = is_array( $a['to'] ) ? reset( $a['to'] ) : $a['to'];
		$map = get_option( 'sc_i18n_sub_lang', array() );
		$k   = md5( strtolower( trim( (string) $to ) ) );
		$l   = ( is_array( $map ) && isset( $map[ $k ] ) ) ? $map[ $k ] : '';
	}
	if ( ! in_array( $l, sc_i18n_langs(), true ) ) {
		return $a;
	}
	$de  = 'de' === $l;
	$msg = (string) $a['message'];
	$sub = (string) $a['subject'];
	$ix  = sc_i18n_ix( 'mailre', $l );
	if ( $ix ) {
		$msg   = preg_replace( $ix[0][0], $ix[0][1], $msg );
		$sub   = preg_replace( $ix[1][0], $ix[1][1], $sub );
		$pairs = sc_i18n_ix( 'mail', $l );
		if ( function_exists( 'pll_home_url' ) ) {
			$pairs['href="' . home_url( '/' ) . '"'] = 'href="' . pll_home_url( $l ) . '"';
		}
		$a['message'] = strtr( $msg, $pairs );
		$a['subject'] = ( "Your free Sewist's Handbook + Sewing Planner" === $sub ) ? $ix[2] : $sub;
		return $a;
	}
	if ( 'nl' === $l ) {
		$msg   = preg_replace( '#>Your free (.+?) pattern</h1>#u', '>Je gratis naaipatroon: $1</h1>', $msg );
		$sub   = preg_replace( '#^Your free (.+) sewing pattern \(A4 \+ US Letter\)$#u', 'Je gratis naaipatroon: $1 (A4 + US Letter)', $sub );
		$pairs = sc_i18n_mail_nl();
		if ( function_exists( 'pll_home_url' ) ) {
			$pairs['href="' . home_url( '/' ) . '"'] = 'href="' . pll_home_url( 'nl' ) . '"';
		}
		$a['message'] = strtr( $msg, $pairs );
		$a['subject'] = ( "Your free Sewist's Handbook + Sewing Planner" === $sub ) ? 'Je gratis naaihandboek + naaiplanner (Sewist’s Handbook)' : $sub;
		return $a;
	}
	$msg = preg_replace( '#>Your free (.+?) pattern</h1>#u', $de ? '>Dein kostenloses Schnittmuster: $1</h1>' : '>Votre patron gratuit : $1</h1>', $msg );
	$sub = preg_replace( '#^Your free (.+) sewing pattern \(A4 \+ US Letter\)$#u', $de ? 'Dein kostenloses Schnittmuster: $1 (A4 + US Letter)' : 'Votre patron de couture gratuit : $1 (A4 + US Letter)', $sub );
	$pairs = $de ? array(
		'Want every step illustrated? ' => 'Du möchtest jeden Schritt illustriert sehen? ',
		'>Get the printable step-by-step tutorial</a>' => '>Hol dir die Nähanleitung zum Ausdrucken</a>',
		'Here are your download links. Each ZIP holds one PDF per size. Open them on a computer, print page 1 at 100% (no scaling) and check the test square before printing the rest.' => 'Hier sind deine Download-Links. Jede ZIP-Datei enthält ein PDF pro Größe. Öffne sie am Computer, drucke Seite 1 in 100 % (ohne Skalierung) und prüfe das Testquadrat, bevor du den Rest druckst.',
		'>Open the pattern page</a> for the size chart, materials and sewing steps.' => '>Zur Schnittmuster-Seite</a> mit Größentabelle, Material und Nähanleitung.',
		'You asked for this pattern on sewcraftlypatterns.com. Happy sewing! The SewCraftly Team' => 'Du hast dieses Schnittmuster auf sewcraftlypatterns.com angefordert. Viel Spaß beim Nähen! Dein SewCraftly-Team',
		'>Your free gift</p>' => '>Dein Gratis-Geschenk</p>',
		'>Welcome to SewCraftly!</h1>' => '>Willkommen bei SewCraftly!</h1>',
		'Thank you for joining us. Here is your free <strong>Sewist&rsquo;s Handbook + Sewing Planner</strong>: a printable guide with our size chart, fit fixes, fabric and yardage guides, machine settings, a sewing glossary and a complete sewing planner.' => 'Danke für deine Anmeldung! Hier ist dein kostenloses <strong>Nähhandbuch + Nähplaner</strong>: ein Leitfaden zum Ausdrucken mit Größentabelle, Passform-Tipps, Stoff- und Mengenratgeber, Maschineneinstellungen, Näh-Glossar und einem kompletten Nähplaner.',
		'>Download my handbook (PDF)</a>' => '>Handbuch herunterladen (PDF)</a>',
		'Tip: print it in A4 or US Letter and keep the planner pages in a binder next to your sewing machine.' => 'Tipp: Druck es in A4 aus und heb die Planer-Seiten in einem Ordner neben deiner Nähmaschine auf.',
		'>Ready for your next make?</p>' => '>Bereit für dein nächstes Nähprojekt?</p>',
		'Browse all our free sewing patterns &rarr;' => 'Alle kostenlosen Schnittmuster ansehen &rarr;',
		'You are receiving this email because you subscribed on sewcraftlypatterns.com. You can unsubscribe anytime with the link in our newsletters.' => 'Du erhältst diese E-Mail, weil du dich auf sewcraftlypatterns.com angemeldet hast. Über den Link in unseren Newslettern kannst du dich jederzeit abmelden.',
	) : array(
		'Want every step illustrated? ' => 'Vous voulez chaque étape illustrée ? ',
		'>Get the printable step-by-step tutorial</a>' => '>Obtenez le tutoriel pas à pas à imprimer</a>',
		'Here are your download links. Each ZIP holds one PDF per size. Open them on a computer, print page 1 at 100% (no scaling) and check the test square before printing the rest.' => 'Voici vos liens de téléchargement. Chaque fichier ZIP contient un PDF par taille. Ouvrez-les sur un ordinateur, imprimez la page 1 à 100 % (sans mise à l’échelle) et vérifiez le carré test avant d’imprimer le reste.',
		'>Open the pattern page</a> for the size chart, materials and sewing steps.' => '>Ouvrez la page du patron</a> pour le tableau des tailles, les fournitures et les étapes de couture.',
		'You asked for this pattern on sewcraftlypatterns.com. Happy sewing! The SewCraftly Team' => 'Vous avez demandé ce patron sur sewcraftlypatterns.com. Bonne couture ! L’équipe SewCraftly',
		'>Your free gift</p>' => '>Votre cadeau</p>',
		'>Welcome to SewCraftly!</h1>' => '>Bienvenue chez SewCraftly !</h1>',
		'Thank you for joining us. Here is your free <strong>Sewist&rsquo;s Handbook + Sewing Planner</strong>: a printable guide with our size chart, fit fixes, fabric and yardage guides, machine settings, a sewing glossary and a complete sewing planner.' => 'Merci pour votre inscription ! Voici votre <strong>guide de couture + planner</strong> offert : un guide à imprimer avec tableau des tailles, retouches d’ajustement, guides des tissus et métrages, réglages de la machine, glossaire de couture et un planner complet.',
		'>Download my handbook (PDF)</a>' => '>Télécharger le guide (PDF)</a>',
		'Tip: print it in A4 or US Letter and keep the planner pages in a binder next to your sewing machine.' => 'Astuce : imprimez-le en A4 et rangez les pages du planner dans un classeur près de votre machine à coudre.',
		'>Ready for your next make?</p>' => '>Prête pour votre prochain projet ?</p>',
		'Browse all our free sewing patterns &rarr;' => 'Voir tous nos patrons de couture gratuits &rarr;',
		'You are receiving this email because you subscribed on sewcraftlypatterns.com. You can unsubscribe anytime with the link in our newsletters.' => 'Vous recevez cet e-mail car vous vous êtes inscrite sur sewcraftlypatterns.com. Vous pouvez vous désinscrire à tout moment via le lien de nos newsletters.',
	);
	if ( function_exists( 'pll_home_url' ) ) {
		$pairs['href="' . home_url( '/' ) . '"'] = 'href="' . pll_home_url( $l ) . '"';
	}
	// Handbook PDF in the subscriber's language
	$pairs['https://files.sewcraftlypatterns.com/2026/10/sewcraftly-sewists-handbook.pdf'] = sc_i18n_handbook_url( $l );
	$a['message'] = strtr( $msg, $pairs );
	$a['subject'] = ( "Your free Sewist's Handbook + Sewing Planner" === $sub )
		? ( $de ? 'Dein kostenloses Nähhandbuch + Nähplaner (Sewist’s Handbook)' : 'Votre guide de couture offert (Sewist’s Handbook)' )
		: $sub;
	return $a;
} );

/* ---------- Handbook and newsletter confirmation in German / French ---------- */
function sc_i18n_handbook_url( $l ) {
	return 'de' === $l ? 'https://files.sewcraftlypatterns.com/2026/10/sewcraftly-naehhandbuch.pdf'
		: ( 'fr' === $l ? 'https://files.sewcraftlypatterns.com/2026/10/sewcraftly-guide-couture.pdf'
		: 'https://files.sewcraftlypatterns.com/2026/10/sewcraftly-sewists-handbook.pdf' );
}

/* Language of a subscribe request: its "lang" field, or the request that called it (send-pattern form). */
function sc_i18n_conf_lang( $req = null ) {
	$l = $req ? (string) $req->get_param( 'lang' ) : '';
	if ( ! in_array( $l, sc_i18n_langs(), true ) ) {
		$l = isset( $GLOBALS['sc_i18n_req_lang'] ) ? $GLOBALS['sc_i18n_req_lang'] : '';
	}
	return in_array( $l, sc_i18n_langs(), true ) ? $l : '';
}

/* Sends MailPoet's real confirmation link in a German or French email. Returns false if it could not. */
function sc_i18n_send_confirmation( $email, $l ) {
	try {
		$repo = \MailPoet\DI\ContainerWrapper::getInstance()->get( \MailPoet\Subscribers\SubscribersRepository::class );
		$sub  = $repo->findOneBy( array( 'email' => $email ) );
		if ( ! $sub ) {
			return false;
		}
		if ( 'subscribed' === $sub->getStatus() ) {
			return true; // already confirmed, nothing to send
		}
		$mp_url = \MailPoet\Subscription\SubscriptionUrlFactory::getInstance()->getConfirmationUrl( $sub );
	} catch ( \Throwable $e ) {
		error_log( 'SewCraftly i18n confirmation: ' . $e->getMessage() );
		return false;
	}
	if ( ! $mp_url ) {
		return false;
	}
	$url = add_query_arg( array( 'l' => $l, 'u' => rawurlencode( $mp_url ) ), rest_url( 'sewcraftly/v1/go' ) );
	$de  = 'de' === $l;
	$t   = null !== sc_i18n_ix( 'conf', $l ) ? sc_i18n_ix( 'conf', $l ) : ( 'nl' === $l ? sc_i18n_conf_nl() : ( $de ? array(
		'sub'   => 'Bitte bestätige deine Anmeldung bei SewCraftly',
		'eye'   => 'Nur noch ein Klick',
		'h'     => 'Fast geschafft!',
		'p'     => 'Bitte bestätige deine E-Mail-Adresse. Danach schicken wir dir dein kostenloses Nähhandbuch + Nähplaner und jedes neue kostenlose Schnittmuster.',
		'btn'   => 'Anmeldung bestätigen',
		'small' => 'Du hast dich nicht angemeldet? Dann ignoriere diese E-Mail einfach – ohne Bestätigung bekommst du nichts von uns.',
	) : array(
		'sub'   => 'Confirmez votre inscription à SewCraftly',
		'eye'   => 'Plus qu’un clic',
		'h'     => 'Presque fini !',
		'p'     => 'Merci de confirmer votre adresse e-mail. Nous vous enverrons ensuite votre guide de couture + planner offert, et chaque nouveau patron gratuit.',
		'btn'   => 'Confirmer mon inscription',
		'small' => 'Vous ne vous êtes pas inscrite ? Ignorez simplement cet e-mail : sans confirmation, vous ne recevrez rien de notre part.',
	) ) );
	$body = '<div style="background:#f7f0ea;padding:24px 12px;font-family:Arial,Helvetica,sans-serif">'
		. '<div style="max-width:520px;margin:0 auto;background:#fff;border-radius:16px;padding:32px 28px;text-align:center;color:#1f1f1f">'
		. '<p style="margin:0 0 6px;font-size:12px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#AE5340">' . esc_html( $t['eye'] ) . '</p>'
		. '<h1 style="font-size:24px;line-height:1.25;margin:0 0 12px">' . esc_html( $t['h'] ) . '</h1>'
		. '<p style="font-size:16px;line-height:1.55;margin:0 0 22px">' . esc_html( $t['p'] ) . '</p>'
		. '<p style="margin:0 0 22px"><a href="' . esc_url( $url ) . '" style="display:inline-block;background:#AE5340;color:#ffffff;text-decoration:none;font-weight:700;font-size:16px;padding:14px 28px;border-radius:999px">' . esc_html( $t['btn'] ) . '</a></p>'
		. '<p style="font-size:12px;line-height:1.5;margin:0;color:#8a807a">' . esc_html( $t['small'] ) . '</p>'
		. '</div><p style="max-width:520px;margin:16px auto 0;text-align:center;font-size:12px;color:#8a807a">SewCraftly · sewcraftlypatterns.com</p></div>';
	$GLOBALS['sc_i18n_skip_mail_filter'] = true;
	$ok = wp_mail( $email, $t['sub'], $body, array( 'Content-Type: text/html; charset=UTF-8', 'From: SewCraftly <contact@sewcraftlypatterns.com>', 'Reply-To: SewCraftly <contact@sewcraftlypatterns.com>' ) );
	unset( $GLOBALS['sc_i18n_skip_mail_filter'] );
	return (bool) $ok;
}

/* /wp-json/sewcraftly/v1/go : remembers the language, then opens MailPoet's confirmation link. */
add_action( 'rest_api_init', function () {
	register_rest_route( 'sewcraftly/v1', '/go', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $req ) {
			$l = (string) $req->get_param( 'l' );
			$u = (string) $req->get_param( 'u' );
			if ( 0 !== strpos( $u, home_url( '/' ) ) ) {
				$u = home_url( '/' );
			}
			if ( in_array( $l, sc_i18n_langs(), true ) ) {
				setcookie( 'sc_wl', $l, time() + 1800, '/', '', is_ssl(), true );
			}
			wp_redirect( $u, 302 );
			exit;
		},
	) );
} );

/* After confirming, MailPoet opens the English welcome page: send German / French visitors to theirs. */
add_action( 'template_redirect', function () {
	if ( ! is_page( 701 ) ) {
		return;
	}
	do_action( 'litespeed_control_set_nocache', 'welcome page language redirect' );
	$l = isset( $_COOKIE['sc_wl'] ) ? (string) $_COOKIE['sc_wl'] : '';
	if ( in_array( $l, sc_i18n_langs(), true ) && function_exists( 'pll_get_post' ) ) {
		$tid = pll_get_post( 701, $l );
		if ( $tid ) {
			setcookie( 'sc_wl', '', time() - 3600, '/', '', is_ssl(), true );
			$to = get_permalink( $tid );
			if ( isset( $_GET['mailpoet_router'] ) ) {
				// Let MailPoet finish the confirmation on this request, then move on in the browser.
				add_action( 'wp_footer', function () use ( $to ) {
					echo '<script>location.replace(' . wp_json_encode( $to ) . ');</script>';
				}, 999 );
				return;
			}
			wp_redirect( $to, 302 );
			exit;
		}
	}
}, 0 );

/* Newsletter list for a language: German and French subscribers get their own list, so each one only receives the new-pattern email in their language. */
function sc_i18n_list_id( $l, $default ) {
	$map = array( 'de' => 4, 'fr' => 5 );
	return isset( $map[ $l ] ) ? $map[ $l ] : $default;
}

/* One time: switch on the German (52) and French (53) new-pattern emails. MailPoet's screen refuses while their lists are still empty. */
add_action( 'admin_init', function () {
	if ( get_option( 'sc_i18n_nl_active' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	global $wpdb;
	$t = $wpdb->prefix . 'mailpoet_newsletters';
	foreach ( array( 52, 53 ) as $id ) {
		$wpdb->update( $t, array( 'status' => 'active' ), array( 'id' => $id, 'type' => 'notification' ) );
	}
	update_option( 'sc_i18n_nl_active', 1, false );
} );

/* ---------- Dutch (nl) ---------- */
function sc_i18n_texts_nl() {
	return array(
		'Skip to content' => 'Naar de inhoud',
		'Search patterns' => 'Patronen zoeken',
		'Search patterns…' => 'Patronen zoeken…',
		'Search patterns and tutorials…' => 'Patronen & handleidingen zoeken…',
		'Dress, shorts, top…' => 'Jurk, short, top…',
		'Search' => 'Zoeken',
		'Menu' => 'Menu',
		'Open menu' => 'Menu openen',
		'Close menu' => 'Menu sluiten',
		'Show Menu' => 'Menu tonen',
		'Close' => 'Sluiten',
		'Back To Top' => 'Naar boven',
		'View all →' => 'Alles bekijken →',
		'Posted on' => 'Gepubliceerd op',
		'Posted in' => 'Categorie',
		'Author' => 'Auteur',
		'Tagged:' => 'Tags:',
		'Leave a Reply' => 'Laat een reactie achter',
		'Search Results for:' => 'Zoekresultaten voor:',
		'All posts in' => 'Alle berichten in',
		'Page' => 'Pagina',
		'Next →' => 'Volgende →',
		'← Previous' => '← Vorige',
		'Browse patterns' => 'Patronen bekijken',
		'Free sewing patterns, made with love' => 'Gratis naaipatronen, met liefde gemaakt',
		'Hi, welcome!' => 'Hallo en welkom!',
		'We share free sewing patterns with clear size charts and easy steps, for beginners and seasoned sewists alike. We hope you find your next make here.' => 'Wij delen gratis naaipatronen met duidelijke maattabellen en eenvoudige stappen, voor beginners én ervaren naaisters. We hopen dat je hier je volgende naaiproject vindt.',
		'Free PDF patterns' => 'Gratis PDF-patronen',
		'Clear size charts' => 'Duidelijke maattabellen',
		'Step-by-step instructions' => 'Stap-voor-stap uitleg',
		'Happy sewing!' => 'Veel naaiplezier!',
		'More about us →' => 'Meer over ons →',
		'Buy us a coffee' => 'Trakteer ons op een koffie',
		'Help us keep every pattern free ♡' => 'Help ons om elk patroon gratis te houden ♡',
		'Recent Patterns' => 'Nieuwste patronen',
		'Free gift' => 'Gratis cadeau',
		'Sew with confidence from the very first stitch' => 'Naai met vertrouwen vanaf de eerste steek',
		'Get our' => 'Ontvang ons',
		'Sewist’s Handbook + Sewing Planner' => 'naaihandboek + naaiplanner',
		'free: everything we wish we’d known when we started.' => 'gratis: alles wat we zelf hadden willen weten toen we begonnen.',
		'Find your true size in minutes' => 'Vind in een paar minuten je echte maat',
		'Quick fixes for the most common fit problems' => 'Snelle oplossingen voor de meest voorkomende pasvormproblemen',
		'The right fabric for every pattern' => 'De juiste stof voor elk patroon',
		'A printable planner to organise your makes' => 'Een printbare planner om je naaiprojecten te organiseren',
		'Free gift: our' => 'Gratis cadeau: ons',
		', with size chart, fit fixes, fabric guide and printable planner. Enter your email and it’s yours.' => ', met maattabel, pasvormtips, stoffengids en printbare planner. Vul je e-mailadres in en het is van jou.',
		'Email address' => 'E-mailadres',
		'Your email address' => 'Je e-mailadres',
		'Send me the handbook' => 'Stuur me het handboek',
		'No spam, unsubscribe anytime. By subscribing you agree to our' => 'Geen spam, je kunt je altijd uitschrijven. Door je in te schrijven ga je akkoord met ons',
		'Privacy Policy' => 'privacybeleid',
		'Free PDF sewing patterns with size charts and step-by-step instructions.' => 'Gratis PDF-naaipatronen met maattabellen en stap-voor-stap uitleg.',
		'About Us' => 'Over ons',
		'Terms of Service' => 'Gebruiksvoorwaarden',
		'Disclaimer' => 'Disclaimer',
		'Help' => 'Hulp',
		'Contact Us' => 'Contact',
		'Privacy & Cookies' => 'Privacy & cookies',
		'Sewing Tutorials' => 'Naaihandleidingen',
		'Customize' => 'Aanpassen',
		'Reject All' => 'Alles weigeren',
		'Accept All' => 'Alles accepteren',
		'Save My Preferences' => 'Voorkeuren opslaan',
		'Cookie Consent' => 'Cookie-instellingen',
		'Featured' => 'Uitgelicht',
		'Previous slide' => 'Vorige dia',
		'Next slide' => 'Volgende dia',
		'100% free · PDF' => '100% gratis · PDF',
		'Free PDF Sewing Patterns & Tutorials' => 'Gratis PDF-naaipatronen & handleidingen',
		'Sew Something' => 'Naai iets',
		'You\'ll Love' => 'waar je van houdt',
		'Discover our newest free sewing patterns' => 'Ontdek onze nieuwste gratis naaipatronen',
		'· Sizes XXS–4XL · A4 & US Letter' => '· Maten XXS–4XL · A4 & US Letter',
		'Free tutorials' => 'Gratis handleidingen',
		'Learn to Sew,' => 'Leer naaien,',
		'Step by Step' => 'stap voor stap',
		'Illustrated guides' => 'Geïllustreerde gidsen',
		'for beginners: measurements, fabric, zippers and more' => 'voor beginners: maten, stoffen, ritsen en meer',
		'Start learning' => 'Begin met leren',
		'New for autumn' => 'Nieuw voor de herfst',
		'Jackets & Coats' => 'Jassen & mantels',
		'to Sew' => 'om zelf te naaien',
		'Free patterns' => 'Gratis patronen',
		'for cozy layers, from blazers to hooded coats' => 'voor warme laagjes, van blazer tot jas met capuchon',
		'See jackets' => 'Bekijk jassen',
		'Woman wearing a handmade terracotta puff sleeve midi dress sewn from a free PDF sewing pattern' => 'Vrouw in een zelfgemaakte terracotta midi-jurk met pofmouwen, genaaid met een gratis PDF-naaipatroon',
		'Hands placing a printed PDF sewing pattern on fabric with tape measure, scissors and pins' => 'Handen leggen een geprint PDF-naaipatroon op stof met centimeter, schaar en spelden',
		'Woman in a handmade brown corduroy jacket sewn from a free jacket sewing pattern in an autumn park' => 'Vrouw in een zelfgemaakte bruine ribfluwelen jas, genaaid met een gratis jaspatroon, in een herfstpark',
		'Shop by category' => 'Bekijk per categorie',
		'Find your next' => 'Vind je volgende',
		'make' => 'naaiproject',
		'Dresses' => 'Jurken',
		'Tops' => 'Tops',
		'Pants' => 'Broeken',
		'Skirts' => 'Rokken',
		'More patterns' => 'Meer patronen',
		'Tutorials' => 'Handleidingen',
		'Kids' => 'Kinderen',
		'Men' => 'Heren',
		'Sewing tools' => 'Naaitools',
		'Dresses sewing patterns' => 'Naaipatronen voor jurken',
		'Tops sewing patterns' => 'Naaipatronen voor tops',
		'Pants sewing patterns' => 'Naaipatronen voor broeken',
		'Skirts sewing patterns' => 'Naaipatronen voor rokken',
		'Shorts sewing patterns' => 'Naaipatronen voor shorts',
		'Jackets & Coats sewing patterns' => 'Naaipatronen voor jassen & mantels',
		'Free printable' => 'Gratis · om te printen',
		'The Sewist’s Handbook' => 'Het naaihandboek',
		'+ Sewing Planner' => '+ naaiplanner',
		'Size chart, fit fixes, fabric & yardage guides, machine settings and a 10-page printable planner. Free when you join the SewCraftly newsletter, plus every new free pattern in your inbox.' => 'Maattabel, pasvormtips, gidsen voor stoffen en stofverbruik, machine-instellingen en een printbare planner van 10 pagina’s. Gratis bij de SewCraftly-nieuwsbrief, plus elk nieuw gratis patroon in je inbox.',
		'Get the free handbook' => 'Ontvang het gratis handboek',
		'Printable PDF' => 'Printbare PDF',
		'FREE PRINTABLE' => 'GRATIS · OM TE PRINTEN',
		'Size chart, fit fixes, fabric & yardage guides, machine settings, a sewing glossary and a 10-page planner, all ready to print. Tell us where to send it, and get every new free pattern too.' => 'Maattabel, pasvormtips, gidsen voor stoffen en stofverbruik, machine-instellingen, een naaiwoordenlijst en een planner van 10 pagina’s, klaar om te printen. Laat ons weten waar we het naartoe sturen en ontvang ook elk nieuw gratis patroon.',
		'Free Sewist’s Handbook' => 'Gratis: naaihandboek',
		'Size chart, fit fixes & sewing planner' => 'Maattabel, pasvormtips & naaiplanner',
		'Get it' => 'Ontvangen',
		'Send the pattern to your email' => 'Stuur het patroon naar je e-mail',
		'Get the A4 + US Letter links in your inbox and open them later on your computer to print.' => 'Ontvang de links voor A4 en US Letter in je inbox en open ze later op je computer om te printen.',
		'Email me the pattern' => 'Mail me het patroon',
		'Bonus: confirm your email to also get our free Sewist’s Handbook. No spam, unsubscribe anytime.' => 'Bonus: bevestig je e-mailadres en ontvang ook ons gratis naaihandboek. Geen spam, je kunt je altijd uitschrijven.',
		'Privacy' => 'Privacy',
		'You might also like' => 'Misschien vind je dit ook leuk',
		'Browse more free patterns' => 'Meer gratis patronen',
		'Measurement units' => 'Maateenheden',
		'Jump to' => 'Ga naar',
		'Free PDF pattern' => 'Gratis PDF-patroon',
		'Don’t lose this pattern!' => 'Verlies dit patroon niet!',
		'Save it for your next make ♡' => 'Bewaar het voor je volgende project ♡',
		'Save it on Pinterest' => 'Bewaar op Pinterest',
		'Follow us' => 'Volg ons',
		'SewCraftly Team' => 'SewCraftly-team',
		'Post navigation' => 'Berichtnavigatie',
		'Posts pagination' => 'Paginering',
		'Posts' => 'Berichten',
		'Breadcrumb' => 'Kruimelpad',
		'Nothing Found' => 'Niets gevonden',
		'Sorry, but nothing matched your search criteria. Make sure all words are spelled correctly or try again with some different keywords.' => 'Geen resultaten voor je zoekopdracht. Controleer de spelling of probeer andere woorden.',
		'Search for:' => 'Zoeken naar:',
		'Search …' => 'Zoeken…',
		'Pattern code' => 'Patrooncode',
		'Previous' => 'Vorige',
		'Next' => 'Volgende',
		'SewCraftly on Instagram' => 'SewCraftly op Instagram',
		'SewCraftly on Facebook' => 'SewCraftly op Facebook',
		'SewCraftly on TikTok' => 'SewCraftly op TikTok',
		'SewCraftly on YouTube' => 'SewCraftly op YouTube',
		'SewCraftly on Pinterest' => 'SewCraftly op Pinterest',
	);
}

function sc_i18n_raw_nl() {
	return array(
		"'Please enter a valid email address.'" => "'Vul een geldig e-mailadres in.'",
		"'Sending...'"                          => "'Bezig met verzenden…'",
		"'Sending…'"                            => "'Bezig met verzenden…'",
		"'Almost there! Check your inbox to confirm.'" => "'Bijna klaar! Bevestig je inschrijving via je inbox.'",
		"'Something went wrong, please try again.'" => "'Er ging iets mis, probeer het opnieuw.'",
		"'Network error, please try again.'"    => "'Netwerkfout, probeer het opnieuw.'",
		"'Send me my free handbook'"            => "'Stuur me mijn gratis handboek'",
		"'Enter your best email'"               => "'Je e-mailadres'",
		'On your phone? Send the pattern to your email' => 'Op je telefoon? Stuur het patroon naar je e-mail',
		'↓ Free PDF pattern · A4 & US Letter'   => '↓ Gratis PDF-patroon · A4 & US Letter',
		'/download/i.test(a.textContent)'       => '/download|downloaden/i.test(a.textContent)',
		'/get the pattern/i'                    => '/get the pattern|downloaden|download/i',
		'body:JSON.stringify({email:email,website:' => "body:JSON.stringify({lang:'nl',email:email,website:",
		'body:JSON.stringify({email:email,post:PID' => "body:JSON.stringify({lang:'nl',email:email,post:PID",
		"['Download',dl],['Size chart',h2(/sizing guide/i)],['Materials',h2(/^\\s*materials/i)],['Sewing steps',h2(/sewing steps/i)],['FAQ',h2(/^\\s*(questions|faq)/i)]" => "['Download',dl],['Maattabel',h2(/maattabel|sizing guide/i)],['Benodigdheden',h2(/^\\s*benodigdheden/i)],['Naaistappen',h2(/naaistappen|sewing steps/i)],['FAQ',h2(/^\\s*(veelgestelde vragen|questions|faq)/i)]",
		"'Jump to:'"                            => "'Ga naar:'",
		"'Jump to'"                             => "'Ga naar'",
		"'Step '+(i+1)"                         => "'Stap '+(i+1)",
		"indexOf('Expand')===0"                 => "indexOf('Alle stappen open')===0",
		"'Expand all steps'"                    => "'Alle stappen openen'",
		"'Collapse all steps'"                  => "'Alle stappen sluiten'",
		"'Slide '+(k+1)"                        => "'Dia '+(k+1)",
		'>inches</button>'                      => '>inch</button>',
		'/fabric|lining/i'                      => '/fabric|lining|stof|voering/i',
		"var home='/';"                         => "var home='/nl/';",
		'action="/"'                            => 'action="/nl/"',
		'View all &rarr;'                       => 'Alles bekijken &rarr;',
		's.textContent=\'NEW\'' => 's.textContent=\'NIEUW\'',
		'<p class="e">Free in your inbox</p><h3>Never miss a new <em>free pattern</em></h3><p class="s">Join the SewCraftly newsletter and get the free Sewist&rsquo;s Handbook + Sewing Planner.</p><button type="button">Join free ' => '<p class="e">Gratis in je inbox</p><h3>Mis geen enkel <em>gratis patroon</em></h3><p class="s">Schrijf je in voor de SewCraftly-nieuwsbrief en ontvang gratis ons naaihandboek + naaiplanner.</p><button type="button">Gratis inschrijven ',
		'\'aria-label\',\'Patterns pages\'' => '\'aria-label\',\'Pagina’s met patronen\'',
		'\'Previous page\':\'Next page\'' => '\'Vorige pagina\':\'Volgende pagina\'',
	);
}

function sc_i18n_msgs_nl() {
	return array(
		'Sent! Check your inbox (and the spam folder) for the A4 and US Letter links.' => 'Verzonden! Kijk in je inbox (en in je spammap) voor de links voor A4 en US Letter.',
		'Please enter a valid email address.' => 'Vul een geldig e-mailadres in.',
		'This pattern has no files to send.' => 'Voor dit patroon zijn er geen bestanden om te versturen.',
		'Too many requests, please try again later.' => 'Te veel aanvragen, probeer het later opnieuw.',
		'Too many attempts, please try again later.' => 'Te veel pogingen, probeer het later opnieuw.',
		'We could not send the email right now. Please try again in a few minutes.' => 'We konden de e-mail nu niet versturen. Probeer het over een paar minuten opnieuw.',
		'Almost there! Click the confirmation link we just emailed you (peek in your spam folder too) and your free Sewist\'s Handbook + Sewing Planner will land in your inbox a few minutes later.' => 'Bijna klaar! Klik op de bevestigingslink die we je net hebben gemaild (kijk ook in je spammap). Een paar minuten later ontvang je ons gratis naaihandboek + naaiplanner in je inbox.',
		'Subscription is temporarily unavailable.' => 'Inschrijven is tijdelijk niet mogelijk.',
		'We could not send the confirmation email. Please try again later.' => 'We konden de bevestigingsmail niet versturen. Probeer het later opnieuw.',
	);
}

function sc_i18n_mail_nl() {
	return array(
		'Want every step illustrated? ' => 'Wil je elke stap geïllustreerd zien? ',
		'>Get the printable step-by-step tutorial</a>' => '>Ontvang de printbare stap-voor-stap handleiding</a>',
		'Here are your download links. Each ZIP holds one PDF per size. Open them on a computer, print page 1 at 100% (no scaling) and check the test square before printing the rest.' => 'Hier zijn je downloadlinks. Elk ZIP-bestand bevat één PDF per maat. Open ze op een computer, print pagina 1 op 100% (zonder schalen) en controleer het testvierkant voordat je de rest print.',
		'>Open the pattern page</a> for the size chart, materials and sewing steps.' => '>Open de patroonpagina</a> voor de maattabel, benodigdheden en naaistappen.',
		'You asked for this pattern on sewcraftlypatterns.com. Happy sewing! The SewCraftly Team' => 'Je hebt dit patroon aangevraagd op sewcraftlypatterns.com. Veel naaiplezier! Het SewCraftly-team',
		'>Your free gift</p>' => '>Je gratis cadeau</p>',
		'>Welcome to SewCraftly!</h1>' => '>Welkom bij SewCraftly!</h1>',
		'Thank you for joining us. Here is your free <strong>Sewist&rsquo;s Handbook + Sewing Planner</strong>: a printable guide with our size chart, fit fixes, fabric and yardage guides, machine settings, a sewing glossary and a complete sewing planner.' => 'Bedankt voor je inschrijving! Hier is je gratis <strong>naaihandboek + naaiplanner</strong> (in het Engels): een printbare gids met maattabel, pasvormtips, gidsen voor stoffen en stofverbruik, machine-instellingen, een naaiwoordenlijst en een complete naaiplanner.',
		'>Download my handbook (PDF)</a>' => '>Download mijn handboek (PDF)</a>',
		'Tip: print it in A4 or US Letter and keep the planner pages in a binder next to your sewing machine.' => 'Tip: print het op A4 en bewaar de plannerpagina’s in een map naast je naaimachine.',
		'>Ready for your next make?</p>' => '>Klaar voor je volgende naaiproject?</p>',
		'Browse all our free sewing patterns &rarr;' => 'Bekijk al onze gratis naaipatronen &rarr;',
		'You are receiving this email because you subscribed on sewcraftlypatterns.com. You can unsubscribe anytime with the link in our newsletters.' => 'Je ontvangt deze e-mail omdat je je hebt ingeschreven op sewcraftlypatterns.com. Je kunt je altijd uitschrijven via de link in onze nieuwsbrieven.',
	);
}

function sc_i18n_conf_nl() {
	return array(
		'sub'   => 'Bevestig je inschrijving bij SewCraftly',
		'eye'   => 'Nog maar één klik',
		'h'     => 'Bijna klaar!',
		'p'     => 'Bevestig je e-mailadres. Daarna sturen we je ons gratis naaihandboek + naaiplanner en elk nieuw gratis patroon.',
		'btn'   => 'Inschrijving bevestigen',
		'small' => 'Heb je je niet ingeschreven? Negeer deze e-mail dan gewoon: zonder bevestiging ontvang je niets van ons.',
	);
}

}
