<?php
/**
 * Home: scrolling words.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_words = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) webagency_home( 'home_marquee_items' ) ) ), 'strlen' ) );
if ( ! $webagency_words ) {
	return;
}
$webagency_styles = array( '', 'text-outline', '', 'text-gradient' );
?>
<section class="home-marquee" aria-label="<?php esc_attr_e( 'What we do', 'webagency' ); ?>">
	<p class="screen-reader-text"><?php echo esc_html( implode( ', ', $webagency_words ) ); ?></p>
	<div class="marquee marquee--animate" aria-hidden="true">
		<?php for ( $webagency_copy = 0; $webagency_copy < 2; $webagency_copy++ ) : ?>
			<ul class="marquee__track">
				<?php foreach ( $webagency_words as $webagency_i => $webagency_word ) : ?>
					<li class="marquee__item <?php echo esc_attr( $webagency_styles[ $webagency_i % 4 ] ); ?>"><?php echo esc_html( $webagency_word ); ?></li>
					<li class="marquee__item home-marquee__sep"><?php webagency_icon( 'sparkle' ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endfor; ?>
	</div>
</section>
