<?php
/**
 * Template Name: Portfolio Showcase
 * Template Post Type: page
 *
 * Dedicated wide-grid portfolio showcase template for Nocturne Press.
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
		<section class="np-section">
			<div class="np-container">
				<header class="np-archive-header">
					<p class="np-eyebrow"><?php esc_html_e( 'Portfolio Showcase', 'nocturne-press' ); ?></p>
					<h1 class="np-hero__title"><?php the_title(); ?></h1>
				</header>

				<div class="entry-content np-prose np-prose--wide">
					<?php the_content(); ?>
				</div>

				<?php
				$nocturne_press_works_args = array(
					'posts_per_page'      => 8,
					'post_status'         => 'publish',
					'no_found_rows'       => true,
					'ignore_sticky_posts' => true,
				);

				if ( term_exists( 'portfolio', 'category' ) ) {
					$nocturne_press_works_args['category_name'] = 'portfolio';
				}

				$nocturne_press_works = new WP_Query( $nocturne_press_works_args );

				if ( $nocturne_press_works->have_posts() ) :
					?>
					<div class="np-grid np-grid--2 np-portfolio-grid">
						<?php
						while ( $nocturne_press_works->have_posts() ) :
							$nocturne_press_works->the_post();
							?>
							<article <?php post_class( 'is-style-nocturne-card np-card-hover' ); ?>>
								<?php if ( has_post_thumbnail() ) : ?>
									<a class="np-media-4x3 np-card__media" href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail( 'nocturne-press-portfolio' ); ?>
									</a>
								<?php endif; ?>
								<div class="np-card__meta">
									<span class="np-card__cat"><?php the_category( ' / ' ); ?></span>
									<time class="np-meta-mono" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
										<?php echo esc_html( get_the_date( 'Y' ) ); ?>
									</time>
								</div>
								<h2 class="np-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<div class="np-card__excerpt np-muted np-small">
									<?php the_excerpt(); ?>
								</div>
							</article>
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endwhile; ?>
</main>

<?php
get_footer();
