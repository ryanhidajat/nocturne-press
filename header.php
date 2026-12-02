<?php
/**
 * Nocturne Press Header Template.
 *
 * @package Nocturne_Press
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'np-body' ); ?>>
<?php wp_body_open(); ?>

<a class="np-skip-link screen-reader-text" href="#primary-content">
	<?php esc_html_e( 'Skip to content', 'nocturne-press' ); ?>
</a>

<header class="np-masthead" role="banner">
	<div class="np-container np-masthead__inner">
		<div class="np-brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php endif; ?>
			<?php if ( is_front_page() && is_home() ) : ?>
				<h1 class="np-site-title">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
				</h1>
			<?php else : ?>
				<p class="np-site-title">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
				</p>
			<?php endif; ?>
		</div>

		<nav class="np-nav-desktop" aria-label="<?php esc_attr_e( 'Primary Navigation', 'nocturne-press' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'np-nav-list',
					'fallback_cb'    => 'nocturne_press_fallback_menu',
				)
			);
			?>
		</nav>

		<div class="np-header-actions">
			<button
				type="button"
				class="np-icon-btn"
				data-np-theme-toggle
				aria-label="<?php esc_attr_e( 'Toggle light or dark edition', 'nocturne-press' ); ?>"
				aria-pressed="false"
			>
				<span aria-hidden="true" data-np-theme-icon>&#9790;</span>
			</button>

			<button
				type="button"
				class="np-icon-btn np-menu-toggle"
				data-np-menu-toggle
				aria-controls="np-mobile-menu"
				aria-expanded="false"
				aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'nocturne-press' ); ?>"
			>
				<span aria-hidden="true">&#9776;</span>
			</button>
		</div>
	</div>

	<div id="np-mobile-menu" class="np-mobile-drawer" hidden>
		<nav class="np-container np-mobile-drawer__nav" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'nocturne-press' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'np-mobile-list',
					'fallback_cb'    => 'nocturne_press_fallback_menu',
				)
			);
			?>
		</nav>
	</div>
</header>
<?php if ( has_header_image() ) : ?>
	<div class="np-custom-header">
		<?php the_custom_header_markup(); ?>
	</div>
<?php endif; ?>
