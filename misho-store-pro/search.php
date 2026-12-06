<?php
/**
 * Search results
 *
 * @package Misho_Store_Pro
 */

get_header();
?>
<div class="container content-area">
    <div class="main-content">
        <h1>
            <?php
            printf(
                esc_html__( 'نتائج البحث عن: %s', 'misho-store-pro' ),
                '<span>' . esc_html( get_search_query() ) . '</span>'
            );
            ?>
        </h1>
        <?php if ( have_posts() ) : ?>
            <p><?php printf( esc_html__( 'وجدنا %d نتيجة.', 'misho-store-pro' ), (int) $wp_query->found_posts ); ?></p>
            <?php
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p class="post-meta"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?> — <?php echo esc_html( get_the_date() ); ?></p>
                    <div class="entry-content"><?php the_excerpt(); ?></div>
                    <p><a class="btn btn-outline" href="<?php the_permalink(); ?>"><?php esc_html_e( 'عرض ←', 'misho-store-pro' ); ?></a></p>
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
                <h2><?php esc_html_e( 'لم نجد نتائج مطابقة', 'misho-store-pro' ); ?></h2>
                <p><?php esc_html_e( 'جرّب كلمة أخرى — مثلاً: هاتف، سماعة، شاحن، جراب — أو تصفح المتجر مباشرة.', 'misho-store-pro' ); ?></p>
                <?php get_search_form(); ?>
                <p><a class="btn" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'تصفح المتجر', 'misho-store-pro' ); ?></a></p>
            </article>
        <?php endif; ?>
    </div>
    <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
