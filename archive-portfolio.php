<?php
/**
 * Portfolio archive (/work/) and category pages (/work-category/<slug>/, through
 * taxonomy-portfolio_category.php).
 *
 * The filter bar is a list of real links, so it works without JS. With JS,
 * assets/js/work-filter.js filters the grid in place with GSAP Flip and updates
 * the URL. Every project is in the grid on every view; projects outside the
 * current category are rendered with [hidden].
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_current = is_tax( 'portfolio_category' ) ? get_queried_object() : null;
$webagency_terms   = webagency_portfolio_filter_terms();
$webagency_all_url = get_post_type_archive_link( 'portfolio' );
$webagency_grid    = webagency_portfolio_grid_query();
$webagency_intro   = webagency_archive_intro( 'portfolio' );
$webagency_sep     = apply_filters( 'document_title_separator', '–' );
$webagency_site    = get_bloginfo( 'name', 'display' );

if ( $webagency_current ) {
	$webagency_intro['eyebrow'] = $webagency_current->name;
	if ( '' !== trim( $webagency_current->description ) ) {
		$webagency_intro['text'] = wp_strip_all_tags( $webagency_current->description );
	}
}

$webagency_intro['after'] = static function () use ( $webagency_terms, $webagency_current, $webagency_all_url, $webagency_sep, $webagency_site ) {
	if ( count( $webagency_terms ) < 2 ) {
		return;
	}
	$webagency_filters = array(
		array(
			'slug'  => '*',
			'name'  => __( 'All', 'webagency' ),
			'url'   => $webagency_all_url,
			'count' => (int) wp_count_posts( 'portfolio' )->publish,
			'title' => get_post_type_object( 'portfolio' )->labels->name,
		),
	);
	foreach ( $webagency_terms as $webagency_term ) {
		$webagency_filters[] = array(
			'slug'  => $webagency_term->slug,
			'name'  => $webagency_term->name,
			'url'   => get_term_link( $webagency_term ),
			'count' => (int) $webagency_term->count,
			'title' => $webagency_term->name,
		);
	}
	$webagency_active = $webagency_current ? $webagency_current->slug : '*';
	?>
	<nav class="work-filter" aria-label="<?php esc_attr_e( 'Filter projects by category', 'webagency' ); ?>" data-reveal data-reveal-delay="0.3">
		<ul class="work-filter__list list-reset">
			<?php foreach ( $webagency_filters as $webagency_filter ) : ?>
				<li>
					<a class="tag work-filter__link<?php echo $webagency_active === $webagency_filter['slug'] ? ' is-active' : ''; ?>"
						href="<?php echo esc_url( $webagency_filter['url'] ); ?>"
						data-filter="<?php echo esc_attr( $webagency_filter['slug'] ); ?>"
						data-title="<?php echo esc_attr( $webagency_filter['title'] . ' ' . $webagency_sep . ' ' . $webagency_site ); ?>"
						data-no-transition
						<?php echo $webagency_active === $webagency_filter['slug'] ? 'aria-current="page"' : ''; ?>>
						<?php echo esc_html( $webagency_filter['name'] ); ?>
						<span class="work-filter__count"><?php echo esc_html( $webagency_filter['count'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
};

get_header();
?>
<main id="main" class="site-main">
	<?php get_template_part( 'template-parts/page-hero', null, $webagency_intro ); ?>

	<section class="section section--tight-top work-archive" aria-labelledby="page-title">
		<div class="container container--wide">
			<?php if ( $webagency_grid->have_posts() ) : ?>
				<p class="screen-reader-text" role="status" aria-live="polite" data-filter-status></p>
				<ul class="work-grid list-reset" data-filter-grid data-reveal="stagger"
					data-status-one="<?php /* translators: %d: number of projects shown (always 1). */ esc_attr_e( 'Showing %d project', 'webagency' ); ?>"
					data-status-many="<?php /* translators: %d: number of projects shown. */ esc_attr_e( 'Showing %d projects', 'webagency' ); ?>">
					<?php
					while ( $webagency_grid->have_posts() ) :
						$webagency_grid->the_post();
						$webagency_slugs = wp_list_pluck( webagency_project_terms(), 'slug' );
						$webagency_shown = ! $webagency_current || in_array( $webagency_current->slug, $webagency_slugs, true );
						?>
						<li class="work-grid__item" data-categories="<?php echo esc_attr( implode( ' ', $webagency_slugs ) ); ?>"<?php echo $webagency_shown ? '' : ' hidden'; ?>>
							<?php get_template_part( 'template-parts/cards/work-card', null, array( 'heading' => 'h2', 'loading' => $webagency_grid->current_post < 2 ? 'eager' : 'lazy' ) ); ?>
						</li>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</ul>
			<?php else : ?>
				<p class="lede"><?php esc_html_e( 'New case studies are being written up. Check back soon.', 'webagency' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
