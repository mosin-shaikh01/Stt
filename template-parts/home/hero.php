<?php
/**
 * Home: hero.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_cta       = webagency_cta();
$webagency_image     = webagency_home_image( 'home_hero_image' );
$webagency_secondary = (string) webagency_home( 'home_hero_secondary_label' );
$webagency_badge     = (string) webagency_home( 'home_hero_badge_value' );
?>
<section class="home-hero has-glow" aria-labelledby="home-hero-title">
	<div class="home-hero__grid bg-grid" aria-hidden="true"></div>
	<span class="glow glow--violet glow--float home-hero__glow home-hero__glow--a" aria-hidden="true"></span>
	<span class="glow glow--cyan glow--float home-hero__glow home-hero__glow--b" aria-hidden="true"></span>

	<div class="container container--wide home-hero__inner">
		<div class="home-hero__copy">
			<p class="eyebrow home-hero__eyebrow" data-reveal>
				<span class="home-hero__pulse" aria-hidden="true"></span>
				<?php echo esc_html( webagency_home( 'home_hero_eyebrow' ) ); ?>
			</p>
			<h1 class="display home-hero__title" id="home-hero-title" data-split="words"><?php webagency_home_title( 'hero' ); ?></h1>
			<p class="lede home-hero__text" data-reveal data-reveal-delay="0.3"><?php echo esc_html( webagency_home( 'home_hero_text' ) ); ?></p>
			<div class="cluster home-hero__actions" data-reveal="stagger" data-reveal-delay="0.45">
				<?php
				webagency_button( $webagency_cta['label'], $webagency_cta['url'], array( 'variant' => 'gradient', 'size' => 'lg', 'icon' => 'arrow-up-right', 'magnetic' => true ) );
				if ( '' !== $webagency_secondary ) {
					webagency_button( $webagency_secondary, (string) webagency_home( 'home_hero_secondary_url' ), array( 'variant' => 'outline', 'size' => 'lg' ) );
				}
				?>
			</div>
		</div>

		<div class="home-hero__visual" data-reveal="scale" data-reveal-delay="0.2">
			<figure class="home-hero__media">
				<?php
				if ( $webagency_image ) {
					echo wp_get_attachment_image(
						$webagency_image,
						'large',
						false,
						array(
							'class'         => 'home-hero__img',
							'loading'       => 'eager',
							'fetchpriority' => 'high',
							'sizes'         => '(min-width: 60em) 45vw, 100vw',
						)
					);
				} else {
					echo '<span class="home-hero__placeholder" aria-hidden="true"></span>';
				}
				?>
			</figure>

			<?php if ( '' !== $webagency_badge ) : ?>
				<div class="home-hero__badge">
					<span class="home-hero__badge-value text-gradient" data-count="<?php echo esc_attr( $webagency_badge ); ?>"><?php echo esc_html( $webagency_badge ); ?></span>
					<span class="home-hero__badge-label"><?php echo esc_html( webagency_home( 'home_hero_badge_label' ) ); ?></span>
				</div>
			<?php endif; ?>

			<a class="home-hero__spin" href="#home-next" data-magnetic="0.3" data-no-transition>
				<svg class="home-hero__spin-text" viewBox="0 0 120 120" aria-hidden="true" focusable="false">
					<defs><path id="home-hero-circle" d="M60 60m-46 0a46 46 0 1 1 92 0a46 46 0 1 1-92 0"/></defs>
					<text><textPath href="#home-hero-circle" textLength="288" lengthAdjust="spacing"><?php echo esc_html( str_repeat( __( 'Scroll to explore', 'webagency' ) . ' · ', 2 ) ); ?></textPath></text>
				</svg>
				<span class="home-hero__spin-icon"><?php webagency_icon( 'arrow-down' ); ?></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Scroll to the next section', 'webagency' ); ?></span>
			</a>
		</div>
	</div>
</section>
<span id="home-next" class="home-anchor" aria-hidden="true"></span>
