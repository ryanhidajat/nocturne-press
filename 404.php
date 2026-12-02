<?php
/**
 * Nocturne Press 404 Not Found Template.
 *
 * @package Nocturne_Press
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary-content" class="np-main">
	<section class="np-section np-404">
		<div class="np-container np-container--narrow">
			<p class="np-eyebrow"><?php esc_html_e( 'Error 404 — Page Not Found', 'nocturne-press' ); ?></p>
			<h1 class="np-hero__title"><?php esc_html_e( 'This page is missing from the archive.', 'nocturne-press' ); ?></h1>
			<p class="np-muted np-hero__excerpt">
				<?php esc_html_e( 'Try searching for another issue, or return to the front page to explore recent stories and portfolio works.', 'nocturne-press' ); ?>
			</p>
			<div class="np-search-bar">
				<?php get_search_form(); ?>
			</div>
			<div class="np-btn-group">
				<a class="np-btn np-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to Home', 'nocturne-press' ); ?>
				</a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
