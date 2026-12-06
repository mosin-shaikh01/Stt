<?php
/**
 * About: team grid (team_member posts, in menu order).
 *
 * Name and role sit under the portrait. On devices that can hover, the bio and
 * links slide up over the portrait on hover or keyboard focus; on touch screens
 * they show under the name. The bio is always in the DOM for screen readers.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_team = webagency_team_query();
if ( ! $webagency_team->have_posts() ) {
	return;
}
$webagency_lede = (string) webagency_page_field( 'about_team_text' );
?>
<section class="section about-team" id="about-team" aria-labelledby="about-team-title">
	<div class="container container--wide">
		<div class="section-head section-head--center">
			<p class="eyebrow" data-reveal><?php echo esc_html( webagency_page_field( 'about_team_eyebrow' ) ); ?></p>
			<h2 class="section-head__title" id="about-team-title" data-split><?php webagency_page_title( 'about_team' ); ?></h2>
			<?php if ( '' !== $webagency_lede ) : ?>
				<p class="section-head__lede" data-reveal><?php echo esc_html( $webagency_lede ); ?></p>
			<?php endif; ?>
		</div>

		<ul class="team-grid list-reset" data-reveal="stagger">
			<?php
			while ( $webagency_team->have_posts() ) :
				$webagency_team->the_post();
				$webagency_name  = get_the_title();
				$webagency_role  = (string) webagency_field( 'team_role' );
				$webagency_bio   = wp_strip_all_tags( get_the_content() );
				$webagency_email = sanitize_email( (string) webagency_field( 'team_email' ) );
				$webagency_links = array_filter(
					array(
						/* translators: %s: person's name. */
						'linkedin' => array( (string) webagency_field( 'team_linkedin' ), __( '%s on LinkedIn', 'webagency' ) ),
						/* translators: %s: person's name. */
						'x'        => array( (string) webagency_field( 'team_x' ), __( '%s on X', 'webagency' ) ),
						/* translators: %s: person's name. */
						'globe'    => array( (string) webagency_field( 'team_website' ), __( '%s’s website', 'webagency' ) ),
						/* translators: %s: person's name. */
						'mail'     => array( $webagency_email ? 'mailto:' . $webagency_email : '', __( 'Email %s', 'webagency' ) ),
					),
					function ( $link ) {
						return '' !== $link[0];
					}
				);
				?>
				<li class="team-card<?php echo ( '' !== $webagency_bio || $webagency_links ) ? ' has-details' : ''; ?>">
					<div class="team-card__frame">
						<figure class="team-card__media">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'large', array( 'sizes' => '(min-width: 75em) 22vw, (min-width: 40em) 45vw, 100vw', 'alt' => '', 'loading' => 'lazy' ) ); ?>
							<?php else : ?>
								<span class="team-card__initial" aria-hidden="true"><?php echo esc_html( mb_substr( $webagency_name, 0, 1 ) ); ?></span>
							<?php endif; ?>
						</figure>
						<?php if ( '' !== $webagency_bio || $webagency_links ) : ?>
							<div class="team-card__details">
								<?php if ( '' !== $webagency_bio ) : ?>
									<p class="team-card__bio"><?php echo esc_html( $webagency_bio ); ?></p>
								<?php endif; ?>
								<?php if ( $webagency_links ) : ?>
									<ul class="team-card__links list-reset">
										<?php foreach ( $webagency_links as $webagency_icon => $webagency_link ) : ?>
											<li>
												<a href="<?php echo esc_url( $webagency_link[0] ); ?>"<?php echo 'mail' === $webagency_icon ? '' : ' target="_blank" rel="noopener"'; ?> aria-label="<?php echo esc_attr( sprintf( $webagency_link[1], $webagency_name ) ); ?>">
													<?php webagency_icon( $webagency_icon ); ?>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
					<h3 class="team-card__name"><?php echo esc_html( $webagency_name ); ?></h3>
					<?php if ( '' !== $webagency_role ) : ?>
						<p class="team-card__role"><?php echo esc_html( $webagency_role ); ?></p>
					<?php endif; ?>
				</li>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</ul>
	</div>
</section>
