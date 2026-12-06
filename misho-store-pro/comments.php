<?php
/**
 * Comments template
 *
 * @package Misho_Store_Pro
 */

if ( post_password_required() ) {
    return;
}
?>
<div class="comments-area" id="comments">
    <?php if ( have_comments() ) : ?>
        <h2>
            <?php
            printf(
                esc_html( _nx( 'تعليق واحد', '%1$s تعليقات', get_comments_number(), 'comments title', 'misho-store-pro' ) ),
                number_format_i18n( get_comments_number() )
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
        <?php
        the_comments_navigation( array(
            'prev_text' => __( 'التعليقات الأقدم', 'misho-store-pro' ),
            'next_text' => __( 'التعليقات الأحدث', 'misho-store-pro' ),
        ) );
        ?>
    <?php endif; ?>

    <?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
        <p><?php esc_html_e( 'التعليقات مغلقة لهذا المقال.', 'misho-store-pro' ); ?></p>
    <?php endif; ?>

    <?php
    comment_form( array(
        'title_reply'        => __( 'اترك تعليقًا', 'misho-store-pro' ),
        'label_submit'       => __( 'نشر التعليق', 'misho-store-pro' ),
        'comment_field'      => '<p><label for="comment">' . esc_html__( 'تعليقك', 'misho-store-pro' ) . '</label><textarea id="comment" name="comment" rows="5" required></textarea></p>',
    ) );
    ?>
</div>
