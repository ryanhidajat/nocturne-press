<?php
/**
 * Title: Magazine Lead Story Hero
 * Slug: nocturne-press/hero-magazine-lead
 * Categories: nocturne-press-magazine, featured
 * Description: Asymmetric dark-first magazine cover hero featuring a lead essay and editorial index.
 *
 * @package Nocturne_Press
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}},"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"62%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:62%">
			<!-- wp:paragraph {"className":"np-eyebrow"} -->
			<p class="np-eyebrow"><?php echo esc_html__( 'Issue 01 — Design, Photography &amp; Craft', 'nocturne-press' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"fontSize":"hero","style":{"spacing":{"margin":{"top":"0.75rem","bottom":"1.25rem"}}}} -->
			<h1 class="wp-block-heading has-hero-font-size" style="margin-top:0.75rem;margin-bottom:1.25rem"><?php echo esc_html__( 'Quiet Architecture &amp; Visual Stories After Dark.', 'nocturne-press' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted","fontSize":"large","style":{"spacing":{"margin":{"bottom":"1.75rem"}}}} -->
			<p class="has-muted-color has-text-color has-large-font-size" style="margin-bottom:1.75rem"><?php echo esc_html__( 'An independent publication and portfolio showcase exploring thoughtful typography, spatial light, and enduring creative systems.', 'nocturne-press' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"style":{"spacing":{"blockGap":"1rem"}}} -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#latest-stories"><?php echo esc_html__( 'Read Latest Issue', 'nocturne-press' ); ?></a></div>
				<!-- /wp:button -->
				<!-- wp:button {"className":"is-style-outline","textColor":"contrast","style":{"border":{"color":"var:preset|color|border","width":"1px"}}} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-contrast-color has-text-color has-border-color wp-element-button" href="#selected-works" style="border-color:var(--wp--preset--color--border);border-width:1px"><?php echo esc_html__( 'View Portfolio', 'nocturne-press' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"38%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:38%">
			<!-- wp:group {"className":"is-style-nocturne-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group is-style-nocturne-card">
				<!-- wp:paragraph {"className":"np-eyebrow"} -->
				<p class="np-eyebrow"><?php echo esc_html__( 'In This Edition', 'nocturne-press' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
				<div class="wp-block-query">
					<!-- wp:post-template {"style":{"spacing":{"blockGap":"1rem"}}} -->
						<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"bottom":"0.85rem"}}},"layout":{"type":"constrained"}} -->
						<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--border);border-bottom-width:1px;padding-bottom:0.85rem">
							<!-- wp:post-date /-->
							<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"medium","style":{"spacing":{"margin":{"top":"0.25rem"}}}} /-->
						</div>
						<!-- /wp:group -->
					<!-- /wp:post-template -->
				</div>
				<!-- /wp:query -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
