<?php
/**
 * About: values (up to four numbered field sets: icon, title, text).
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_values = array();
for ( $webagency_i = 1; $webagency_i <= 4; $webagency_i++ ) {
	$webagency_title = trim( (string) webagency_page_field( "about_value_{$webagency_i}_title" ) );
	if ( '' !== $webagency_title ) {
		$webagency_values[] = array(
			'icon'  => (string) webagency_page_field( "about_value_{$webagency_i}_icon" ),
			'title' => $webagency_title,
			'text'  => (string) webagency_page_field( "about_value_{$webagency_i}_text" ),
		);
	}
}
if ( ! $webagency_values ) {
	return;
}
$webagency_lede = (string) webagency_page_field( 'about_values_text' );
?>
<section class="section about-values has-glow" id="about-values" aria-labelledby="about-values-title">
	<span class="glow glow--cyan glow--float about-values__glow" aria-hidden="true"></span>
	<div class="container container--wide">
		<div class="section-head section-head--split">
			<p class="eyebrow" data-reveal><?php echo esc_html( webagency_page_field( 'about_values_eyebrow' ) ); ?></p>
			<h2 class="section-head__title" id="about-values-title" data-split><?php webagency_page_title( 'about_values' ); ?></h2>
			<?php if ( '' !== $webagency_lede ) : ?>
				<div class="section-head__aside" data-reveal>
					<p class="section-head__lede"><?php echo esc_html( $webagency_lede ); ?></p>
				</div>
			<?php endif; ?>
		</div>

		<ol class="about-values__grid list-reset" data-reveal="stagger">
			<?php foreach ( $webagency_values as $webagency_n => $webagency_value ) : ?>
				<li class="card card--glow about-values__card">
					<div class="about-values__top">
						<span class="card__icon"><?php webagency_icon( '' !== $webagency_value['icon'] ? $webagency_value['icon'] : 'sparkle' ); ?></span>
						<span class="card__index" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $webagency_n + 1 ) ); ?></span>
					</div>
					<h3 class="card__title"><?php echo esc_html( $webagency_value['title'] ); ?></h3>
					<?php if ( '' !== $webagency_value['text'] ) : ?>
						<p class="card__text"><?php echo esc_html( $webagency_value['text'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
