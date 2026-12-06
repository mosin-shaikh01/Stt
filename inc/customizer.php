<?php
/**
 * Customizer: global contact details and the main call to action.
 *
 * Appearance → Customize → Theme Options. Values are read through
 * webagency_contact_info() and webagency_cta() in inc/template-tags.php.
 * Social profiles are managed as the "Social Links" menu, not here.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default email: hello@<site domain>.
 *
 * @return string
 */
function webagency_default_email() {
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	$host = preg_replace( '/^www\./', '', $host );
	// "localhost" is not a valid email domain, but it's a fine local placeholder.
	return 'hello@' . $host;
}

/**
 * Setting defaults.
 *
 * @return array
 */
function webagency_customizer_defaults() {
	return array(
		'webagency_email'      => webagency_default_email(),
		'webagency_phone'      => '',
		'webagency_address'    => '',
		'webagency_map'        => true,
		'webagency_map_query'  => '',
		'webagency_cta_label'  => __( 'Start a project', 'webagency' ),
		'webagency_cta_page'   => 0,
		'webagency_cta_url'    => '',
		'webagency_footer_cta' => true,
	);
}

/**
 * Read a theme option with its default.
 *
 * @param string $name Setting ID.
 * @return mixed
 */
function webagency_option( $name ) {
	$defaults = webagency_customizer_defaults();
	return get_theme_mod( $name, isset( $defaults[ $name ] ) ? $defaults[ $name ] : '' );
}

/**
 * Sanitize a checkbox.
 *
 * @param mixed $value Value.
 * @return bool
 */
function webagency_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitize a phone number: keep digits, spaces and + ( ) - . characters.
 *
 * @param string $value Value.
 * @return string
 */
function webagency_sanitize_phone( $value ) {
	return trim( preg_replace( '/[^0-9+()\-. ]/', '', (string) $value ) );
}

/**
 * Register settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function webagency_customize_register( $wp_customize ) {
	$defaults = webagency_customizer_defaults();

	$wp_customize->add_panel(
		'webagency_options',
		array(
			'title'    => __( 'Theme Options', 'webagency' ),
			'priority' => 30,
		)
	);

	// Contact details.
	$wp_customize->add_section(
		'webagency_contact',
		array(
			'title'       => __( 'Contact details', 'webagency' ),
			'description' => sprintf(
				/* translators: %s: link to the Menus screen. */
				__( 'Shown in the menu overlay, the footer and the contact page. Leave a field empty to hide it. Social profiles are links in the “Social Links” menu (%s).', 'webagency' ),
				'<a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Menus', 'webagency' ) . '</a>'
			),
			'panel'       => 'webagency_options',
		)
	);

	$wp_customize->add_setting(
		'webagency_email',
		array(
			'default'           => $defaults['webagency_email'],
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'webagency_email',
		array(
			'label'   => __( 'Email', 'webagency' ),
			'section' => 'webagency_contact',
			'type'    => 'email',
		)
	);

	$wp_customize->add_setting(
		'webagency_phone',
		array(
			'default'           => $defaults['webagency_phone'],
			'sanitize_callback' => 'webagency_sanitize_phone',
		)
	);
	$wp_customize->add_control(
		'webagency_phone',
		array(
			'label'       => __( 'Phone', 'webagency' ),
			'description' => __( 'Shown as written; the call link uses the digits only.', 'webagency' ),
			'section'     => 'webagency_contact',
			'type'        => 'tel',
		)
	);

	$wp_customize->add_setting(
		'webagency_address',
		array(
			'default'           => $defaults['webagency_address'],
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'webagency_address',
		array(
			'label'   => __( 'Address', 'webagency' ),
			'section' => 'webagency_contact',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'webagency_map',
		array(
			'default'           => $defaults['webagency_map'],
			'sanitize_callback' => 'webagency_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'webagency_map',
		array(
			'label'       => __( 'Show a map on the Contact page', 'webagency' ),
			'description' => __( 'Google Maps loads only when a visitor clicks “Show map”.', 'webagency' ),
			'section'     => 'webagency_contact',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'webagency_map_query',
		array(
			'default'           => $defaults['webagency_map_query'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'webagency_map_query',
		array(
			'label'       => __( 'Map location', 'webagency' ),
			'description' => __( 'Optional: a place name or address for the map. Empty uses the address above.', 'webagency' ),
			'section'     => 'webagency_contact',
			'type'        => 'text',
		)
	);

	// Call to action.
	$wp_customize->add_section(
		'webagency_cta',
		array(
			'title'       => __( 'Call to action', 'webagency' ),
			'description' => __( 'The main button in the header, the menu overlay and the footer.', 'webagency' ),
			'panel'       => 'webagency_options',
		)
	);

	$wp_customize->add_setting(
		'webagency_cta_label',
		array(
			'default'           => $defaults['webagency_cta_label'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'webagency_cta_label',
		array(
			'label'   => __( 'Button label', 'webagency' ),
			'section' => 'webagency_cta',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'webagency_cta_page',
		array(
			'default'           => $defaults['webagency_cta_page'],
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'webagency_cta_page',
		array(
			'label'       => __( 'Link to page', 'webagency' ),
			'description' => __( 'When none is chosen, the page with the slug “contact” is used.', 'webagency' ),
			'section'     => 'webagency_cta',
			'type'        => 'dropdown-pages',
		)
	);

	$wp_customize->add_setting(
		'webagency_cta_url',
		array(
			'default'           => $defaults['webagency_cta_url'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'webagency_cta_url',
		array(
			'label'       => __( 'Or custom URL', 'webagency' ),
			'description' => __( 'Overrides the page above, e.g. a booking link.', 'webagency' ),
			'section'     => 'webagency_cta',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'webagency_footer_cta',
		array(
			'default'           => $defaults['webagency_footer_cta'],
			'sanitize_callback' => 'webagency_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'webagency_footer_cta',
		array(
			'label'   => __( 'Show the big CTA band above the footer', 'webagency' ),
			'section' => 'webagency_cta',
			'type'    => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'webagency_customize_register' );

/**
 * Apply the footer CTA toggle (templates can still turn it off with the filter).
 *
 * @param bool $show Show.
 * @return bool
 */
function webagency_customizer_footer_cta( $show ) {
	return $show && (bool) webagency_option( 'webagency_footer_cta' );
}
add_filter( 'webagency_show_footer_cta', 'webagency_customizer_footer_cta', 5 );
