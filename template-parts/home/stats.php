<?php
/**
 * Home: why us, with counters.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_stats = array();
for ( $webagency_i = 1; $webagency_i <= 4; $webagency_i++ ) {
	$webagency_value = (string) webagency_home( "home_stat_{$webagency_i}_value" );
	if ( '' !== $webagency_value ) {
		$webagency_stats[] = array( $webagency_value, (string) webagency_home( "home_stat_{$webagency_i}_label" ) );
	}
}
$webagency_cta = webagency_cta();
?>
<section class="section home-stats has-glow" id="home-stats" aria-labelledby="home-stats-title">
	<span class="glow glow--violet glow--float home-stats__glow" aria-hidden="true"></span>
	<div class="container container--wide home-stats__grid">
		<div class="home-stats__copy">
			<div class="section-head">
				<p class="eyebrow" data-reveal><?php echo esc_html( webagency_home( 'home_stats_eyebrow' ) ); ?></p>
				<h2 class="section-head__title" id="home-stats-title" data-split><?php webagency_home_title( 'stats' ); ?></h2>
				<p class="section-head__lede" data-reveal><?php echo esc_html( webagency_home( 'home_stats_text' ) ); ?></p>
			</div>
			<div data-reveal>
				<?php webagency_button( $webagency_cta['label'], $webagency_cta['url'], array( 'variant' => 'gradient', 'icon' => 'arrow-up-right', 'magnetic' => true ) ); ?>
			</div>
		</div>

		<?php if ( $webagency_stats ) : ?>
			<dl class="home-stats__list" data-reveal="stagger">
				<?php foreach ( $webagency_stats as $webagency_n => $webagency_stat ) : ?>
					<div class="card home-stats__item">
						<dt class="stat__label"><?php echo esc_html( $webagency_stat[1] ); ?></dt>
						<dd class="stat__value<?php echo 0 === $webagency_n % 3 ? ' text-gradient' : ''; ?>" data-count="<?php echo esc_attr( $webagency_stat[0] ); ?>"><?php echo esc_html( $webagency_stat[0] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>
	</div>
</section>
