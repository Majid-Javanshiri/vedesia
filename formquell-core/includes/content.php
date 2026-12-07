<?php
/**
 * Page texts and interface strings.
 * Defaults live in data/content.json; anything edited in the admin is stored in the
 * option fq_content and wins over the default. Empty edits fall back to the default.
 */
defined( 'ABSPATH' ) || exit;

function fq_languages() {
	return array( 'de' => 'Deutsch', 'en' => 'English' );
}

function fq_defaults() {
	static $d = null;
	if ( null === $d ) {
		$d = json_decode( (string) file_get_contents( FQ_DIR . 'data/content.json' ), true ); // phpcs:ignore -- local file
		if ( ! is_array( $d ) ) {
			$d = array( 'ui' => array(), 'pages' => array() );
		}
	}
	return $d;
}

function fq_overrides() {
	$o = get_option( 'fq_content', array() );
	return is_array( $o ) ? $o : array();
}

/** Page text. $page = home|licensing|…, falls back to German, then to ''. */
function fq_text( $page, $key, $lang ) {
	$o = fq_overrides();
	if ( isset( $o['pages'][ $page ][ $lang ][ $key ] ) && '' !== trim( (string) $o['pages'][ $page ][ $lang ][ $key ] ) ) {
		return (string) $o['pages'][ $page ][ $lang ][ $key ];
	}
	$d = fq_defaults();
	if ( isset( $d['pages'][ $page ][ $lang ][ $key ] ) ) {
		return (string) $d['pages'][ $page ][ $lang ][ $key ];
	}
	return isset( $d['pages'][ $page ]['de'][ $key ] ) ? (string) $d['pages'][ $page ]['de'][ $key ] : '';
}

/** Interface string. */
function fq_ui( $key, $lang ) {
	$o = fq_overrides();
	if ( isset( $o['ui'][ $lang ][ $key ] ) && '' !== trim( (string) $o['ui'][ $lang ][ $key ] ) ) {
		return (string) $o['ui'][ $lang ][ $key ];
	}
	$d = fq_defaults();
	return isset( $d['ui'][ $lang ][ $key ] ) ? (string) $d['ui'][ $lang ][ $key ] : $key;
}

/** "Title :: text" lines → array of [title, text]. */
function fq_pairs( $text ) {
	$out = array();
	foreach ( preg_split( '/\R/u', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$p     = array_map( 'trim', explode( '::', $line, 2 ) );
		$out[] = array( $p[0], isset( $p[1] ) ? $p[1] : '' );
	}
	return $out;
}

/** Plain lines → array. */
function fq_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/u', (string) $text ) ) ) );
}
