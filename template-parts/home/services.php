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
				get_template_part( 'template-parts/cards/service-card', null, array( 'index' => $webagency_i ) );
			endwhile;
			?>
			<?php wp_reset_postdata(); ?>
		</div>
	</div>
</section>
