<?php
/**
 * Clickex Bricks Child — bootstrap.
 *
 * Loads the child stylesheet and scripts, registers custom Bricks elements,
 * and pulls in the small helper modules in /inc.
 *
 * @package ClickexChild
 */

defined( 'ABSPATH' ) || exit;

define( 'CLICKEX_CHILD_DIR', get_stylesheet_directory() );
define( 'CLICKEX_CHILD_URI', get_stylesheet_directory_uri() );

/**
 * Helper modules. Comment out any you don't want on a given site.
 */
require_once CLICKEX_CHILD_DIR . '/inc/cleanup.php';
require_once CLICKEX_CHILD_DIR . '/inc/security.php';
require_once CLICKEX_CHILD_DIR . '/inc/bricks.php';
require_once CLICKEX_CHILD_DIR . '/inc/admin.php';

/**
 * Front-end assets.
 *
 * Skipped inside the main builder window so the builder UI stays clean.
 * Versioned by file modification time so caches bust on every deploy.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( function_exists( 'bricks_is_builder_main' ) && bricks_is_builder_main() ) {
			return;
		}

		wp_enqueue_style(
			'clickex-child',
			get_stylesheet_uri(),
			array( 'bricks-frontend' ),
			filemtime( CLICKEX_CHILD_DIR . '/style.css' )
		);

		$css = CLICKEX_CHILD_DIR . '/assets/css/site.css';
		if ( file_exists( $css ) && filesize( $css ) > 0 ) {
			wp_enqueue_style(
				'clickex-site',
				CLICKEX_CHILD_URI . '/assets/css/site.css',
				array( 'clickex-child' ),
				filemtime( $css )
			);
		}

		$js = CLICKEX_CHILD_DIR . '/assets/js/site.js';
		if ( file_exists( $js ) && filesize( $js ) > 0 ) {
			wp_enqueue_script(
				'clickex-site',
				CLICKEX_CHILD_URI . '/assets/js/site.js',
				array(),
				filemtime( $js ),
				array( 'strategy' => 'defer', 'in_footer' => true )
			);
		}
	},
	20
);

/**
 * Register every custom element found in /elements.
 *
 * Bricks needs this on `init` at priority 11 or later.
 */
add_action(
	'init',
	function () {
		if ( ! class_exists( '\Bricks\Elements' ) ) {
			return;
		}

		foreach ( glob( CLICKEX_CHILD_DIR . '/elements/*.php' ) as $file ) {
			\Bricks\Elements::register_element( $file );
		}
	},
	11
);
