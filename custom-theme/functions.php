<?php
/**
 * Custom Theme functions and definitions.
 *
 * @package Custom_Theme
 */

/**
 * Prevent direct access to this file.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup: registers features and support.
 */
function custom_theme_setup() {

	// Enable automatic feed links.
	add_theme_support( 'automatic-feed-links' );

	// Enable title tag support.
	add_theme_support( 'title-tag' );

	// Enable post thumbnail support.
	add_theme_support( 'post-thumbnails' );

	// Enable custom logo support.
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
			'header-text' => array( 'site-title', 'site-description' ),
		)
	);

	// Enable HTML5 markup for specific elements.
	add_theme_support(
		'html5',
		array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		)
	);

	// Enable align-wide support for block editor.
	add_theme_support( 'align-wide' );

	// Enable WooCommerce support if the plugin is active.
	if ( class_exists( 'WooCommerce' ) ) {
		add_theme_support( 'woocommerce' );
	}
}
add_action( 'after_setup_theme', 'custom_theme_setup' );

/**
 * Register navigation menu locations.
 */
function custom_theme_register_menus() {
	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'custom-theme' ),
			'footer'  => esc_html__( 'Footer Menu', 'custom-theme' ),
		)
	);
}
add_action( 'init', 'custom_theme_register_menus' );

/**
 * Enqueue styles and scripts with cache-busting versions.
 */
function custom_theme_enqueue_assets() {

	// Main theme stylesheet.
	$main_css_path = get_theme_file_path( '/assets/css/main.css' );
	$main_css_uri  = get_theme_file_uri( '/assets/css/main.css' );
	$main_css_ver  = file_exists( $main_css_path ) ? filemtime( $main_css_path ) : '1.0.0';

	wp_enqueue_style(
		'custom-theme-main',
		$main_css_uri,
		array(),
		$main_css_ver
	);

	// WordPress stylesheet (style.css).
	$style_css_path = get_stylesheet_directory() . '/style.css';
	$style_css_uri  = get_stylesheet_uri();
	$style_css_ver  = file_exists( $style_css_path ) ? filemtime( $style_css_path ) : '1.0.0';

	wp_enqueue_style(
		'custom-theme-style',
		$style_css_uri,
		array( 'custom-theme-main' ),
		$style_css_ver
	);

	// Main theme JavaScript.
	$main_js_path = get_theme_file_path( '/assets/js/main.js' );
	$main_js_uri  = get_theme_file_uri( '/assets/js/main.js' );
	$main_js_ver  = file_exists( $main_js_path ) ? filemtime( $main_js_path ) : '1.0.0';

	wp_enqueue_script(
		'custom-theme-main',
		$main_js_uri,
		array( 'jquery' ),
		$main_js_ver,
		true
	);

	// Localize script with data for frontend use.
	wp_localize_script(
		'custom-theme-main',
		'customTheme',
		array(
			'ajaxUrl' => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
			'nonce'   => wp_create_nonce( 'custom_theme_nonce' ),
			'homeUrl' => esc_url_raw( home_url( '/' ) ),
		)
	);

	// Conditional: Uncomment the following line to load Tailwind CSS via CDN.
	// wp_enqueue_style( 'tailwind-css', 'https://cdn.tailwindcss.com', array(), '3.4.0' );
}
add_action( 'wp_enqueue_scripts', 'custom_theme_enqueue_assets' );

/**
 * Require modular includes.
 */
function custom_theme_require_inc() {

	// Custom Post Types and Taxonomies.
	require_once get_theme_file_path( '/inc/cpt-register.php' );

	// Elementor integration (only if Elementor is active).
	if ( class_exists( 'Elementor\Plugin' ) ) {
		require_once get_theme_file_path( '/inc/elementor/class-elementor-loader.php' );
	}
}
add_action( 'init', 'custom_theme_require_inc', 20 );