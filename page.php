<?php
/**
 * Default page: hero with the title (and excerpt, if set), featured image, then
 * the content in a readable column. Page templates live in page-templates/.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
<main id="main" class="site-main">
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<?php
		get_template_part(
			'template-parts/page-hero',
			null,
			array(
				'title' => get_the_title(),
				'text'  => has_excerpt() ? get_the_excerpt() : '',
			)
		);
		?>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="container container--wide">
				<figure class="media-frame post-cover" data-clip>
					<?php the_post_thumbnail( 'webagency-hero', array( 'sizes' => '(min-width: 96rem) 96rem, 100vw', 'alt' => '' ) ); ?>
				</figure>
			</div>
		<?php endif; ?>

		<div class="section section--tight-top page-body">
			<div class="container container--narrow prose post-content">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page sections', 'webagency' ) . '"><span class="page-links__label">' . esc_html__( 'Pages:', 'webagency' ) . '</span>',
						'after'  => '</nav>',
					)
				);
				?>
			</div>
		</div>
	</article>

	<?php if ( comments_open() || get_comments_number() ) : ?>
		<div class="container post-comments-wrap">
			<?php comments_template(); ?>
		</div>
	<?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
