<?php
/**
 * Nocturne Press Archive Template.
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
	<section class="np-section">
		<div class="np-container">
			<header class="np-archive-header">
				<p class="np-eyebrow"><?php esc_html_e( 'Archive', 'nocturne-press' ); ?></p>
				<?php the_archive_title( '<h1 class="np-section__title">', '</h1>' ); ?>
				<?php the_archive_description( '<div class="np-muted np-archive-desc">', '</div>' ); ?>
			</header>

			<?php if ( have_posts() ) : ?>
				<div class="np-grid np-grid--3">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'np-card-hover np-post-card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a class="np-media-16x10 np-card__media" href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'nocturne-press-card' ); ?>
								</a>
							<?php endif; ?>

							<div class="np-card__meta">
								<span class="np-card__cat"><?php the_category( ', ' ); ?></span>
								<time class="np-meta-mono" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
									<?php echo esc_html( get_the_date() ); ?>
								</time>
							</div>

							<h2 class="np-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>

							<div class="np-card__excerpt np-muted np-small">
								<?php the_excerpt(); ?>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<div class="np-pagination">
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 2,
							'prev_text' => esc_html__( '&larr; Previous', 'nocturne-press' ),
							'next_text' => esc_html__( 'Next &rarr;', 'nocturne-press' ),
						)
					);
					?>
				</div>
			<?php else : ?>
				<div class="is-style-nocturne-card">
					<p class="np-muted"><?php esc_html_e( 'No entries found in this archive.', 'nocturne-press' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
