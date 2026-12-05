<?php
/**
 * Fallback template.
 *
 * The real blog/archive layouts arrive in Phase 6; this keeps any view usable meanwhile.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main" class="site-main">
	<section class="section">
		<div class="container stack" style="--stack-gap: var(--space-12);">
			<header class="section-head" style="margin-bottom:0;">
				<span class="eyebrow" data-reveal><?php bloginfo( 'name' ); ?></span>
				<h1 class="section-head__title" data-split>
					<?php
					if ( is_singular() ) {
						single_post_title();
					} elseif ( is_archive() ) {
						echo wp_kses_post( get_the_archive_title() );
					} elseif ( is_search() ) {
						/* translators: %s: search query. */
						printf( esc_html__( 'Results for “%s”', 'webagency' ), esc_html( get_search_query() ) );
					} else {
						esc_html_e( 'Latest', 'webagency' );
					}
					?>
				</h1>
			</header>

			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'stack' ); ?> data-reveal>
						<?php if ( ! is_singular() ) : ?>
							<h2 class="h3"><a href="<?php the_permalink(); ?>" style="color:inherit;text-decoration:none;"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
						<?php else : ?>
							<div class="prose"><?php the_content(); ?></div>
						<?php endif; ?>
					</article>
				<?php endwhile; ?>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<p class="lede"><?php esc_html_e( 'Nothing found.', 'webagency' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
