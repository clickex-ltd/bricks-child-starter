<?php
/**
 * Small admin-side touches for client handover.
 *
 * @package ClickexChild
 */

defined( 'ABSPATH' ) || exit;

// Support line in the admin footer.
add_filter(
	'admin_footer_text',
	function () {
		return sprintf(
			/* translators: %s: link to Clickex */
			esc_html__( 'Site built and supported by %s.', 'clickex-child' ),
			'<a href="https://clickex.ca" target="_blank" rel="noopener">Clickex</a>'
		);
	}
);

// Tidy the dashboard: remove widgets clients rarely use.
add_action(
	'wp_dashboard_setup',
	function () {
		remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );       // WordPress events and news.
		remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );   // Quick draft.
	}
);
