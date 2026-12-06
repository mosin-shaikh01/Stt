<?php
/**
 * Admin notices: recommend ACF when it isn't active.
 *
 * The theme works without ACF (see inc/acf-helpers.php), but the service, project,
 * testimonial and team fields can't be edited. The notice is shown to users who can
 * install plugins and can be dismissed per user.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * Show the "ACF missing" notice.
 */
function webagency_acf_missing_notice() {
	if ( class_exists( 'ACF' ) || ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	if ( get_user_meta( get_current_user_id(), 'webagency_dismiss_acf_notice', true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( $screen && in_array( $screen->base, array( 'update', 'plugin-install' ), true ) ) {
		return;
	}

	$plugin_file = 'advanced-custom-fields/acf.php';
	$installed   = file_exists( WP_PLUGIN_DIR . '/' . $plugin_file );

	if ( $installed && current_user_can( 'activate_plugins' ) ) {
		$action_url   = wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $plugin_file ) ), 'activate-plugin_' . $plugin_file );
		$action_label = __( 'Activate ACF', 'webagency' );
	} else {
		$action_url   = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=advanced-custom-fields' ), 'install-plugin_advanced-custom-fields' );
		$action_label = __( 'Install ACF', 'webagency' );
	}

	$dismiss_url = wp_nonce_url( add_query_arg( 'webagency-dismiss', 'acf' ), 'webagency_dismiss_acf' );
	?>
	<div class="notice notice-warning">
		<p>
			<strong><?php esc_html_e( 'WebAgency theme:', 'webagency' ); ?></strong>
			<?php esc_html_e( 'Advanced Custom Fields (the free plugin is enough) is needed to edit service, project, testimonial and team details. The site still works without it, but those fields are hidden.', 'webagency' ); ?>
		</p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( $action_url ); ?>"><?php echo esc_html( $action_label ); ?></a>
			<a class="button-link" href="<?php echo esc_url( $dismiss_url ); ?>" style="margin-left:.75em"><?php esc_html_e( 'Dismiss', 'webagency' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'webagency_acf_missing_notice' );

/**
 * Handle the dismiss link.
 */
function webagency_dismiss_acf_notice() {
	if ( ! isset( $_GET['webagency-dismiss'] ) || 'acf' !== $_GET['webagency-dismiss'] ) {
		return;
	}
	check_admin_referer( 'webagency_dismiss_acf' );
	update_user_meta( get_current_user_id(), 'webagency_dismiss_acf_notice', 1 );
	wp_safe_redirect( remove_query_arg( array( 'webagency-dismiss', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'webagency_dismiss_acf_notice' );

/**
 * Forget the dismissal once ACF is active, so the notice returns if it is removed again.
 */
function webagency_reset_acf_notice() {
	if ( class_exists( 'ACF' ) && get_user_meta( get_current_user_id(), 'webagency_dismiss_acf_notice', true ) ) {
		delete_user_meta( get_current_user_id(), 'webagency_dismiss_acf_notice' );
	}
}
add_action( 'admin_init', 'webagency_reset_acf_notice' );
