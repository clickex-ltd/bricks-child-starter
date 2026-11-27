<?php
/**
 * Light hardening that is safe on any brochure site.
 *
 * These are defaults, not a security plan: keep core, Bricks and plugins
 * updated, use strong passwords + 2FA, and rely on the host's firewall.
 *
 * @package ClickexChild
 */

defined( 'ABSPATH' ) || exit;

// Most sites don't need XML-RPC; it's a common brute-force target.
add_filter( 'xmlrpc_enabled', '__return_false' );

// Stop /?author=1 style username enumeration for logged-out visitors.
add_action(
	'template_redirect',
	function () {
		if ( is_author() && ! is_user_logged_in() ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
);

// Hide the user list from the public REST API.
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( is_user_logged_in() ) {
			return $endpoints;
		}
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		return $endpoints;
	}
);

// Generic login error so it doesn't reveal whether a username exists.
add_filter(
	'login_errors',
	function () {
		return __( 'Those login details are not correct.', 'clickex-child' );
	}
);
