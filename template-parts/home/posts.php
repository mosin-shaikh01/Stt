<?php
/**
 * Home: latest blog posts.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $webagency_posts->have_posts() ) {
	return;
}
$webagency_blog = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : '';
?>
<section class="section home-posts" id="home-posts" aria-labelledby="home-posts-title">
	<div class="container container--wide">
		<div class="section-head section-head--split">
			<p class="eyebrow" data-reveal><?php echo esc_html( webagency_home( 'home_posts_eyebrow' ) ); ?></p>
			<h2 class="section-head__title" id="home-posts-title" data-split><?php webagency_home_title( 'posts' ); ?></h2>
			<?php if ( $webagency_blog ) : ?>
				<div class="section-head__aside" data-reveal>
					<?php webagency_button( __( 'All articles', 'webagency' ), $webagency_blog, array( 'variant' => 'outline', 'size' => 'sm', 'icon' => 'arrow-up-right' ) ); ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="home-posts__grid" data-reveal="stagger">
			<?php
			while ( $webagency_posts->have_posts() ) :
				$webagency_posts->the_post();
				get_template_part( 'template-parts/cards/post-card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
