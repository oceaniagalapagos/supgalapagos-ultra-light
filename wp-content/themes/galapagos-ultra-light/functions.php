<?php
/**
 * Galapagos Ultra Light functions and definitions.
 *
 * @package Galapagos_Ultra_Light
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GUL_VERSION', '1.0.0' );

/**
 * Theme setup.
 *
 * @since 1.0.0
 */
function gul_setup() {
	// Make theme available for translation.
	load_theme_textdomain( 'galapagos-ultra-light', get_template_directory() . '/languages' );

	// Add support for block styles.
	add_theme_support( 'wp-block-styles' );

	// Add support for responsive embeds.
	add_theme_support( 'responsive-embeds' );

	// Add support for HTML5 semantic elements.
	add_theme_support( 'html5', array(
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
		'navigation-widgets',
	) );

	// Enqueue editor styles.
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'gul_setup' );

/**
 * Enqueue theme styles and scripts.
 *
 * @since 1.0.0
 */
function gul_enqueue_assets() {
	wp_enqueue_style(
		'galapagos-ultra-light-style',
		get_stylesheet_uri(),
		array(),
		GUL_VERSION
	);

	// Enqueue design system CSS
	wp_enqueue_style(
		'galapagos-ultra-light-design-system',
		get_template_directory_uri() . '/assets/css/design-system.css',
		array(),
		GUL_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'gul_enqueue_assets' );

/**
 * Register block pattern categories.
 *
 * @since 1.0.0
 */
function gul_register_pattern_categories() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'galapagos-ultra-light',
			array(
				'label' => __( 'Galapagos Ultra Light', 'galapagos-ultra-light' ),
			)
		);
	}
}
add_action( 'init', 'gul_register_pattern_categories' );
