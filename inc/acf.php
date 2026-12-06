<?php
/**
 * Advanced Custom Fields integration (ACF free).
 *
 * Field groups live as Local JSON in /acf-json, so they travel with the theme in git
 * and work without importing anything. Editing one of the theme's groups in
 * wp-admin writes the change back to /acf-json; commit that file.
 *
 * Everything here is skipped when ACF is not active (see inc/admin-notices.php).
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * Path of the theme's Local JSON folder.
 *
 * @return string
 */
function webagency_acf_json_dir() {
	return WEBAGENCY_DIR . '/acf-json';
}

/**
 * Load field groups from the theme folder.
 *
 * @param string[] $paths Load paths.
 * @return string[]
 */
function webagency_acf_load_paths( $paths ) {
	$paths[] = webagency_acf_json_dir();
	return $paths;
}
add_filter( 'acf/settings/load_json', 'webagency_acf_load_paths' );

/**
 * Save the theme's own groups (key prefix "group_webagency_") back to the theme.
 * Groups made for anything else keep ACF's default location.
 *
 * @param string[] $paths Save paths.
 * @param array    $post  Field group / post type / taxonomy settings.
 * @return string[]
 */
function webagency_acf_save_paths( $paths, $post ) {
	if ( isset( $post['key'] ) && 0 === strpos( $post['key'], 'group_webagency_' ) ) {
		return array( webagency_acf_json_dir() );
	}
	return $paths;
}
add_filter( 'acf/json/save_paths', 'webagency_acf_save_paths', 10, 2 );

/**
 * Show the service / project title in relationship and post-object pickers
 * with its status when it isn't published, so drafts are obvious.
 *
 * @param string  $text  Result text.
 * @param WP_Post $post  Post.
 * @return string
 */
function webagency_acf_picker_title( $text, $post ) {
	if ( 'publish' !== $post->post_status ) {
		$status = get_post_status_object( $post->post_status );
		$text  .= ' (' . ( $status ? $status->label : $post->post_status ) . ')';
	}
	return $text;
}
add_filter( 'acf/fields/relationship/result/name=project_services', 'webagency_acf_picker_title', 10, 2 );
add_filter( 'acf/fields/post_object/result/name=testimonial_project', 'webagency_acf_picker_title', 10, 2 );
