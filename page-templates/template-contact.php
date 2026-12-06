<?php
/**
 * Template Name: Contact
 *
 * Intro (page content), contact details from the Customizer, socials and the
 * Contact Form 7 form chosen in Theme Options, then a click-to-load map and the
 * FAQ. Headings and FAQ items are the "Contact page" ACF fields (defaults in
 * inc/pages.php). The footer CTA band is hidden here.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'webagency_show_footer_cta', '__return_false' );

$webagency_contact = webagency_contact_info();
$webagency_form    = webagency_contact_form_html();
$webagency_map     = webagency_contact_map();

get_header();

while ( have_posts() ) :
	the_post();
	?>
<main id="main" class="site-main">
	<section class="contact-hero has-glow" aria-labelledby="contact-title">
		<span class="glow glow--brand glow--float contact-hero__glow" aria-hidden="true"></span>
		<div class="container container--wide stack" style="--stack-gap: var(--space-6);">
			<p class="eyebrow" data-reveal><?php the_title(); ?></p>
			<h1 class="contact-hero__title" id="contact-title" data-split="words">
				<?php webagency_page_title( 'contact_hero' ); ?>
			</h1>
			<?php if ( '' !== trim( get_the_content() ) ) : ?>
				<div class="lede" data-reveal data-reveal-delay="0.2"><?php the_content(); ?></div>
			<?php endif; ?>
		</div>
	</section>

	<div class="container container--wide contact-layout">
		<aside class="contact-info" aria-label="<?php esc_attr_e( 'Contact details', 'webagency' ); ?>">
			<div class="contact-info__list" data-reveal="stagger">
				<?php if ( $webagency_contact['email'] ) : ?>
					<a class="contact-info__item" href="<?php echo esc_url( 'mailto:' . $webagency_contact['email'] ); ?>">
						<span class="contact-info__icon"><?php webagency_icon( 'mail' ); ?></span>
						<span><span class="contact-info__label"><?php esc_html_e( 'Email us', 'webagency' ); ?></span><span class="contact-info__value"><?php echo esc_html( $webagency_contact['email'] ); ?></span></span>
					</a>
				<?php endif; ?>
				<?php if ( $webagency_contact['phone'] ) : ?>
					<a class="contact-info__item" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $webagency_contact['phone'] ) ); ?>">
						<span class="contact-info__icon"><?php webagency_icon( 'phone' ); ?></span>
						<span><span class="contact-info__label"><?php esc_html_e( 'Call us', 'webagency' ); ?></span><span class="contact-info__value"><?php echo esc_html( $webagency_contact['phone'] ); ?></span></span>
					</a>
				<?php endif; ?>
				<?php if ( $webagency_contact['address'] ) : ?>
					<div class="contact-info__item">
						<span class="contact-info__icon"><?php webagency_icon( 'map-pin' ); ?></span>
						<span><span class="contact-info__label"><?php esc_html_e( 'Visit us', 'webagency' ); ?></span><span class="contact-info__value"><?php echo nl2br( esc_html( $webagency_contact['address'] ) ); ?></span></span>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( has_nav_menu( 'social' ) ) : ?>
				<div class="stack" data-reveal>
					<p class="eyebrow"><?php esc_html_e( 'Follow us', 'webagency' ); ?></p>
					<nav aria-label="<?php esc_attr_e( 'Social links', 'webagency' ); ?>">
						<?php webagency_nav_menu( 'social', 'social' ); ?>
					</nav>
				</div>
			<?php endif; ?>
		</aside>

		<section class="contact-form-card" aria-labelledby="contact-form-title" data-reveal>
			<h2 class="contact-form-card__title" id="contact-form-title"><?php echo esc_html( webagency_page_field( 'contact_form_title' ) ); ?></h2>
			<?php if ( $webagency_form ) : ?>
				<?php echo $webagency_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Contact Form 7 output. ?>
			<?php elseif ( current_user_can( 'activate_plugins' ) ) : ?>
				<p class="notice"><?php esc_html_e( 'Activate Contact Form 7 and create a form to show it here.', 'webagency' ); ?></p>
			<?php elseif ( $webagency_contact['email'] ) : ?>
				<p><?php esc_html_e( 'Email us and we’ll reply within one business day:', 'webagency' ); ?> <a href="<?php echo esc_url( 'mailto:' . $webagency_contact['email'] ); ?>"><?php echo esc_html( $webagency_contact['email'] ); ?></a></p>
			<?php endif; ?>
		</section>
	</div>

	<?php
	if ( $webagency_map && webagency_page_show( 'contact_show_map' ) ) {
		get_template_part( 'template-parts/contact/map', null, array( 'map' => $webagency_map, 'address' => $webagency_contact['address'] ) );
	}
	if ( webagency_page_show( 'contact_show_faq' ) ) {
		get_template_part( 'template-parts/contact/faq', null, array( 'email' => $webagency_contact['email'] ) );
	}
	?>
</main>
	<?php
endwhile;

get_footer();
