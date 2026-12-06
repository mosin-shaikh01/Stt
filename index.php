<?php
/**
 * Fallback template. Every view has its own template (home.php, archive.php,
 * single.php, page.php, search.php, 404.php, …); this only renders what none of
 * them claims, as a post grid, or a single entry's content.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

if ( is_singular() ) {
	get_template_part( 'page' );
	return;
}

get_header();
?>
<main id="main" class="site-main">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => get_bloginfo( 'name', 'display' ),
			'title'   => is_archive() ? wp_strip_all_tags( get_the_archive_title() ) : __( 'Latest', 'webagency' ),
		)
	);
	get_template_part( 'template-parts/blog/loop' );
	?>
</main>
<?php
get_footer();
