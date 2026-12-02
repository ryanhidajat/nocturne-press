<?php
/**
 * Nocturne Press Single Post Template.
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
					<?php if ( ! is_attachment() ) : ?>
						<div class="np-card__cat"><?php the_category( ', ' ); ?></div>
					<?php endif; ?>

					<h1 class="np-article__title"><?php the_title(); ?></h1>

					<div class="np-article__meta np-muted np-small">
						<span>
							<?php
							printf(
								/* translators: %s: post author name */
								esc_html__( 'By %s', 'nocturne-press' ),
								'<a href="' . esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a>'
							);
							?>
						</span>
						<span aria-hidden="true">&middot;</span>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
							<?php echo esc_html( get_the_date() ); ?>
						</time>
					</div>
				</header>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="np-container np-article__featured">
					<figure class="is-style-nocturne-frame">
						<?php the_post_thumbnail( 'nocturne-press-hero' ); ?>
					</figure>
				</div>
			<?php endif; ?>

			<div class="np-container np-container--narrow">
				<div class="entry-content np-prose">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="np-page-links" aria-label="' . esc_attr__( 'Post pages', 'nocturne-press' ) . '"><span>' . esc_html__( 'Pages:', 'nocturne-press' ) . '</span>',
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php if ( has_tag() ) : ?>
					<footer class="np-article__tags">
						<?php the_tags( '<span class="np-eyebrow">' . esc_html__( 'Tags:', 'nocturne-press' ) . '</span> ', ', ', '' ); ?>
					</footer>
				<?php endif; ?>

				<nav class="np-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'nocturne-press' ); ?>">
					<div class="np-post-nav__prev">
						<?php previous_post_link( '%link', '&larr; %title' ); ?>
					</div>
					<div class="np-post-nav__next">
						<?php next_post_link( '%link', '%title &rarr;' ); ?>
					</div>
				</nav>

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
