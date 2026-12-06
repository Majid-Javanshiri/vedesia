<?php
/**
 * Site photographs: imported once from the source URLs in data/images.json into
 * uploads/formquell/, with WebP sizes generated on the server. Option fq_images maps key → sizes.
 */
defined( 'ABSPATH' ) || exit;

function fq_image_sizes() {
	return array( 900, 1600, 2400 );
}

/** Import (or re-import) all images. Returns [key => true|error message]. */
function fq_import_images( $force = false ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$src  = json_decode( (string) file_get_contents( FQ_DIR . 'data/images.json' ), true ); // phpcs:ignore
	$have = get_option( 'fq_images', array() );
	$up   = wp_upload_dir();
	$dir  = trailingslashit( $up['basedir'] ) . 'formquell/';
	$url  = trailingslashit( $up['baseurl'] ) . 'formquell/';
	wp_mkdir_p( $dir );
	$res = array();
	foreach ( (array) $src as $key => $from ) {
		if ( ! $force && ! empty( $have[ $key ] ) ) {
			$res[ $key ] = true;
			continue;
		}
		if ( 0 === strpos( $from, 'local:' ) ) { // file placed in uploads by the installer
			$local = trailingslashit( $up['basedir'] ) . substr( $from, 6 );
			if ( ! file_exists( $local ) ) {
				$res[ $key ] = 'missing ' . substr( $from, 6 );
				continue;
			}
			$tmp = wp_tempnam( $key );
			copy( $local, $tmp );
		} else {
			$tmp = download_url( $from, 60 );
		}
		if ( is_wp_error( $tmp ) ) {
			$res[ $key ] = $tmp->get_error_message();
			continue;
		}
		$sizes = array();
		foreach ( fq_image_sizes() as $w ) {
			$ed = wp_get_image_editor( $tmp );
			if ( is_wp_error( $ed ) ) {
				break;
			}
			$ed->resize( $w, null, false );
			$ed->set_quality( 80 );
			$mime  = wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ? 'image/webp' : 'image/jpeg';
			$ext   = 'image/webp' === $mime ? 'webp' : 'jpg';
			$saved = $ed->save( $dir . $key . '-' . $w . '.' . $ext, $mime );
			if ( ! is_wp_error( $saved ) ) {
				$sizes[ $w ] = $url . $key . '-' . $w . '.' . $ext;
			}
		}
		wp_delete_file( $tmp );
		if ( $sizes ) {
			$have[ $key ] = $sizes;
			$res[ $key ]  = true;
		} else {
			$res[ $key ] = 'no image editor';
		}
	}
	update_option( 'fq_images', $have, false );
	return $res;
}

/** Sizes of one image, or empty array. */
function fq_image( $key ) {
	$have = get_option( 'fq_images', array() );
	return isset( $have[ $key ] ) ? (array) $have[ $key ] : array();
}

/** First admin visit after activation imports the images. */
add_action( 'admin_init', function () {
	if ( get_option( 'fq_images_tried' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	update_option( 'fq_images_tried', 1, false );
	fq_import_images();
} );

add_action( 'admin_post_fq_import_images', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'fq_import_images' ) ) {
		wp_die( 'forbidden' );
	}
	$r = fq_import_images( true );
	set_transient( 'fq_import_result', $r, 120 );
	wp_safe_redirect( admin_url( 'admin.php?page=formquell' ) );
	exit;
} );
