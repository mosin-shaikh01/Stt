<?php
/**
 * 404: big outlined number, a way home, search, and the latest articles.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<section class="error-404 has-glow" aria-labelledby="error-title">
		<span class="glow glow--brand glow--float error-404__glow" aria-hidden="true"></span>
		<div class="container error-404__inner">
			<p class="error-404__code" aria-hidden="true" data-reveal="scale">404</p>
			<p class="eyebrow" data-reveal><?php esc_html_e( 'Page not found', 'webagency' ); ?></p>
			<h1 class="error-404__title" id="error-title" data-split="words"><?php webagency_hero_title( __( 'This page took a', 'webagency' ), __( 'wrong turn.', 'webagency' ) ); ?></h1>
			<p class="lede" data-reveal data-reveal-delay="0.2"><?php esc_html_e( 'The link may be broken or the page may have moved. Try a search, or head back to somewhere familiar.', 'webagency' ); ?></p>
			<div class="error-404__search" data-reveal data-reveal-delay="0.25"><?php get_search_form(); ?></div>
			<div class="cluster error-404__actions" data-reveal data-reveal-delay="0.3">
				<?php
				webagency_button( __( 'Back to home', 'webagency' ), home_url( '/' ), array( 'variant' => 'gradient', 'icon' => 'arrow-up-right', 'magnetic' => true ) );
				webagency_button( __( 'Read the blog', 'webagency' ), webagency_blog_url(), array( 'variant' => 'outline' ) );
				?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
