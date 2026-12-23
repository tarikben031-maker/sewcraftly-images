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
		$D = @@DATA@@;
	}
	return isset( $D[ $l ][ $k ] ) ? $D[ $l ][ $k ] : null;
}

function sc_ix_tips( $l ) {
	$T = array(
@@TIPS@@	);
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
		echo '<style id="sc-ix-css">@@CSS@@</style>';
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
@@LAB@@	);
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
