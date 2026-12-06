<?php
/**
 * About and Contact page templates: field defaults and helpers.
 *
 * The texts on page-templates/template-about.php and template-contact.php are
 * ACF fields on the page itself ("About page" / "Contact page" field groups in
 * acf-json/). Like the home page, every empty field falls back to a default
 * here, so both templates are complete with no fields filled in or ACF off.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * About page sections in display order (slug => label). Each slug maps to
 * template-parts/about/<slug>.php, or to a reused home part (stats,
 * testimonials), and to the toggle field about_show_<slug>.
 *
 * @return array<string,string>
 */
function webagency_about_sections() {
	return apply_filters(
		'webagency_about_sections',
		array(
			'story'        => __( 'Our story', 'webagency' ),
			'values'       => __( 'Values', 'webagency' ),
			'stats'        => __( 'Numbers (from the home page)', 'webagency' ),
			'team'         => __( 'Team', 'webagency' ),
			'testimonials' => __( 'Testimonials', 'webagency' ),
		)
	);
}

/**
 * Default text for the About and Contact fields (field name => value).
 *
 * @return array<string,string>
 */
function webagency_page_defaults() {
	return apply_filters(
		'webagency_page_defaults',
		array(
			// About: hero.
			'about_hero_title'        => __( 'We’re the people behind', 'webagency' ),
			'about_hero_highlight'    => __( 'your next website.', 'webagency' ),
			'about_hero_text'         => __( 'A small, senior studio of designers, developers and marketers who care about the details and about what your website does for your business.', 'webagency' ),

			// About: story (the page content is the story text).
			'about_story_eyebrow'     => __( 'Our story', 'webagency' ),
			'about_story_title'       => __( 'Built by people who', 'webagency' ),
			'about_story_highlight'   => __( 'made the switch.', 'webagency' ),
			'about_story_badge_value' => '2019',
			'about_story_badge_label' => __( 'Building websites since', 'webagency' ),

			// About: values.
			'about_values_eyebrow'    => __( 'What we believe', 'webagency' ),
			'about_values_title'      => __( 'Values we', 'webagency' ),
			'about_values_highlight'  => __( 'work by.', 'webagency' ),
			'about_values_text'       => __( 'Four promises we make on every project, whatever its size.', 'webagency' ),
			'about_value_1_icon'      => 'sparkle',
			'about_value_1_title'     => __( 'Craft over templates', 'webagency' ),
			'about_value_1_text'      => __( 'Every site is designed for its audience and built by hand, so it looks like you and nobody else.', 'webagency' ),
			'about_value_2_icon'      => 'chart',
			'about_value_2_title'     => __( 'Results you can measure', 'webagency' ),
			'about_value_2_text'      => __( 'We agree on goals up front and report on them after launch: leads, sales, speed and rankings.', 'webagency' ),
			'about_value_3_icon'      => 'clock',
			'about_value_3_title'     => __( 'Straight talk, on time', 'webagency' ),
			'about_value_3_text'      => __( 'Fixed prices, clear timelines and one person you can always call. No jargon, no surprises.', 'webagency' ),
			'about_value_4_icon'      => 'rocket',
			'about_value_4_title'     => __( 'Partners after launch', 'webagency' ),
			'about_value_4_text'      => __( 'Launch day is the start. We stay on to support, improve and grow what we built together.', 'webagency' ),

			// About: team.
			'about_team_eyebrow'      => __( 'The team', 'webagency' ),
			'about_team_title'        => __( 'Meet the people', 'webagency' ),
			'about_team_highlight'    => __( 'you’ll work with.', 'webagency' ),
			'about_team_text'         => __( 'No account managers in between: the people below are the ones who plan, design and build your project.', 'webagency' ),

			// Contact: hero.
			'contact_hero_title'      => __( 'Let’s talk about', 'webagency' ),
			'contact_hero_highlight'  => __( 'your project.', 'webagency' ),
			'contact_form_title'      => __( 'Tell us about your project', 'webagency' ),

			// Contact: map.
			'contact_map_title'       => __( 'Come and say hello', 'webagency' ),

			// Contact: FAQ.
			'contact_faq_eyebrow'     => __( 'FAQ', 'webagency' ),
			'contact_faq_title'       => __( 'Questions,', 'webagency' ),
			'contact_faq_highlight'   => __( 'answered.', 'webagency' ),
			'contact_faq_text'        => __( 'Can’t find what you’re looking for? Send us a message and we’ll get back to you within one business day.', 'webagency' ),
			'contact_faq_1_question'  => __( 'How much does a website cost?', 'webagency' ),
			'contact_faq_1_answer'    => __( 'Most projects land between a small brochure site and a larger custom build, depending on pages, features and content. After a short call we send a fixed quote, so the price never changes unless the scope does.', 'webagency' ),
			'contact_faq_2_question'  => __( 'How long does a project take?', 'webagency' ),
			'contact_faq_2_answer'    => __( 'A typical website takes four to eight weeks from kick-off to launch. Smaller sites can be faster; e-commerce and custom features take longer. You get a timeline with dates before we start.', 'webagency' ),
			'contact_faq_3_question'  => __( 'Can I update the website myself?', 'webagency' ),
			'contact_faq_3_answer'    => __( 'Yes. We build on WordPress with editing screens made for your content, and we walk you through them at launch. You can also hand updates to us on a support plan.', 'webagency' ),
			'contact_faq_4_question'  => __( 'Do you work with clients abroad?', 'webagency' ),
			'contact_faq_4_answer'    => __( 'We do. Most of our work happens over video calls and a shared project board, so we work with clients in many countries and time zones.', 'webagency' ),
			'contact_faq_5_question'  => __( 'What happens after launch?', 'webagency' ),
			'contact_faq_5_answer'    => __( 'Every site comes with 30 days of free fixes. After that, optional care plans cover updates, backups, monitoring, reports and ongoing improvements.', 'webagency' ),
			'contact_faq_6_question'  => '',
			'contact_faq_6_answer'    => '',
		)
	);
}

