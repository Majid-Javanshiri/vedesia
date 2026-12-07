<?php
defined( 'ABSPATH' ) || exit;

function fqt_lang() {
	return isset( $GLOBALS['fqt']['lang'] ) ? $GLOBALS['fqt']['lang'] : 'de';
}
function fqt_page() {
	return isset( $GLOBALS['fqt']['page'] ) ? $GLOBALS['fqt']['page'] : 'home';
}

/** URL of a page in a language. */
function fqt_url( $key, $lang = null, $hash = '' ) {
	$lang   = $lang ? $lang : fqt_lang();
	$routes = fqt_routes();
	$slug   = isset( $routes[ $key ][ $lang ] ) ? $routes[ $key ][ $lang ] : '';
	return home_url( '/' . $lang . '/' . ( '' !== $slug ? $slug . '/' : '' ) ) . $hash;
}

/** Page text of the current page (or another page). */
function fqt_t( $key, $page = null ) {
	$text = fq_text( $page ? $page : fqt_page(), $key, fqt_lang() );
	return str_replace( '{company}', 'FORMQUELL', $text );
}
function fqt_e( $key, $page = null ) {
	echo esc_html( fqt_t( $key, $page ) );
}
function fqt_ui( $key ) {
	return fq_ui( $key, fqt_lang() );
}
function fqt_uie( $key ) {
	echo esc_html( fqt_ui( $key ) );
}

/** Title / description for the head. */
function fqt_meta( $what ) {
	$page = fqt_page();
	$lang = fqt_lang();
	if ( in_array( $page, array( 'imprint', 'privacy', '404' ), true ) ) {
		$map = array( 'imprint' => 'nav.imprint', 'privacy' => 'nav.privacy', '404' => '404.title' );
		return 'title' === $what ? fq_ui( $map[ $page ], $lang ) . ' – FORMQUELL' : fq_ui( 'footer.claim', $lang );
	}
	return fq_text( $page, 'title' === $what ? 'meta_title' : 'meta_desc', $lang );
}

/** Section kicker in mono with index number. */
function fqt_kicker( $text, $num = '' ) {
	echo '<p class="kicker">' . ( $num ? '<span class="kicker-num">' . esc_html( $num ) . '</span>' : '' ) . esc_html( $text ) . '</p>';
}

/** Page head for inner pages. */
function fqt_page_head( $kicker, $title, $lead = '' ) {
	echo '<header class="page-head wrap"><div class="page-head-inner">';
	fqt_kicker( $kicker );
	echo '<h1 class="h1 reveal">' . esc_html( $title ) . '</h1>';
	if ( $lead ) {
		echo '<p class="lead reveal">' . esc_html( $lead ) . '</p>';
	}
	echo '</div></header>';
}

/** Numbered definition rows from "Title :: text" pairs. */
function fqt_rows( $pairs, $class = '' ) {
	echo '<ol class="rows ' . esc_attr( $class ) . '">';
	foreach ( $pairs as $i => $p ) {
		echo '<li class="row reveal"><span class="row-num">' . esc_html( sprintf( '%02d', $i + 1 ) ) . '</span><h3 class="row-title">' . esc_html( $p[0] ) . '</h3><p class="row-text">' . esc_html( $p[1] ) . '</p></li>';
	}
	echo '</ol>';
}

/** Arrow icon. */
function fqt_arrow() {
	return '<svg class="arr" viewBox="0 0 20 20" aria-hidden="true"><path d="M3 10h13M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>';
}

/** Line glyphs for the three building blocks: standard (calliper), technology (kiln section), brand (backstamp). */
function fqt_glyph( $i ) {
	$g = array(
		'<path d="M8 10h48M8 10v14M56 10v14M14 10v6M20 10v4M26 10v6M32 10v4M38 10v6M44 10v4M50 10v6"/><path d="M8 40h20v14H8zM36 40h20v14H36z"/><path d="M28 47h8"/>',
		'<path d="M12 54V26a20 20 0 0 1 40 0v28z"/><path d="M8 54h48"/><path d="M22 54V34h20v20"/><path d="M27 44c2-3 4-3 5 0s3 3 5 0"/>',
		'<circle cx="32" cy="32" r="22"/><circle cx="32" cy="32" r="15"/><path d="M30 22a10 10 0 0 0 0 20" /><path d="M34 21a11 11 0 0 1 0 22z" fill="currentColor"/>',
	);
	return '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round">' . ( isset( $g[ $i ] ) ? $g[ $i ] : '' ) . '</svg>';
}

