<?php
/**
 * Template Name: Styleguide
 *
 * Preview of every design token and component in the WebAgency design system.
 * Assign it to a private or draft page, e.g. "Styleguide".
 *
 * Uses the theme header and footer, so it also previews the layout shell and motion hooks.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_colors = array(
	__( 'Brand', 'webagency' )    => array(
		'--c-cyan'       => '#14C2CF',
		'--c-cyan-400'   => '#22D3EE',
		'--c-blue'       => '#3B82F6',
		'--c-blue-400'   => '#60A5FA',
		'--c-violet'     => '#7C3AED',
		'--c-violet-400' => '#8B5CF6',
		'--c-lavender'   => '#A78BFA',
		'--c-navy'       => '#213443',
	),
	__( 'Neutrals', 'webagency' ) => array(
		'--c-bg'          => '#000000',
		'--c-surface-1'   => '#0A0A0A',
		'--c-surface-2'   => '#111111',
		'--c-surface-3'   => '#1A1A1A',
		'--c-border'      => 'rgba(255,255,255,.08)',
		'--c-text'        => '#FFFFFF',
		'--c-text-muted'  => '#A1A1A1',
		'--c-text-subtle' => '#737373',
	),
);

$webagency_type = array(
	'display' => 'fs-display',
	'h1'      => 'fs-4xl',
	'h2'      => 'fs-3xl',
	'h3'      => 'fs-xl',
	'h4'      => 'fs-lg',
	'h5'      => 'fs-md',
	'h6'      => 'fs-base',
);

$webagency_services = array(
	array( 'code', __( 'Web Development', 'webagency' ), __( 'Fast, accessible WordPress and custom builds that scale with your business.', 'webagency' ) ),
	array( 'palette', __( 'UI/UX Design', 'webagency' ), __( 'Interfaces people enjoy, from wireframes to polished, motion-rich design systems.', 'webagency' ) ),
	array( 'rocket', __( 'Digital Marketing', 'webagency' ), __( 'SEO, content and paid campaigns that turn traffic into qualified leads.', 'webagency' ) ),
	array( 'chart', __( 'Growth &amp; Analytics', 'webagency' ), __( 'Tracking, dashboards and CRO experiments so every decision has data behind it.', 'webagency' ) ),
);

// Keep the styleguide out of search engines and add its page-only styles.
add_filter( 'wp_robots', 'wp_robots_no_robots' );
add_action(
	'wp_head',
	static function () {
		?>
	<style>
		.sg-nav { position: sticky; top: 0; z-index: calc(var(--z-header) - 1); backdrop-filter: blur(12px); background: rgba(0,0,0,.7); border-bottom: 1px solid var(--c-border); }
		.sg-nav .container { display: flex; align-items: center; justify-content: space-between; gap: var(--space-6); min-height: 4.5rem; }
		.sg-nav ul { display: flex; flex-wrap: wrap; gap: var(--space-4); font-size: var(--fs-xs); }
		.sg-nav a { color: var(--c-text-muted); text-decoration: none; }
		.sg-nav a:hover { color: var(--c-text); }
		.sg-section { border-top: 1px solid var(--c-border); }
		.sg-label { color: var(--c-text-subtle); font-family: var(--font-mono); font-size: var(--fs-xs); }
		.sg-swatches { display: grid; grid-template-columns: repeat(auto-fill, minmax(8rem, 1fr)); gap: var(--space-4); }
		.sg-swatch { border: 1px solid var(--c-border); border-radius: var(--radius-md); overflow: hidden; background: var(--c-surface-1); }
		.sg-swatch__chip { height: 5.5rem; border-bottom: 1px solid var(--c-border); }
		.sg-swatch__meta { padding: var(--space-3); display: grid; gap: 2px; }
		.sg-row { display: grid; gap: var(--space-2); padding-block: var(--space-6); border-bottom: 1px solid var(--c-border); }
		.sg-brand { display: grid; gap: var(--space-6); grid-template-columns: repeat(auto-fit, minmax(min(100%, 20rem), 1fr)); }
		.sg-panel { display: grid; place-items: center; min-height: 14rem; padding: var(--space-10); border: 1px solid var(--c-border); border-radius: var(--radius-lg); background: var(--c-surface-1); }
		.sg-panel--light { background: #fff; }
		.sg-panel img { max-height: 6rem; width: auto; }
		.sg-gradient { height: 6rem; border-radius: var(--radius-lg); }
		.sg-glows { position: relative; height: 22rem; border: 1px solid var(--c-border); border-radius: var(--radius-lg); display: grid; place-items: center; text-align: center; }
		.sg-cols-4 { display: grid; gap: var(--space-6); grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr)); }
		.sg-cols-2 { display: grid; gap: var(--space-12); grid-template-columns: repeat(auto-fit, minmax(min(100%, 24rem), 1fr)); }
		.sg-scale { display: grid; gap: var(--space-2); }
		.sg-spacer { height: 1rem; background: var(--gradient-brand); border-radius: 2px; }
	</style>
		<?php
	}
);

get_header();
?>

<main id="main" class="site-main">

<nav class="sg-nav" aria-label="<?php esc_attr_e( 'Styleguide sections', 'webagency' ); ?>">
	<div class="container">
		<span class="sg-label"><?php esc_html_e( 'Styleguide', 'webagency' ); ?></span>
		<ul class="list-reset">
			<li><a href="#brand"><?php esc_html_e( 'Brand', 'webagency' ); ?></a></li>
			<li><a href="#colour"><?php esc_html_e( 'Colour', 'webagency' ); ?></a></li>
			<li><a href="#type"><?php esc_html_e( 'Type', 'webagency' ); ?></a></li>
			<li><a href="#buttons"><?php esc_html_e( 'Buttons', 'webagency' ); ?></a></li>
			<li><a href="#cards"><?php esc_html_e( 'Cards', 'webagency' ); ?></a></li>
			<li><a href="#forms"><?php esc_html_e( 'Forms', 'webagency' ); ?></a></li>
			<li><a href="#effects"><?php esc_html_e( 'Effects', 'webagency' ); ?></a></li>
		</ul>
	</div>
</nav>

	<!-- Hero -->
	<section class="section has-glow">
		<span class="glow glow--violet glow--float" style="top:-20%;right:-10%;"></span>
		<span class="glow glow--cyan glow--float" style="bottom:-30%;left:-15%;animation-delay:-6s;"></span>
		<div class="container stack" style="--stack-gap: var(--space-8);">
			<span class="eyebrow" data-reveal><?php esc_html_e( 'Design system v1', 'webagency' ); ?></span>
			<h1 class="display" data-split="words"><?php esc_html_e( 'We switch brands', 'webagency' ); ?> <span class="text-gradient"><?php esc_html_e( 'to tech.', 'webagency' ); ?></span></h1>
			<p class="lede" data-reveal data-reveal-delay="0.2"><?php esc_html_e( 'Tokens, type, colour and components for the Switch To Techs theme. Everything here is built from tokens.css.', 'webagency' ); ?></p>
			<div class="cluster" data-reveal="stagger">
				<?php
				webagency_button( __( 'Start a project', 'webagency' ), '#buttons', array( 'size' => 'lg', 'icon' => 'arrow-up-right', 'magnetic' => true ) );
				webagency_button( __( 'See our work', 'webagency' ), '#cards', array( 'variant' => 'outline', 'size' => 'lg' ) );
				?>
			</div>
		</div>
	</section>

	<!-- Brand -->
	<section id="brand" class="section sg-section">
		<div class="container">
			<div class="section-head">
				<span class="eyebrow"><?php esc_html_e( 'Brand', 'webagency' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'Logo and mark', 'webagency' ); ?></h2>
				<p class="section-head__lede"><?php esc_html_e( 'Vector rebuild of the Switch To Techs logo. Use the dark variant on black and the original on light surfaces.', 'webagency' ); ?></p>
			</div>
			<div class="sg-brand">
				<figure class="stack">
					<div class="sg-panel"><img src="<?php echo esc_url( webagency_logo_url( 'dark' ) ); ?>" alt="" width="878" height="184"></div>
					<figcaption class="sg-label">assets/img/logo-dark.svg</figcaption>
				</figure>
				<figure class="stack">
					<div class="sg-panel sg-panel--light"><img src="<?php echo esc_url( webagency_logo_url( 'light' ) ); ?>" alt="" width="878" height="184"></div>
					<figcaption class="sg-label">assets/img/logo.svg</figcaption>
				</figure>
				<figure class="stack">
					<div class="sg-panel cluster" style="--cluster-gap: var(--space-8); justify-content:center;">
						<img src="<?php echo esc_url( webagency_logo_url( 'mark' ) ); ?>" alt="" width="96" height="96" style="height:6rem;">
						<img src="<?php echo esc_url( WEBAGENCY_URI . '/assets/img/favicon.svg' ); ?>" alt="" width="48" height="48" style="height:3rem;">
						<img src="<?php echo esc_url( WEBAGENCY_URI . '/assets/img/favicon-32.png' ); ?>" alt="" width="32" height="32" style="height:2rem;">
					</div>
					<figcaption class="sg-label">mark.svg · favicon.svg · favicon-32.png</figcaption>
				</figure>
			</div>
		</div>
	</section>

	<!-- Colour -->
	<section id="colour" class="section sg-section">
		<div class="container stack" style="--stack-gap: var(--space-12);">
			<div class="section-head" style="margin-bottom:0;">
				<span class="eyebrow"><?php esc_html_e( 'Colour', 'webagency' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'Full black, lit by the logo', 'webagency' ); ?></h2>
			</div>
			<?php foreach ( $webagency_colors as $webagency_group => $webagency_list ) : ?>
				<div class="stack">
					<h3 class="h5"><?php echo esc_html( $webagency_group ); ?></h3>
					<div class="sg-swatches">
						<?php foreach ( $webagency_list as $webagency_var => $webagency_hex ) : ?>
							<div class="sg-swatch">
								<div class="sg-swatch__chip" style="background: var(<?php echo esc_attr( $webagency_var ); ?>);"></div>
								<div class="sg-swatch__meta">
									<code class="sg-label" style="background:none;border:0;padding:0;"><?php echo esc_html( $webagency_var ); ?></code>
									<span class="text-xs text-muted"><?php echo esc_html( $webagency_hex ); ?></span>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
			<div class="stack">
				<h3 class="h5"><?php esc_html_e( 'Gradients', 'webagency' ); ?></h3>
				<div class="sg-cols-2" style="gap: var(--space-4);">
					<div class="stack"><div class="sg-gradient" style="background: var(--gradient-brand);"></div><span class="sg-label">--gradient-brand</span></div>
					<div class="stack"><div class="sg-gradient" style="background: var(--gradient-brand-bright);"></div><span class="sg-label">--gradient-brand-bright (text)</span></div>
					<div class="stack"><div class="sg-gradient" style="background: var(--gradient-brand-diag);"></div><span class="sg-label">--gradient-brand-diag</span></div>
					<div class="stack"><div class="sg-gradient" style="background: var(--gradient-globe);"></div><span class="sg-label">--gradient-globe</span></div>
				</div>
			</div>
		</div>
	</section>

	<!-- Type -->
	<section id="type" class="section sg-section">
		<div class="container">
			<div class="section-head section-head--split">
				<span class="eyebrow"><?php esc_html_e( 'Typography', 'webagency' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'Syne for headlines, Inter for reading', 'webagency' ); ?></h2>
				<div class="section-head__aside">
					<p class="section-head__lede"><?php esc_html_e( 'Fluid sizes scale from a 360px to a 1440px viewport with clamp(). Both fonts are self-hosted variable woff2 files.', 'webagency' ); ?></p>
				</div>
			</div>
			<?php foreach ( $webagency_type as $webagency_tag => $webagency_token ) : ?>
				<div class="sg-row">
					<span class="sg-label"><?php echo esc_html( $webagency_tag . ' · --' . $webagency_token ); ?></span>
					<p class="<?php echo esc_attr( 'display' === $webagency_tag ? 'display' : $webagency_tag ); ?>" style="max-width:none;"><?php esc_html_e( 'Switch to better tech', 'webagency' ); ?></p>
				</div>
			<?php endforeach; ?>
			<div class="sg-cols-2" style="margin-top: var(--space-16);">
				<div class="prose">
					<p class="lede"><?php esc_html_e( 'Lede: a short introduction that sets up the section in one or two lines.', 'webagency' ); ?></p>
					<p><?php esc_html_e( 'Body copy is Inter at 16–18px with a 1.65 line height and a 68ch measure. It stays comfortable to read in long case studies and blog posts.', 'webagency' ); ?> <a href="#type"><?php esc_html_e( 'This is a link', 'webagency' ); ?></a>, <strong><?php esc_html_e( 'this is strong', 'webagency' ); ?></strong>, <em><?php esc_html_e( 'this is italic', 'webagency' ); ?></em> <?php esc_html_e( 'and this is', 'webagency' ); ?> <code>inline code</code>.</p>
					<ul>
						<li><?php esc_html_e( 'List items use a cyan marker', 'webagency' ); ?></li>
						<li><?php esc_html_e( 'Spacing comes from the token scale', 'webagency' ); ?></li>
					</ul>
					<blockquote><p><?php esc_html_e( 'A blockquote with a gradient rule, for pull quotes in posts.', 'webagency' ); ?></p></blockquote>
				</div>
				<div class="stack" style="--stack-gap: var(--space-6);">
					<p class="h2 text-outline" style="max-width:none;"><?php esc_html_e( 'Outlined', 'webagency' ); ?></p>
					<p class="h2 text-gradient"><?php esc_html_e( 'Gradient', 'webagency' ); ?></p>
					<p class="text-sm text-muted"><?php esc_html_e( 'Small muted text for meta and captions.', 'webagency' ); ?></p>
					<div class="sg-scale">
						<?php foreach ( array( 1, 2, 4, 6, 8, 12, 16, 24, 32 ) as $webagency_step ) : ?>
							<div class="cluster" style="--cluster-gap: var(--space-4);">
								<span class="sg-label" style="width:5.5rem;">--space-<?php echo esc_html( $webagency_step ); ?></span>
								<span class="sg-spacer" style="width: var(--space-<?php echo esc_attr( $webagency_step ); ?>);"></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Buttons + tags -->
	<section id="buttons" class="section sg-section">
		<div class="container stack" style="--stack-gap: var(--space-10);">
			<div class="section-head" style="margin-bottom:0;">
				<span class="eyebrow"><?php esc_html_e( 'Actions', 'webagency' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'Buttons and tags', 'webagency' ); ?></h2>
			</div>
			<div class="cluster">
				<?php
				webagency_button( 'Primary', '#buttons', array( 'icon' => 'arrow-up-right' ) );
				webagency_button( 'Gradient', '#buttons', array( 'variant' => 'gradient', 'icon' => 'arrow-up-right' ) );
				webagency_button( 'Outline', '#buttons', array( 'variant' => 'outline' ) );
				webagency_button( 'Ghost link', '#buttons', array( 'variant' => 'ghost', 'icon' => 'arrow-right' ) );
				?>
				<button class="btn btn--outline btn--circle" type="button" aria-label="<?php esc_attr_e( 'Back to top', 'webagency' ); ?>"><span class="btn__icon"><?php webagency_icon( 'arrow-up' ); ?></span></button>
				<button class="btn btn--primary" type="button" disabled>Disabled</button>
			</div>
			<div class="cluster">
				<?php
				webagency_button( 'Small', '#buttons', array( 'size' => 'sm' ) );
				webagency_button( 'Default', '#buttons' );
				webagency_button( 'Large', '#buttons', array( 'size' => 'lg' ) );
				?>
				<a class="btn-orb" href="#buttons" data-magnetic><?php esc_html_e( 'Let’s talk', 'webagency' ); ?></a>
			</div>
			<ul class="tag-list">
				<li><span class="tag">WordPress</span></li>
				<li><span class="tag tag--solid">Branding</span></li>
				<li><span class="tag tag--accent">Featured</span></li>
				<li><button class="tag" type="button" aria-pressed="true">All work</button></li>
				<li><button class="tag" type="button" aria-pressed="false">Web</button></li>
				<li><button class="tag" type="button" aria-pressed="false">Apps</button></li>
			</ul>
		</div>
	</section>

	<!-- Cards -->
	<section id="cards" class="section sg-section">
		<div class="container">
			<div class="section-head section-head--split">
				<span class="eyebrow"><?php esc_html_e( 'What we do', 'webagency' ); ?></span>
				<h2 class="section-head__title" data-split><?php esc_html_e( 'Services built to', 'webagency' ); ?> <span class="text-gradient"><?php esc_html_e( 'grow you', 'webagency' ); ?></span></h2>
				<div class="section-head__aside">
					<p class="section-head__lede"><?php esc_html_e( 'Section heading, split variant: title on the left, lede and action on the right.', 'webagency' ); ?></p>
					<?php webagency_button( __( 'All services', 'webagency' ), '#cards', array( 'variant' => 'outline', 'size' => 'sm', 'icon' => 'arrow-up-right' ) ); ?>
				</div>
			</div>
			<div class="sg-cols-4" data-reveal="stagger">
				<?php foreach ( $webagency_services as $webagency_i => $webagency_service ) : ?>
					<article class="card card--glow">
						<div class="cluster" style="justify-content:space-between;">
							<span class="card__icon"><?php webagency_icon( $webagency_service[0] ); ?></span>
							<span class="card__index"><?php echo esc_html( sprintf( '%02d', $webagency_i + 1 ) ); ?></span>
						</div>
						<h3 class="card__title"><a href="#cards"><?php echo esc_html( $webagency_service[1] ); ?></a></h3>
						<p class="card__text"><?php echo esc_html( $webagency_service[2] ); ?></p>
						<div class="card__footer">
							<span class="tag">4 weeks</span>
							<span class="card__arrow"><?php webagency_icon( 'arrow-up-right' ); ?></span>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="sg-cols-2" style="margin-top: var(--space-16);">
				<article class="card">
					<div class="card__media" style="background: var(--gradient-brand-diag);" data-cursor="View"></div>
					<ul class="tag-list"><li><span class="tag">Web</span></li><li><span class="tag">E-commerce</span></li></ul>
					<h3 class="card__title"><a href="#cards"><?php esc_html_e( 'Portfolio card with media', 'webagency' ); ?></a></h3>
					<p class="card__text"><?php esc_html_e( 'The image zooms on hover. The title link covers the whole card.', 'webagency' ); ?></p>
				</article>
				<div class="stack" style="--stack-gap: var(--space-10);">
					<div class="sg-cols-2" style="gap: var(--space-8); grid-template-columns: repeat(2, 1fr);">
						<div class="stat"><span class="stat__value text-gradient" data-count="120">120+</span><span class="stat__label"><?php esc_html_e( 'Projects shipped', 'webagency' ); ?></span></div>
						<div class="stat"><span class="stat__value" data-count="98">98%</span><span class="stat__label"><?php esc_html_e( 'Client retention', 'webagency' ); ?></span></div>
					</div>
					<figure class="card quote-card">
						<blockquote class="quote-card__text"><?php esc_html_e( '“They rebuilt our site in six weeks, and enquiries doubled in the first month.”', 'webagency' ); ?></blockquote>
						<figcaption class="quote-card__author" style="margin:0;color:inherit;font-size:var(--fs-sm);">
							<span class="quote-card__avatar" aria-hidden="true"></span>
							<span><span class="quote-card__name">Aisha Khan</span><span class="quote-card__role">Founder, Northwind</span></span>
						</figcaption>
					</figure>
					<article class="card card--flat">
						<span class="card__index">01 / <?php esc_html_e( 'Discover', 'webagency' ); ?></span>
						<h3 class="card__title"><?php esc_html_e( 'Flat card for process steps', 'webagency' ); ?></h3>
					</article>
				</div>
			</div>
		</div>
	</section>

	<!-- Forms -->
	<section id="forms" class="section sg-section">
		<div class="container sg-cols-2">
			<div class="section-head" style="margin-bottom:0;">
				<span class="eyebrow"><?php esc_html_e( 'Forms', 'webagency' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'Tell us about your project', 'webagency' ); ?></h2>
				<p class="section-head__lede"><?php esc_html_e( 'Field styles for the contact form, comments and search.', 'webagency' ); ?></p>
			</div>
			<form class="stack" style="--stack-gap: var(--space-6);" onsubmit="return false;">
				<div class="field">
					<label class="field__label" for="sg-name"><?php esc_html_e( 'Name', 'webagency' ); ?> <span class="required">*</span></label>
					<input class="input" id="sg-name" type="text" placeholder="<?php esc_attr_e( 'Your name', 'webagency' ); ?>" required>
				</div>
				<div class="field is-invalid">
					<label class="field__label" for="sg-email"><?php esc_html_e( 'Email', 'webagency' ); ?> <span class="required">*</span></label>
					<input class="input" id="sg-email" type="email" value="not-an-email" aria-invalid="true" aria-describedby="sg-email-error">
					<span class="field__error" id="sg-email-error"><?php esc_html_e( 'Please enter a valid email address.', 'webagency' ); ?></span>
				</div>
				<div class="field">
					<label class="field__label" for="sg-budget"><?php esc_html_e( 'Budget', 'webagency' ); ?></label>
					<select class="select" id="sg-budget">
						<option>&lt; $5k</option>
						<option>$5k – $15k</option>
						<option>$15k +</option>
					</select>
				</div>
				<div class="field">
					<label class="field__label" for="sg-msg"><?php esc_html_e( 'Message', 'webagency' ); ?></label>
					<textarea class="textarea" id="sg-msg" placeholder="<?php esc_attr_e( 'A few lines about goals, timeline and scope', 'webagency' ); ?>"></textarea>
					<span class="field__hint"><?php esc_html_e( 'We reply within one business day.', 'webagency' ); ?></span>
				</div>
				<div class="field">
					<label class="field__label" for="sg-line"><?php esc_html_e( 'Underline input', 'webagency' ); ?></label>
					<input class="input input--line" id="sg-line" type="text" placeholder="<?php esc_attr_e( 'Company website', 'webagency' ); ?>">
				</div>
				<div class="cluster" style="--cluster-gap: var(--space-6);">
					<label class="check"><input type="checkbox" checked> <?php esc_html_e( 'Website', 'webagency' ); ?></label>
					<label class="check"><input type="checkbox"> <?php esc_html_e( 'Branding', 'webagency' ); ?></label>
					<label class="check"><input type="radio" name="sg-r" checked> <?php esc_html_e( 'ASAP', 'webagency' ); ?></label>
					<label class="check"><input type="radio" name="sg-r"> <?php esc_html_e( 'Flexible', 'webagency' ); ?></label>
				</div>
				<div class="notice notice--success" role="status"><?php esc_html_e( 'Thanks! Your message is on its way.', 'webagency' ); ?></div>
				<div><?php webagency_button( __( 'Send message', 'webagency' ), '', array( 'variant' => 'gradient', 'size' => 'lg', 'icon' => 'arrow-up-right', 'type' => 'submit' ) ); ?></div>
			</form>
		</div>
	</section>

	<!-- Effects -->
	<section id="effects" class="section sg-section">
		<div class="container stack" style="--stack-gap: var(--space-10);">
			<div class="section-head" style="margin-bottom:0;">
				<span class="eyebrow"><?php esc_html_e( 'Effects', 'webagency' ); ?></span>
				<h2 class="section-head__title"><?php esc_html_e( 'Glows, grid, grain and marquee', 'webagency' ); ?></h2>
			</div>
			<div class="sg-glows has-glow bg-grid">
				<span class="glow glow--brand glow--float" style="top:-30%;left:20%;"></span>
				<span class="glow glow--cyan" style="bottom:-40%;right:0;" data-speed="0.4"></span>
				<p class="h3"><?php esc_html_e( 'Glow blobs sit behind content', 'webagency' ); ?></p>
			</div>
			<hr class="divider divider--brand">
		</div>
		<div class="marquee marquee--animate" style="margin-top: var(--space-12);" aria-hidden="true">
			<?php for ( $webagency_m = 0; $webagency_m < 2; $webagency_m++ ) : ?>
				<ul class="marquee__track">
					<li class="marquee__item">Web Design</li>
					<li class="marquee__item text-outline">Development</li>
					<li class="marquee__item">Branding</li>
					<li class="marquee__item text-gradient">SEO</li>
					<li class="marquee__item">Motion</li>
				</ul>
			<?php endfor; ?>
		</div>
	</section>

</main>

<?php
get_footer();
