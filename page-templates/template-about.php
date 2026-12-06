<?php
/**
 * Template Name: About
 *
 * Hero, then the sections from webagency_about_sections(): our story (the page
 * content), values, numbers and testimonials (reused from the home page) and
 * the team grid (team_member posts). Texts are the "About page" ACF fields with
 * defaults in inc/pages.php. The footer CTA band closes the page.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
<main id="main" class="site-main about-page">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow'   => get_the_title(),
			'title'     => (string) webagency_page_field( 'about_hero_title' ),
			'highlight' => (string) webagency_page_field( 'about_hero_highlight' ),
			'text'      => has_excerpt() ? get_the_excerpt() : (string) webagency_page_field( 'about_hero_text' ),
		)
	);

	foreach ( array_keys( webagency_about_sections() ) as $webagency_section ) {
		if ( ! webagency_page_show( 'about_show_' . $webagency_section ) ) {
			continue;
		}
		if ( in_array( $webagency_section, array( 'stats', 'testimonials' ), true ) ) {
			// Same numbers and quotes as the home page (edited there).
			get_template_part( 'template-parts/home/' . $webagency_section );
		} else {
			get_template_part( 'template-parts/about/' . $webagency_section );
		}
	}
	?>
</main>
	<?php
endwhile;

get_footer();
