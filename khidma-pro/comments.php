<?php
/**
 * Khidma Pro — comments.php
 *
 * @package Khidma_Pro
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h3 class="comments-title">
			<?php
			$comment_count = get_comments_number();
			if ( 1 === (int) $comment_count ) {
				esc_html_e( 'تعليق واحد', 'khidma-pro' );
			} else {
				/* translators: %s: number of comments. */
				printf( esc_html__( '%s تعليقات', 'khidma-pro' ), esc_html( number_format_i18n( $comment_count ) ) );
			}
			?>
		</h3>

		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 48,
			) );
			?>
		</ol>

		<?php
		the_comments_navigation( array(
			'prev_text' => '→ التعليقات الأقدم',
			'next_text' => 'التعليقات الأحدث ←',
		) );
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments">التعليقات مغلقة لهذا المقال.</p>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'         => 'اترك تعليقاً',
		'title_reply_to'      => 'رد على %s',
		'comment_notes_before' => '<p>بريدك الإلكتروني لن يظهر للعامة. الحقول المطلوبة معلّمة بعلامة *.</p>',
		'label_submit'        => 'إرسال التعليق',
		'submit_button'       => '<button type="submit" class="btn btn-primary">%4$s</button>',
	) );
	?>
</div>
