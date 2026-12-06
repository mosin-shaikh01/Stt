<?php
/**
 * Single service: hero, description with "what's included", the service's own
 * process (service_step_1..4), related projects and the other services.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$webagency_id       = get_the_ID();
	$webagency_tagline  = (string) webagency_field( 'service_tagline' );
	$webagency_price    = (string) webagency_field( 'service_price' );
	$webagency_timeline = (string) webagency_field( 'service_timeline' );
	$webagency_features = webagency_field_lines( 'service_features' );
	$webagency_steps    = webagency_field_rows( 'service_step', 4, array( 'title', 'text' ) );
	$webagency_projects = webagency_service_projects( $webagency_id, 4 );
	$webagency_cta      = webagency_cta();
	$webagency_archive  = get_post_type_archive_link( 'service' );
	?>
<main id="main" class="site-main">
	<section class="service-hero has-glow" aria-labelledby="service-title">
		<span class="glow glow--brand glow--float service-hero__glow" aria-hidden="true"></span>
		<div class="container container--wide service-hero__grid">
			<div class="service-hero__copy">
				<?php if ( $webagency_archive ) : ?>
					<a class="back-link" href="<?php echo esc_url( $webagency_archive ); ?>" data-reveal><?php webagency_icon( 'arrow-right' ); ?><?php esc_html_e( 'All services', 'webagency' ); ?></a>
				<?php endif; ?>
				<p class="service-hero__eyebrow" data-reveal>
					<span class="card__icon"><?php webagency_icon( (string) webagency_field( 'service_icon', null, 'code' ) ); ?></span>
					<span class="eyebrow"><?php esc_html_e( 'Service', 'webagency' ); ?></span>
				</p>
				<h1 class="service-hero__title" id="service-title" data-split="words"><?php the_title(); ?></h1>
				<?php if ( '' !== $webagency_tagline ) : ?>
					<p class="service-hero__tagline text-gradient" data-reveal data-reveal-delay="0.15"><?php echo esc_html( $webagency_tagline ); ?></p>
				<?php endif; ?>
				<?php if ( '' === $webagency_tagline && has_excerpt() ) : ?>
					<p class="lede" data-reveal data-reveal-delay="0.2"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $webagency_timeline || '' !== $webagency_price ) : ?>
					<dl class="service-hero__facts" data-reveal data-reveal-delay="0.25">
						<?php if ( '' !== $webagency_timeline ) : ?>
							<div><dt><?php esc_html_e( 'Timeline', 'webagency' ); ?></dt><dd><?php echo esc_html( $webagency_timeline ); ?></dd></div>
						<?php endif; ?>
						<?php if ( '' !== $webagency_price ) : ?>
							<div><dt><?php esc_html_e( 'Investment', 'webagency' ); ?></dt><dd><?php echo esc_html( $webagency_price ); ?></dd></div>
						<?php endif; ?>
					</dl>
				<?php endif; ?>

				<div class="cluster" data-reveal data-reveal-delay="0.3">
					<?php
					webagency_button( $webagency_cta['label'], $webagency_cta['url'], array( 'variant' => 'gradient', 'icon' => 'arrow-up-right', 'magnetic' => true ) );
					if ( $webagency_projects->have_posts() ) {
						webagency_button( __( 'See related work', 'webagency' ), '#service-work', array( 'variant' => 'outline' ) );
					}
					?>
				</div>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="media-frame service-hero__media" data-clip>
					<?php the_post_thumbnail( 'webagency-card', array( 'sizes' => '(min-width: 60em) 40vw, 92vw', 'alt' => '', 'data-speed' => '-0.08', 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?>
				</figure>
			<?php endif; ?>
		</div>
	</section>

	<section class="section section--tight-top" aria-label="<?php esc_attr_e( 'About this service', 'webagency' ); ?>">
		<div class="container container--wide service-body">
			<div class="prose service-body__content" data-reveal>
				<?php the_content(); ?>
			</div>

			<?php if ( $webagency_features ) : ?>
				<aside class="card service-body__included" aria-labelledby="service-included-title" data-reveal>
					<h2 class="service-body__title" id="service-included-title"><?php esc_html_e( 'What’s included', 'webagency' ); ?></h2>
					<ul class="check-list list-reset">
						<?php foreach ( $webagency_features as $webagency_feature ) : ?>
							<li><span class="check-list__icon"><?php webagency_icon( 'check' ); ?></span><?php echo esc_html( $webagency_feature ); ?></li>
						<?php endforeach; ?>
					</ul>
					<?php webagency_button( __( 'Get a quote', 'webagency' ), $webagency_cta['url'], array( 'variant' => 'primary', 'icon' => 'arrow-up-right', 'class' => 'btn--block' ) ); ?>
				</aside>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $webagency_steps ) : ?>
		<section class="section home-process service-process" aria-labelledby="service-process-title">
			<div class="container container--wide">
				<div class="section-head section-head--center">
					<p class="eyebrow" data-reveal><?php esc_html_e( 'How it works', 'webagency' ); ?></p>
					<h2 class="section-head__title" id="service-process-title" data-split>
						<?php webagency_hero_title( __( 'How we deliver', 'webagency' ), get_the_title() ); ?>
					</h2>
				</div>
				<div class="home-process__wrap">
					<div class="home-process__line" aria-hidden="true"><span data-scrub-line></span></div>
					<ol class="home-process__steps list-reset" data-reveal="stagger" style="--steps: <?php echo (int) count( $webagency_steps ); ?>;">
						<?php foreach ( $webagency_steps as $webagency_n => $webagency_step ) : ?>
							<li class="home-process__step">
								<span class="home-process__dot" aria-hidden="true"></span>
								<span class="home-process__num"><?php echo esc_html( sprintf( '%02d', $webagency_n + 1 ) ); ?></span>
								<h3 class="home-process__title"><?php echo esc_html( $webagency_step['title'] ); ?></h3>
								<?php if ( '' !== (string) $webagency_step['text'] ) : ?>
									<p class="home-process__text"><?php echo esc_html( $webagency_step['text'] ); ?></p>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $webagency_projects->have_posts() ) : ?>
		<section class="section" id="service-work" aria-labelledby="service-work-title">
			<div class="container container--wide">
				<div class="section-head section-head--split">
					<p class="eyebrow" data-reveal><?php esc_html_e( 'Related work', 'webagency' ); ?></p>
					<h2 class="section-head__title" id="service-work-title" data-split><?php webagency_hero_title( __( 'Recent', 'webagency' ), /* translators: %s: service name. */ sprintf( __( '%s projects.', 'webagency' ), get_the_title() ) ); ?></h2>
					<div class="section-head__aside" data-reveal>
						<?php webagency_button( __( 'All projects', 'webagency' ), get_post_type_archive_link( 'portfolio' ), array( 'variant' => 'outline', 'size' => 'sm', 'icon' => 'arrow-up-right' ) ); ?>
					</div>
				</div>
				<ul class="work-grid list-reset" data-reveal="stagger">
					<?php
					while ( $webagency_projects->have_posts() ) :
						$webagency_projects->the_post();
						?>
						<li class="work-grid__item"><?php get_template_part( 'template-parts/cards/work-card' ); ?></li>
					<?php endwhile; ?>
				</ul>
			</div>
		</section>
		<?php
	endif;
	wp_reset_postdata();

	$webagency_others = new WP_Query(
		array(
			'post_type'      => 'service',
			'posts_per_page' => 3,
			'post__not_in'   => array( $webagency_id ),
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);
	if ( $webagency_others->have_posts() ) :
		?>
		<section class="section section--tight-top" aria-labelledby="service-more-title">
			<div class="container container--wide">
				<div class="section-head section-head--split">
					<p class="eyebrow" data-reveal><?php esc_html_e( 'Keep exploring', 'webagency' ); ?></p>
					<h2 class="section-head__title" id="service-more-title" data-split><?php webagency_hero_title( __( 'More ways we', 'webagency' ), __( 'can help.', 'webagency' ) ); ?></h2>
					<?php if ( $webagency_archive ) : ?>
						<div class="section-head__aside" data-reveal>
							<?php webagency_button( __( 'All services', 'webagency' ), $webagency_archive, array( 'variant' => 'outline', 'size' => 'sm', 'icon' => 'arrow-up-right' ) ); ?>
						</div>
					<?php endif; ?>
				</div>
				<div class="services-grid" data-reveal="stagger">
					<?php
					while ( $webagency_others->have_posts() ) :
						$webagency_others->the_post();
						get_template_part( 'template-parts/cards/service-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
