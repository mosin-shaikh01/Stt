<?php
/**
 * Site header: document head, preloader, header bar and full-screen menu.
 *
 * Templates open <main id="main" class="site-main"> themselves, after get_header().
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_cta     = webagency_cta();
$webagency_contact = webagency_contact_info();
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'webagency' ); ?></a>

<?php // Preloader: shown once per browser session, only when motion is allowed (see inc/enqueue.php). ?>
<div class="preloader" aria-hidden="true">
	<div class="preloader__inner">
		<img class="preloader__mark" src="<?php echo esc_url( webagency_logo_url( 'mark' ) ); ?>" alt="" width="96" height="96">
		<span class="preloader__count">0</span>
		<div class="preloader__bar"><span class="preloader__progress"></span></div>
	</div>
</div>

<div id="page" class="site">

<header class="site-header" id="site-header">
	<div class="site-header__inner container container--wide">
		<?php webagency_site_logo( 'site-header__logo' ); ?>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'webagency' ); ?>">
			<?php webagency_nav_menu( 'primary', 'bar' ); ?>
		</nav>

		<div class="site-header__actions">
			<?php
			webagency_button(
				$webagency_cta['label'],
				$webagency_cta['url'],
				array(
					'size'     => 'sm',
					'icon'     => 'arrow-up-right',
					'class'    => 'site-header__cta',
					'magnetic' => true,
				)
			);
			?>
			<button class="theme-toggle" type="button" aria-pressed="false" data-theme-toggle title="<?php esc_attr_e( 'Switch to light theme', 'webagency' ); ?>" data-title-light="<?php esc_attr_e( 'Switch to light theme', 'webagency' ); ?>" data-title-dark="<?php esc_attr_e( 'Switch to dark theme', 'webagency' ); ?>">
				<span class="screen-reader-text"><?php esc_html_e( 'Light theme', 'webagency' ); ?></span>
				<span class="theme-toggle__icon theme-toggle__icon--sun" aria-hidden="true"><?php webagency_icon( 'sun' ); ?></span>
				<span class="theme-toggle__icon theme-toggle__icon--moon" aria-hidden="true"><?php webagency_icon( 'moon' ); ?></span>
			</button>
			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-menu" data-menu-toggle>
				<span class="menu-toggle__label" data-open="<?php esc_attr_e( 'Menu', 'webagency' ); ?>" data-close="<?php esc_attr_e( 'Close', 'webagency' ); ?>"><?php esc_html_e( 'Menu', 'webagency' ); ?></span>
				<span class="menu-toggle__icon" aria-hidden="true"><span></span><span></span></span>
			</button>
		</div>
	</div>
</header>

<div class="site-menu" id="site-menu" hidden data-lenis-prevent>
	<span class="glow glow--violet glow--float site-menu__glow" aria-hidden="true"></span>
	<div class="site-menu__inner container container--wide">
		<nav class="site-menu__nav" aria-label="<?php esc_attr_e( 'Main menu', 'webagency' ); ?>">
			<?php webagency_nav_menu( 'primary', 'overlay' ); ?>
		</nav>

		<div class="site-menu__aside">
			<div class="stack">
				<p class="eyebrow"><?php esc_html_e( 'Get in touch', 'webagency' ); ?></p>
				<?php if ( $webagency_contact['email'] ) : ?>
					<a class="site-menu__contact" href="<?php echo esc_url( 'mailto:' . $webagency_contact['email'] ); ?>"><?php echo esc_html( $webagency_contact['email'] ); ?></a>
				<?php endif; ?>
				<?php if ( $webagency_contact['phone'] ) : ?>
					<a class="site-menu__contact" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $webagency_contact['phone'] ) ); ?>"><?php echo esc_html( $webagency_contact['phone'] ); ?></a>
				<?php endif; ?>
			</div>
			<?php if ( has_nav_menu( 'social' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Social links', 'webagency' ); ?>">
					<?php webagency_nav_menu( 'social', 'social' ); ?>
				</nav>
			<?php endif; ?>
			<?php webagency_button( $webagency_cta['label'], $webagency_cta['url'], array( 'variant' => 'gradient', 'size' => 'lg', 'icon' => 'arrow-up-right' ) ); ?>
		</div>
	</div>
</div>
