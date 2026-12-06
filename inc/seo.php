<?php
/**
 * SEO basics: a meta description fallback.
 *
 * SEO plugins own this job. When none is active, the theme prints a
 * <meta name="description"> built from content editors already write:
 * the excerpt (pages included), the term description, the archive intro or
 * the site tagline. Nothing is printed when there is no text to use.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages get an Excerpt box, used as their meta description (and the About hero lede).
 */
function webagency_page_excerpts() {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'webagency_page_excerpts' );

/**
 * Whether a known SEO plugin is active (it prints its own description).
 *
 * @return bool
 */
function webagency_seo_plugin_active() {
	$active = defined( 'WPSEO_VERSION' )          // Yoast SEO.
		|| defined( 'RANK_MATH_VERSION' )          // Rank Math.
		|| defined( 'AIOSEO_VERSION' )             // All in One SEO.
		|| defined( 'SEOPRESS_VERSION' )           // SEOPress.
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' )  // The SEO Framework.
		|| class_exists( 'Slim_SEO\Plugin' );      // Slim SEO.
	return (bool) apply_filters( 'webagency_seo_plugin_active', $active );
}

/**
 * Clean text for a description: no tags or shortcodes, one line, ~155 characters.
 *
 * @param string $text Raw text.
 * @return string
 */
function webagency_description_clean( $text ) {
	$text = wp_strip_all_tags( strip_shortcodes( (string) $text ) );
	$text = trim( preg_replace( '/\s+/', ' ', $text ) );
	if ( mb_strlen( $text ) > 160 ) {
		$cut  = mb_substr( $text, 0, 155 );
		$text = rtrim( mb_substr( $cut, 0, (int) mb_strrpos( $cut, ' ' ) ), ' ,.;:–—' ) . '…';
	}
	return $text;
}

/**
 * The description for the current view.
 *
 * @return string
 */
function webagency_meta_description() {
	$text = '';

	if ( is_front_page() ) {
		$front = (int) get_option( 'page_on_front' );
		$text  = $front ? get_post_field( 'post_excerpt', $front ) : '';
		if ( '' === trim( $text ) && function_exists( 'webagency_home' ) ) {
			$text = webagency_home( 'home_hero_text' );
		}
		if ( '' === trim( $text ) ) {
			$text = get_bloginfo( 'description' );
		}
	} elseif ( is_home() ) {
		$blog = (int) get_option( 'page_for_posts' );
		$text = $blog ? get_post_field( 'post_excerpt', $blog ) : '';
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		$text = has_excerpt( $post ) ? $post->post_excerpt : '';
		if ( '' === trim( $text ) && ! post_password_required( $post ) ) {
			$text = wp_trim_words( strip_shortcodes( $post->post_content ), 40, '' );
		}
	} elseif ( is_post_type_archive( array( 'service', 'portfolio' ) ) && function_exists( 'webagency_archive_intro' ) ) {
		$intro = webagency_archive_intro( is_post_type_archive( 'service' ) ? 'service' : 'portfolio' );
		$text  = $intro['text'];
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$text = term_description();
		if ( '' === trim( wp_strip_all_tags( $text ) ) && is_tax( 'portfolio_category' ) && function_exists( 'webagency_archive_intro' ) ) {
			$intro = webagency_archive_intro( 'portfolio' );
			$text  = $intro['text'];
		}
	} elseif ( is_author() ) {
		$text = get_the_author_meta( 'description', (int) get_query_var( 'author' ) );
	}

	return (string) apply_filters( 'webagency_meta_description', webagency_description_clean( $text ) );
}

/**
 * Print the description in <head> (skipped on search results, 404s, paged
 * archives and when an SEO plugin is active).
 */
function webagency_print_meta_description() {
	if ( webagency_seo_plugin_active() || is_search() || is_404() || is_paged() ) {
		return;
	}
	$text = webagency_meta_description();
	if ( '' !== $text ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $text ) );
	}
}
add_action( 'wp_head', 'webagency_print_meta_description', 1 );
