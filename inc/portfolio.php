<?php
/**
 * Services and portfolio: queries and helpers used by the archive and single
 * templates (archive-service.php, single-service.php, archive-portfolio.php,
 * taxonomy-portfolio_category.php, single-portfolio.php).
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * Most projects listed on /work/. They all load on one page so the category
 * filter can work client-side (no pagination).
 *
 * @return int
 */
function webagency_portfolio_limit() {
	return (int) apply_filters( 'webagency_portfolio_limit', 100 );
}

/**
 * The portfolio archive shows every project (up to the limit) on one page.
 *
 * @param WP_Query $query Query.
 */
function webagency_portfolio_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'portfolio' ) || $query->is_tax( 'portfolio_category' ) ) {
		$query->set( 'posts_per_page', webagency_portfolio_limit() );
	}
}
add_action( 'pre_get_posts', 'webagency_portfolio_archive_query' );

/**
 * Enqueue the Flip filter on the portfolio archive and category pages.
 */
function webagency_portfolio_assets() {
	if ( ! is_post_type_archive( 'portfolio' ) && ! is_tax( 'portfolio_category' ) ) {
		return;
	}
	wp_enqueue_script(
		'webagency-work-filter',
		WEBAGENCY_URI . '/assets/js/work-filter.js',
		array( 'gsap', 'gsap-flip' ),
		webagency_asset_version( 'assets/js/work-filter.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'webagency_portfolio_assets', 20 );

/**
 * All published projects for the work grid, newest first. On a category page
 * this is still every project: the ones outside the category are rendered
 * hidden, so the filter can switch back to "All" without a reload.
 *
 * @return WP_Query
 */
function webagency_portfolio_grid_query() {
	if ( is_post_type_archive( 'portfolio' ) ) {
		return $GLOBALS['wp_query'];
	}
	return new WP_Query(
		array(
			'post_type'      => 'portfolio',
			'posts_per_page' => webagency_portfolio_limit(),
			'no_found_rows'  => true,
		)
	);
}

/**
 * Project categories that have published projects, for the filter bar.
 *
 * @return WP_Term[]
 */
function webagency_portfolio_filter_terms() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'portfolio_category',
			'hide_empty' => true,
			'orderby'    => 'name',
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Terms of a project (empty array when none or on error).
 *
 * @param int|WP_Post|null $post Post.
 * @return WP_Term[]
 */
function webagency_project_terms( $post = null ) {
	$terms = get_the_terms( webagency_post_id( $post ), 'portfolio_category' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms : array();
}

/**
 * Projects linked to a service through the project_services relationship field.
 *
 * ACF stores the relationship as a serialized array of string IDs, so a LIKE
 * on '"<id>"' matches it exactly (same meta key with ACF off).
 *
 * @param int $service_id Service ID.
 * @param int $limit      Most projects.
 * @return WP_Query
 */
function webagency_service_projects( $service_id, $limit = 4 ) {
	return new WP_Query(
		array(
			'post_type'      => 'portfolio',
			'posts_per_page' => $limit,
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- a handful of posts.
				array(
					'key'     => 'project_services',
					'value'   => '"' . (int) $service_id . '"',
					'compare' => 'LIKE',
				),
			),
		)
	);
}

/**
 * The testimonial linked to a project (testimonial_project field), or null.
 *
 * @param int $project_id Project ID.
 * @return WP_Post|null
 */
function webagency_project_testimonial( $project_id ) {
	$posts = get_posts(
		array(
			'post_type'        => 'testimonial',
			'numberposts'      => 1,
			'suppress_filters' => false,
			'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- single lookup.
				array(
					'key'   => 'testimonial_project',
					'value' => (int) $project_id,
				),
			),
		)
	);
	return $posts ? $posts[0] : null;
}

/**
 * The project after this one (the next older), wrapping round to the newest.
 *
 * @return WP_Post|null Null when this is the only project.
 */
function webagency_next_project() {
	$next = get_previous_post();
	if ( ! $next ) {
		$newest = get_posts(
			array(
				'post_type'        => 'portfolio',
				'numberposts'      => 1,
				'exclude'          => array( get_the_ID() ),
				'suppress_filters' => false,
			)
		);
		$next   = $newest ? $newest[0] : null;
	}
	return $next instanceof WP_Post ? $next : null;
}

/**
 * Split a project's content into its gallery and the rest.
 *
 * The first [gallery] shortcode becomes the case-study gallery (its attachment
 * IDs) and every [gallery] shortcode is removed from the text. Block galleries
 * stay in the content and are styled there.
 *
 * @param WP_Post $post Post.
 * @return array { @type int[] $ids Gallery image IDs. @type string $content Raw content without galleries. }
 */
function webagency_project_gallery( $post ) {
	$content = $post->post_content;
	$ids     = array();

	if ( has_shortcode( $content, 'gallery' ) ) {
		$pattern = '/' . get_shortcode_regex( array( 'gallery' ) ) . '/';
		if ( preg_match( $pattern, $content, $match ) ) {
			$atts = shortcode_parse_atts( $match[3] );
			if ( ! empty( $atts['ids'] ) ) {
				$ids = array_filter( array_map( 'absint', explode( ',', $atts['ids'] ) ) );
			} else {
				$ids = wp_list_pluck( get_attached_media( 'image', $post->ID ), 'ID' );
			}
		}
		$content = preg_replace( $pattern, '', $content );
	}

	return array(
		'ids'     => array_values( array_filter( $ids, 'wp_attachment_is_image' ) ),
		'content' => $content,
	);
}

/**
 * Print a page hero heading: plain text plus an optional gradient highlight.
 *
 * @param string $title     Title text.
 * @param string $highlight Highlighted end of the title.
 */
function webagency_hero_title( $title, $highlight = '' ) {
	echo esc_html( $title );
	if ( '' !== $highlight ) {
		echo ' <span class="text-gradient">' . esc_html( $highlight ) . '</span>';
	}
}

/**
 * Hero texts for the services and work archives (filterable).
 *
 * @param string $post_type service|portfolio.
 * @return array { eyebrow, title, highlight, text }
 */
function webagency_archive_intro( $post_type ) {
	$intros = array(
		'service'   => array(
			'eyebrow'   => __( 'Services', 'webagency' ),
			'title'     => __( 'Everything your website needs to', 'webagency' ),
			'highlight' => __( 'perform.', 'webagency' ),
			'text'      => __( 'Strategy, design, development and growth from one senior team. Pick a single service or combine them into one project with one fixed price.', 'webagency' ),
		),
		'portfolio' => array(
			'eyebrow'   => __( 'Our work', 'webagency' ),
			'title'     => __( 'Projects that', 'webagency' ),
			'highlight' => __( 'moved the needle.', 'webagency' ),
			'text'      => __( 'A selection of websites, shops and products we designed and built, and what changed for the people who run them.', 'webagency' ),
		),
	);
	$intro  = isset( $intros[ $post_type ] ) ? $intros[ $post_type ] : $intros['portfolio'];
	return apply_filters( 'webagency_archive_intro', $intro, $post_type );
}

/**
 * Menu highlighting on service and project views.
 *
 * WordPress marks the posts page ("Blog") as current_page_parent on every
 * custom post type view, and on search results and 404s. Drop it there, and on
 * services and work views mark the menu item that links to the matching archive
 * (/services/ or /work/) instead.
 *
 * @param WP_Post[] $items Menu items.
 * @return WP_Post[]
 */
function webagency_cpt_menu_highlight( $items ) {
	if ( is_search() || is_404() ) {
		foreach ( $items as $item ) {
			$item->classes = array_values( array_diff( (array) $item->classes, array( 'current_page_parent' ) ) );
		}
		return $items;
	}
	if ( is_singular( array( 'service', 'portfolio' ) ) || is_post_type_archive( array( 'service', 'portfolio' ) ) || is_tax( 'portfolio_category' ) ) {
		$type    = ( is_singular( 'service' ) || is_post_type_archive( 'service' ) ) ? 'service' : 'portfolio';
		$archive = untrailingslashit( (string) get_post_type_archive_link( $type ) );
		$posts   = (int) get_option( 'page_for_posts' );

		foreach ( $items as $item ) {
			$classes = (array) $item->classes;
			if ( $posts && (int) $item->object_id === $posts && 'page' === $item->object ) {
				$classes = array_diff( $classes, array( 'current_page_parent' ) );
			}
			if ( $archive && untrailingslashit( (string) $item->url ) === $archive && ! in_array( 'current-menu-item', $classes, true ) ) {
				$classes[] = 'current-menu-ancestor';
			}
			$item->classes = array_values( $classes );
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'webagency_cpt_menu_highlight' );
