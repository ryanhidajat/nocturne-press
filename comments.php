<?php
/**
 * Nocturne Press Comments Template.
 *
 * @package Nocturne_Press
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) || post_password_required() ) {
	return;
}
?>

<section id="comments" class="np-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="np-comments__title">
			<?php
			$nocturne_press_comment_count = get_comments_number();
			printf(
				/* translators: 1: number of comments, 2: post title */
				esc_html( _nx( '%1$s Comment on &ldquo;%2$s&rdquo;', '%1$s Comments on &ldquo;%2$s&rdquo;', $nocturne_press_comment_count, 'comments title', 'nocturne-press' ) ),
				esc_html( number_format_i18n( $nocturne_press_comment_count ) ),
				'<span>' . esc_html( get_the_title() ) . '</span>'
			);
			?>
		</h2>

		<ol class="np-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="np-muted np-small"><?php esc_html_e( 'Comments are closed.', 'nocturne-press' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
