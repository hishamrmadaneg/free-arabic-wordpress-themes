<?php
/**
 * Comments — Ward Store
 *
 * @package Ward_Store
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area">
    <?php if ( have_comments() ) : ?>
        <h2 class="comments-title">
            <?php
            $count = get_comments_number();
            /* translators: %s: number of comments */
            printf( esc_html( _n( 'تعليق واحد', '%s تعليقات', $count, 'ward-store' ) ), esc_html( number_format_i18n( $count ) ) );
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
            <p class="no-comments"><?php esc_html_e( 'التعليقات مغلقة لهذا المقال.', 'ward-store' ); ?></p>
        <?php endif; ?>
    <?php endif; ?>

    <?php
    comment_form( array(
        'title_reply'          => esc_html__( 'اتركي تعليقك', 'ward-store' ),
        'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title">',
        'title_reply_after'    => '</h3>',
        'comment_field'        => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'تعليقك', 'ward-store' ) . '</label><textarea id="comment" name="comment" rows="5" required></textarea></p>',
        'label_submit'         => esc_html__( 'نشر التعليق', 'ward-store' ),
        'class_submit'         => 'submit',
    ) );
    ?>
</div>
