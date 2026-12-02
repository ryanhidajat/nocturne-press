<?php
/**
 * Nocturne Press Page Template.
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
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'np-article' ); ?>>
			<div class="np-container np-container--narrow">
				<header class="np-article__header">
					<h1 class="np-article__title"><?php the_title(); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="is-style-nocturne-frame np-article__featured">
						<?php the_post_thumbnail( 'nocturne-press-hero' ); ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content np-prose">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="np-page-links" aria-label="' . esc_attr__( 'Page links', 'nocturne-press' ) . '"><span>' . esc_html__( 'Pages:', 'nocturne-press' ) . '</span>',
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php
				if ( comments_open() || get_comments_number() ) :
					comments_template();
				endif;
				?>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();
