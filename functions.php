<?php
/**
 * Nocturne Press theme bootstrap, menus, widgets, and asset registration.
 *
 * Hybrid PHP architecture evolved from DubstrapX7 with theme.json v3 tokens.
 *
 * @package Nocturne_Press
 * @since 1.0.0
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NOCTURNE_PRESS_VERSION', '1.0.1' );

/**
 * Sets up theme defaults and registers support for WordPress features.
 *
 * @since 1.0.0
 * @return void
 */
function nocturne_press_setup(): void {
	load_theme_textdomain( 'nocturne-press', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 72,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'custom-header',
		array(
			'default-image'      => '',
			'default-text-color' => 'f4f4f5',
			'width'              => 1440,
			'height'             => 360,
			'flex-width'         => true,
			'flex-height'        => true,
		)
	);
	add_theme_support(
		'custom-background',
		array(
			'default-color' => '0b0b0c',
			'default-image' => '',
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_editor_style( 'assets/css/theme.css' );

	add_image_size( 'nocturne-press-hero', 1440, 810, true );
	add_image_size( 'nocturne-press-card', 800, 500, true );
	add_image_size( 'nocturne-press-portfolio', 960, 720, true );

	register_nav_menus(
		array(
			'primary'      => __( 'Primary Navigation', 'nocturne-press' ),
			'footer'       => __( 'Footer Sections Menu', 'nocturne-press' ),
			'footer_legal' => __( 'Footer Legal Menu', 'nocturne-press' ),
		)
	);
}
add_action( 'after_setup_theme', 'nocturne_press_setup' );

/**
 * Sets the content width in pixels based on the theme's design.
 *
 * @since 1.0.0
 * @return void
 */
function nocturne_press_content_width(): void {
	$GLOBALS['content_width'] = apply_filters( 'nocturne_press_content_width', 760 );
}
add_action( 'after_setup_theme', 'nocturne_press_content_width', 0 );

/**
 * Registers widget areas for magazine sidebar and footer columns.
 *
 * @since 1.0.0
 * @return void
 */
function nocturne_press_widgets_init(): void {
	register_sidebar(
		array(
			'name'          => __( 'Editorial Sidebar', 'nocturne-press' ),
			'id'            => 'sidebar-editorial',
			'description'   => __( 'Widgets shown in the magazine sidebar when enabled.', 'nocturne-press' ),
			'before_widget' => '<section id="%1$s" class="np-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="np-eyebrow np-widget__title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer Colophon Widget', 'nocturne-press' ),
			'id'            => 'footer-colophon',
			'description'   => __( 'Optional widget area in the footer.', 'nocturne-press' ),
			'before_widget' => '<div id="%1$s" class="np-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="np-eyebrow np-widget__title">',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'nocturne_press_widgets_init' );

/**
 * Fallback menu when no Primary menu is assigned yet.
 *
 * @since 1.0.0
 * @return void
 */
function nocturne_press_fallback_menu(): void {
	echo '<ul class="np-nav-list">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'nocturne-press' ) . '</a></li>';
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
			'number'   => 5,
		)
	);
	echo '</ul>';
}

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

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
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
