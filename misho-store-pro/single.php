<?php
/**
 * Single post
 *
 * @package Misho_Store_Pro
 */

get_header();
?>
<div class="container content-area">
    <div class="main-content">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                <h1><?php the_title(); ?></h1>
                <p class="post-meta">
                    <?php printf( esc_html__( 'بواسطة %s — %s', 'misho-store-pro' ), esc_html( get_the_author() ), esc_html( get_the_date() ) ); ?>
                    <?php esc_html_e( ' | في: ', 'misho-store-pro' ); ?><?php the_category( '، ' ); ?>
                    <?php the_tags( ' | ' . esc_html__( 'وسوم: ', 'misho-store-pro' ), '، ' ); ?>
                </p>
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
                <?php endif; ?>
                <div class="entry-content"><?php the_content(); ?></div>
                <?php
                wp_link_pages( array(
                    'before' => '<p>' . esc_html__( 'الصفحات: ', 'misho-store-pro' ),
                    'after'  => '</p>',
                ) );
                ?>
            </article>
            <nav class="pagination">
                <span><?php previous_post_link( '%link', __( '← المقال السابق', 'misho-store-pro' ) ); ?></span>
                <span><?php next_post_link( '%link', __( 'المقال التالي →', 'misho-store-pro' ) ); ?></span>
            </nav>
            <?php
            if ( comments_open() || get_comments_number() ) {
                comments_template();
            }
        endwhile;
        ?>
    </div>
    <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
