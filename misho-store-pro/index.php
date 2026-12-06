<?php
/**
 * Main template — blog index
 *
 * @package Misho_Store_Pro
 */

get_header();
?>
<div class="container content-area">
    <div class="main-content">
        <?php if ( have_posts() ) : ?>
            <h1><?php esc_html_e( 'المدونة', 'misho-store-pro' ); ?></h1>
            <p><?php esc_html_e( 'أخبار ونصائح حول الهواتف والإكسسوارات وكيفية اختيار الأفضل لك.', 'misho-store-pro' ); ?></p>
            <?php
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumb"><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a></div>
                    <?php endif; ?>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p class="post-meta">
                        <?php printf( esc_html__( 'بواسطة %s — %s', 'misho-store-pro' ), esc_html( get_the_author() ), esc_html( get_the_date() ) ); ?>
                        <?php esc_html_e( ' | في: ', 'misho-store-pro' ); ?><?php the_category( '، ' ); ?>
                    </p>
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
                <h1><?php esc_html_e( 'لا توجد مقالات بعد', 'misho-store-pro' ); ?></h1>
                <p><?php esc_html_e( 'نعمل على تجهيز محتوى مفيد لك — تابعنا قريبًا.', 'misho-store-pro' ); ?></p>
                <p><a class="btn" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'تصفح المتجر', 'misho-store-pro' ); ?></a></p>
            </article>
        <?php endif; ?>
    </div>
    <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
