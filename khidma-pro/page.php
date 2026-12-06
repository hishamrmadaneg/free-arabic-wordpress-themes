<?php
/**
 * Khidma Pro — page.php
 *
 * @package Khidma_Pro
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<div class="container content-area">
	<div class="content-with-sidebar">
		<div>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="page-<?php the_ID(); ?>" <?php post_class(); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<div style="margin-bottom:24px;border-radius:14px;overflow:hidden;"><?php the_post_thumbnail( 'large' ); ?></div>
					<?php endif; ?>
					<div class="entry-content">
						<?php the_content(); ?>
						<?php
						wp_link_pages( array(
							'before' => '<p class="page-links">الصفحات: ',
							'after'  => '</p>',
						) );
						?>
					</div>
				</article>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>

<?php
get_footer();
