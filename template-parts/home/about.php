<?php
/**
 * Home: who we are.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_main   = webagency_home_image( 'home_about_image' );
$webagency_small  = webagency_home_image( 'home_about_image_2' );
$webagency_points = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) webagency_home( 'home_about_points' ) ) ), 'strlen' ) );
$webagency_badge  = (string) webagency_home( 'home_about_badge_value' );
$webagency_button = (string) webagency_home( 'home_about_button_label' );
?>
<section class="section home-about" id="home-about" aria-labelledby="home-about-title">
	<div class="container container--wide home-about__grid">
		<div class="home-about__media<?php echo $webagency_small ? ' has-small' : ''; ?>">
			<figure class="home-about__img home-about__img--main" data-reveal>
				<?php
				echo $webagency_main
					? wp_get_attachment_image( $webagency_main, 'large', false, array( 'sizes' => '(min-width: 60em) 40vw, 100vw', 'loading' => 'lazy' ) )
					: '<span class="home-about__placeholder" aria-hidden="true"></span>';
				?>
			</figure>
			<?php if ( $webagency_small ) : ?>
				<div class="home-about__small-wrap" data-speed="-0.2">
					<figure class="home-about__img home-about__img--small" data-reveal data-reveal-delay="0.2">
						<?php echo wp_get_attachment_image( $webagency_small, 'large', false, array( 'sizes' => '(min-width: 60em) 20vw, 50vw', 'loading' => 'lazy' ) ); ?>
					</figure>
				</div>
			<?php endif; ?>
			<?php if ( '' !== $webagency_badge ) : ?>
				<div class="home-about__badge" data-reveal="scale" data-reveal-delay="0.3">
					<span class="home-about__badge-value text-gradient" data-count="<?php echo esc_attr( $webagency_badge ); ?>"><?php echo esc_html( $webagency_badge ); ?></span>
					<span class="home-about__badge-label"><?php echo esc_html( webagency_home( 'home_about_badge_label' ) ); ?></span>
				</div>
			<?php endif; ?>
		</div>

		<div class="home-about__copy">
			<div class="section-head">
				<p class="eyebrow" data-reveal><?php echo esc_html( webagency_home( 'home_about_eyebrow' ) ); ?></p>
				<h2 class="section-head__title" id="home-about-title" data-split><?php webagency_home_title( 'about' ); ?></h2>
				<p class="section-head__lede" data-reveal><?php echo esc_html( webagency_home( 'home_about_text' ) ); ?></p>
			</div>
			<?php if ( $webagency_points ) : ?>
				<ul class="home-about__points list-reset" data-reveal="stagger">
					<?php foreach ( $webagency_points as $webagency_point ) : ?>
						<li><span class="home-about__check"><?php webagency_icon( 'check' ); ?></span><?php echo esc_html( $webagency_point ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( '' !== $webagency_button ) : ?>
				<div data-reveal>
					<?php webagency_button( $webagency_button, (string) webagency_home( 'home_about_button_url' ), array( 'variant' => 'outline', 'icon' => 'arrow-up-right' ) ); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
