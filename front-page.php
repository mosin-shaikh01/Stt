<?php
/**
 * Front page: the home sections, in the order of webagency_home_sections().
 *
 * Each section lives in template-parts/home/<slug>.php and can be switched off
 * in the "Home page" fields of the page set as the front page.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main" class="site-main site-main--flush home">
	<?php
	foreach ( array_keys( webagency_home_sections() ) as $webagency_section ) {
		if ( webagency_home_show( $webagency_section ) ) {
			get_template_part( 'template-parts/home/' . $webagency_section );
		}
	}
	?>
</main>

<?php
get_footer();
