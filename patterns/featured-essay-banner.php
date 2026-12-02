<?php
/**
 * Title: Editorial Pull-Quote Manifesto Banner
 * Slug: nocturne-press/featured-essay-banner
 * Categories: nocturne-press-magazine, text
 * Description: Full-width editorial pull-quote surface for magazine highlights and studio statements.
 *
 * @package Nocturne_Press
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"wide","backgroundColor":"surface","style":{"border":{"color":"var:preset|color|border","width":"1px","radius":"4px"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-border-color has-surface-background-color has-background" style="border-color:var(--wp--preset--color--border);border-width:1px;border-radius:4px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
	<!-- wp:paragraph {"align":"center","className":"np-eyebrow"} -->
	<p class="has-text-align-center np-eyebrow"><?php echo esc_html__( 'Editorial Note', 'nocturne-press' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:quote {"align":"center","style":{"border":{"left":{"width":"0px"}}}} -->
	<blockquote class="wp-block-quote has-text-align-center" style="border-left-width:0px">
		<p><?php echo esc_html__( 'Good design is quiet enough to let the work breathe, and structured enough to endure beyond the season.', 'nocturne-press' ); ?></p>
		<cite><?php echo esc_html__( 'Nocturne Press Editorial Board', 'nocturne-press' ); ?></cite>
	</blockquote>
	<!-- /wp:quote -->
</div>
<!-- /wp:group -->
