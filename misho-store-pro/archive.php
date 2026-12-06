<?php
/**
 * Archive
 *
 * @package Misho_Store_Pro
 */

get_header();
?>
<div class="container content-area">
    <div class="main-content">
        <h1><?php the_archive_title(); ?></h1>
        <?php the_archive_description( '<p>', '</p>' ); ?>
        <?php if ( have_posts() ) : ?>
            <?php
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumb"><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a></div>
                    <?php endif; ?>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p class="post-meta"><?php echo esc_html( get_the_date() ); ?> — <?php the_category( '، ' ); ?></p>
                    <div class="entry-content"><?php the_excerpt(); ?></div>
                    <p><a class="btn btn-outline" href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرأ المزيد ←', 'misho-store-pro' ); ?></a></p>
                </article>
            <?php endwhile; ?>
            <div class="pagination">
                <?php
                echo paginate_links( array(
                    'prev_text' => __( 'السابق', 'misho-store-pro' ),
                    'next_text' => __( 'التالي', 'misho-store-pro' ),
                ) );
                ?>
            </div>
        <?php else : ?>
            <article class="post-card">
                <h2><?php esc_html_e( 'لا يوجد محتوى في هذا الأرشيف بعد', 'misho-store-pro' ); ?></h2>
                <p><?php esc_html_e( 'جرّب تصفح المتجر أو العودة إلى الرئيسية.', 'misho-store-pro' ); ?></p>
                <p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'العودة للرئيسية', 'misho-store-pro' ); ?></a></p>
            </article>
        <?php endif; ?>
    </div>
    <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
