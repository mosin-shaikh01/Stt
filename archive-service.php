<?php
/**
 * Services archive (/services/): hero, every service as a card with its main
 * features (menu order, see webagency_order_post_types()), then the process.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<?php get_template_part( 'template-parts/page-hero', null, webagency_archive_intro( 'service' ) ); ?>

	<section class="section section--tight-top" aria-label="<?php esc_attr_e( 'All services', 'webagency' ); ?>">
		<div class="container container--wide">
			<?php if ( have_posts() ) : ?>
				<div class="services-grid services-grid--archive" data-reveal="stagger">
					<?php
					$webagency_i = 0;
					while ( have_posts() ) :
						the_post();
						++$webagency_i;
						get_template_part(
							'template-parts/cards/service-card',
							null,
							array(
								'index'    => $webagency_i,
								'features' => 4,
								'heading'  => 'h2',
							)
						);
					endwhile;
					?>
				</div>
			<?php else : ?>
				<p class="lede"><?php esc_html_e( 'Services are on their way. In the meantime, tell us what you need.', 'webagency' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/home/process' ); ?>
</main>
<?php
get_footer();
