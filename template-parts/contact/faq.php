<?php
/**
 * Contact: FAQ accordion (native <details>, one open at a time where the
 * browser supports the name attribute). Opens and closes with a height
 * transition where ::details-content is supported; instant elsewhere.
 *
 * Args:
 *   email  string  shown under the intro as a fallback contact
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_faqs = webagency_contact_faqs();
if ( ! $webagency_faqs ) {
	return;
}
$webagency_email = isset( $args['email'] ) ? (string) $args['email'] : '';
$webagency_lede  = (string) webagency_page_field( 'contact_faq_text' );
?>
<section class="section contact-faq" id="contact-faq" aria-labelledby="contact-faq-title">
	<div class="container container--wide contact-faq__grid">
		<div class="contact-faq__intro">
			<div class="section-head">
				<p class="eyebrow" data-reveal><?php echo esc_html( webagency_page_field( 'contact_faq_eyebrow' ) ); ?></p>
				<h2 class="section-head__title" id="contact-faq-title" data-split><?php webagency_page_title( 'contact_faq' ); ?></h2>
				<?php if ( '' !== $webagency_lede ) : ?>
					<p class="section-head__lede" data-reveal><?php echo esc_html( $webagency_lede ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( '' !== $webagency_email ) : ?>
				<div data-reveal>
					<?php webagency_button( $webagency_email, 'mailto:' . $webagency_email, array( 'variant' => 'outline', 'icon' => 'mail' ) ); ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="faq" data-reveal="stagger">
			<?php foreach ( $webagency_faqs as $webagency_n => $webagency_faq ) : ?>
				<details class="faq__item" name="contact-faq"<?php echo 0 === $webagency_n ? ' open' : ''; ?>>
					<summary class="faq__question">
						<span><?php echo esc_html( $webagency_faq[0] ); ?></span>
						<span class="faq__icon" aria-hidden="true"><?php webagency_icon( 'plus' ); ?></span>
					</summary>
					<div class="faq__answer">
						<?php echo wp_kses_post( wpautop( $webagency_faq[1] ) ); ?>
					</div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
