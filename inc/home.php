<?php
/**
 * Home page content: section order, defaults and helpers.
 *
 * Every text on the home page is an ACF field on the page set as the static front
 * page ("Home page" field group, acf-json/group_webagency_home.json). An empty field
 * falls back to the default below, so the home page is complete even with no
 * fields filled in, with ACF off, or with "Your latest posts" as the front page.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * Home sections in display order (slug => label). Each slug maps to
 * template-parts/home/<slug>.php and to the toggle field home_show_<slug>.
 *
 * @return array<string,string>
 */
function webagency_home_sections() {
	return apply_filters(
		'webagency_home_sections',
		array(
			'hero'         => __( 'Hero', 'webagency' ),
			'marquee'      => __( 'Marquee', 'webagency' ),
			'about'        => __( 'Who we are', 'webagency' ),
			'services'     => __( 'Services', 'webagency' ),
			'work'         => __( 'Selected work', 'webagency' ),
			'process'      => __( 'Process', 'webagency' ),
			'stats'        => __( 'Why us / numbers', 'webagency' ),
			'testimonials' => __( 'Testimonials', 'webagency' ),
			'posts'        => __( 'Latest posts', 'webagency' ),
		)
	);
}

/**
 * Default text for every home field (field name => value).
 *
 * @return array<string,string>
 */
function webagency_home_defaults() {
	$about = get_page_by_path( 'about' );
	return apply_filters(
		'webagency_home_defaults',
		array(
			// Hero.
			'home_hero_eyebrow'         => __( 'Digital studio · Websites, brands & growth', 'webagency' ),
			'home_hero_title'           => __( 'We build websites that', 'webagency' ),
			'home_hero_highlight'       => __( 'move people.', 'webagency' ),
			'home_hero_text'            => __( 'Switch To Techs designs, builds and grows fast, beautiful websites for ambitious brands. Strategy, design and code under one roof.', 'webagency' ),
			'home_hero_secondary_label' => __( 'See our work', 'webagency' ),
			'home_hero_secondary_url'   => get_post_type_archive_link( 'portfolio' ),
			'home_hero_badge_value'     => '120+',
			'home_hero_badge_label'     => __( 'Projects launched', 'webagency' ),

			// Marquee.
			'home_marquee_items'        => implode( "\n", array( 'Web Design', 'Development', 'E-commerce', 'Branding', 'SEO', 'UI/UX', 'WordPress', 'Growth' ) ),

			// About.
			'home_about_eyebrow'        => __( 'Who we are', 'webagency' ),
			'home_about_title'          => __( 'A small senior team that', 'webagency' ),
			'home_about_highlight'      => __( 'ships big results.', 'webagency' ),
			'home_about_text'           => __( 'We are designers, developers and marketers who switched from big agencies to work the way we always wanted: directly with clients, in small focused teams, with no hand-offs and no fluff. Every project gets senior people from the first call to launch day and beyond.', 'webagency' ),
			'home_about_points'         => implode( "\n", array( __( 'Senior team on every project', 'webagency' ), __( 'Fixed price, clear timeline', 'webagency' ), __( 'Built for speed and SEO', 'webagency' ), __( 'Support after launch', 'webagency' ) ) ),
			'home_about_badge_value'    => '7+',
			'home_about_badge_label'    => __( 'Years of building for the web', 'webagency' ),
			'home_about_button_label'   => __( 'More about us', 'webagency' ),
			'home_about_button_url'     => $about ? get_permalink( $about ) : home_url( '/about/' ),

			// Services.
			'home_services_eyebrow'     => __( 'What we do', 'webagency' ),
			'home_services_title'       => __( 'Services built to', 'webagency' ),
			'home_services_highlight'   => __( 'grow you.', 'webagency' ),
			'home_services_text'        => __( 'From the first wireframe to the hundredth blog post, we cover everything your website needs to perform.', 'webagency' ),

			// Work.
			'home_work_eyebrow'         => __( 'Selected work', 'webagency' ),
			'home_work_title'           => __( 'Projects we’re', 'webagency' ),
			'home_work_highlight'       => __( 'proud of.', 'webagency' ),
			'home_work_text'            => __( 'A few recent launches. Every one started with a conversation like the one we could have with you.', 'webagency' ),

			// Process.
			'home_process_eyebrow'      => __( 'How we work', 'webagency' ),
			'home_process_title'        => __( 'A simple process,', 'webagency' ),
			'home_process_highlight'    => __( 'no surprises.', 'webagency' ),
			'home_process_step_1_title' => __( 'Discover', 'webagency' ),
			'home_process_step_1_text'  => __( 'A workshop to understand your goals, audience and competitors. You get a clear scope and a fixed quote.', 'webagency' ),
			'home_process_step_2_title' => __( 'Design', 'webagency' ),
			'home_process_step_2_text'  => __( 'Wireframes, then pixel-perfect UI. You review real pages, not mood boards.', 'webagency' ),
			'home_process_step_3_title' => __( 'Develop', 'webagency' ),
			'home_process_step_3_text'  => __( 'A fast, accessible build on a CMS you can run, on a staging site you can click through any time.', 'webagency' ),
			'home_process_step_4_title' => __( 'Launch & grow', 'webagency' ),
			'home_process_step_4_text'  => __( 'QA, SEO and performance checks, go-live, then ongoing support, reporting and improvements.', 'webagency' ),

			// Stats.
			'home_stats_eyebrow'        => __( 'Why choose us', 'webagency' ),
			'home_stats_title'          => __( 'Numbers that', 'webagency' ),
			'home_stats_highlight'      => __( 'speak for us.', 'webagency' ),
			'home_stats_text'           => __( 'We measure every project by what it does for your business, not by how many hours it took.', 'webagency' ),
			'home_stat_1_value'         => '120+',
			'home_stat_1_label'         => __( 'Projects launched', 'webagency' ),
			'home_stat_2_value'         => '98%',
			'home_stat_2_label'         => __( 'Client retention', 'webagency' ),
			'home_stat_3_value'         => '15',
			'home_stat_3_label'         => __( 'Countries served', 'webagency' ),
			'home_stat_4_value'         => '24h',
			'home_stat_4_label'         => __( 'Average reply time', 'webagency' ),

			// Testimonials.
			'home_testimonials_eyebrow'   => __( 'Kind words', 'webagency' ),
			'home_testimonials_title'     => __( 'Clients who', 'webagency' ),
			'home_testimonials_highlight' => __( 'switched.', 'webagency' ),

			// Posts.
			'home_posts_eyebrow'        => __( 'Insights', 'webagency' ),
			'home_posts_title'          => __( 'Fresh from', 'webagency' ),
			'home_posts_highlight'      => __( 'the blog.', 'webagency' ),
		)
	);
}

