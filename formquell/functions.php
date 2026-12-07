<?php
/**
 * FORMQUELL theme: renders the public site from the FORMQUELL Core plugin's content.
 * Routes: /de/… and /en/…; WordPress is used as the content backend only.
 */
defined( 'ABSPATH' ) || exit;

define( 'FQT_VERSION', '1.0.0' );
define( 'FQT_DIR', get_template_directory() );
define( 'FQT_URI', get_template_directory_uri() );

require_once FQT_DIR . '/inc/helpers.php';
require_once FQT_DIR . '/inc/logo.php';
require_once FQT_DIR . '/inc/drawing.php';

/** Page keys and their slugs per language. */
function fqt_routes() {
	return array(
		'home' => array( 'de' => '', 'en' => '', 'fa' => '' ),
		'licensing' => array( 'de' => 'lizenzmodell', 'en' => 'licensing', 'fa' => 'licensing' ),
		'standard' => array( 'de' => 'standard', 'en' => 'standard', 'fa' => 'standard' ),
		'partners' => array( 'de' => 'partner', 'en' => 'partners', 'fa' => 'partners' ),
		'company' => array( 'de' => 'unternehmen', 'en' => 'company', 'fa' => 'company' ),
		'contact' => array( 'de' => 'kontakt', 'en' => 'contact', 'fa' => 'contact' ),
		'imprint' => array( 'de' => 'impressum', 'en' => 'legal-notice', 'fa' => 'legal-notice' ),
		'privacy' => array( 'de' => 'datenschutz', 'en' => 'privacy', 'fa' => 'privacy' ),
	);
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_action( 'wp_head', 'rel_canonical' );
	remove_action( 'wp_head', 'wp_resource_hints', 2 );
} );
add_filter( 'wp_sitemaps_enabled', '__return_false' );

add_action( 'wp_enqueue_scripts', function () {
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles', 'core-block-supports' ) as $h ) {
		wp_dequeue_style( $h );
	}
	wp_enqueue_style( 'fq', FQT_URI . '/assets/site.css', array(), FQT_VERSION );
	wp_enqueue_script( 'fq', FQT_URI . '/assets/site.js', array(), FQT_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
}, 100 );

/** Resolve the request into a route and render it. Runs before canonical redirects. */
add_action( 'template_redirect', 'fqt_route', 0 );
function fqt_route() {
	if ( is_admin() || ! function_exists( 'fq_text' ) ) {
		return;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ), '/' ); // phpcs:ignore
	$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $home && 0 === strpos( $path, $home ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}
	if ( 'sitemap.xml' === $path ) {
		fqt_sitemap();
		exit;
	}
	if ( '' === $path ) { // language choice by browser, German by default
		$al = isset( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ) ) : '';
		$to = ( 0 === strpos( $al, 'de' ) || false === strpos( $al, 'en' ) ) ? 'de' : 'en';
		if ( preg_match( '/^(de|en)/', $al, $m ) ) {
			$to = $m[1];
		}
		wp_safe_redirect( home_url( '/' . $to . '/' ), 302 );
		exit;
	}
	$seg = explode( '/', $path );
	$langs = array( 'de', 'en' );
	if ( fq_setting( 'fa_preview' ) ) {
		$langs[] = 'fa'; // internal Persian reading version, not linked anywhere
	}
	if ( ! in_array( $seg[0], $langs, true ) ) {
		return; // leave anything else (wp-login, feeds, …) to WordPress
	}
	$lang = $seg[0];
	$slug = isset( $seg[1] ) ? $seg[1] : '';
	$page = '404';
	if ( count( $seg ) <= 2 ) {
		foreach ( fqt_routes() as $key => $slugs ) {
			if ( $slugs[ $lang ] === $slug ) {
				$page = $key;
				break;
			}
		}
	}
	if ( 'partners' === $page && false ) {
		$page = '404';
	}
	$GLOBALS['fqt'] = array( 'page' => $page, 'lang' => $lang );
	status_header( '404' === $page ? 404 : 200 );
	nocache_headers();
	header( 'Content-Language: ' . $lang );
	include FQT_DIR . '/parts/header.php';
	include FQT_DIR . '/pages/' . $page . '.php';
	include FQT_DIR . '/parts/footer.php';
	exit;
}

function fqt_sitemap() {
	header( 'Content-Type: application/xml; charset=utf-8' );
	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
	foreach ( array_keys( fqt_routes() ) as $key ) {
		foreach ( array( 'de', 'en' ) as $l ) {
			echo '<url><loc>' . esc_url( fqt_url( $key, $l ) ) . '</loc>';
			foreach ( array( 'de', 'en' ) as $a ) {
				echo '<xhtml:link rel="alternate" hreflang="' . esc_attr( $a ) . '" href="' . esc_url( fqt_url( $key, $a ) ) . '"/>';
			}
			echo "</url>\n";
		}
	}
	echo '</urlset>';
}

/** Title for the <title> tag. */
add_filter( 'pre_get_document_title', function ( $t ) {
	if ( empty( $GLOBALS['fqt'] ) ) {
		return $t;
	}
	return fqt_meta( 'title' );
} );
