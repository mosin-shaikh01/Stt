<?php
/**
 * Single project, laid out as a case study: hero, meta bar, cover image,
 * overview, challenge and approach, results, gallery (clip reveals), client
 * testimonial and a large "next project" link.
 *
 * The gallery is the first [gallery] shortcode in the content (see
 * webagency_project_gallery()); the rest of the content is the overview.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$webagency_id        = get_the_ID();
	$webagency_tagline   = (string) webagency_field( 'project_tagline' );
	$webagency_client    = (string) webagency_field( 'project_client' );
	$webagency_year      = (string) webagency_field( 'project_year' );
	$webagency_url       = (string) webagency_field( 'project_url' );
	$webagency_accent    = sanitize_hex_color( (string) webagency_field( 'project_accent' ) );
	$webagency_services  = webagency_field_post_ids( 'project_services' );
	$webagency_terms     = webagency_project_terms();
	$webagency_challenge = webagency_rich_field( 'project_challenge' );
	$webagency_solution  = webagency_rich_field( 'project_solution' );
	$webagency_results   = webagency_field_rows( 'project_result', 3, array( 'value', 'label' ) );
	$webagency_gallery   = webagency_project_gallery( get_post() );
	$webagency_overview  = trim( $webagency_gallery['content'] );
	$webagency_quote     = webagency_project_testimonial( $webagency_id );
	$webagency_next      = webagency_next_project();
	$webagency_archive   = get_post_type_archive_link( 'portfolio' );
	?>
<main id="main" class="site-main case"<?php echo $webagency_accent ? ' style="--case-accent: ' . esc_attr( $webagency_accent ) . ';"' : ''; ?>>
	<section class="case-hero has-glow" aria-labelledby="case-title">
		<span class="glow glow--float case-hero__glow" aria-hidden="true"></span>
		<div class="container container--wide case-hero__inner">
			<div class="case-hero__top" data-reveal>
				<?php if ( $webagency_archive ) : ?>
					<a class="back-link" href="<?php echo esc_url( $webagency_archive ); ?>"><?php webagency_icon( 'arrow-right' ); ?><?php esc_html_e( 'All work', 'webagency' ); ?></a>
				<?php endif; ?>
				<?php if ( $webagency_terms ) : ?>
					<ul class="tag-list">
						<?php foreach ( $webagency_terms as $webagency_term ) : ?>
							<li><a class="tag" href="<?php echo esc_url( get_term_link( $webagency_term ) ); ?>"><?php echo esc_html( $webagency_term->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<h1 class="case-hero__title" id="case-title" data-split="chars"><?php the_title(); ?></h1>
			<?php if ( '' !== $webagency_tagline ) : ?>
				<p class="case-hero__tagline lede" data-reveal data-reveal-delay="0.25"><?php echo esc_html( $webagency_tagline ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<div class="container container--wide">
		<dl class="case-meta" data-reveal="stagger">
			<?php if ( '' !== $webagency_client ) : ?>
				<div class="case-meta__item"><dt><?php esc_html_e( 'Client', 'webagency' ); ?></dt><dd><?php echo esc_html( $webagency_client ); ?></dd></div>
			<?php endif; ?>
			<?php if ( '' !== $webagency_year ) : ?>
				<div class="case-meta__item"><dt><?php esc_html_e( 'Year', 'webagency' ); ?></dt><dd><?php echo esc_html( $webagency_year ); ?></dd></div>
			<?php endif; ?>
			<?php if ( $webagency_services ) : ?>
				<div class="case-meta__item">
					<dt><?php esc_html_e( 'Services', 'webagency' ); ?></dt>
					<dd>
						<?php
						$webagency_links = array();
						foreach ( $webagency_services as $webagency_service ) {
							$webagency_links[] = '<a href="' . esc_url( get_permalink( $webagency_service ) ) . '">' . esc_html( get_the_title( $webagency_service ) ) . '</a>';
						}
						echo implode( ', ', $webagency_links ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
						?>
					</dd>
				</div>
			<?php endif; ?>
			<?php if ( '' !== $webagency_url ) : ?>
				<div class="case-meta__item case-meta__item--action">
					<?php
					webagency_button(
						__( 'Visit the site', 'webagency' ),
						$webagency_url,
						array(
							'variant' => 'outline',
							'size'    => 'sm',
							'icon'    => 'arrow-up-right',
							'attrs'   => array(
								'target' => '_blank',
								'rel'    => 'noopener',
							),
						)
					);
					?>
				</div>
			<?php endif; ?>
		</dl>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="media-frame case-cover" data-clip>
				<?php the_post_thumbnail( 'webagency-hero', array( 'sizes' => '(min-width: 96rem) 96rem, 100vw', 'alt' => '', 'data-speed' => '-0.12', 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?>
			</figure>
		<?php endif; ?>
	</div>

	<?php if ( '' !== $webagency_overview ) : ?>
		<section class="section case-section" aria-labelledby="case-overview-title">
			<div class="container container--wide case-split">
				<h2 class="case-split__label eyebrow" id="case-overview-title" data-reveal><?php esc_html_e( 'Overview', 'webagency' ); ?></h2>
				<div class="prose case-overview" data-reveal>
					<?php
					// Same filters as the_content(), minus the gallery shortcode removed above.
					echo apply_filters( 'the_content', $webagency_overview ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- post content.
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( '' !== $webagency_challenge || '' !== $webagency_solution ) : ?>
		<section class="section section--tight-top case-section" aria-label="<?php esc_attr_e( 'Challenge and approach', 'webagency' ); ?>">
			<div class="container container--wide case-story">
				<?php if ( '' !== $webagency_challenge ) : ?>
					<div class="case-story__item" data-reveal>
						<span class="case-story__num" aria-hidden="true">01</span>
						<h2 class="case-story__title"><?php esc_html_e( 'The challenge', 'webagency' ); ?></h2>
						<div class="prose"><?php echo wp_kses_post( $webagency_challenge ); ?></div>
					</div>
				<?php endif; ?>
				<?php if ( '' !== $webagency_solution ) : ?>
					<div class="case-story__item" data-reveal data-reveal-delay="0.15">
						<span class="case-story__num" aria-hidden="true"><?php echo '' !== $webagency_challenge ? '02' : '01'; ?></span>
						<h2 class="case-story__title"><?php esc_html_e( 'Our approach', 'webagency' ); ?></h2>
						<div class="prose"><?php echo wp_kses_post( $webagency_solution ); ?></div>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $webagency_results ) : ?>
		<section class="section case-results has-glow" aria-labelledby="case-results-title">
			<span class="glow glow--violet case-results__glow" aria-hidden="true"></span>
			<div class="container container--wide">
				<div class="section-head">
					<p class="eyebrow" data-reveal><?php esc_html_e( 'Results', 'webagency' ); ?></p>
					<h2 class="section-head__title" id="case-results-title" data-split><?php webagency_hero_title( __( 'What', 'webagency' ), __( 'changed.', 'webagency' ) ); ?></h2>
				</div>
				<dl class="case-results__list" data-reveal="stagger" style="--results: <?php echo (int) count( $webagency_results ); ?>;">
					<?php foreach ( $webagency_results as $webagency_n => $webagency_result ) : ?>
						<div class="card case-results__item">
							<dt class="stat__label"><?php echo esc_html( $webagency_result['label'] ); ?></dt>
							<dd class="stat__value<?php echo 0 === $webagency_n ? ' text-gradient' : ''; ?>" data-count="<?php echo esc_attr( preg_replace( '/[^0-9.]/', '', $webagency_result['value'] ) ); ?>"><?php echo esc_html( $webagency_result['value'] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $webagency_gallery['ids'] ) : ?>
		<section class="section section--tight-top case-gallery" aria-label="<?php esc_attr_e( 'Project gallery', 'webagency' ); ?>">
			<div class="container container--wide case-gallery__grid">
				<?php foreach ( $webagency_gallery['ids'] as $webagency_i => $webagency_image ) : ?>
					<?php
					$webagency_wide    = 0 === $webagency_i % 3;
					$webagency_caption = wp_get_attachment_caption( $webagency_image );
					?>
					<figure class="case-gallery__item<?php echo $webagency_wide ? ' case-gallery__item--wide' : ''; ?>">
						<div class="media-frame case-gallery__media" data-clip="<?php echo $webagency_wide ? 'up' : ( 1 === $webagency_i % 3 ? 'left' : 'right' ); ?>">
							<?php
							echo wp_get_attachment_image(
								$webagency_image,
								$webagency_wide ? 'webagency-hero' : 'webagency-wide',
								false,
								array(
									'sizes'   => $webagency_wide ? '(min-width: 96rem) 96rem, 100vw' : '(min-width: 48em) 50vw, 100vw',
									'loading' => 'lazy',
								)
							);
							?>
						</div>
						<?php if ( $webagency_caption ) : ?>
							<figcaption class="case-gallery__caption"><?php echo esc_html( $webagency_caption ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	if ( $webagency_quote ) :
		$webagency_role = array_filter( array( (string) webagency_field( 'testimonial_role', $webagency_quote ), (string) webagency_field( 'testimonial_company', $webagency_quote ) ) );
		?>
		<section class="section case-quote" aria-label="<?php esc_attr_e( 'What the client said', 'webagency' ); ?>">
			<div class="container">
				<figure class="case-quote__figure" data-reveal>
					<span class="case-quote__mark" aria-hidden="true">&ldquo;</span>
					<blockquote class="case-quote__text"><?php echo wp_kses_post( wpautop( $webagency_quote->post_content ) ); ?></blockquote>
					<figcaption class="quote-card__author">
						<?php if ( has_post_thumbnail( $webagency_quote ) ) : ?>
							<?php echo get_the_post_thumbnail( $webagency_quote, 'thumbnail', array( 'class' => 'quote-card__avatar', 'alt' => '', 'loading' => 'lazy' ) ); ?>
						<?php endif; ?>
						<span>
							<span class="quote-card__name"><?php echo esc_html( get_the_title( $webagency_quote ) ); ?></span>
							<?php if ( $webagency_role ) : ?>
								<span class="quote-card__role"><?php echo esc_html( implode( ', ', $webagency_role ) ); ?></span>
							<?php endif; ?>
						</span>
					</figcaption>
				</figure>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $webagency_next ) : ?>
		<nav class="case-next" aria-label="<?php esc_attr_e( 'Next project', 'webagency' ); ?>">
			<a class="case-next__link" href="<?php echo esc_url( get_permalink( $webagency_next ) ); ?>" data-cursor="<?php esc_attr_e( 'Next', 'webagency' ); ?>">
				<?php if ( has_post_thumbnail( $webagency_next ) ) : ?>
					<span class="case-next__media" aria-hidden="true"><?php echo get_the_post_thumbnail( $webagency_next, 'webagency-hero', array( 'alt' => '', 'sizes' => '100vw', 'loading' => 'lazy' ) ); ?></span>
				<?php endif; ?>
				<span class="container container--wide case-next__inner">
					<span class="eyebrow"><?php esc_html_e( 'Next project', 'webagency' ); ?></span>
					<span class="case-next__title"><?php echo esc_html( get_the_title( $webagency_next ) ); ?></span>
					<span class="btn btn--gradient btn--circle case-next__btn" aria-hidden="true"><span class="btn__icon"><?php webagency_icon( 'arrow-up-right' ); ?></span></span>
				</span>
			</a>
		</nav>
	<?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
