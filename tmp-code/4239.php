/* SewCraftly – tutorial upsell in the "Your free … pattern" email (validated by the owner on 2026-12-14).
   Runs after snippet #985 (wp_mail priority 20): puts the paid tutorial offer right under the download
   buttons (tutorial image, 3 benefits, $4 button to the pattern's own Ko-fi product) and turns the old
   dark tutorial box at the end into a short P.S. If anything is not found, the email is left as it is. */
if ( ! defined( 'SC_TU_LOADED' ) ) {
define( 'SC_TU_LOADED', true );

function sc_tu_txt( $l ) {
	$t = array(
		'en' => array(
			'eye' => 'Need the full instructions?',
			'h'   => 'Sew it step by step, with pictures',
			'p'   => 'The free files are the pattern only. The illustrated tutorial walks you through every step of the %s.',
			'p0'  => 'The free files are the pattern only. The illustrated tutorial walks you through every step of this pattern.',
			'c'   => array( '<b>Illustrated diagrams</b> for every sewing step', '<b>A0 copy-shop file</b>: one big sheet, no taping', '<b>Video guides</b> + email help if you get stuck' ),
			'btn' => 'Get the illustrated tutorial',
			'sub' => 'Instant PDF download &middot; A4, US Letter &amp; A0 &middot; English',
			'ps'  => 'Stuck on a step? The %s shows it in pictures.',
			'psl' => 'illustrated tutorial',
		),
		'de' => array(
			'eye' => 'Die komplette Anleitung?',
			'h'   => 'Schritt für Schritt nähen, mit Bildern',
			'p'   => 'Die kostenlosen Dateien enthalten nur das Schnittmuster. Die illustrierte Anleitung zeigt dir jeden Schritt in Bildern.',
			'p0'  => 'Die kostenlosen Dateien enthalten nur das Schnittmuster. Die illustrierte Anleitung zeigt dir jeden Schritt in Bildern.',
			'c'   => array( '<b>Illustrierte Skizzen</b> für jeden Nähschritt', '<b>A0-Datei für den Copyshop</b>: ein großes Blatt, kein Kleben', '<b>Video-Anleitungen</b> + Hilfe per E-Mail' ),
			'btn' => 'Zur illustrierten Anleitung',
			'sub' => 'Sofort-Download als PDF &middot; A4, US Letter &amp; A0 &middot; auf Englisch (andere Sprachen auf Anfrage)',
			'ps'  => 'Du hängst bei einem Schritt fest? Die %s zeigt ihn dir in Bildern.',
			'psl' => 'illustrierte Anleitung',
		),
		'fr' => array(
			'eye' => 'Besoin des instructions complètes ?',
			'h'   => 'Couds pas à pas, en images',
			'p'   => 'Les fichiers gratuits contiennent seulement le patron. Le tutoriel illustré te montre chaque étape en images.',
			'p0'  => 'Les fichiers gratuits contiennent seulement le patron. Le tutoriel illustré te montre chaque étape en images.',
			'c'   => array( '<b>Schémas illustrés</b> pour chaque étape', '<b>Fichier A0 pour copy-shop</b> : une seule grande feuille, sans scotch', '<b>Vidéos</b> + aide par e-mail si tu bloques' ),
			'btn' => 'Voir le tutoriel illustré',
			'sub' => 'PDF à télécharger tout de suite &middot; A4, US Letter &amp; A0 &middot; en anglais (autres langues sur demande)',
			'ps'  => 'Bloqué(e) sur une étape ? Le %s te la montre en images.',
			'psl' => 'tutoriel illustré',
		),
		'nl' => array(
			'eye' => 'De volledige handleiding?',
			'h'   => 'Naai stap voor stap, met afbeeldingen',
			'p'   => 'De gratis bestanden bevatten alleen het patroon. De geïllustreerde handleiding laat je elke stap in beeld zien.',
			'p0'  => 'De gratis bestanden bevatten alleen het patroon. De geïllustreerde handleiding laat je elke stap in beeld zien.',
			'c'   => array( '<b>Geïllustreerde schetsen</b> voor elke naaistap', '<b>A0-bestand voor de copyshop</b>: één groot vel, niet plakken', '<b>Videogidsen</b> + hulp per e-mail' ),
			'btn' => 'Naar de geïllustreerde handleiding',
			'sub' => 'Direct pdf-download &middot; A4, US Letter &amp; A0 &middot; in het Engels (andere talen op aanvraag)',
			'ps'  => 'Kom je ergens niet uit? De %s laat het je in beeld zien.',
			'psl' => 'geïllustreerde handleiding',
		),
	);
	return isset( $t[ $l ] ) ? $t[ $l ] : $t['en'];
}

/* The tutorial image of the post (pp-tut-img block), or of its English version. */
function sc_tu_img( $pid ) {
	$ids = array( (int) $pid );
	if ( function_exists( 'pll_get_post' ) ) {
		$en = (int) pll_get_post( (int) $pid, 'en' );
		if ( $en ) {
			$ids[] = $en;
		}
	}
	foreach ( $ids as $id ) {
		$p = get_post( $id );
		if ( $p && preg_match( '#pp-tut-img[^>]*>\s*<img[^>]+src="([^"]+)"#i', $p->post_content, $m ) ) {
			return $m[1];
		}
	}
	return '';
}

/* The tutorial box. $k = Ko-fi link, already escaped. Also used by the weekly email (#4021). */
function sc_tu_box( $k, $img, $name, $l, $margin = '0 28px 24px' ) {
	$t = sc_tu_txt( $l );
	$p = $name ? sprintf( $t['p'], esc_html( $name ) ) : $t['p0'];
	$chk = '';
	foreach ( $t['c'] as $x ) {
		$chk .= '<tr><td valign="top" style="padding:0 8px 8px 0;color:#b0543a;font-weight:bold;font-size:14px">&#10003;</td>'
			. '<td valign="top" style="padding:0 0 8px;font-size:14px;line-height:1.45;color:#3d3733;text-align:left">' . $x . '</td></tr>';
	}
	$box = '<div class="sc-tu-box" style="margin:' . $margin . ';border:2px solid #ecd3c7;border-radius:16px;overflow:hidden;background:#fffaf7">'
		. '<div style="background:#b0543a;padding:9px 16px;text-align:center;font-size:11.5px;letter-spacing:.14em;text-transform:uppercase;color:#ffffff;font-weight:bold">' . $t['eye'] . '</div>'
		. '<div style="padding:20px 20px 4px;text-align:center">'
		. ( $img ? '<a href="' . $k . '"><img src="' . esc_url( $img ) . '" width="200" alt="' . esc_attr( $name ? $name . ' sewing tutorial PDF' : 'Sewing tutorial PDF' ) . '" style="display:inline-block;width:200px;max-width:70%;height:auto;border:0;border-radius:12px"></a>' : '' )
		. '<p style="margin:16px 0 6px;font-size:18px;line-height:1.3;font-weight:bold;color:#2b2522">' . $t['h'] . '</p>'
		. '<p style="margin:0 0 14px;font-size:14px;line-height:1.55;color:#4a423d">' . $p . '</p></div>'
		. '<table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto 6px">' . $chk . '</table>'
		. '<div style="padding:8px 20px 18px;text-align:center"><a href="' . $k . '" style="display:block;background:#b0543a;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;line-height:1.3;padding:14px 18px;border-radius:12px;border:2px solid #b0543a">' . $t['btn'] . ' &middot; $4 &rarr;</a>'
		. '<p style="margin:8px 0 0;font-size:12px;line-height:1.5;color:#8a807a">' . $t['sub'] . '</p></div></div>';
	return $box;
}

add_filter( 'wp_mail', function ( $args ) {
	$subject = isset( $args['subject'] ) ? (string) $args['subject'] : '';
	$body    = isset( $args['message'] ) ? (string) $args['message'] : '';
	if ( false === strpos( $subject, '(A4 + US Letter)' ) || false !== strpos( $body, 'sc-tu-box' ) ) {
		return $args;
	}
	/* Old dark tutorial box made by #985 (only there when the post has a Ko-fi link). */
	$start = strpos( $body, '<div style="box-sizing:border-box;max-width:560px;margin:16px auto 0;padding:24px;background:#2b2522' );
	if ( false === $start ) {
		return $args;
	}
	$end = strpos( $body, '</a></div>', $start );
	if ( false === $end ) {
		return $args;
	}
	$end += strlen( '</a></div>' );
	if ( ! preg_match( '#<a href="([^"]+)"#', substr( $body, $start, $end - $start ), $m ) ) {
		return $args;
	}
	$k = $m[1]; // already escaped by #985
	/* Insert point: right after the "Each ZIP holds one PDF per size." line under the download buttons. */
	$zip = strpos( $body, '<p style="margin:2px 0 22px;font-size:12.5px;color:#8a807a;text-align:center">' );
	if ( false === $zip || $zip > $start ) {
		return $args;
	}
	$after = strpos( $body, '</p></div>', $zip );
	if ( false === $after || $after > $start ) {
		return $args;
	}
	$after += strlen( '</p></div>' );

	$pid = isset( $GLOBALS['sc_cb_pid'] ) ? (int) $GLOBALS['sc_cb_pid'] : 0;
	$l   = 'en';
	if ( $pid && function_exists( 'pll_get_post_language' ) ) {
		$pl = (string) pll_get_post_language( $pid, 'slug' );
		if ( 'de' === $pl || 'fr' === $pl ) {
			$l = $pl;
		}
	}
	$name = '';
	if ( $pid && function_exists( 'sc_sp_data' ) ) {
		$d = sc_sp_data( $pid );
		if ( $d && ! empty( $d['name'] ) ) {
			$name = (string) $d['name'];
		}
	}
	$t   = sc_tu_txt( $l );
	$img = $pid ? sc_tu_img( $pid ) : '';

	$box = sc_tu_box( $k, $img, $name, $l );
	$ps = '<p style="box-sizing:border-box;max-width:560px;margin:16px auto 0;padding:0 8px;text-align:center;font-size:13px;line-height:1.55;color:#5c524c;font-family:Arial,Helvetica,sans-serif"><b>P.S.</b> '
		. sprintf( $t['ps'], '<a href="' . $k . '" style="color:#b0543a;font-weight:bold">' . $t['psl'] . '</a>' ) . '</p>';

	/* Replace the later part first, so the earlier insert point stays valid. */
	$body            = substr( $body, 0, $start ) . $ps . substr( $body, $end );
	$body            = substr( $body, 0, $after ) . $box . substr( $body, $after );
	/* Gmail dark mode: the dark number circles (1-2-3) of the print tips from #985 vanish, use the terracotta colour. */
	$body            = str_replace( 'border-radius:50%;background:#2b2522;color:#ffffff', 'border-radius:50%;background:#b0543a;color:#ffffff', $body );
	$args['message'] = $body;
	return $args;
}, 21 );

/* All site emails: the logo on a white card, so it stays readable in Gmail dark mode (the dark "Sew" vanished). */
add_filter( 'wp_mail', function ( $args ) {
	if ( empty( $args['message'] ) || ! defined( 'SC_CB_LOGO' ) ) {
		return $args;
	}
	$old = 'src="' . SC_CB_LOGO . '" width="190" alt="SewCraftly" style="display:inline-block;width:190px;';
	if ( false !== strpos( (string) $args['message'], $old ) ) {
		$args['message'] = str_replace( $old, 'src="https://sewcraftlypatterns.com/wp-content/uploads/2026/12/sewcraftly-email-logo-card.png" width="217" alt="SewCraftly" style="display:inline-block;width:217px;', (string) $args['message'] );
	}
	return $args;
}, 22 );
}
