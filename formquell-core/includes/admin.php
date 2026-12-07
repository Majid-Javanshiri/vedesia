<?php
/**
 * Admin: overview, settings, page texts.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_menu_page( 'FORMQUELL', 'FORMQUELL', 'manage_options', 'formquell', 'fq_page_overview', 'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path d="M47 6.5a43.5 43.5 0 0 0 0 87" fill="none" stroke="black" stroke-width="6.5"/><path d="M53 3.25a46.75 46.75 0 0 1 0 93.5z"/></svg>' ), 3 );
	add_submenu_page( 'formquell', 'Übersicht', 'Übersicht', 'manage_options', 'formquell', 'fq_page_overview' );
	add_submenu_page( 'formquell', 'Einstellungen', 'Einstellungen', 'manage_options', 'formquell-settings', 'fq_page_settings' );
	add_submenu_page( 'formquell', 'Seiteninhalte', 'Seiteninhalte', 'manage_options', 'formquell-content', 'fq_page_content' );
} );

function fq_page_overview() {
	$missing = fq_missing();
	$langs   = fq_languages();
	echo '<div class="wrap"><h1>FORMQUELL</h1>';
	echo '<p>Die Website wird vom Theme „FORMQUELL“ ausgegeben. Texte, Rechtsangaben und Partnerstatus werden hier verwaltet.</p>';
	echo '<h2>Status</h2><table class="widefat striped" style="max-width:760px"><tbody>';
	echo '<tr><th>Suchmaschinen</th><td>' . ( fq_setting( 'noindex' ) ? '<strong>ausgeschlossen (noindex)</strong>' : 'zugelassen' ) . '</td></tr>';
	echo '<tr><th>Anbieter (öffentlich)</th><td>' . ( fq_operator() ? esc_html( fq_operator() ) : '<em>nicht eingetragen – Impressum nennt keinen Anbieter</em>' ) . '</td></tr>';
	echo '<tr><th>Deutsche Gesellschaft (Entwurf)</th><td>' . ( trim( (string) fq_setting( 'company_name' ) ) ? esc_html( fq_company( 'de' ) ) . ' – <em>nicht öffentlich</em>' : '<em>Name und Rechtsform noch offen</em>' ) . '</td></tr>';
	echo '<tr><th>Lizenzpartner</th><td>' . ( fq_partner_public() ? 'öffentlich sichtbar' : 'nicht öffentlich (Vertrag nicht als unterzeichnet und freigegeben bestätigt)' ) . '</td></tr>';
	if ( '' !== trim( (string) fq_setting( 'draft_street' ) ) ) {
		echo '<tr><th>Anschrift (Entwurf)</th><td>' . esc_html( fq_setting( 'draft_street' ) . ', ' . fq_setting( 'draft_postcode_city' ) ) . ' – <em>nicht veröffentlicht, nicht bestätigt</em><br><small>' . esc_html( fq_setting( 'draft_note' ) ) . '</small></td></tr>';
	}
	echo '<tr><th>Anfragen</th><td>' . (int) wp_count_posts( 'fq_enquiry' )->private . ' – <a href="' . esc_url( admin_url( 'edit.php?post_type=fq_enquiry' ) ) . '">ansehen</a></td></tr>';
	echo '</tbody></table>';
	if ( function_exists( 'fqt_url' ) ) :
	echo '<h2>Entwurfsvorschau (nur für angemeldete Administratoren)</h2><p>';
	foreach ( array( 'imprint' => 'Impressum', 'privacy' => 'Datenschutz', 'partners' => 'Partner / Erklärung zur Zusammenarbeit' ) as $pg => $label ) {
		foreach ( array( 'de', 'en', 'fa' ) as $l ) {
			if ( 'fa' === $l && ! fq_setting( 'fa_preview' ) ) {
				continue;
			}
			echo '<a class="button" target="_blank" href="' . esc_url( add_query_arg( 'entwurf', '1', fqt_url( $pg, $l ) ) ) . '">' . esc_html( $label . ' ' . strtoupper( $l ) ) . '</a> ';
		}
	}
	echo '</p>';
	endif;
	echo '<h2>Noch offen vor der Veröffentlichung</h2>';
	if ( $missing ) {
		echo '<ul style="list-style:disc;padding-inline-start:20px">';
		foreach ( $missing as $m ) {
			echo '<li>' . esc_html( $m ) . '</li>';
		}
		echo '</ul>';
	} else {
		echo '<p>Alle Pflichtangaben sind eingetragen.</p>';
	}
	echo '<p>Hinweis: Impressum und Datenschutzerklärung vor der Freigabe für Suchmaschinen rechtlich prüfen lassen.</p>';
	echo '<h2>Bilder</h2>';
	$r = get_transient( 'fq_import_result' );
	if ( $r ) {
		delete_transient( 'fq_import_result' );
		foreach ( $r as $k => $v ) {
			echo '<p>' . esc_html( $k ) . ': ' . esc_html( true === $v ? 'importiert' : $v ) . '</p>';
		}
	}
	$keys = array_keys( (array) json_decode( (string) file_get_contents( FQ_DIR . 'data/images.json' ), true ) );
	echo '<p>';
	foreach ( $keys as $k ) {
		echo esc_html( $k ) . ': ' . ( fq_image( $k ) ? '✓' : '—' ) . '&nbsp;&nbsp; ';
	}
	echo '</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="fq_import_images">';
	wp_nonce_field( 'fq_import_images' );
	echo '<button class="button">Bilder neu importieren</button></form>';
	echo '<h2>Website</h2><p>';
	foreach ( $langs as $l => $n ) {
		echo '<a class="button" href="' . esc_url( home_url( '/' . $l . '/' ) ) . '" target="_blank">' . esc_html( $n ) . '</a> ';
	}
	echo '</p></div>';
}

function fq_page_settings() {
	$fields = fq_setting_fields();
	if ( isset( $_POST['fq_settings_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['fq_settings_nonce'] ), 'fq_settings' ) ) {
		$in  = isset( $_POST['fq'] ) ? (array) wp_unslash( $_POST['fq'] ) : array(); // phpcs:ignore -- sanitised per field below
		$out = array();
		foreach ( $fields as $k => $f ) {
			$v = isset( $in[ $k ] ) ? $in[ $k ] : '';
			if ( 'checkbox' === $f[1] ) {
				$v = $v ? '1' : '';
			} elseif ( 0 === strpos( $f[1], 'textarea' ) ) {
				$v = in_array( $k, array( 'privacy_de', 'privacy_en' ), true ) ? wp_kses_post( $v ) : sanitize_textarea_field( $v );
			} else {
				$v = sanitize_text_field( $v );
			}
			$out[ $k ] = $v;
		}
		update_option( 'fq_settings', $out, false );
		echo '<div class="notice notice-success"><p>Gespeichert.</p></div>';
	}
	echo '<div class="wrap"><h1>Einstellungen</h1><form method="post">';
	wp_nonce_field( 'fq_settings', 'fq_settings_nonce' );
	foreach ( fq_setting_groups() as $g => $title ) {
		echo '<h2>' . esc_html( $title ) . '</h2><table class="form-table" role="presentation"><tbody>';
		foreach ( $fields as $k => $f ) {
			if ( $f[4] !== $g ) {
				continue;
			}
			$v  = fq_setting( $k );
			$id = 'fq_' . $k;
			echo '<tr><th><label for="' . esc_attr( $id ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
			if ( 'checkbox' === $f[1] ) {
				echo '<label><input type="checkbox" id="' . esc_attr( $id ) . '" name="fq[' . esc_attr( $k ) . ']" value="1"' . checked( (bool) $v, true, false ) . '> aktiv</label>';
			} elseif ( 0 === strpos( $f[1], 'select:' ) ) {
				echo '<select id="' . esc_attr( $id ) . '" name="fq[' . esc_attr( $k ) . ']">';
				foreach ( explode( '|', substr( $f[1], 7 ) ) as $opt ) {
					list( $ov, $ol ) = explode( '=', $opt, 2 );
					echo '<option value="' . esc_attr( $ov ) . '"' . selected( $v, $ov, false ) . '>' . esc_html( $ol ) . '</option>';
				}
				echo '</select>';
			} elseif ( 0 === strpos( $f[1], 'textarea' ) ) {
				$rows = 'textarea-lg' === $f[1] ? 10 : 3;
				echo '<textarea class="large-text" rows="' . (int) $rows . '" id="' . esc_attr( $id ) . '" name="fq[' . esc_attr( $k ) . ']">' . esc_textarea( (string) $v ) . '</textarea>';
			} else {
				echo '<input class="regular-text" type="text" id="' . esc_attr( $id ) . '" name="fq[' . esc_attr( $k ) . ']" value="' . esc_attr( (string) $v ) . '">';
			}
			if ( $f[3] ) {
				echo '<p class="description">' . esc_html( $f[3] ) . '</p>';
			}
			echo '</td></tr>';
		}
		echo '</tbody></table>';
	}
	submit_button( 'Speichern' );
	echo '</form></div>';
}

function fq_page_content() {
	$d     = fq_defaults();
	$pages = array_keys( $d['pages'] );
	$page  = isset( $_GET['p'] ) ? sanitize_key( $_GET['p'] ) : 'home'; // phpcs:ignore
	$lang  = isset( $_GET['l'] ) && 'en' === $_GET['l'] ? 'en' : 'de'; // phpcs:ignore
	$is_ui = 'ui' === $page;
	if ( ! $is_ui && ! in_array( $page, $pages, true ) ) {
		$page = 'home';
	}
	$keys = $is_ui ? $d['ui'][ $lang ] : $d['pages'][ $page ][ $lang ];
	$o    = fq_overrides();

	if ( isset( $_POST['fq_content_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['fq_content_nonce'] ), 'fq_content' ) ) {
		$in = isset( $_POST['fqc'] ) ? (array) wp_unslash( $_POST['fqc'] ) : array(); // phpcs:ignore
		foreach ( $keys as $k => $def ) {
			$v = isset( $in[ $k ] ) ? sanitize_textarea_field( $in[ $k ] ) : '';
			$v = ( trim( $v ) === trim( (string) $def ) ) ? '' : $v; // unchanged → keep following the default
			if ( $is_ui ) {
				$o['ui'][ $lang ][ $k ] = $v;
			} else {
				$o['pages'][ $page ][ $lang ][ $k ] = $v;
			}
		}
		update_option( 'fq_content', $o, false );
		echo '<div class="notice notice-success"><p>Gespeichert.</p></div>';
	}

	$names = array( 'home' => 'Start', 'licensing' => 'Lizenzmodell', 'standard' => 'Standard & Qualität', 'partners' => 'Partner', 'company' => 'Unternehmen', 'contact' => 'Kontakt', 'ui' => 'Oberfläche & Formular' );
	echo '<div class="wrap"><h1>Seiteninhalte</h1><p>Leere Felder verwenden den Standardtext. Listen: eine Zeile je Eintrag, Titel und Text getrennt durch <code>::</code>.</p><p>';
	foreach ( $names as $p => $n ) {
		$cls = $p === $page ? 'button button-primary' : 'button';
		echo '<a class="' . esc_attr( $cls ) . '" href="' . esc_url( admin_url( 'admin.php?page=formquell-content&p=' . $p . '&l=' . $lang ) ) . '">' . esc_html( $n ) . '</a> ';
	}
	echo '</p><p>';
	foreach ( fq_languages() as $l => $n ) {
		$cls = $l === $lang ? 'button button-primary' : 'button';
		echo '<a class="' . esc_attr( $cls ) . '" href="' . esc_url( admin_url( 'admin.php?page=formquell-content&p=' . $page . '&l=' . $l ) ) . '">' . esc_html( $n ) . '</a> ';
	}
	echo '</p><form method="post">';
	wp_nonce_field( 'fq_content', 'fq_content_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( $keys as $k => $def ) {
		$cur  = $is_ui ? ( $o['ui'][ $lang ][ $k ] ?? '' ) : ( $o['pages'][ $page ][ $lang ][ $k ] ?? '' );
		$val  = '' !== trim( (string) $cur ) ? $cur : $def;
		$rows = max( 2, min( 12, substr_count( (string) $def, "\n" ) + 2, (int) ceil( mb_strlen( (string) $def ) / 90 ) + 1 ) );
		echo '<tr><th><code>' . esc_html( $k ) . '</code></th><td><textarea class="large-text" rows="' . (int) $rows . '" name="fqc[' . esc_attr( $k ) . ']">' . esc_textarea( (string) $val ) . '</textarea></td></tr>';
	}
	echo '</tbody></table>';
	submit_button( 'Speichern' );
	echo '</form></div>';
}
