<?php
/**
 * Nocturne Press Footer Template.
 *
 * @package Nocturne_Press
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="np-footer" role="contentinfo">
	<div class="np-container">
		<div class="np-footer__grid">
			<div class="np-footer__brand">
				<p class="np-site-title">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
				</p>
				<?php if ( get_bloginfo( 'description' ) ) : ?>
					<p class="np-muted np-footer__tagline"><?php bloginfo( 'description' ); ?></p>
				<?php endif; ?>
				<?php if ( is_active_sidebar( 'footer-colophon' ) ) : ?>
					<div class="np-footer__widget">
						<?php dynamic_sidebar( 'footer-colophon' ); ?>
					</div>
				<?php endif; ?>
			</div>

			<div>
				<h2 class="np-eyebrow np-footer__heading"><?php esc_html_e( 'Sections', 'nocturne-press' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'np-footer__list',
						'fallback_cb'    => '__return_empty_string',
					)
				);
				?>
			</div>

			<div>
				<h2 class="np-eyebrow np-footer__heading"><?php esc_html_e( 'Information', 'nocturne-press' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer_legal',
						'container'      => false,
						'menu_class'     => 'np-footer__list',
						'fallback_cb'    => '__return_empty_string',
					)
				);
				?>
			</div>

			<div>
				<h2 class="np-eyebrow np-footer__heading"><?php esc_html_e( 'Search Archive', 'nocturne-press' ); ?></h2>
				<?php get_search_form(); ?>
			</div>
		</div>

		<div class="np-footer__bottom">
			<p class="np-muted np-xs">
				<?php
				printf(
					/* translators: 1: current year, 2: site name */
					esc_html__( '&copy; %1$s %2$s.', 'nocturne-press' ),
					esc_html( gmdate( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>
			<p class="np-muted np-xs">
				<?php
				printf(
					/* translators: %s: theme author link */
					esc_html__( 'Theme: Nocturne Press by %s.', 'nocturne-press' ),
					'<a href="' . esc_url( 'https://dewitech.com' ) . '">Dewitech</a>'
				);
				?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