/** Licensed partner card (only called when the partner is public). */
function fqt_partner_card() {
	$lang  = fqt_lang();
	$url   = trim( (string) fq_setting( 'partner_url' ) );
	$name  = (string) fq_setting( 'partner_name' );
	$ctry  = (string) fq_setting( 'partner_country_' . $lang );
	$scope = (string) fq_setting( 'partner_scope_' . $lang );
	echo '<article class="partner reveal"><div class="partner-meta"><p class="mono partner-tag">' . esc_html( fqt_ui( 'partner.licensed' ) ) . ( $ctry ? ' · ' . esc_html( $ctry ) : '' ) . '</p>';
	echo '<h3 class="h3 partner-name">' . esc_html( $name ) . '</h3>';
	if ( $scope ) {
		echo '<p>' . esc_html( $scope ) . '</p>';
	}
	echo '</div>';
	if ( $url ) {
		echo '<a class="btn btn-line" href="' . esc_url( $url ) . '" rel="noopener" target="_blank">' . esc_html( fqt_ui( 'partner.visit' ) ) . fqt_arrow() . '</a>'; // phpcs:ignore
	}
	echo '</article>';
}

/** Site photograph from the plugin's image store; nothing is printed if it was not imported. */
function fqt_photo( $key, $alt, $class = '', $sizes = '100vw' ) {
	$set = function_exists( 'fq_image' ) ? fq_image( $key ) : array();
	if ( ! $set ) {
		return;
	}
	ksort( $set );
	$srcset = array();
	foreach ( $set as $w => $u ) {
		$srcset[] = esc_url( $u ) . ' ' . (int) $w . 'w';
	}
	$mid = isset( $set[1600] ) ? $set[1600] : end( $set );
	echo '<figure class="photo ' . esc_attr( $class ) . '"><img src="' . esc_url( $mid ) . '" srcset="' . esc_attr( implode( ', ', $srcset ) ) . '" sizes="' . esc_attr( $sizes ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" decoding="async" width="1600" height="893">';
	echo '<figcaption class="photo-label">' . esc_html( 'de' === fqt_lang() ? 'Symbolbild' : 'Illustrative image' ) . '</figcaption></figure>';
}

/** Cooperation statement (Annex 5 wording) with the legal names filled in; gaps are marked in drafts. */
function fqt_coop_statement( $draft = false ) {
	$lang = fqt_lang();
	$ph   = array(
		'de' => array( '[Rechtlicher Name von Millennium]', '[rechtlicher Name der Lizenzgeberin]' ),
		'en' => array( '[Legal name of Millennium]', '[legal name of Licensor]' ),
		'fa' => array( '[نام حقوقی Millennium]', '[نام حقوقی شرکت لیسانس‌دهنده]' ),
	);
	$ph   = isset( $ph[ $lang ] ) ? $ph[ $lang ] : $ph['en'];
	$fill = function ( $v, $p ) use ( $draft ) {
		$v = trim( (string) $v );
		if ( '' !== $v ) {
			return esc_html( $v );
		}
		return $draft ? '<span class="draft-gap">' . esc_html( $p ) . '</span>' : '';
	};
	$text = esc_html( fqt_t( 'coop_text' ) );
	return strtr( $text, array(
		'{licensee}' => $fill( fq_setting( 'partner_name' ), $ph[0] ),
		'{licensor}' => $fill( fq_setting( 'licensor_name' ), $ph[1] ),
	) );
}

/** Name as shown on the current public legal pages (unchanged until confirmed operator details replace them). */
function fqt_legacy_company( $lang ) {
	$name = trim( (string) fq_setting( 'company_name' ) );
	return '' === $name ? '' : $name . ' ' . fq_ui( 'status.in_registration', $lang );
}
