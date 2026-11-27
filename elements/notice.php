<?php
/**
 * Example custom element: a simple notice / callout box.
 *
 * Copy this file to make new elements. Every PHP file in /elements is
 * registered automatically by functions.php.
 *
 * @package ClickexChild
 */

defined( 'ABSPATH' ) || exit;

/**
 * Notice element.
 */
class Clickex_Element_Notice extends \Bricks\Element {

	/** @var string */
	public $category = 'clickex';

	/** @var string */
	public $name = 'clickex-notice';

	/** @var string */
	public $icon = 'ti-info-alt';

	/**
	 * Builder label.
	 *
	 * @return string
	 */
	public function get_label() {
		return esc_html__( 'Notice', 'clickex-child' );
	}

	/**
	 * Controls shown in the builder panel.
	 */
	public function set_controls() {
		$this->controls['message'] = array(
			'tab'     => 'content',
			'label'   => esc_html__( 'Message', 'clickex-child' ),
			'type'    => 'textarea',
			'default' => esc_html__( 'Write your notice here.', 'clickex-child' ),
		);

		$this->controls['variant'] = array(
			'tab'         => 'content',
			'label'       => esc_html__( 'Variant', 'clickex-child' ),
			'type'        => 'select',
			'options'     => array(
				'info'    => esc_html__( 'Info', 'clickex-child' ),
				'success' => esc_html__( 'Success', 'clickex-child' ),
				'warning' => esc_html__( 'Warning', 'clickex-child' ),
			),
			'default'     => 'info',
			'inline'      => true,
		);
	}

	/**
	 * Front-end output.
	 */
	public function render() {
		$settings = $this->settings;
		$variant  = ! empty( $settings['variant'] ) ? $settings['variant'] : 'info';
		$message  = ! empty( $settings['message'] ) ? $settings['message'] : '';

		$this->set_attribute( '_root', 'class', array( 'clickex-notice', 'clickex-notice--' . $variant ) );
		$this->set_attribute( '_root', 'role', 'note' );

		echo '<div ' . $this->render_attributes( '_root' ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo wp_kses_post( wpautop( $message ) );
		echo '</div>';
	}
}
