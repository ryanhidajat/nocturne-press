<?php
/**
 * Title: Studio Colophon & Inquiry CTA
 * Slug: nocturne-press/colophon-cta
 * Categories: nocturne-press-portfolio, call-to-action
 * Description: Clean horizontal CTA band for commissions, subscriptions, or editorial submissions.
 *
 * @package Nocturne_Press
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}},"border":{"top":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"1.5rem"}}} -->
	<div class="wp-block-group alignwide">
		<div>
			<!-- wp:paragraph {"className":"np-eyebrow"} -->
			<p class="np-eyebrow"><?php echo esc_html__( 'Commissions &amp; Submissions', 'nocturne-press' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":2,"fontSize":"x-large","style":{"spacing":{"margin":{"top":"0.35rem"}}}} -->
			<h2 class="wp-block-heading has-x-large-font-size" style="margin-top:0.35rem"><?php echo esc_html__( 'Have a story or project worth framing?', 'nocturne-press' ); ?></h2>
			<!-- /wp:heading -->
		</div>

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Start a Conversation', 'nocturne-press' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
