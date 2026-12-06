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
				$webagency_cats = get_the_category();
				?>
				<article class="card home-posts__card">
					<div class="card__media">
						<?php
						if ( has_post_thumbnail() ) {
							the_post_thumbnail( 'webagency-card', array( 'sizes' => '(min-width: 60em) 30vw, 100vw', 'alt' => '' ) );
						}
						?>
					</div>
					<p class="home-posts__meta">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<?php if ( $webagency_cats ) : ?>
							<span aria-hidden="true">·</span>
							<span><?php echo esc_html( $webagency_cats[0]->name ); ?></span>
						<?php endif; ?>
					</p>
					<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
					<div class="card__footer">
						<span class="text-sm text-muted"><?php esc_html_e( 'Read article', 'webagency' ); ?></span>
						<span class="card__arrow"><?php webagency_icon( 'arrow-up-right' ); ?></span>
					</div>
				</article>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</div>
</section>
