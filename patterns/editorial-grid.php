<?php
/**
 * Title: Editorial 3-Column Magazine Grid
 * Slug: nocturne-press/editorial-grid
 * Categories: nocturne-press-magazine, query
 * Description: Three-column magazine grid with 16:10 featured images, category tags, dates, and clean excerpts.
 *
 * @package Nocturne_Press
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"wide","anchor":"latest-stories","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" id="latest-stories" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"},"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--40)">
		<div>
			<!-- wp:paragraph {"className":"np-eyebrow"} -->
			<p class="np-eyebrow"><?php echo esc_html__( 'Editorial Dispatches', 'nocturne-press' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":2,"fontSize":"x-large","style":{"spacing":{"margin":{"top":"0.35rem"}}}} -->
			<h2 class="wp-block-heading has-x-large-font-size" style="margin-top:0.35rem"><?php echo esc_html__( 'Latest Stories', 'nocturne-press' ); ?></h2>
			<!-- /wp:heading -->
		</div>
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"align":"wide","queryId":12,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"layout":{"type":"grid","columnCount":3},"style":{"spacing":{"blockGap":"2rem"}}} -->
			<!-- wp:group {"className":"np-card-hover np-post-card","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group np-card-hover np-post-card">
				<!-- wp:post-featured-image {"isLink":true,"className":"np-media-16x10"} /-->
				<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"},"style":{"spacing":{"margin":{"top":"0.5rem"}}}} -->
				<div class="wp-block-group" style="margin-top:0.5rem">
					<!-- wp:post-terms {"term":"category"} /-->
					<!-- wp:post-date /-->
				</div>
				<!-- /wp:group -->
				<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->
				<!-- wp:post-excerpt {"excerptLength":20,"textColor":"muted","fontSize":"small"} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
			<!-- wp:pattern {"slug":"nocturne-press/hidden-no-results"} /-->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
