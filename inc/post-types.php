<?php
/**
 * Custom post types and taxonomies.
 *
 *   service       /services/        public, archive, ordered by menu_order
 *   portfolio     /work/            public, archive, + portfolio_category (/work-category/<slug>/)
 *   testimonial   (no URL)          admin only, pulled into sections
 *   team_member   (no URL)          admin only, pulled into the About page
 *
 * Rewrite rules are flushed on theme switch and whenever WEBAGENCY_REWRITE_VERSION
 * changes, so editing a slug here only needs a version bump.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bump when a post type / taxonomy slug or archive changes.
 */
define( 'WEBAGENCY_REWRITE_VERSION', '1' );

/**
 * Build the standard label set for a post type.
 *
 * @param string $singular Singular name (translated).
 * @param string $plural   Plural name (translated).
 * @param array  $extra    Label overrides.
 * @return array
 */
function webagency_post_type_labels( $singular, $plural, $extra = array() ) {
	return array_merge(
		array(
			'name'                  => $plural,
			'singular_name'         => $singular,
			'menu_name'             => $plural,
			'all_items'             => $plural,
			/* translators: %s: singular post type name. */
			'add_new_item'          => sprintf( __( 'Add New %s', 'webagency' ), $singular ),
			/* translators: %s: singular post type name. */
			'edit_item'             => sprintf( __( 'Edit %s', 'webagency' ), $singular ),
			/* translators: %s: singular post type name. */
			'new_item'              => sprintf( __( 'New %s', 'webagency' ), $singular ),
			/* translators: %s: singular post type name. */
			'view_item'             => sprintf( _x( 'View %s', 'single item', 'webagency' ), $singular ),
			/* translators: %s: plural post type name. */
			'view_items'            => sprintf( _x( 'View %s', 'all items', 'webagency' ), $plural ),
			/* translators: %s: plural post type name. */
			'search_items'          => sprintf( __( 'Search %s', 'webagency' ), $plural ),
			/* translators: %s: plural post type name (lowercase). */
			'not_found'             => sprintf( __( 'No %s found.', 'webagency' ), strtolower( $plural ) ),
			/* translators: %s: plural post type name (lowercase). */
			'not_found_in_trash'    => sprintf( __( 'No %s found in Trash.', 'webagency' ), strtolower( $plural ) ),
			/* translators: %s: singular post type name. */
			'archives'              => sprintf( __( '%s Archive', 'webagency' ), $singular ),
			'featured_image'        => __( 'Featured image', 'webagency' ),
			'set_featured_image'    => __( 'Set featured image', 'webagency' ),
			'remove_featured_image' => __( 'Remove featured image', 'webagency' ),
			'use_featured_image'    => __( 'Use as featured image', 'webagency' ),
		),
		$extra
	);
}

/**
 * Register post types and taxonomies.
 */
