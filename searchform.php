<?php
/**
 * Search form (get_search_form()).
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $webagency_id ); ?>"><?php esc_html_e( 'Search for:', 'webagency' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $webagency_id ); ?>" class="search-form__input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search articles, services, work…', 'webagency' ); ?>" required>
	<button type="submit" class="search-form__submit">
		<?php webagency_icon( 'search' ); ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Search', 'webagency' ); ?></span>
	</button>
</form>
