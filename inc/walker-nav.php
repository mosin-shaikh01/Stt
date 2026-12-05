<?php
/**
 * Nav menu walker and menu helpers.
 *
 * The walker adds a rolling-label span to each link, a numbered index in the
 * full-screen menu, an accessible toggle button for sub-menus, and icon links
 * for the Social menu. Pass 'webagency_variant' to wp_nav_menu():
 *   bar     desktop header bar (default)
 *   overlay full-screen mobile menu
 *   plain   simple list (footer)
 *   social  icon links, the icon picked from the link's domain
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * Walker for every theme menu location.
 */
class WebAgency_Walker_Nav extends Walker_Nav_Menu {

	/**
	 * Running count of top-level items, for the overlay index numbers.
	 *
	 * @var int
	 */
	private $top_index = 0;

	/**
	 * Menu variant from the wp_nav_menu() args.
	 *
	 * @param stdClass|null $args Menu args.
	 * @return string
	 */
	private function variant( $args ) {
		return ( $args && ! empty( $args->webagency_variant ) ) ? $args->webagency_variant : 'bar';
	}

	/**
	 * Start a sub-menu list.
	 *
	 * @param string        $output Markup.
	 * @param int           $depth  Depth.
	 * @param stdClass|null $args   Menu args.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= sprintf( '<ul class="sub-menu sub-menu--depth-%d">', (int) $depth + 1 );
	}

	/**
	 * Start one menu item.
	 *
	 * @param string        $output            Markup.
	 * @param WP_Post       $data_object       Menu item.
	 * @param int           $depth             Depth.
	 * @param stdClass|null $args              Menu args.
	 * @param int           $current_object_id Current object ID.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item    = $data_object;
		$variant = $this->variant( $args );

		$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;
		$classes   = apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth );
		$has_kids  = in_array( 'menu-item-has-children', $classes, true );

		$li_id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );

		$output .= sprintf(
			'<li id="%1$s" class="%2$s">',
			esc_attr( $li_id ),
			esc_attr( implode( ' ', $classes ) )
		);

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$atts = array(
			'title'  => ! empty( $item->attr_title ) ? $item->attr_title : '',
			'target' => ! empty( $item->target ) ? $item->target : '',
			'rel'    => ! empty( $item->xfn ) ? $item->xfn : '',
			'href'   => ! empty( $item->url ) ? $item->url : '',
			'class'  => 'menu__link',
		);
		if ( '_blank' === $atts['target'] && false === strpos( $atts['rel'], 'noopener' ) ) {
			$atts['rel'] = trim( $atts['rel'] . ' noopener' );
		}
		if ( ! empty( $item->current ) ) {
			$atts['aria-current'] = 'page';
		}
		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attr_html = '';
		foreach ( $atts as $name => $value ) {
			if ( is_scalar( $value ) && '' !== $value && false !== $value ) {
				$value      = 'href' === $name ? esc_url( $value ) : esc_attr( $value );
				$attr_html .= ' ' . esc_attr( $name ) . '="' . $value . '"';
			}
		}

		$plain_title = wp_strip_all_tags( $title );

		if ( 'social' === $variant ) {
			$inner = webagency_get_icon( webagency_social_icon_for_url( $item->url ) )
				. '<span class="screen-reader-text">' . esc_html( $plain_title ) . '</span>';
		} else {
			$inner = '';
			if ( 'overlay' === $variant && 0 === (int) $depth ) {
				++$this->top_index;
				$inner .= sprintf( '<span class="menu__index" aria-hidden="true">%02d</span>', $this->top_index );
			}
			$inner .= sprintf(
				'<span class="menu__label"><span class="menu__text" data-text="%1$s">%2$s</span></span>',
				esc_attr( $plain_title ),
				esc_html( $plain_title )
			);
		}

		$item_output  = $args && isset( $args->before ) ? $args->before : '';
		$item_output .= '<a' . $attr_html . '>' . $inner . '</a>';

		// Desktop bar: a real button reveals the dropdown for keyboard and touch users.
		if ( $has_kids && 'bar' === $variant ) {
			$item_output .= sprintf(
				'<button class="submenu-toggle" type="button" aria-expanded="false" aria-controls="submenu-%1$d"><span class="screen-reader-text">%2$s</span>%3$s</button>',
				(int) $item->ID,
				/* translators: %s: parent menu item title. */
				esc_html( sprintf( __( 'Show submenu for %s', 'webagency' ), $plain_title ) ),
				webagency_get_icon( 'chevron-down' )
			);
		}
		$item_output .= $args && isset( $args->after ) ? $args->after : '';

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );

		// Give the following sub-menu an id the toggle can point at.
		if ( $has_kids && 'bar' === $variant ) {
			$output .= '<!--wa-submenu-' . (int) $item->ID . '-->';
		}
	}

	/**
	 * Walk the tree, then swap sub-menu placeholders for ids.
	 *
	 * @param array $elements  Items.
	 * @param int   $max_depth Max depth.
	 * @param mixed ...$args   Extra args.
	 * @return string
	 */
	public function walk( $elements, $max_depth, ...$args ) {
		$this->top_index = 0;
		$output          = parent::walk( $elements, $max_depth, ...$args );
		return preg_replace( '/<!--wa-submenu-(\d+)--><ul class="sub-menu/', '<ul id="submenu-$1" class="sub-menu', $output );
	}
}

