<?php
/**
 * Title: Hidden No Results Content
 * Slug: nocturne-press/hidden-no-results
 * Inserter: no
 *
 * @package Nocturne_Press
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"className":"is-style-nocturne-card","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-nocturne-card">
	<!-- wp:paragraph {"textColor":"muted"} -->
	<p class="has-muted-color has-text-color"><?php echo esc_html__( 'No entries matched your request. Try a different keyword or browse the latest edition.', 'nocturne-press' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
