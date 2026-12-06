<?php
/**
 * Search results: hero with the search form, then results from every public
 * post type as cards.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_total = (int) $GLOBALS['wp_query']->found_posts;

get_header();
?>
<main id="main" class="site-main">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow'   => __( 'Search', 'webagency' ),
			/* translators: %d: number of results. */
			'title'     => sprintf( _n( '%d result for', '%d results for', $webagency_total, 'webagency' ), $webagency_total ),
			'highlight' => '“' . get_search_query( false ) . '”',
			'after'     => static function () {
				echo '<div class="page-hero__search" data-reveal data-reveal-delay="0.3">';
				get_search_form();
				echo '</div>';
			},
		)
	);

	get_template_part(
		'template-parts/blog/loop',
		null,
		array(
			'empty'  => __( 'Nothing matched your search. Try different or fewer words.', 'webagency' ),
			'label'  => __( 'Search results', 'webagency' ),
			'search' => false,
		)
	);
	?>
</main>
<?php
get_footer();
