<?php
/**
 * Contact: map with a click-to-load facade. Nothing is requested from Google
 * until the visitor clicks "Show map" (main.js swaps in the iframe). Without JS
 * only the "Open in Google Maps" link shows.
 *
 * Args:
 *   map      array  from webagency_contact_map(): embed, link, query
 *   address  string address shown on the facade (falls back to the query)
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_map     = isset( $args['map'] ) ? (array) $args['map'] : array();
$webagency_address = isset( $args['address'] ) && '' !== trim( (string) $args['address'] ) ? (string) $args['address'] : ( isset( $webagency_map['query'] ) ? $webagency_map['query'] : '' );
if ( empty( $webagency_map['embed'] ) ) {
	return;
}
?>
<section class="section section--tight-top contact-map" id="contact-map" aria-labelledby="contact-map-title">
	<div class="container container--wide">
		<div class="contact-map__frame" data-map-frame data-map-src="<?php echo esc_url( $webagency_map['embed'] ); ?>" data-map-title="<?php echo esc_attr( sprintf( /* translators: %s: place or address. */ __( 'Map: %s', 'webagency' ), $webagency_map['query'] ) ); ?>" data-reveal>
			<div class="contact-map__facade">
				<span class="contact-map__pin" aria-hidden="true"><?php webagency_icon( 'map-pin' ); ?></span>
				<h2 class="contact-map__title" id="contact-map-title"><?php echo esc_html( webagency_page_field( 'contact_map_title' ) ); ?></h2>
				<?php if ( '' !== $webagency_address ) : ?>
					<p class="contact-map__address"><?php echo nl2br( esc_html( $webagency_address ) ); ?></p>
				<?php endif; ?>
				<div class="contact-map__actions">
					<?php
					webagency_button(
						__( 'Show map', 'webagency' ),
						'',
						array(
							'variant' => 'gradient',
							'icon'    => 'map-pin',
							'class'   => 'contact-map__load',
							'attrs'   => array( 'data-map-load' => '' ),
						)
					);
					webagency_button(
						__( 'Open in Google Maps', 'webagency' ),
						$webagency_map['link'],
						array(
							'variant' => 'outline',
							'icon'    => 'arrow-up-right',
							'attrs'   => array(
								'target' => '_blank',
								'rel'    => 'noopener',
							),
						)
					);
					?>
				</div>
				<p class="contact-map__note"><?php esc_html_e( 'Showing the map loads it from Google Maps.', 'webagency' ); ?></p>
			</div>
		</div>
	</div>
</section>
