<?php
/**
 * Widget areas.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the blog sidebar and three footer columns.
 */
function webagency_widgets_init() {
	$shared = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget__title">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array_merge(
			$shared,
			array(
				'name'        => __( 'Blog Sidebar', 'webagency' ),
				'id'          => 'sidebar-1',
				'description' => __( 'Shown next to posts and blog archives.', 'webagency' ),
			)
		)
	);

	$columns = array(
		1 => __( 'Footer Column 1', 'webagency' ),
		2 => __( 'Footer Column 2', 'webagency' ),
		3 => __( 'Footer Column 3', 'webagency' ),
	);
	foreach ( $columns as $index => $name ) {
		register_sidebar(
			array_merge(
				$shared,
				array(
					'name'        => $name,
					'id'          => 'footer-' . $index,
					'description' => __( 'Leave empty to show the theme default for this column.', 'webagency' ),
					'before_title' => '<h2 class="widget__title footer__heading">',
				)
			)
		);
	}
}
add_action( 'widgets_init', 'webagency_widgets_init' );
