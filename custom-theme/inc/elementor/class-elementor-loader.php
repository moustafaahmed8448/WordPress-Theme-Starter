<?php
/**
 * Elementor integration: custom widget category and widget registration.
 *
 * @package Custom_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Custom_Theme_Elementor_Loader
 *
 * Registers a custom Elementor widget category and a starter widget.
 */
class Custom_Theme_Elementor_Loader {

	/**
	 * Constructor: hooks into Elementor.
	 */
	public function __construct() {
		add_action( 'elementor/widgets/widgets_registered', array( $this, 'register_custom_category' ) );
		add_action( 'elementor/widgets/widgets_registered', array( $this, 'register_custom_widget' ) );
	}

	/**
	 * Register a custom Elementor widget category.
	 */
	public function register_custom_category() {
		\Elementor\Plugin::instance()->elements_manager->add_category(
			'custom-theme-widgets',
			array(
				'title' => esc_html__( 'Custom Theme Widgets', 'custom-theme' ),
				'icon'  => 'eicon-layout',
			)
		);
	}

	/**
	 * Register the custom hero widget.
	 */
	public function register_custom_widget() {
		\Elementor\Plugin::instance()->widgets_manager->register_widget_type(
			new \Custom_Theme_Hero_Widget()
		);
	}
}

// Initialize only when Elementor is active.
if ( class_exists( 'Elementor\Plugin' ) ) {
	new Custom_Theme_Elementor_Loader();
}