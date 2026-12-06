<?php
/**
 * Single post — Ward Store
 *
 * @package Ward_Store
 */

get_header();
?>

<main class="container">
    <div class="content-area">
        <div class="main-content">
            <?php while ( have_posts() ) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
                    <?php endif; ?>
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                    <div class="entry-meta">
                        <?php esc_html_e( 'بقلم', 'ward-store' ); ?> <?php the_author_posts_link(); ?> •
                        <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time> •
                        <?php the_category( '، ' ); ?> •
                        <?php the_tags( esc_html__( 'وسوم: ', 'ward-store' ), '، ' ); ?>
                    </div>
                    <div class="entry-content">
                        <?php the_content(); ?>
                        <?php
                        wp_link_pages( array(
                            'before' => '<p class="page-links">' . esc_html__( 'الصفحات:', 'ward-store' ),
                            'after'  => '</p>',
                        ) );
                        ?>
                    </div>
                </article>

                <nav class="post-nav" style="display:flex;justify-content:space-between;gap:1rem;margin-bottom:1.6rem;">
                    <div><?php previous_post_link( '%link', '← ' . esc_html__( 'المقال السابق', 'ward-store' ) ); ?></div>
                    <div><?php next_post_link( '%link', esc_html__( 'المقال التالي', 'ward-store' ) . ' →' ); ?></div>
                </nav>

                <?php
                if ( comments_open() || get_comments_number() ) {
                    comments_template();
                }
                ?>
            <?php endwhile; ?>
        </div>

        <?php get_sidebar(); ?>
    </div>
</main>

<?php
get_footer();