function webagency_register_post_types() {

	// Portfolio category first, so its rules are matched before the portfolio permastruct.
	register_taxonomy(
		'portfolio_category',
		array( 'portfolio' ),
		array(
			'labels'            => array(
				'name'          => __( 'Project Categories', 'webagency' ),
				'singular_name' => __( 'Project Category', 'webagency' ),
				'menu_name'     => __( 'Categories', 'webagency' ),
				'all_items'     => __( 'All Categories', 'webagency' ),
				'edit_item'     => __( 'Edit Category', 'webagency' ),
				'view_item'     => __( 'View Category', 'webagency' ),
				'add_new_item'  => __( 'Add New Category', 'webagency' ),
				'new_item_name' => __( 'New Category Name', 'webagency' ),
				'search_items'  => __( 'Search Categories', 'webagency' ),
				'not_found'     => __( 'No categories found.', 'webagency' ),
				'back_to_items' => __( '&larr; Back to Categories', 'webagency' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'work-category',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'service',
		array(
			'labels'          => webagency_post_type_labels( __( 'Service', 'webagency' ), __( 'Services', 'webagency' ) ),
			'description'     => __( 'What the studio offers.', 'webagency' ),
			'public'          => true,
			'has_archive'     => 'services',
			'rewrite'         => array(
				'slug'       => 'services',
				'with_front' => false,
			),
			'menu_position'   => 20,
			'menu_icon'       => 'dashicons-screenoptions',
			'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'show_in_rest'    => true,
			'capability_type' => 'post',
		)
	);

	register_post_type(
		'portfolio',
		array(
			'labels'          => webagency_post_type_labels(
				__( 'Project', 'webagency' ),
				__( 'Projects', 'webagency' ),
				array( 'menu_name' => __( 'Portfolio', 'webagency' ) )
			),
			'description'     => __( 'Case studies and selected work.', 'webagency' ),
			'public'          => true,
			'has_archive'     => 'work',
			'rewrite'         => array(
				'slug'       => 'work',
				'with_front' => false,
			),
			'menu_position'   => 21,
			'menu_icon'       => 'dashicons-portfolio',
			'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'taxonomies'      => array( 'portfolio_category' ),
			'show_in_rest'    => true,
			'capability_type' => 'post',
		)
	);

	// Testimonials and team members have no front-end URL of their own.
	$internal = array(
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => false,
		'show_in_rest'        => true,
		'exclude_from_search' => true,
		'publicly_queryable'  => false,
		'has_archive'         => false,
		'rewrite'             => false,
		'query_var'           => false,
		'capability_type'     => 'post',
	);

	register_post_type(
		'testimonial',
		array_merge(
			$internal,
			array(
				'labels'        => webagency_post_type_labels(
					__( 'Testimonial', 'webagency' ),
					__( 'Testimonials', 'webagency' ),
					array(
						'featured_image'     => __( 'Client photo', 'webagency' ),
						'set_featured_image' => __( 'Set client photo', 'webagency' ),
					)
				),
				'description'   => __( 'Client quotes. Title = client name, content = the quote.', 'webagency' ),
				'menu_position' => 22,
				'menu_icon'     => 'dashicons-format-quote',
				'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'team_member',
		array_merge(
			$internal,
			array(
				'labels'        => webagency_post_type_labels(
					__( 'Team Member', 'webagency' ),
					__( 'Team', 'webagency' ),
					array(
						'featured_image'     => __( 'Portrait', 'webagency' ),
						'set_featured_image' => __( 'Set portrait', 'webagency' ),
					)
				),
				'description'   => __( 'People shown on the About page. Title = name, content = short bio.', 'webagency' ),
				'menu_position' => 23,
				'menu_icon'     => 'dashicons-groups',
				'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			)
		)
	);
}
add_action( 'init', 'webagency_register_post_types' );

/**
 * Better "Enter title here" placeholders for the internal types.
 *
 * @param string  $text Placeholder.
 * @param WP_Post $post Post.
 * @return string
 */
function webagency_title_placeholder( $text, $post ) {
	switch ( $post->post_type ) {
		case 'testimonial':
			return __( 'Client name', 'webagency' );
		case 'team_member':
			return __( 'Full name', 'webagency' );
		case 'service':
			return __( 'Service name', 'webagency' );
		case 'portfolio':
			return __( 'Project name', 'webagency' );
	}
	return $text;
}
add_filter( 'enter_title_here', 'webagency_title_placeholder', 10, 2 );

/**
 * Archives of services, team and testimonials follow the manual order (menu_order),
 * then title. Projects stay newest first.
 *
 * @param WP_Query $query Query.
 */
function webagency_order_post_types( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'service' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		$query->set( 'posts_per_page', -1 );
	}
}
add_action( 'pre_get_posts', 'webagency_order_post_types' );

/**
 * Flush rewrite rules when the theme is activated.
 */
function webagency_flush_rewrites_on_switch() {
	webagency_register_post_types();
	flush_rewrite_rules();
	update_option( 'webagency_rewrite_version', WEBAGENCY_REWRITE_VERSION );
}
add_action( 'after_switch_theme', 'webagency_flush_rewrites_on_switch' );

/**
 * Flush once when WEBAGENCY_REWRITE_VERSION changes (theme already active, or updated).
 */
function webagency_maybe_flush_rewrites() {
	if ( get_option( 'webagency_rewrite_version' ) !== WEBAGENCY_REWRITE_VERSION ) {
		flush_rewrite_rules();
		update_option( 'webagency_rewrite_version', WEBAGENCY_REWRITE_VERSION );
	}
}
add_action( 'init', 'webagency_maybe_flush_rewrites', 99 );

/**
 * Remove the rules when switching away, so /services/ and /work/ don't linger.
 */
function webagency_flush_rewrites_on_leave() {
	delete_option( 'webagency_rewrite_version' );
	unregister_post_type( 'service' );
	unregister_post_type( 'portfolio' );
	flush_rewrite_rules();
}
add_action( 'switch_theme', 'webagency_flush_rewrites_on_leave' );
