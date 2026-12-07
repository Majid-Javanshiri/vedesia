<?php
/**
 * Licence and contact enquiries: stored as private posts, mailed to the recipient.
 */
defined( 'ABSPATH' ) || exit;

function fq_enquiry_kinds() {
	return array( 'manufacturer', 'brand', 'technology', 'other' );
}

add_action( 'init', 'fq_register_enquiry_type' );
function fq_register_enquiry_type() {
	register_post_type(
		'fq_enquiry',
		array(
			'labels'          => array(
				'name'          => 'Anfragen',
				'singular_name' => 'Anfrage',
				'menu_name'     => 'Anfragen',
				'edit_item'     => 'Anfrage ansehen',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'formquell',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}

add_action( 'rest_api_init', function () {
	register_rest_route(
		'formquell/v1',
		'/enquiry',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => 'fq_handle_enquiry',
		)
	);
} );

function fq_handle_enquiry( WP_REST_Request $r ) {
	$lang = in_array( $r->get_param( 'lang' ), array( 'en', 'fa' ), true ) ? $r->get_param( 'lang' ) : 'de';
	if ( '' !== (string) $r->get_param( 'website' ) ) { // honeypot
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}
	$nonce = (string) $r->get_header( 'x_wp_nonce' );
	if ( ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_REST_Response( array( 'ok' => false, 'error' => 'nonce' ), 403 );
	}
	// simple rate limit per IP: 5 per 10 minutes
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'fq_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		return new WP_REST_Response( array( 'ok' => false, 'error' => 'rate' ), 429 );
	}

	$f = array(
		'kind'    => sanitize_key( (string) $r->get_param( 'kind' ) ),
		'company' => sanitize_text_field( (string) $r->get_param( 'company' ) ),
		'name'    => sanitize_text_field( (string) $r->get_param( 'name' ) ),
		'email'   => sanitize_email( (string) $r->get_param( 'email' ) ),
		'country' => sanitize_text_field( (string) $r->get_param( 'country' ) ),
		'message' => sanitize_textarea_field( (string) $r->get_param( 'message' ) ),
		'consent' => (bool) $r->get_param( 'consent' ),
	);
	$errors = array();
	if ( ! in_array( $f['kind'], fq_enquiry_kinds(), true ) ) {
		$f['kind'] = 'other';
	}
	foreach ( array( 'company', 'name', 'message' ) as $k ) {
		if ( '' === $f[ $k ] ) {
			$errors[ $k ] = 'required';
		}
	}
	if ( ! is_email( $f['email'] ) ) {
		$errors['email'] = 'email';
	}
	if ( ! $f['consent'] ) {
		$errors['consent'] = 'required';
	}
	if ( mb_strlen( $f['message'] ) > 5000 ) {
		$f['message'] = mb_substr( $f['message'], 0, 5000 );
	}
	if ( $errors ) {
		return new WP_REST_Response( array( 'ok' => false, 'errors' => $errors ), 422 );
	}
	set_transient( $key, $n + 1, 10 * MINUTE_IN_SECONDS );

	$kind_label = fq_ui( 'form.kind.' . $f['kind'], 'de' );
	$id         = wp_insert_post(
		array(
			'post_type'   => 'fq_enquiry',
			'post_status' => 'private',
			'post_title'  => $kind_label . ' – ' . $f['company'],
		)
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return new WP_REST_Response( array( 'ok' => false, 'error' => 'save' ), 500 );
	}
	foreach ( $f as $k => $v ) {
		update_post_meta( $id, '_fq_' . $k, $v );
	}
	update_post_meta( $id, '_fq_lang', $lang );
	update_post_meta( $id, '_fq_consent_at', current_time( 'mysql' ) );

	$to   = fq_setting( 'notify_email' );
	$to   = is_email( $to ) ? $to : get_option( 'admin_email' );
	$body = "Neue Anfrage über formquell.com\n\n"
		. 'Art: ' . $kind_label . "\n"
		. 'Unternehmen: ' . $f['company'] . "\n"
		. 'Name: ' . $f['name'] . "\n"
		. 'E-Mail: ' . $f['email'] . "\n"
		. 'Land: ' . $f['country'] . "\n"
		. 'Sprache: ' . strtoupper( $lang ) . "\n\n"
		. $f['message'] . "\n\n"
		. 'Im Backend: ' . admin_url( 'post.php?post=' . $id . '&action=edit' ) . "\n";
	$sent = wp_mail( $to, '[FORMQUELL] ' . $kind_label . ' – ' . $f['company'], $body, array( 'Reply-To: ' . $f['name'] . ' <' . $f['email'] . '>' ) );
	update_post_meta( $id, '_fq_mailed', $sent ? 1 : 0 );

	return new WP_REST_Response( array( 'ok' => true, 'id' => $id ), 200 );
}

/** Read-only view of an enquiry in the admin. */
add_action( 'add_meta_boxes_fq_enquiry', function () {
	add_meta_box( 'fq_enquiry_view', 'Anfrage', function ( $post ) {
		$rows = array(
			'Art'         => fq_ui( 'form.kind.' . get_post_meta( $post->ID, '_fq_kind', true ), 'de' ),
			'Unternehmen' => get_post_meta( $post->ID, '_fq_company', true ),
			'Name'        => get_post_meta( $post->ID, '_fq_name', true ),
			'E-Mail'      => get_post_meta( $post->ID, '_fq_email', true ),
			'Land'        => get_post_meta( $post->ID, '_fq_country', true ),
			'Sprache'     => strtoupper( (string) get_post_meta( $post->ID, '_fq_lang', true ) ),
			'Einwilligung'=> get_post_meta( $post->ID, '_fq_consent_at', true ),
			'E-Mail versandt' => get_post_meta( $post->ID, '_fq_mailed', true ) ? 'ja' : 'nein – bitte E-Mail-Versand des Servers prüfen',
		);
		echo '<table class="widefat striped"><tbody>';
		foreach ( $rows as $k => $v ) {
			echo '<tr><th style="width:180px">' . esc_html( $k ) . '</th><td>' . esc_html( (string) $v ) . '</td></tr>';
		}
		echo '</tbody></table><h3>Nachricht</h3><p style="white-space:pre-wrap">' . esc_html( (string) get_post_meta( $post->ID, '_fq_message', true ) ) . '</p>';
	}, 'fq_enquiry', 'normal', 'high' );
} );