/**
 * ID of the static front page, or 0.
 *
 * @return int
 */
function webagency_home_id() {
	return 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
}

/**
 * Get a home field with its default.
 *
 * @param string $name Field name (with the home_ prefix).
 * @return mixed
 */
function webagency_home( $name ) {
	$defaults = webagency_home_defaults();
	$default  = isset( $defaults[ $name ] ) ? $defaults[ $name ] : '';
	$id       = webagency_home_id();
	return $id ? webagency_field( $name, $id, $default ) : $default;
}

/**
 * Whether a home section is switched on. Sections default to on: only a saved
 * "off" hides one (ACF returns false for a toggle that was never saved).
 *
 * @param string $section Section slug.
 * @return bool
 */
function webagency_home_show( $section ) {
	$id  = webagency_home_id();
	$key = 'home_show_' . $section;
	if ( ! $id || ! metadata_exists( 'post', $id, $key ) ) {
		return true;
	}
	return (bool) get_post_meta( $id, $key, true );
}

/**
 * Print a section heading title with its gradient highlight.
 *
 * @param string $section Section slug (reads home_<section>_title / _highlight).
 */
function webagency_home_title( $section ) {
	$title     = (string) webagency_home( "home_{$section}_title" );
	$highlight = (string) webagency_home( "home_{$section}_highlight" );
	echo esc_html( $title );
	if ( '' !== $highlight ) {
		echo ' <span class="text-gradient">' . esc_html( $highlight ) . '</span>';
	}
}

/**
 * Image for a home image field: attachment ID from the field, or 0.
 *
 * @param string $name Field name.
 * @return int
 */
function webagency_home_image( $name ) {
	$value = webagency_home( $name );
	if ( is_array( $value ) && isset( $value['ID'] ) ) {
		return (int) $value['ID'];
	}
	return (int) $value;
}
