<?php
/**
 * Post card for the current post in the loop. The whole card is clickable
 * through the title link. Works for any post type (search results).
 *
 * Args:
 *   heading   string h2|h3 (default h3)
 *   featured  bool   large horizontal layout (default false)
 *   sizes     string sizes attribute for the image
 *   loading   string lazy|eager (default lazy, eager when featured)
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

$webagency_card = wp_parse_args(
	$args,
	array(
		'heading'  => 'h3',
		'featured' => false,
		'sizes'    => '(min-width: 60em) 30vw, (min-width: 40em) 50vw, 100vw',
		'loading'  => '',
	)
);
$webagency_tag  = 'h2' === $webagency_card['heading'] ? 'h2' : 'h3';
$webagency_type = get_post_type();
$webagency_cats = 'post' === $webagency_type ? get_the_category() : array();
$webagency_obj  = get_post_type_object( $webagency_type );
$webagency_kind = $webagency_cats ? $webagency_cats[0]->name : ( 'post' !== $webagency_type && $webagency_obj ? $webagency_obj->labels->singular_name : '' );
$webagency_size = $webagency_card['featured'] ? 'webagency-wide' : 'webagency-card';
$webagency_load = $webagency_card['loading'] ? ( 'eager' === $webagency_card['loading'] ? 'eager' : 'lazy' ) : ( $webagency_card['featured'] ? 'eager' : 'lazy' );
$webagency_sz   = $webagency_card['featured'] ? '(min-width: 60em) 55vw, 100vw' : $webagency_card['sizes'];
?>
<article <?php post_class( 'card post-card' . ( $webagency_card['featured'] ? ' post-card--featured' : '' ) ); ?>>
	<div class="card__media post-card__media">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( $webagency_size, array( 'sizes' => $webagency_sz, 'alt' => '', 'loading' => $webagency_load ) ); ?>
		<?php else : ?>
			<span class="post-card__placeholder" aria-hidden="true"><img src="<?php echo esc_url( webagency_logo_url( 'mark' ) ); ?>" alt="" width="48" height="48"></span>
		<?php endif; ?>
	</div>
	<div class="post-card__body">
		<p class="post-card__meta">
			<?php if ( 'post' === $webagency_type ) : ?>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<?php endif; ?>
			<?php if ( '' !== $webagency_kind ) : ?>
				<?php if ( 'post' === $webagency_type ) : ?>
					<span aria-hidden="true">·</span>
				<?php endif; ?>
				<span><?php echo esc_html( $webagency_kind ); ?></span>
			<?php endif; ?>
		</p>
		<<?php echo esc_html( $webagency_tag ); ?> class="card__title post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo esc_html( $webagency_tag ); ?>>
		<p class="card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), $webagency_card['featured'] ? 34 : 20 ) ); ?></p>
		<div class="card__footer">
			<span class="post-card__read">
				<?php
				if ( 'post' === $webagency_type ) {
					webagency_reading_time_label();
				} else {
					esc_html_e( 'View page', 'webagency' );
				}
				?>
			</span>
			<span class="card__arrow"><?php webagency_icon( 'arrow-up-right' ); ?></span>
		</div>
	</div>
</article>
