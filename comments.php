<?php
/**
 * Comments: threaded list (webagency_comment()), pagination and the form.
 *
 * @package WebAgency
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

$webagency_count = (int) get_comments_number();
?>
<section id="comments" class="comments" aria-labelledby="comments-title">
	<h2 class="comments__title" id="comments-title">
		<?php
		if ( $webagency_count ) {
			/* translators: %s: number of comments. */
			echo esc_html( sprintf( _n( '%s comment', '%s comments', $webagency_count, 'webagency' ), number_format_i18n( $webagency_count ) ) );
		} else {
			esc_html_e( 'Join the conversation', 'webagency' );
		}
		?>
	</h2>

	<?php if ( have_comments() ) : ?>
		<ol class="comment-list list-reset">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'callback'    => 'webagency_comment',
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => __( 'Older comments', 'webagency' ),
				'next_text' => __( 'Newer comments', 'webagency' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && $webagency_count ) : ?>
		<p class="comments__closed text-muted"><?php esc_html_e( 'Comments are closed.', 'webagency' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_container'    => 'comment-respond card',
			'title_reply'        => $webagency_count ? __( 'Leave a reply', 'webagency' ) : __( 'Be the first to comment', 'webagency' ),
			'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
			'title_reply_after'  => '</h3>',
			'label_submit'       => __( 'Post comment', 'webagency' ),
			'class_submit'       => 'btn btn--gradient',
		)
	);
	?>
</section>
