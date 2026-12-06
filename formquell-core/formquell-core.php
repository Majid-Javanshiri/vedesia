<?php
/**
 * Plugin Name:       FORMQUELL Core
 * Description:       Inhalte, Einstellungen, Rechtsangaben und Anfragen für die FORMQUELL-Website (headless: das Theme gibt die Seiten aus).
 * Version:           1.0.0
 * Requires PHP:      7.4
 * Author:            FORMQUELL
 * Text Domain:       formquell
 */

defined( 'ABSPATH' ) || exit;

define( 'FQ_VERSION', '1.0.0' );
define( 'FQ_DIR', plugin_dir_path( __FILE__ ) );

require_once FQ_DIR . 'includes/content.php';
require_once FQ_DIR . 'includes/settings.php';
require_once FQ_DIR . 'includes/enquiries.php';
require_once FQ_DIR . 'includes/images.php';
require_once FQ_DIR . 'includes/admin.php';

register_activation_hook( __FILE__, 'fq_activate' );
function fq_activate() {
	fq_register_enquiry_type();
	if ( false === get_option( 'fq_settings' ) ) {
		add_option( 'fq_settings', array(), '', false );
	}
	flush_rewrite_rules();
}
