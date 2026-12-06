<?php
/**
 * Service card (.card--glow) for the current post in the loop. The whole card
 * is clickable through the title link.
 *
 * Args:
 *   index     int   number shown top right (0 = none)
 *   features  int   how many features to list (0 = none, default 0)
 *   heading   string h2|h3 (default h3)
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_card = wp_parse_args(
	$args,
	array(
		'index'    => 0,
		'features' => 0,
		'heading'  => 'h3',
	)
);
$webagency_tag      = 'h2' === $webagency_card['heading'] ? 'h2' : 'h3';
$webagency_timeline = (string) webagency_field( 'service_timeline' );
$webagency_features = $webagency_card['features'] ? array_slice( webagency_field_lines( 'service_features' ), 0, (int) $webagency_card['features'] ) : array();
?>
<article class="card card--glow service-card<?php echo $webagency_features ? ' service-card--full' : ''; ?>">
	<div class="service-card__top">
		<span class="card__icon"><?php webagency_icon( (string) webagency_field( 'service_icon', null, 'code' ) ); ?></span>
		<?php if ( $webagency_card['index'] ) : ?>
			<span class="card__index"><?php echo esc_html( sprintf( '%02d', (int) $webagency_card['index'] ) ); ?></span>
		<?php endif; ?>
	</div>
	<<?php echo esc_html( $webagency_tag ); ?> class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo esc_html( $webagency_tag ); ?>>
	<p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
	<?php if ( $webagency_features ) : ?>
		<ul class="service-card__features list-reset">
			<?php foreach ( $webagency_features as $webagency_feature ) : ?>
				<li><?php webagency_icon( 'check' ); ?><?php echo esc_html( $webagency_feature ); ?></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<div class="card__footer">
		<?php if ( '' !== $webagency_timeline ) : ?>
			<span class="tag"><?php echo esc_html( $webagency_timeline ); ?></span>
		<?php else : ?>
			<span></span>
		<?php endif; ?>
		<span class="card__arrow"><?php webagency_icon( 'arrow-up-right' ); ?></span>
	</div>
</article>