/**
 * Pick a social icon from a profile URL.
 *
 * @param string $url Profile URL.
 * @return string Icon name for webagency_get_icon().
 */
function webagency_social_icon_for_url( $url ) {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$map  = array(
		'linkedin.com'  => 'linkedin',
		'instagram.com' => 'instagram',
		'twitter.com'   => 'x',
		'x.com'         => 'x',
		'facebook.com'  => 'facebook',
		'github.com'    => 'github',
		'youtube.com'   => 'youtube',
		'youtu.be'      => 'youtube',
		'dribbble.com'  => 'dribbble',
		'behance.net'   => 'behance',
	);
	foreach ( $map as $domain => $icon ) {
		if ( $host === $domain || str_ends_with( $host, '.' . $domain ) ) {
			return $icon;
		}
	}
	if ( 0 === strpos( (string) $url, 'mailto:' ) ) {
		return 'mail';
	}
	return 'globe';
}

/**
 * Output a theme menu location with the theme walker.
 *
 * @param string $location Menu location.
 * @param string $variant  bar|overlay|plain|social.
 * @param array  $args     Extra wp_nav_menu() args.
 */
function webagency_nav_menu( $location, $variant = 'bar', $args = array() ) {
	wp_nav_menu(
		array_merge(
			array(
				'theme_location'    => $location,
				'container'         => false,
				'menu_class'        => 'menu menu--' . $variant,
				'depth'             => 'bar' === $variant ? 2 : 1,
				'walker'            => new WebAgency_Walker_Nav(),
				'webagency_variant' => $variant,
				'fallback_cb'       => 'webagency_menu_fallback',
			),
			$args
		)
	);
}

/**
 * Fallback when no menu is assigned: Home plus the first top-level pages.
 * Shown for the primary and footer locations only.
 *
 * @param array $args wp_nav_menu() args.
 */
function webagency_menu_fallback( $args ) {
	$args = (array) $args;
	if ( empty( $args['theme_location'] ) || ! in_array( $args['theme_location'], array( 'primary', 'footer' ), true ) ) {
		return;
	}

	$items = array(
		(object) array(
			'title' => __( 'Home', 'webagency' ),
			'url'   => home_url( '/' ),
			'id'    => 0,
		),
	);
	$pages = get_pages(
		array(
			'parent'      => 0,
			'sort_column' => 'menu_order,post_title',
			'number'      => 5,
		)
	);
	foreach ( $pages as $page ) {
		if ( (int) get_option( 'page_on_front' ) === $page->ID ) {
			continue;
		}
		$items[] = (object) array(
			'title' => get_the_title( $page ),
			'url'   => get_permalink( $page ),
			'id'    => $page->ID,
		);
	}

	$variant = isset( $args['webagency_variant'] ) ? $args['webagency_variant'] : 'bar';
	$queried = get_queried_object_id();

	echo '<ul class="' . esc_attr( $args['menu_class'] ) . '">';
	foreach ( $items as $i => $item ) {
		$current = ( 0 === $item->id && is_front_page() ) || ( $item->id && $item->id === $queried );
		$index   = 'overlay' === $variant ? sprintf( '<span class="menu__index" aria-hidden="true">%02d</span>', $i + 1 ) : '';
		printf(
			'<li class="menu-item%1$s"><a class="menu__link" href="%2$s"%3$s>%4$s<span class="menu__label"><span class="menu__text" data-text="%5$s">%6$s</span></span></a></li>',
			$current ? ' current-menu-item' : '',
			esc_url( $item->url ),
			$current ? ' aria-current="page"' : '',
			$index, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup.
			esc_attr( $item->title ),
			esc_html( $item->title )
		);
	}
	echo '</ul>';
}
