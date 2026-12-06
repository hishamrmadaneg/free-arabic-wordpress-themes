<?php
/**
 * Blog index — Ward Store
 *
 * @package Ward_Store
 */

get_header();
?>

<main class="container">
    <div class="content-area">
        <div class="main-content">
            <?php if ( have_posts() ) : ?>
                <header class="page-head" style="margin-bottom:1.5rem;">
                    <h1><?php esc_html_e( 'المدونة', 'ward-store' ); ?></h1>
                    <p style="color:var(--ink-soft);"><?php esc_html_e( 'نصائح أناقة وعناية بالبشرة وعطور — كل ما يهم إطلالتك.', 'ward-store' ); ?></p>
                </header>

                <?php while ( have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="post-thumb">
                                <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
                            </div>
                        <?php endif; ?>
                        <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <div class="entry-meta">
                            <?php esc_html_e( 'بقلم', 'ward-store' ); ?> <?php the_author_posts_link(); ?> •
                            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time> •
                            <?php the_category( '، ' ); ?>
                        </div>
                        <div class="entry-excerpt">
                            <?php the_excerpt(); ?>
                        </div>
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
                    <h2><?php esc_html_e( 'لا توجد مقالات بعد', 'ward-store' ); ?></h2>
                    <p><?php esc_html_e( 'نعمل على تجهيز محتوى مفيد لكِ — عودي قريباً.', 'ward-store' ); ?></p>
                </article>
            <?php endif; ?>
        </div>

        <?php get_sidebar(); ?>
    </div>
</main>

<?php
get_footer();
