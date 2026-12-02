<?php
/**
 * Title: Hidden 404 Content
 * Slug: nocturne-press/hidden-404
 * Inserter: no
 *
 * @package Nocturne_Press
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:paragraph {"align":"center","className":"np-eyebrow"} -->
	<p class="has-text-align-center np-eyebrow"><?php echo esc_html__( 'Error 404 — Page Not Found', 'nocturne-press' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"hero","style":{"spacing":{"margin":{"top":"0.5rem","bottom":"1rem"}}}} -->
	<h1 class="wp-block-heading has-text-align-center has-hero-font-size" style="margin-top:0.5rem;margin-bottom:1rem"><?php echo esc_html__( 'This page is missing from the archive.', 'nocturne-press' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
	<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html__( 'Try searching for another issue, or return to the front page to explore recent stories and portfolio works.', 'nocturne-press' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'nocturne-press' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search the archive...', 'nocturne-press' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'nocturne-press' ); ?>","align":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} /-->
</div>
<!-- /wp:group -->
