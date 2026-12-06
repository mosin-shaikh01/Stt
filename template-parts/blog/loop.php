<?php
/**
 * Main-query post grid with pagination, used by home.php, archive.php,
 * search.php and index.php.
 *
 * Args:
 *   featured  bool    show the first post of page 1 as a large card (default false)
 *   empty     string  message when there are no posts
 *   label     string  accessible name of the section
 *   search    bool    show a search form in the empty state (default true)
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_loop = wp_parse_args(
	$args,
	array(
		'featured' => false,
		'empty'    => __( 'Nothing here yet. Check back soon.', 'webagency' ),
		'label'    => __( 'Articles', 'webagency' ),
		'search'   => true,
	)
);
$webagency_featured = $webagency_loop['featured'] && ! is_paged();
?>
<section class="section section--tight-top blog-list" aria-label="<?php echo esc_attr( $webagency_loop['label'] ); ?>">
	<div class="container container--wide">
		<?php if ( have_posts() ) : ?>
			<?php
			if ( $webagency_featured ) :
				the_post();
				?>
				<div class="blog-list__featured" data-reveal>
					<?php get_template_part( 'template-parts/cards/post-card', null, array( 'featured' => true, 'heading' => 'h2' ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="post-grid blog-list__grid" data-reveal="stagger">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/cards/post-card', null, array( 'heading' => 'h2' ) );
					endwhile;
					?>
				</div>
			<?php endif; ?>

			<?php webagency_pagination(); ?>
		<?php else : ?>
			<div class="blog-list__empty card" data-reveal>
				<p class="lede"><?php echo esc_html( $webagency_loop['empty'] ); ?></p>
				<?php
				if ( $webagency_loop['search'] ) {
					get_search_form();
				}
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
