<?php
/**
 * Page hero for archives and listing pages.
 *
 * Args (get_template_part( 'template-parts/page-hero', null, $args )):
 *   eyebrow    string  small label above the title
 *   title      string  plain part of the h1
 *   highlight  string  gradient end of the h1
 *   text       string  lede (plain text)
 *   id         string  h1 id (default page-title)
 *   glow       string  glow modifier: brand|cyan|violet (default brand)
 *   after      callable optional, printed under the lede (buttons, filters)
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_hero = wp_parse_args(
	$args,
	array(
		'eyebrow'   => '',
		'title'     => '',
		'highlight' => '',
		'text'      => '',
		'id'        => 'page-title',
		'glow'      => 'brand',
		'after'     => null,
	)
);
?>
<section class="page-hero has-glow" aria-labelledby="<?php echo esc_attr( $webagency_hero['id'] ); ?>">
	<span class="glow glow--<?php echo esc_attr( $webagency_hero['glow'] ); ?> glow--float page-hero__glow" aria-hidden="true"></span>
	<div class="container container--wide page-hero__inner">
		<?php if ( '' !== $webagency_hero['eyebrow'] ) : ?>
			<p class="eyebrow" data-reveal><?php echo esc_html( $webagency_hero['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1 class="page-hero__title" id="<?php echo esc_attr( $webagency_hero['id'] ); ?>" data-split="words"><?php webagency_hero_title( $webagency_hero['title'], $webagency_hero['highlight'] ); ?></h1>
		<?php if ( '' !== $webagency_hero['text'] ) : ?>
			<p class="page-hero__text lede" data-reveal data-reveal-delay="0.2"><?php echo esc_html( $webagency_hero['text'] ); ?></p>
		<?php endif; ?>
		<?php
		if ( is_callable( $webagency_hero['after'] ) ) {
			call_user_func( $webagency_hero['after'] );
		}
		?>
	</div>
</section>
