<?php
/**
 * WebAgency theme bootstrap.
 *
 * Keep this file thin: every feature lives in its own file under /inc.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

define( 'WEBAGENCY_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'WEBAGENCY_DIR', get_template_directory() );
define( 'WEBAGENCY_URI', get_template_directory_uri() );

/**
 * Files loaded from /inc, in order. Add new modules here as phases progress.
 */
$webagency_includes = array(
	'setup',
	'enqueue',
	'customizer',
	'template-tags',
	'walker-nav',
	'widgets',
	'post-types',
	'acf',
	'acf-helpers',
	'admin-notices',
	'home',
	'contact-form-7',
	'portfolio',
	'blog',
	'pages',
	'seo',
);

foreach ( $webagency_includes as $webagency_file ) {
	$webagency_path = WEBAGENCY_DIR . '/inc/' . $webagency_file . '.php';
	if ( is_readable( $webagency_path ) ) {
		require_once $webagency_path;
	}
}
unset( $webagency_includes, $webagency_file, $webagency_path );
