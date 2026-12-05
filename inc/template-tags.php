<?php
/**
 * Template tags: small output helpers used across templates.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return an inline SVG icon (24x24, stroke-based, currentColor).
 *
 * @param string $name  Icon name.
 * @param string $class Optional extra class.
 * @return string SVG markup, or an empty string for an unknown name.
 */
function webagency_get_icon( $name, $class = '' ) {
	$paths = array(
		'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
		'arrow-right'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrow-up'       => '<path d="M12 19V5M6 11l6-6 6 6"/>',
		'plus'           => '<path d="M12 5v14M5 12h14"/>',
		'close'          => '<path d="M6 6l12 12M18 6 6 18"/>',
		'menu'           => '<path d="M4 8h16M4 16h16"/>',
		'code'           => '<path d="m8 8-4 4 4 4M16 8l4 4-4 4M14 5l-4 14"/>',
		'palette'        => '<path d="M12 3a9 9 0 1 0 0 18c1.1 0 1.5-.8 1.5-1.6 0-1.3-1-1.6-1-2.9 0-1 .8-1.5 1.8-1.5H17a4 4 0 0 0 4-4c0-4.4-4-8-9-8Z"/><circle cx="7.5" cy="11" r="1"/><circle cx="10.5" cy="7" r="1"/><circle cx="15" cy="7.5" r="1"/>',
		'rocket'         => '<path d="M5 15c-1.5 1.3-2 5-2 5s3.7-.5 5-2c.7-.8.7-2.1-.1-2.9a2.1 2.1 0 0 0-2.9-.1Z"/><path d="M12 15 9 12a22 22 0 0 1 2-4 13 13 0 0 1 11-6c0 2.7-.8 7.5-6 11a22 22 0 0 1-4 2Z"/><path d="M9 12H4s.5-3 2-4c1.6-1.1 5 0 5 0M12 15v5s3-.5 4-2c1.1-1.6 0-5 0-5"/>',
		'chart'          => '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 6-6"/>',
		'globe'          => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		'mail'           => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'phone'          => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'check'          => '<path d="m5 12 5 5L20 7"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="icon icon-%1$s%2$s" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		$class ? ' ' . esc_attr( $class ) : '',
		$paths[ $name ] // Static, trusted markup.
	);
}

/**
 * Echo an inline SVG icon.
 *
 * @param string $name  Icon name.
 * @param string $class Optional extra class.
 */
function webagency_icon( $name, $class = '' ) {
	echo webagency_get_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
}

/**
 * Build button markup (pill with rolling label, optional icon).
 *
 * @param string $label Visible text (plain text, escaped here).
 * @param string $url   Link URL. Empty string renders a <button>.
 * @param array  $args  {
 *     Optional.
 *
 *     @type string $variant primary|gradient|outline|ghost. Default 'primary'.
 *     @type string $size    sm|md|lg. Default 'md'.
 *     @type string $icon    Icon name from webagency_get_icon(), or '' for none. Default ''.
 *     @type string $class   Extra classes.
 *     @type string $type    Button type when no URL. Default 'button'.
 *     @type bool   $magnetic Add data-magnetic. Default false.
 *     @type array  $attrs   Extra HTML attributes (name => value).
 * }
 * @return string
 */
function webagency_get_button( $label, $url = '', $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'variant'  => 'primary',
			'size'     => 'md',
			'icon'     => '',
			'class'    => '',
			'type'     => 'button',
			'magnetic' => false,
			'attrs'    => array(),
		)
	);

	$classes = array( 'btn', 'btn--' . sanitize_html_class( $args['variant'] ) );
	if ( 'md' !== $args['size'] ) {
		$classes[] = 'btn--' . sanitize_html_class( $args['size'] );
	}
	if ( $args['class'] ) {
		$classes[] = $args['class'];
	}

	$attrs          = (array) $args['attrs'];
	$attrs['class'] = implode( ' ', $classes );
	if ( $args['magnetic'] ) {
		$attrs['data-magnetic'] = '';
	}
	if ( $url ) {
		$tag          = 'a';
		$attrs['href'] = esc_url( $url );
	} else {
		$tag           = 'button';
		$attrs['type'] = in_array( $args['type'], array( 'button', 'submit', 'reset' ), true ) ? $args['type'] : 'button';
	}

	$attr_html = '';
	foreach ( $attrs as $name => $value ) {
		$attr_html .= '' === $value
			? ' ' . esc_attr( $name )
			: sprintf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
	}

	// Ghost buttons use an underline instead of the rolling label.
	$data_text = 'ghost' === $args['variant'] ? '' : sprintf( ' data-text="%s"', esc_attr( $label ) );
	$inner     = sprintf( '<span class="btn__label"><span class="btn__text"%s>%s</span></span>', $data_text, esc_html( $label ) );
	if ( $args['icon'] ) {
		$inner .= '<span class="btn__icon">' . webagency_get_icon( $args['icon'] ) . '</span>';
	}

	return sprintf( '<%1$s%2$s>%3$s</%1$s>', $tag, $attr_html, $inner );
}

/**
 * Echo a button. See webagency_get_button().
 *
 * @param string $label Visible text.
 * @param string $url   Link URL, or '' for a <button>.
 * @param array  $args  Options.
 */
function webagency_button( $label, $url = '', $args = array() ) {
	echo webagency_get_button( $label, $url, $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
}

/**
 * URL of the theme's bundled logo.
 *
 * @param string $variant 'dark' (for black backgrounds, default), 'light' or 'mark'.
 * @return string
 */
function webagency_logo_url( $variant = 'dark' ) {
	$files = array(
		'dark'  => 'logo-dark.svg',
		'light' => 'logo.svg',
		'mark'  => 'mark.svg',
	);
	$file  = isset( $files[ $variant ] ) ? $files[ $variant ] : $files['dark'];
	return WEBAGENCY_URI . '/assets/img/' . $file;
}

/**
 * Output the site logo: the Customizer logo if set, otherwise the bundled SVG.
 *
 * @param string $class Extra class for the wrapper link.
 */
function webagency_site_logo( $class = '' ) {
	$classes = trim( 'site-logo ' . $class );

	if ( has_custom_logo() ) {
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		printf(
			'<a href="%1$s" class="%2$s" rel="home">%3$s</a>',
			esc_url( home_url( '/' ) ),
			esc_attr( $classes ),
			wp_get_attachment_image( $logo_id, 'full', false, array( 'alt' => get_bloginfo( 'name', 'display' ) ) )
		);
		return;
	}

	printf(
		'<a href="%1$s" class="%2$s" rel="home"><img src="%3$s" alt="%4$s" width="878" height="184"></a>',
		esc_url( home_url( '/' ) ),
		esc_attr( $classes ),
		esc_url( webagency_logo_url( 'dark' ) ),
		esc_attr( get_bloginfo( 'name', 'display' ) )
	);
}
