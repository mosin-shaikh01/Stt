<?php
/**
 * Home: services grid (the "service" post type, in menu order).
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_services = new WP_Query(
	array(
		'post_type'              => 'service',
		'posts_per_page'         => 8,
		'orderby'                => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	)
);
if ( ! $webagency_services->have_posts() ) {
	return;
}
$webagency_archive = get_post_type_archive_link( 'service' );
?>
<section class="section home-services has-glow" id="home-services" aria-labelledby="home-services-title">
	<span class="glow glow--brand home-services__glow" aria-hidden="true"></span>
	<div class="container container--wide">
		<div class="section-head section-head--split">
			<p class="eyebrow" data-reveal><?php echo esc_html( webagency_home( 'home_services_eyebrow' ) ); ?></p>
			<h2 class="section-head__title" id="home-services-title" data-split><?php webagency_home_title( 'services' ); ?></h2>
			<div class="section-head__aside" data-reveal>
				<p class="section-head__lede"><?php echo esc_html( webagency_home( 'home_services_text' ) ); ?></p>
				<?php
				if ( $webagency_archive ) {
					webagency_button( __( 'All services', 'webagency' ), $webagency_archive, array( 'variant' => 'outline', 'size' => 'sm', 'icon' => 'arrow-up-right' ) );
				}
				?>
			</div>
		</div>

		<div class="home-services__grid" data-reveal="stagger">
			<?php
			$webagency_i = 0;
			while ( $webagency_services->have_posts() ) :
				$webagency_services->the_post();
				++$webagency_i;
				$webagency_timeline = (string) webagency_field( 'service_timeline' );
				?>
				<article class="card card--glow home-services__card">
					<div class="home-services__top">
						<span class="card__icon"><?php webagency_icon( (string) webagency_field( 'service_icon', null, 'code' ) ); ?></span>
						<span class="card__index"><?php echo esc_html( sprintf( '%02d', $webagency_i ) ); ?></span>
					</div>
					<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
					<div class="card__footer">
						<?php if ( '' !== $webagency_timeline ) : ?>
							<span class="tag"><?php echo esc_html( $webagency_timeline ); ?></span>
						<?php else : ?>
							<span></span>
						<?php endif; ?>
						<span class="card__arrow"><?php webagency_icon( 'arrow-up-right' ); ?></span>
					</div>
				</article>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</div>
</section>
