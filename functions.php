<?php
/**
 * Nocturne Press theme bootstrap and asset registration.
 *
 * @package Nocturne_Press
 * @since 1.0.0
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NOCTURNE_PRESS_VERSION', '1.0.0' );

/**
 * Sets up theme defaults and registers support for WordPress features.
 *
 * @since 1.0.0
 * @return void
 */
function nocturne_press_setup(): void {
	load_theme_textdomain( 'nocturne-press', get_template_directory() . '/languages' );

	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'editor-styles' );

	add_editor_style( 'assets/css/theme.css' );

	add_image_size( 'nocturne-press-hero', 1440, 810, true );
	add_image_size( 'nocturne-press-card', 800, 500, true );
	add_image_size( 'nocturne-press-portfolio', 960, 720, true );
}
add_action( 'after_setup_theme', 'nocturne_press_setup' );

/**
 * Enqueues frontend styles and deferred zero-bloat Vanilla JS.
 *
 * @since 1.0.0
 * @return void
 */
function nocturne_press_enqueue_assets(): void {
	wp_enqueue_style(
		'nocturne-press-theme',
		get_template_directory_uri() . '/assets/css/theme.css',
		array(),
		NOCTURNE_PRESS_VERSION
	);

	wp_enqueue_style(
		'nocturne-press-style',
		get_stylesheet_uri(),
		array( 'nocturne-press-theme' ),
		NOCTURNE_PRESS_VERSION
	);

	wp_enqueue_script(
		'nocturne-press-script',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		NOCTURNE_PRESS_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'nocturne_press_enqueue_assets' );

/**
 * Registers custom block pattern categories for Magazine & Portfolio layouts.
 *
 * @since 1.0.0
 * @return void
 */
function nocturne_press_register_pattern_categories(): void {
	register_block_pattern_category(
		'nocturne-press-magazine',
		array(
			'label'       => __( 'Nocturne Magazine', 'nocturne-press' ),
			'description' => __( 'Editorial heroes, article grids, and long-form magazine sections.', 'nocturne-press' ),
		)
	);

	register_block_pattern_category(
		'nocturne-press-portfolio',
		array(
			'label'       => __( 'Nocturne Portfolio', 'nocturne-press' ),
			'description' => __( 'Visual case-study grids, studio showcases, and colophon banners.', 'nocturne-press' ),
		)
	);
}
add_action( 'init', 'nocturne_press_register_pattern_categories' );

/**
 * Registers clean block style variations for editorial polish.
 *
 * @since 1.0.0
 * @return void
 */
function nocturne_press_register_block_styles(): void {
	register_block_style(
		'core/group',
		array(
			'name'  => 'nocturne-card',
			'label' => __( 'Editorial Card', 'nocturne-press' ),
		)
	);

	register_block_style(
		'core/image',
		array(
			'name'  => 'nocturne-frame',
			'label' => __( 'Gallery Frame', 'nocturne-press' ),
		)
	);
}
add_action( 'init', 'nocturne_press_register_block_styles' );
