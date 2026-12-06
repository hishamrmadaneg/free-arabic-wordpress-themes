<?php
/**
 * Comments — hajz-pro
 *
 * @package Hajz_Pro
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$comment_count = get_comments_number();
			/* translators: %s: number of comments */
			printf( esc_html( _nx( 'تعليق واحد', '%s تعليقات', $comment_count, 'comments title', 'hajz-pro' ) ), esc_html( number_format_i18n( $comment_count ) ) );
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
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments"><?php esc_html_e( 'التعليقات مغلقة.', 'hajz-pro' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply' => __( 'اترك تعليقاً', 'hajz-pro' ),
		'label_submit' => __( 'إرسال التعليق', 'hajz-pro' ),
	) );
	?>
</div>
