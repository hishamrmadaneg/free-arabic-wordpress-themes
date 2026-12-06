<?php
/**
 * Comments template.
 *
 * @package Hisham_Brand_Pro
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$comments_count = get_comments_number();
			printf(
				/* translators: %s: number of comments. */
				esc_html( _nx( 'تعليق واحد', '%s تعليقات', $comments_count, 'comments title', 'hisham-brand-pro' ) ),
				esc_html( number_format_i18n( $comments_count ) )
			);
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 48,
			) );
			?>
		</ol>
		<?php the_comments_navigation(); ?>
		<?php if ( ! comments_open() ) : ?>
			<p class="no-comments"><?php esc_html_e( 'التعليقات مغلقة.', 'hisham-brand-pro' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'         => esc_html__( 'اترك تعليقاً', 'hisham-brand-pro' ),
		'label_submit'        => esc_html__( 'نشر التعليق', 'hisham-brand-pro' ),
		'comment_notes_before' => '<p class="comment-notes">' . esc_html__( 'بريدك الإلكتروني لن يُنشر. الحقول المطلوبة مشار إليها بعلامة *', 'hisham-brand-pro' ) . '</p>',
	) );
	?>
</div>
