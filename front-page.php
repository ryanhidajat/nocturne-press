<?php
/**
 * Nocturne Press Front Page Template (Dynamic Magazine & Portfolio).
 *
 * Pulls live WordPress posts for the Lead Story, Edition Index,
 * 3-Column Editorial Magazine Grid, and Portfolio Showcase.
 *
 * @package Nocturne_Press
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$nocturne_press_lead_query = new WP_Query(
	array(
		'posts_per_page'      => 1,
		'post_status'         => 'publish',
		'no_found_rows'       => true,
		'ignore_sticky_posts' => false,
	)
);

$nocturne_press_lead_ids = array();
?>

<main id="primary-content" class="np-main">

	<!-- Magazine Lead Hero -->
	<section class="np-section np-hero">
		<div class="np-container np-hero__grid">
			<div class="np-hero__lead">
				<p class="np-eyebrow"><?php esc_html_e( 'Featured Edition — Magazine &amp; Portfolio', 'nocturne-press' ); ?></p>

				<?php if ( $nocturne_press_lead_query->have_posts() ) : ?>
					<?php
					while ( $nocturne_press_lead_query->have_posts() ) :
						$nocturne_press_lead_query->the_post();
						$nocturne_press_lead_ids[] = get_the_ID();
						?>
						<h1 class="np-hero__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h1>
						<div class="np-hero__excerpt np-muted">
							<?php the_excerpt(); ?>
						</div>
						<div class="np-btn-group">
							<a class="np-btn np-btn--primary" href="<?php the_permalink(); ?>">
								<?php esc_html_e( 'Read Lead Story', 'nocturne-press' ); ?>
							</a>
							<a class="np-btn np-btn--outline" href="#selected-works">
								<?php esc_html_e( 'Explore Portfolio', 'nocturne-press' ); ?>
							</a>
						</div>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<h1 class="np-hero__title"><?php bloginfo( 'name' ); ?></h1>
					<p class="np-hero__excerpt np-muted"><?php bloginfo( 'description' ); ?></p>
				<?php endif; ?>
			</div>

			<aside class="is-style-nocturne-card np-hero__index" aria-label="<?php esc_attr_e( 'In This Edition', 'nocturne-press' ); ?>">
				<p class="np-eyebrow"><?php esc_html_e( 'In This Edition', 'nocturne-press' ); ?></p>
				<?php
				$nocturne_press_index_query = new WP_Query(
					array(
						'posts_per_page'      => 3,
						'post_status'         => 'publish',
						'post__not_in'        => $nocturne_press_lead_ids,
						'no_found_rows'       => true,
						'ignore_sticky_posts' => true,
					)
				);

				if ( $nocturne_press_index_query->have_posts() ) :
					echo '<ul class="np-edition-list">';
					while ( $nocturne_press_index_query->have_posts() ) :
						$nocturne_press_index_query->the_post();
						?>
						<li class="np-edition-list__item">
							<time class="np-meta-mono" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
							<h2 class="np-edition-list__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
						</li>
						<?php
					endwhile;
					echo '</ul>';
					wp_reset_postdata();
				else :
					?>
					<p class="np-muted np-small"><?php esc_html_e( 'Publish posts to populate this edition index.', 'nocturne-press' ); ?></p>
				<?php endif; ?>
			</aside>
		</div>
	</section>

	<!-- Editorial 3-Column Magazine Grid -->
	<section id="latest-stories" class="np-section">
		<div class="np-container">
			<div class="np-section__head">
				<p class="np-eyebrow"><?php esc_html_e( 'Editorial Dispatches', 'nocturne-press' ); ?></p>
				<h2 class="np-section__title"><?php esc_html_e( 'Latest Stories', 'nocturne-press' ); ?></h2>
			</div>

			<?php
			$nocturne_press_stories = new WP_Query(
				array(
					'posts_per_page'      => 6,
					'post_status'         => 'publish',
					'no_found_rows'       => true,
					'ignore_sticky_posts' => true,
				)
			);

			if ( $nocturne_press_stories->have_posts() ) :
				?>
				<div class="np-grid np-grid--3">
					<?php
					while ( $nocturne_press_stories->have_posts() ) :
						$nocturne_press_stories->the_post();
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

							<h3 class="np-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>

							<div class="np-card__excerpt np-muted np-small">
								<?php the_excerpt(); ?>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<p class="np-muted"><?php esc_html_e( 'No stories published yet.', 'nocturne-press' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<!-- Portfolio Showcase (Pulls 'portfolio' category if present, otherwise latest visual works) -->
	<section id="selected-works" class="np-section np-section--bordered">
		<div class="np-container">
			<div class="np-section__head">
				<p class="np-eyebrow"><?php esc_html_e( 'Selected Works', 'nocturne-press' ); ?></p>
				<h2 class="np-section__title"><?php esc_html_e( 'Portfolio Showcase', 'nocturne-press' ); ?></h2>
			</div>

			<?php
			$nocturne_press_portfolio_args = array(
				'posts_per_page'      => 4,
				'post_status'         => 'publish',
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			);

			if ( term_exists( 'portfolio', 'category' ) ) {
				$nocturne_press_portfolio_args['category_name'] = 'portfolio';
			}

			$nocturne_press_portfolio = new WP_Query( $nocturne_press_portfolio_args );

			if ( $nocturne_press_portfolio->have_posts() ) :
				?>
				<div class="np-grid np-grid--2">
					<?php
					while ( $nocturne_press_portfolio->have_posts() ) :
						$nocturne_press_portfolio->the_post();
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
							<h3 class="np-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<div class="np-card__excerpt np-muted np-small">
								<?php the_excerpt(); ?>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<p class="np-muted"><?php esc_html_e( 'Create posts in a "Portfolio" category to highlight selected case studies here.', 'nocturne-press' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

</main>

<?php
get_footer();
