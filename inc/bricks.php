<?php
/**
 * Bricks-specific settings.
 *
 * @package ClickexChild
 */

defined( 'ABSPATH' ) || exit;

/**
 * Functions allowed in Bricks {echo:...} dynamic tags.
 *
 * Bricks blocks every function by default. Add only what the site needs.
 */
add_filter(
	'bricks/code/echo_function_names',
	function () {
		return array(
			'clickex_current_year',
		);
	}
);

/**
 * Current year, for footers: {echo:clickex_current_year}
 *
 * @return string
 */
function clickex_current_year() {
	return wp_date( 'Y' );
}

/**
 * Label for the "clickex" element category in the builder panel.
 */
add_filter(
	'bricks/builder/i18n',
	function ( $i18n ) {
		$i18n['clickex'] = esc_html__( 'Clickex', 'clickex-child' );
		return $i18n;
	}
);
