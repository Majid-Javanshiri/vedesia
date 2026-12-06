<?php
// Every public page is rendered by the router in functions.php. Anything else that reaches the theme
// (archives, attachment pages, old links) goes to the start page.
defined( 'ABSPATH' ) || exit;
wp_safe_redirect( home_url( '/de/' ), 301 );
exit;
