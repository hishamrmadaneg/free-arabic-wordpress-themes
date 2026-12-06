<?php
/**
 * Archive — Ward Store
 *
 * @package Ward_Store
 */

get_header();
?>

<main class="container">
    <div class="content-area">
        <div class="main-content">
            <header class="page-head" style="margin-bottom:1.5rem;">
                <h1><?php the_archive_title(); ?></h1>
                <?php the_archive_description( '<p style="color:var(--ink-soft);">', '</p>' ); ?>
            </header>

            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="post-thumb">
                                <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
                            </div>
                        <?php endif; ?>
                        <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <div class="entry-meta">
                            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                        </div>
                        <div class="entry-excerpt"><?php the_excerpt(); ?></div>
                        <a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرئي المزيد ←', 'ward-store' ); ?></a>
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
                    <h2><?php esc_html_e( 'لا توجد عناصر في هذا القسم بعد', 'ward-store' ); ?></h2>
                    <p><?php esc_html_e( 'جرّبي قسماً آخر أو عودي لاحقاً.', 'ward-store' ); ?></p>
                </article>
            <?php endif; ?>
        </div>

        <?php get_sidebar(); ?>
    </div>
</main>

<?php
get_footer();
