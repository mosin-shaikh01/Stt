<?php
/**
 * Home: four-step process.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_steps = array();
for ( $webagency_i = 1; $webagency_i <= 4; $webagency_i++ ) {
	$webagency_title = (string) webagency_home( "home_process_step_{$webagency_i}_title" );
	if ( '' !== $webagency_title ) {
		$webagency_steps[] = array( $webagency_title, (string) webagency_home( "home_process_step_{$webagency_i}_text" ) );
	}
}
if ( ! $webagency_steps ) {
	return;
}
?>
<section class="section home-process" id="home-process" aria-labelledby="home-process-title">
	<div class="container container--wide">
		<div class="section-head section-head--center">
			<p class="eyebrow" data-reveal><?php echo esc_html( webagency_home( 'home_process_eyebrow' ) ); ?></p>
			<h2 class="section-head__title" id="home-process-title" data-split><?php webagency_home_title( 'process' ); ?></h2>
		</div>

		<div class="home-process__wrap">
			<div class="home-process__line" aria-hidden="true"><span data-scrub-line></span></div>
			<ol class="home-process__steps list-reset" data-reveal="stagger" style="--steps: <?php echo (int) count( $webagency_steps ); ?>;">
				<?php foreach ( $webagency_steps as $webagency_n => $webagency_step ) : ?>
					<li class="home-process__step">
						<span class="home-process__dot" aria-hidden="true"></span>
						<span class="home-process__num"><?php echo esc_html( sprintf( '%02d', $webagency_n + 1 ) ); ?></span>
						<h3 class="home-process__title"><?php echo esc_html( $webagency_step[0] ); ?></h3>
						<?php if ( '' !== $webagency_step[1] ) : ?>
							<p class="home-process__text"><?php echo esc_html( $webagency_step[1] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