/**
 * Get a page-template field with its default (current page).
 *
 * @param string   $name Field name.
 * @param int|null $post Post ID (default: current post).
 * @return mixed
 */
function webagency_page_field( $name, $post = null ) {
	$defaults = webagency_page_defaults();
	return webagency_field( $name, $post, isset( $defaults[ $name ] ) ? $defaults[ $name ] : '' );
}

/**
 * Whether a page section is on. Sections default to on: only a saved "off"
 * hides one (ACF returns false for a toggle that was never saved).
 *
 * @param string   $key  Toggle field name, e.g. about_show_team.
 * @param int|null $post Post ID (default: current post).
 * @return bool
 */
function webagency_page_show( $key, $post = null ) {
	$id = webagency_post_id( $post );
	if ( ! $id || ! metadata_exists( 'post', $id, $key ) ) {
		return true;
	}
	return (bool) get_post_meta( $id, $key, true );
}

/**
 * Print a heading from a <prefix>_title / <prefix>_highlight field pair.
 *
 * @param string $prefix Field prefix, e.g. about_team.
 */
function webagency_page_title( $prefix ) {
	webagency_hero_title( (string) webagency_page_field( "{$prefix}_title" ), (string) webagency_page_field( "{$prefix}_highlight" ) );
}

/**
 * FAQ items on the contact page: list of array( question, answer ). An item
 * shows only when both parts are filled (the defaults count as filled). A
 * question of "-" removes that item, default included.
 *
 * @param int|null $post Post ID.
 * @return array[]
 */
function webagency_contact_faqs( $post = null ) {
	$items = array();
	for ( $i = 1; $i <= 6; $i++ ) {
		$question = trim( (string) webagency_page_field( "contact_faq_{$i}_question", $post ) );
		$answer   = trim( (string) webagency_page_field( "contact_faq_{$i}_answer", $post ) );
		if ( '' !== $question && '-' !== $question && '' !== $answer ) {
			$items[] = array( $question, $answer );
		}
	}
	return $items;
}

/**
 * Google Maps URLs for the contact map, or an empty array when the map is off
 * or there is nothing to show. The map query is the Customizer "Map location"
 * setting, or the address.
 *
 * @return array { embed, link, query }
 */
function webagency_contact_map() {
	if ( ! webagency_option( 'webagency_map' ) ) {
		return array();
	}
	$query = trim( (string) webagency_option( 'webagency_map_query' ) );
	if ( '' === $query ) {
		$query = trim( preg_replace( '/\s*\R\s*/', ', ', (string) webagency_option( 'webagency_address' ) ) );
	}
	if ( '' === $query ) {
		return array();
	}
	return apply_filters(
		'webagency_contact_map',
		array(
			'query' => $query,
			'embed' => 'https://maps.google.com/maps?q=' . rawurlencode( $query ) . '&z=15&output=embed',
			'link'  => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $query ),
		)
	);
}

/**
 * Team members in menu order.
 *
 * @return WP_Query
 */
function webagency_team_query() {
	return new WP_Query(
		apply_filters(
			'webagency_team_query_args',
			array(
				'post_type'      => 'team_member',
				'posts_per_page' => 24,
				'orderby'        => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
				'no_found_rows'  => true,
			)
		)
	);
}
