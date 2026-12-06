<?php
/**
 * About: our story. Featured image on one side, the page content on the other.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_badge = (string) webagency_page_field( 'about_story_badge_value' );
$webagency_has_text = '' !== trim( get_the_content() );
?>
<section class="section about-story" id="about-story" aria-labelledby="about-story-title">
	<div class="container container--wide about-story__grid<?php echo has_post_thumbnail() ? '' : ' no-media'; ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="about-story__media">
				<figure class="media-frame about-story__img" data-clip="up">
					<?php the_post_thumbnail( 'large', array( 'sizes' => '(min-width: 60em) 45vw, 100vw', 'alt' => '', 'data-speed' => '0.1' ) ); ?>
				</figure>
				<?php if ( '' !== $webagency_badge ) : ?>
					<div class="about-story__badge" data-reveal="scale" data-reveal-delay="0.3">
						<span class="about-story__badge-label"><?php echo esc_html( webagency_page_field( 'about_story_badge_label' ) ); ?></span>
						<span class="about-story__badge-value text-gradient"><?php echo esc_html( $webagency_badge ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="about-story__copy">
			<div class="section-head">
				<p class="eyebrow" data-reveal><?php echo esc_html( webagency_page_field( 'about_story_eyebrow' ) ); ?></p>
				<h2 class="section-head__title" id="about-story-title" data-split><?php webagency_page_title( 'about_story' ); ?></h2>
			</div>
			<?php if ( $webagency_has_text ) : ?>
				<div class="prose about-story__text" data-reveal>
					<?php the_content(); ?>
				</div>
			<?php endif; ?>
			<?php if ( ! has_post_thumbnail() && '' !== $webagency_badge ) : ?>
				<p class="about-story__since" data-reveal>
					<span class="about-story__badge-label"><?php echo esc_html( webagency_page_field( 'about_story_badge_label' ) ); ?></span>
					<span class="about-story__badge-value text-gradient"><?php echo esc_html( $webagency_badge ); ?></span>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
