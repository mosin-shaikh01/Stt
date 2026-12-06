<?php
/**
 * Site footer: closing CTA band, footer columns, bottom bar, page-transition overlay.
 *
 * Hide the CTA band on a template with: add_filter( 'webagency_show_footer_cta', '__return_false' ).
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_cta     = webagency_cta();
$webagency_contact = webagency_contact_info();
$webagency_name    = get_bloginfo( 'name', 'display' );
$webagency_tagline = get_bloginfo( 'description', 'display' );
?>

<footer class="site-footer" id="site-footer">

	<?php if ( apply_filters( 'webagency_show_footer_cta', true ) ) : ?>
		<section class="footer-cta has-glow" aria-labelledby="footer-cta-title">
			<span class="glow glow--brand glow--float footer-cta__glow" aria-hidden="true"></span>
			<div class="container container--wide footer-cta__inner">
				<div class="stack footer-cta__copy" style="--stack-gap: var(--space-6);">
					<p class="eyebrow" data-reveal><?php esc_html_e( 'Have a project in mind?', 'webagency' ); ?></p>
					<h2 class="footer-cta__title" id="footer-cta-title" data-split>
						<?php esc_html_e( 'Let’s build something', 'webagency' ); ?>
						<span class="text-gradient"><?php esc_html_e( 'remarkable.', 'webagency' ); ?></span>
					</h2>
					<?php if ( $webagency_contact['email'] ) : ?>
						<p data-reveal>
							<a class="footer-cta__email" href="<?php echo esc_url( 'mailto:' . $webagency_contact['email'] ); ?>"><?php echo esc_html( $webagency_contact['email'] ); ?></a>
						</p>
					<?php endif; ?>
				</div>
				<div class="footer-cta__action" data-reveal="scale">
					<a class="btn-orb" href="<?php echo esc_url( $webagency_cta['url'] ); ?>" data-magnetic="0.5" data-cursor="hide">
						<span><?php echo esc_html( $webagency_cta['label'] ); ?></span>
					</a>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<div class="footer-main">
		<div class="container container--wide footer-main__grid">
			<div class="footer-brand stack" style="--stack-gap: var(--space-6);">
				<?php webagency_site_logo( 'footer-brand__logo' ); ?>
				<p class="footer-brand__text">
					<?php
					echo $webagency_tagline
						? esc_html( $webagency_tagline )
						: esc_html__( 'A digital studio for websites, brands and growth. Designed and built to move.', 'webagency' );
					?>
				</p>
				<?php if ( has_nav_menu( 'social' ) ) : ?>
					<nav aria-label="<?php esc_attr_e( 'Social links', 'webagency' ); ?>">
						<?php webagency_nav_menu( 'social', 'social' ); ?>
					</nav>
				<?php endif; ?>
			</div>

			<div class="footer-col">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php else : ?>
					<nav class="widget" aria-labelledby="footer-explore">
						<h2 class="widget__title footer__heading" id="footer-explore"><?php esc_html_e( 'Explore', 'webagency' ); ?></h2>
						<?php webagency_nav_menu( has_nav_menu( 'footer' ) ? 'footer' : 'primary', 'plain', array( 'depth' => 1 ) ); ?>
					</nav>
				<?php endif; ?>
			</div>

			<div class="footer-col">
				<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				<?php else : ?>
					<section class="widget" aria-labelledby="footer-contact">
						<h2 class="widget__title footer__heading" id="footer-contact"><?php esc_html_e( 'Contact', 'webagency' ); ?></h2>
						<ul class="footer-contact list-reset">
							<?php if ( $webagency_contact['email'] ) : ?>
								<li><?php webagency_icon( 'mail' ); ?><a href="<?php echo esc_url( 'mailto:' . $webagency_contact['email'] ); ?>"><?php echo esc_html( $webagency_contact['email'] ); ?></a></li>
							<?php endif; ?>
							<?php if ( $webagency_contact['phone'] ) : ?>
								<li><?php webagency_icon( 'phone' ); ?><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $webagency_contact['phone'] ) ); ?>"><?php echo esc_html( $webagency_contact['phone'] ); ?></a></li>
							<?php endif; ?>
							<?php if ( $webagency_contact['address'] ) : ?>
								<li><?php webagency_icon( 'map-pin' ); ?><span><?php echo nl2br( esc_html( $webagency_contact['address'] ) ); ?></span></li>
							<?php endif; ?>
						</ul>
					</section>
				<?php endif; ?>
			</div>

			<div class="footer-col">
				<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
					<?php dynamic_sidebar( 'footer-3' ); ?>
				<?php else : ?>
					<section class="widget" aria-labelledby="footer-next">
						<h2 class="widget__title footer__heading" id="footer-next"><?php esc_html_e( 'Next step', 'webagency' ); ?></h2>
						<p class="text-muted"><?php esc_html_e( 'Tell us where you want to be. We reply within one business day.', 'webagency' ); ?></p>
						<?php webagency_button( $webagency_cta['label'], $webagency_cta['url'], array( 'variant' => 'outline', 'size' => 'sm', 'icon' => 'arrow-up-right' ) ); ?>
					</section>
				<?php endif; ?>
			</div>
		</div>

		<p class="footer-wordmark container container--wide" aria-hidden="true" data-fit-text data-speed="-0.1"><?php echo esc_html( $webagency_name ); ?></p>
	</div>

	<div class="footer-bottom">
		<div class="container container--wide footer-bottom__inner">
			<p class="footer-bottom__copy">
				&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $webagency_name ); ?>. <?php esc_html_e( 'All rights reserved.', 'webagency' ); ?>
			</p>
			<?php if ( has_nav_menu( 'footer' ) && is_active_sidebar( 'footer-1' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Footer', 'webagency' ); ?>">
					<?php webagency_nav_menu( 'footer', 'plain', array( 'menu_class' => 'menu menu--inline' ) ); ?>
				</nav>
			<?php endif; ?>
			<a class="btn btn--outline btn--circle back-to-top" href="#page" data-back-to-top data-magnetic>
				<span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'webagency' ); ?></span>
				<span class="btn__icon"><?php webagency_icon( 'arrow-up' ); ?></span>
			</a>
		</div>
	</div>
</footer>

</div><!-- #page -->

<div class="page-transition" aria-hidden="true">
	<div class="page-transition__panel">
		<div class="page-transition__mark">
			<img src="<?php echo esc_url( webagency_logo_url( 'mark' ) ); ?>" alt="" width="64" height="64">
			<span class="page-transition__count">0</span>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
