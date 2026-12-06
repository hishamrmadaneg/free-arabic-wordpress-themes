<?php
/**
 * Page — Ward Store
 *
 * @package Ward_Store
 */

get_header();
?>

<main class="container">
    <div class="content-area full">
        <div class="main-content">
            <?php while ( have_posts() ) : the_post(); ?>
                <article id="page-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
                    <?php endif; ?>
                    <h1 class="entry-title"><?php the_title(); ?></h1>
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

                <?php
                if ( comments_open() || get_comments_number() ) {
                    comments_template();
                }
                ?>
            <?php endwhile; ?>
        </div>
    </div>
</main>

<?php
get_footer();
