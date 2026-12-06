<?php
/**
 * Home: testimonials (the "testimonial" post type, in menu order).
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_quotes = new WP_Query(
	array(
		'post_type'      => 'testimonial',
		'posts_per_page' => 6,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'no_found_rows'  => true,
	)
);
if ( ! $webagency_quotes->have_posts() ) {
	return;
}
?>
<section class="section home-testimonials" id="home-testimonials" aria-labelledby="home-testimonials-title">
	<div class="container container--wide">
		<div class="section-head section-head--center">
			<p class="eyebrow" data-reveal><?php echo esc_html( webagency_home( 'home_testimonials_eyebrow' ) ); ?></p>
			<h2 class="section-head__title" id="home-testimonials-title" data-split><?php webagency_home_title( 'testimonials' ); ?></h2>
		</div>

		<div class="home-testimonials__grid" data-reveal="stagger">
			<?php
			while ( $webagency_quotes->have_posts() ) :
				$webagency_quotes->the_post();
				$webagency_rating  = (int) webagency_field( 'testimonial_rating' );
				$webagency_role    = array_filter( array( (string) webagency_field( 'testimonial_role' ), (string) webagency_field( 'testimonial_company' ) ) );
				?>
				<figure class="card quote-card home-testimonials__card">
					<div class="home-testimonials__top">
						<span class="home-testimonials__mark" aria-hidden="true">&ldquo;</span>
						<?php if ( $webagency_rating > 0 ) : ?>
							<span class="home-testimonials__stars" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: rating out of 5. */ __( 'Rated %d out of 5', 'webagency' ), min( 5, $webagency_rating ) ) ); ?>">
								<?php for ( $webagency_s = 1; $webagency_s <= 5; $webagency_s++ ) : ?>
									<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false" class="<?php echo $webagency_s <= $webagency_rating ? 'is-on' : ''; ?>"><path d="M12 2.8l2.8 5.8 6.4.9-4.6 4.5 1.1 6.3L12 17.3l-5.7 3 1.1-6.3-4.6-4.5 6.4-.9z"/></svg>
								<?php endfor; ?>
							</span>
						<?php endif; ?>
					</div>
					<blockquote class="quote-card__text"><?php echo wp_kses_post( wpautop( get_the_content() ) ); ?></blockquote>
					<figcaption class="quote-card__author">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'thumbnail', array( 'class' => 'quote-card__avatar', 'alt' => '', 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<span class="quote-card__avatar" aria-hidden="true"></span>
						<?php endif; ?>
						<span>
							<span class="quote-card__name"><?php the_title(); ?></span>
							<?php if ( $webagency_role ) : ?>
								<span class="quote-card__role"><?php echo esc_html( implode( ', ', $webagency_role ) ); ?></span>
							<?php endif; ?>
						</span>
					</figcaption>
				</figure>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</div>
</section>
