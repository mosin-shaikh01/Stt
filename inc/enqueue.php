<?php
/**
 * Front-end assets.
 *
 * No build step: plain CSS/JS files, versioned by file modification time.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for a theme asset (filemtime for cache-busting).
 *
 * @param string $relative Path relative to the theme root.
 * @return string
 */
function webagency_asset_version( $relative ) {
	$path = WEBAGENCY_DIR . '/' . ltrim( $relative, '/' );
	return file_exists( $path ) ? (string) filemtime( $path ) : WEBAGENCY_VERSION;
}

/**
 * Enqueue an asset only if the file exists (lets phases add files incrementally).
 *
 * @param string $handle   Handle.
 * @param string $relative Path relative to theme root.
 * @param array  $deps     Dependencies.
 */
function webagency_enqueue_style( $handle, $relative, $deps = array() ) {
	if ( file_exists( WEBAGENCY_DIR . '/' . $relative ) ) {
		wp_enqueue_style( $handle, WEBAGENCY_URI . '/' . $relative, $deps, webagency_asset_version( $relative ) );
	}
}

/**
 * Enqueue styles and scripts.
 */
function webagency_enqueue_assets() {
	// CSS layers, loaded in order (files are added in later phases).
	$styles = array( 'tokens', 'base', 'layout', 'components', 'sections', 'archive', 'blog', 'pages', 'motion' );
	$prev   = array();
	foreach ( $styles as $name ) {
		$handle = 'webagency-' . $name;
		webagency_enqueue_style( $handle, 'assets/css/' . $name . '.css', $prev );
		if ( wp_style_is( $handle, 'enqueued' ) ) {
			$prev = array( $handle );
		}
	}

	// Vendored libraries (see assets/vendor/README.md for versions and licences).
	$vendor = WEBAGENCY_URI . '/assets/vendor/';
	$defer  = array(
		'in_footer' => true,
		'strategy'  => 'defer',
	);
	wp_register_style( 'lenis', $vendor . 'lenis/lenis.css', array(), '1.3.30' );
	wp_register_script( 'gsap', $vendor . 'gsap/gsap.min.js', array(), '3.15.1', $defer );
	wp_register_script( 'gsap-scrolltrigger', $vendor . 'gsap/ScrollTrigger.min.js', array( 'gsap' ), '3.15.1', $defer );
	wp_register_script( 'gsap-splittext', $vendor . 'gsap/SplitText.min.js', array( 'gsap' ), '3.15.1', $defer );
	wp_register_script( 'gsap-flip', $vendor . 'gsap/Flip.min.js', array( 'gsap' ), '3.15.1', $defer ); // Enqueued on the portfolio archive (inc/portfolio.php).
	wp_register_script( 'lenis', $vendor . 'lenis/lenis.min.js', array(), '1.3.30', $defer );

	wp_enqueue_style( 'lenis' );

	// main.js has no dependencies, so navigation works even if the motion stack fails.
	wp_enqueue_script( 'webagency-main', WEBAGENCY_URI . '/assets/js/main.js', array(), webagency_asset_version( 'assets/js/main.js' ), $defer );
	wp_enqueue_script(
		'webagency-motion',
		WEBAGENCY_URI . '/assets/js/motion.js',
		array( 'gsap', 'gsap-scrolltrigger', 'gsap-splittext', 'lenis' ),
		webagency_asset_version( 'assets/js/motion.js' ),
		$defer
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'webagency_enqueue_assets' );

/**
 * Preload the two variable fonts used above the fold.
 */
function webagency_preload_fonts() {
	$fonts = array( 'syne-variable.woff2', 'inter-variable.woff2' );
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( WEBAGENCY_URI . '/assets/fonts/' . $font )
		);
	}
}
add_action( 'wp_head', 'webagency_preload_fonts', 1 );

/**
 * Theme favicon, used only until a Site Icon is set in the Customizer.
 */
function webagency_fallback_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	$img = WEBAGENCY_URI . '/assets/img/';
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( $img . 'favicon.svg' ) );
	printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png">' . "\n", esc_url( $img . 'favicon-32.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $img . 'apple-touch-icon.png' ) );
	echo '<meta name="theme-color" content="#000000" data-theme-color>' . "\n";
}
add_action( 'wp_head', 'webagency_fallback_favicon', 2 );

/**
 * Inline boot script, printed first in <head> so motion states apply before paint.
 *
 * Swaps no-js for has-js and, unless the visitor prefers reduced motion, adds:
 *   motion-ok        CSS may hide [data-reveal] / [data-split] until motion.js shows them
 *   show-preloader   first page view of the browser session
 *   is-entering      arrived through a page transition: the overlay starts closed
 * It also sets data-theme="light" on <html> when the visitor chose the light theme
 * (localStorage "wa-theme"; dark is the default), so there is no flash of the dark theme.
 * If motion.js has not added motion-ready after 4s (blocked or failed), the
 * classes are removed again so all content is visible.
 */
function webagency_boot_script() {
	?>
<script>
(function(d,w){var h=d.documentElement,c=['has-js'],s;
h.classList.remove('no-js');
try{if(w.localStorage.getItem('wa-theme')==='light'){h.setAttribute('data-theme','light');}}catch(e){}
if(!(w.matchMedia&&w.matchMedia('(prefers-reduced-motion: reduce)').matches)){c.push('motion-ok');
try{s=w.sessionStorage;if(s.getItem('wa-transition')){c.push('is-entering');s.removeItem('wa-transition');}else if(!s.getItem('wa-visited')){c.push('show-preloader');}s.setItem('wa-visited','1');}catch(e){}}
c.forEach(function(k){h.classList.add(k);});
w.setTimeout(function(){if(!h.classList.contains('motion-ready')){h.classList.remove('motion-ok','show-preloader','is-entering');}},4000);
})(document,window);
</script>
	<?php
}
add_action( 'wp_head', 'webagency_boot_script', 0 );
