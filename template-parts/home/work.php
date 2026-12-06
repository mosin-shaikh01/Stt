<?php
/**
 * Home: selected work. Featured projects (or the latest six) in a row that is
 * pinned and scrolled sideways on desktop (motion.js, [data-horizontal]) and is a
 * swipeable scroll-snap row everywhere else.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_args = array(
	'post_type'      => 'portfolio',
	'posts_per_page' => 6,
	'no_found_rows'  => true,
	'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- six posts, home page only.
		array(
			'key'   => 'project_featured',
			'value' => '1',
		),
	),
);
$webagency_work = new WP_Query( $webagency_args );
if ( $webagency_work->post_count < 3 ) {
	unset( $webagency_args['meta_query'] );
	$webagency_work = new WP_Query( $webagency_args );
}
if ( ! $webagency_work->have_posts() ) {
	return;
}
$webagency_archive = get_post_type_archive_link( 'portfolio' );
?>
<section class="home-work" id="home-work" aria-labelledby="home-work-title" data-horizontal>
	<div class="home-work__pin">
		<div class="container container--wide">
			<div class="section-head section-head--split home-work__head">
				<p class="eyebrow" data-reveal><?php echo esc_html( webagency_home( 'home_work_eyebrow' ) ); ?></p>
				<h2 class="section-head__title" id="home-work-title" data-split><?php webagency_home_title( 'work' ); ?></h2>
				<div class="section-head__aside" data-reveal>
					<p class="section-head__lede"><?php echo esc_html( webagency_home( 'home_work_text' ) ); ?></p>
				</div>
			</div>
		</div>

		<div class="home-work__viewport" data-lenis-prevent-horizontal>
			<ul class="home-work__track list-reset" data-horizontal-track>
				<?php
				$webagency_n = 0;
				while ( $webagency_work->have_posts() ) :
					$webagency_work->the_post();
					++$webagency_n;
					$webagency_terms = get_the_terms( get_the_ID(), 'portfolio_category' );
					$webagency_year  = (string) webagency_field( 'project_year' );
					?>
					<li class="home-work__item">
						<article class="work-card">
							<a class="work-card__media" href="<?php the_permalink(); ?>" data-cursor="<?php esc_attr_e( 'View', 'webagency' ); ?>" tabindex="-1" aria-hidden="true">
								<?php
								if ( has_post_thumbnail() ) {
									the_post_thumbnail( 'webagency-wide', array( 'sizes' => '(min-width: 60em) 55vw, 85vw', 'alt' => '' ) );
								}
								?>
								<span class="work-card__num"><?php echo esc_html( sprintf( '%02d', $webagency_n ) ); ?></span>
							</a>
							<div class="work-card__body">
								<div>
									<h3 class="work-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<p class="work-card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 16 ) ); ?></p>
								</div>
								<ul class="tag-list work-card__tags">
									<?php if ( $webagency_terms && ! is_wp_error( $webagency_terms ) ) : ?>
										<?php foreach ( array_slice( $webagency_terms, 0, 2 ) as $webagency_term ) : ?>
											<li><span class="tag"><?php echo esc_html( $webagency_term->name ); ?></span></li>
										<?php endforeach; ?>
									<?php endif; ?>
									<?php if ( '' !== $webagency_year ) : ?>
										<li><span class="tag tag--solid"><?php echo esc_html( $webagency_year ); ?></span></li>
									<?php endif; ?>
								</ul>
							</div>
						</article>
					</li>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>

				<?php if ( $webagency_archive ) : ?>
					<li class="home-work__item home-work__item--more">
						<a class="home-work__more" href="<?php echo esc_url( $webagency_archive ); ?>" data-cursor="<?php esc_attr_e( 'Open', 'webagency' ); ?>">
							<span class="home-work__more-label"><?php esc_html_e( 'See all', 'webagency' ); ?> <span class="text-gradient"><?php esc_html_e( 'projects', 'webagency' ); ?></span></span>
							<span class="btn btn--gradient btn--circle" aria-hidden="true"><span class="btn__icon"><?php webagency_icon( 'arrow-up-right' ); ?></span></span>
						</a>
					</li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
</section>
