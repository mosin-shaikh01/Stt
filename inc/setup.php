<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function webagency_setup() {
	load_theme_textdomain( 'webagency', WEBAGENCY_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'webagency' ),
			'footer'  => __( 'Footer Menu', 'webagency' ),
			'social'  => __( 'Social Links', 'webagency' ),
		)
	);

	add_image_size( 'webagency-card', 800, 600, true );
	add_image_size( 'webagency-wide-sm', 800, 450, true ); // Smaller 16:9 for srcset on phones.
	add_image_size( 'webagency-wide', 1600, 900, true );
	add_image_size( 'webagency-hero', 1920, 1080, true );
}
add_action( 'after_setup_theme', 'webagency_setup' );

/**
 * Content width for embeds.
 */
function webagency_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'webagency_content_width', 1200 );
}
add_action( 'after_setup_theme', 'webagency_content_width', 0 );

/**
 * Body classes: film grain on every page.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function webagency_body_classes( $classes ) {
	$classes[] = 'has-grain';
	return $classes;
}
add_filter( 'body_class', 'webagency_body_classes' );
