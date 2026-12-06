<?php
/**
 * Archives: categories, tags, authors and dates. (Services and projects have
 * their own archive templates.)
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_desc = wp_strip_all_tags( get_the_archive_description() );
if ( '' === trim( $webagency_desc ) ) {
	$webagency_total = (int) $GLOBALS['wp_query']->found_posts;
	/* translators: %d: number of articles. */
	$webagency_desc = sprintf( _n( '%d article', '%d articles', $webagency_total, 'webagency' ), $webagency_total );
}

get_header();
?>
<main id="main" class="site-main">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		array(
			'eyebrow' => webagency_archive_label(),
			'title'   => wp_strip_all_tags( get_the_archive_title() ),
			'text'    => $webagency_desc,
			'after'   => is_category() ? 'webagency_blog_filter_bar' : null,
		)
	);

	get_template_part( 'template-parts/blog/loop' );
	?>
</main>
<?php
get_footer();
