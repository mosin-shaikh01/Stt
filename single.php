<?php
/**
 * Single post: reading progress bar, hero with meta, cover image, article with
 * share links (and the Blog Sidebar when it has widgets), tags, author box,
 * previous/next, related posts and comments.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$webagency_id      = get_the_ID();
	$webagency_cats    = get_the_category();
	$webagency_sidebar = is_active_sidebar( 'sidebar-1' );
	$webagency_bio     = get_the_author_meta( 'description' );
	?>
<main id="main" class="site-main">
	<div class="read-progress" aria-hidden="true"></div>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-single' ); ?>>
		<header class="post-hero has-glow">
			<span class="glow glow--brand glow--float post-hero__glow" aria-hidden="true"></span>
			<div class="container post-hero__inner">
				<div class="post-hero__top" data-reveal>
					<a class="back-link" href="<?php echo esc_url( webagency_blog_url() ); ?>"><?php webagency_icon( 'arrow-right' ); ?><?php esc_html_e( 'All articles', 'webagency' ); ?></a>
					<?php if ( $webagency_cats ) : ?>
						<ul class="tag-list">
							<?php foreach ( $webagency_cats as $webagency_cat ) : ?>
								<li><a class="tag" href="<?php echo esc_url( get_category_link( $webagency_cat ) ); ?>"><?php echo esc_html( $webagency_cat->name ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
				<h1 class="post-hero__title" data-split="words"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="post-hero__lede lede" data-reveal data-reveal-delay="0.2"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<div class="post-meta" data-reveal data-reveal-delay="0.25">
					<?php echo get_avatar( get_the_author_meta( 'ID' ), 44, '', '', array( 'class' => 'post-meta__avatar' ) ); ?>
					<span class="post-meta__author">
						<span class="post-meta__label"><?php esc_html_e( 'Written by', 'webagency' ); ?></span>
						<?php the_author_posts_link(); ?>
					</span>
					<span class="post-meta__item">
						<span class="post-meta__label"><?php esc_html_e( 'Published', 'webagency' ); ?></span>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					</span>
					<span class="post-meta__item">
						<span class="post-meta__label"><?php esc_html_e( 'Reading time', 'webagency' ); ?></span>
						<span><?php webagency_reading_time_label(); ?></span>
					</span>
				</div>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="container container--wide">
				<figure class="media-frame post-cover" data-clip>
					<?php the_post_thumbnail( 'webagency-hero', array( 'sizes' => '(min-width: 96rem) 96rem, 100vw', 'alt' => '', 'data-speed' => '-0.1', 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?>
				</figure>
			</div>
		<?php endif; ?>

		<div class="container container--wide post-layout<?php echo $webagency_sidebar ? ' has-sidebar' : ''; ?>">
			<aside class="post-share" aria-label="<?php esc_attr_e( 'Share this article', 'webagency' ); ?>">
				<span class="post-share__label"><?php esc_html_e( 'Share', 'webagency' ); ?></span>
				<ul class="post-share__list list-reset">
					<?php foreach ( webagency_share_links() as $webagency_network => $webagency_share ) : ?>
						<li>
							<a class="post-share__link" href="<?php echo esc_url( $webagency_share['url'] ); ?>" target="_blank" rel="noopener">
								<?php webagency_icon( $webagency_network ); ?>
								<span class="screen-reader-text"><?php echo esc_html( $webagency_share['label'] ); ?> <?php esc_html_e( '(opens in a new tab)', 'webagency' ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
					<li>
						<button type="button" class="post-share__link" data-copy-link="<?php echo esc_url( get_permalink() ); ?>" data-copied-label="<?php esc_attr_e( 'Link copied', 'webagency' ); ?>">
							<?php webagency_icon( 'link' ); ?>
							<span class="screen-reader-text"><?php esc_html_e( 'Copy link', 'webagency' ); ?></span>
						</button>
					</li>
				</ul>
				<span class="post-share__status" role="status"></span>
			</aside>

			<div class="post-body">
				<div class="prose post-content">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Article pages', 'webagency' ) . '"><span class="page-links__label">' . esc_html__( 'Pages:', 'webagency' ) . '</span>',
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php
				$webagency_tags = get_the_tags();
				if ( $webagency_tags ) :
					?>
					<ul class="tag-list post-tags" aria-label="<?php esc_attr_e( 'Tags', 'webagency' ); ?>">
						<?php foreach ( $webagency_tags as $webagency_tag ) : ?>
							<li><a class="tag" href="<?php echo esc_url( get_tag_link( $webagency_tag ) ); ?>">#<?php echo esc_html( $webagency_tag->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<?php if ( $webagency_bio ) : ?>
					<section class="card author-box" aria-label="<?php esc_attr_e( 'About the author', 'webagency' ); ?>">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 80, '', '', array( 'class' => 'author-box__avatar', 'loading' => 'lazy' ) ); ?>
						<div class="author-box__body">
							<p class="author-box__label"><?php esc_html_e( 'About the author', 'webagency' ); ?></p>
							<h2 class="author-box__name"><?php the_author_posts_link(); ?></h2>
							<p class="author-box__bio"><?php echo esc_html( $webagency_bio ); ?></p>
						</div>
					</section>
				<?php endif; ?>
			</div>

			<?php get_sidebar(); ?>
		</div>
	</article>

	<?php
	$webagency_prev = get_previous_post();
	$webagency_next = get_next_post();
	if ( $webagency_prev || $webagency_next ) :
		?>
		<nav class="container container--wide post-nav" aria-label="<?php esc_attr_e( 'More articles', 'webagency' ); ?>">
			<?php if ( $webagency_prev ) : ?>
				<a class="post-nav__link post-nav__link--prev" href="<?php echo esc_url( get_permalink( $webagency_prev ) ); ?>">
					<span class="post-nav__label"><?php webagency_icon( 'arrow-left' ); ?><?php esc_html_e( 'Previous article', 'webagency' ); ?></span>
					<span class="post-nav__title"><?php echo esc_html( get_the_title( $webagency_prev ) ); ?></span>
				</a>
			<?php endif; ?>
			<?php if ( $webagency_next ) : ?>
				<a class="post-nav__link post-nav__link--next" href="<?php echo esc_url( get_permalink( $webagency_next ) ); ?>">
					<span class="post-nav__label"><?php esc_html_e( 'Next article', 'webagency' ); ?><?php webagency_icon( 'arrow-right' ); ?></span>
					<span class="post-nav__title"><?php echo esc_html( get_the_title( $webagency_next ) ); ?></span>
				</a>
			<?php endif; ?>
		</nav>
	<?php endif; ?>

	<?php
	$webagency_related = webagency_related_posts( $webagency_id, 3 );
	if ( $webagency_related ) :
		?>
		<section class="section post-related" aria-labelledby="post-related-title">
			<div class="container container--wide">
				<div class="section-head section-head--split">
					<p class="eyebrow" data-reveal><?php esc_html_e( 'Keep reading', 'webagency' ); ?></p>
					<h2 class="section-head__title" id="post-related-title" data-split><?php webagency_hero_title( __( 'More from', 'webagency' ), __( 'the blog.', 'webagency' ) ); ?></h2>
					<div class="section-head__aside" data-reveal>
						<?php webagency_button( __( 'All articles', 'webagency' ), webagency_blog_url(), array( 'variant' => 'outline', 'size' => 'sm', 'icon' => 'arrow-up-right' ) ); ?>
					</div>
				</div>
				<div class="post-grid" data-reveal="stagger">
					<?php
					foreach ( $webagency_related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- restored by wp_reset_postdata().
						setup_postdata( $post );
						get_template_part( 'template-parts/cards/post-card' );
					endforeach;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( comments_open() || get_comments_number() ) : ?>
		<div class="container post-comments-wrap">
			<?php comments_template(); ?>
		</div>
	<?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
