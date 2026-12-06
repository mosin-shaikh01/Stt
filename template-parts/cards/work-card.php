<?php
/**
 * Project card (.work-card) for the current post in the loop.
 *
 * Args:
 *   num      int     number shown on the image (0 = none)
 *   size     string  image size (default webagency-wide)
 *   sizes    string  sizes attribute
 *   heading  string  h2|h3 (default h3)
 *   words    int     excerpt length in words (default 16)
 *   loading  string  lazy|eager (default lazy; eager for cards in the first screen)
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_card = wp_parse_args(
	$args,
	array(
		'num'     => 0,
		'size'    => 'webagency-wide',
		'sizes'   => '(min-width: 60em) 50vw, 92vw',
		'heading' => 'h3',
		'words'   => 16,
		'loading' => 'lazy',
	)
);
$webagency_tag   = 'h2' === $webagency_card['heading'] ? 'h2' : 'h3';
$webagency_terms = webagency_project_terms();
$webagency_year  = (string) webagency_field( 'project_year' );
?>
<article class="work-card">
	<a class="work-card__media" href="<?php the_permalink(); ?>" data-cursor="<?php esc_attr_e( 'View', 'webagency' ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				$webagency_card['size'],
				array(
					'sizes'   => $webagency_card['sizes'],
					'alt'     => '',
					'loading' => 'eager' === $webagency_card['loading'] ? 'eager' : 'lazy',
				)
			);
		}
		?>
		<?php if ( $webagency_card['num'] ) : ?>
			<span class="work-card__num"><?php echo esc_html( sprintf( '%02d', (int) $webagency_card['num'] ) ); ?></span>
		<?php endif; ?>
	</a>
	<div class="work-card__body">
		<div>
			<<?php echo esc_html( $webagency_tag ); ?> class="work-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo esc_html( $webagency_tag ); ?>>
			<p class="work-card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), (int) $webagency_card['words'] ) ); ?></p>
		</div>
		<ul class="tag-list work-card__tags">
			<?php foreach ( array_slice( $webagency_terms, 0, 2 ) as $webagency_term ) : ?>
				<li><span class="tag"><?php echo esc_html( $webagency_term->name ); ?></span></li>
			<?php endforeach; ?>
			<?php if ( '' !== $webagency_year ) : ?>
				<li><span class="tag tag--solid"><?php echo esc_html( $webagency_year ); ?></span></li>
			<?php endif; ?>
		</ul>
	</div>
</article>
