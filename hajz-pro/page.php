<?php
/**
 * Page — hajz-pro
 *
 * @package Hajz_Pro
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="page-hero">
			<div class="container">
				<h1><?php the_title(); ?></h1>
			</div>
		</section>
		<section class="content-area">
			<div class="container">
				<div class="content-with-sidebar">
					<article id="page-<?php the_ID(); ?>" <?php post_class( 'content-main' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="post-thumb" style="margin-bottom:1.5rem; border-radius:16px; overflow:hidden;"><?php the_post_thumbnail( 'large' ); ?></div>
						<?php endif; ?>
						<div class="entry-content">
							<?php the_content(); ?>
						</div>
						<?php
						wp_link_pages( array(
							'before' => '<p>' . esc_html__( 'الصفحات:', 'hajz-pro' ) . ' ',
							'after'  => '</p>',
						) );
						?>
						<?php if ( comments_open() || get_comments_number() ) : ?>
							<?php comments_template(); ?>
						<?php endif; ?>
					</article>
					<?php get_sidebar(); ?>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>

<?php
get_footer();
