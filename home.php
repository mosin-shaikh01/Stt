<?php
/**
 * Blog posts page (Settings → Reading → Posts page): hero, category filter,
 * the newest post as a large card, then a grid with pagination.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_page = (int) get_option( 'page_for_posts' );
$webagency_text = $webagency_page ? get_post_field( 'post_excerpt', $webagency_page ) : '';

get_header();
?>
<main id="main" class="site-main">
	<?php
	get_template_part(
		'template-parts/page-hero',
		null,
		apply_filters(
			'webagency_blog_intro',
			array(
				'eyebrow'   => $webagency_page ? get_the_title( $webagency_page ) : __( 'Blog', 'webagency' ),
				'title'     => __( 'Ideas, guides and', 'webagency' ),
				'highlight' => __( 'lessons learned.', 'webagency' ),
				'text'      => '' !== trim( $webagency_text ) ? wp_strip_all_tags( $webagency_text ) : __( 'Practical writing on design, development and growing a business online, from the people who build it every day.', 'webagency' ),
				'after'     => 'webagency_blog_filter_bar',
			)
		)
	);

	get_template_part( 'template-parts/blog/loop', null, array( 'featured' => true ) );
	?>
</main>
<?php
get_footer();
