<?php
/**
 * Title: Visual Portfolio Showcase
 * Slug: nocturne-press/portfolio-showcase
 * Categories: nocturne-press-portfolio, gallery
 * Description: Two-column studio portfolio showcase with framed cards, project discipline tags, and clear hierarchy.
 *
 * @package Nocturne_Press
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"wide","anchor":"selected-works","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"border":{"top":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" id="selected-works" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:paragraph {"className":"np-eyebrow"} -->
	<p class="np-eyebrow"><?php echo esc_html__( 'Selected Works', 'nocturne-press' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":2,"fontSize":"x-large","style":{"spacing":{"margin":{"top":"0.35rem","bottom":"var:preset|spacing|40"}}}} -->
	<h2 class="wp-block-heading has-x-large-font-size" style="margin-top:0.35rem;margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html__( 'Portfolio &amp; Case Studies', 'nocturne-press' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-nocturne-card np-card-hover","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-nocturne-card np-card-hover">
				<!-- wp:paragraph {"className":"np-eyebrow"} -->
				<p class="np-eyebrow"><?php echo esc_html__( '01 / Art Direction &amp; Print', 'nocturne-press' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"large","style":{"spacing":{"margin":{"top":"0.5rem"}}}} -->
				<h3 class="wp-block-heading has-large-font-size" style="margin-top:0.5rem"><?php echo esc_html__( 'Monograph Vol. IV — Architectural Light', 'nocturne-press' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Editorial grid system, visual pacing, and digital exhibition designed for a contemporary photography collective.', 'nocturne-press' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"is-style-nocturne-card np-card-hover","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-nocturne-card np-card-hover">
				<!-- wp:paragraph {"className":"np-eyebrow"} -->
				<p class="np-eyebrow"><?php echo esc_html__( '02 / Digital Identity &amp; Web', 'nocturne-press' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3,"fontSize":"large","style":{"spacing":{"margin":{"top":"0.5rem"}}}} -->
				<h3 class="wp-block-heading has-large-font-size" style="margin-top:0.5rem"><?php echo esc_html__( 'Atelier Solitude — Spatial Archive', 'nocturne-press' ); ?></h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
				<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html__( 'Minimal dark-mode archive and design system built with accessible typography and zero-bloat frontend performance.', 'nocturne-press' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
