<?php
/**
 * Search results — Ward Store
 *
 * @package Ward_Store
 */

get_header();
?>

<main class="container">
    <div class="content-area">
        <div class="main-content">
            <header class="page-head" style="margin-bottom:1.5rem;">
                <h1>
                    <?php
                    /* translators: %s: search query */
                    printf( esc_html__( 'نتائج البحث عن: %s', 'ward-store' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
                    ?>
                </h1>
            </header>

            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                        <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <div class="entry-meta">
                            <span><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></span> •
                            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                        </div>
                        <div class="entry-excerpt"><?php the_excerpt(); ?></div>
                    </article>
                <?php endwhile; ?>

                <nav class="pagination" aria-label="<?php esc_attr_e( 'ترقيم الصفحات', 'ward-store' ); ?>">
                    <?php
                    echo paginate_links( array(
                        'prev_text' => esc_html__( 'السابق', 'ward-store' ),
                        'next_text' => esc_html__( 'التالي', 'ward-store' ),
                    ) );
                    ?>
                </nav>
            <?php else : ?>
                <article class="post-card">
                    <h2><?php esc_html_e( 'لا توجد نتائج مطابقة', 'ward-store' ); ?></h2>
                    <p><?php esc_html_e( 'جرّبي كلمة أخرى، مثل: فستان، عطر، عناية بالبشرة.', 'ward-store' ); ?></p>
                    <?php get_search_form(); ?>
                </article>
            <?php endif; ?>
        </div>

        <?php get_sidebar(); ?>
    </div>
</main>

<?php
get_footer();
