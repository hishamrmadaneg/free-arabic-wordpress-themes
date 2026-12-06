<?php
/**
 * Single post template (also handles portfolio via single-hisham_portfolio.php).
 *
 * @package Hisham_Brand_Pro
 */

get_header();
?>
<?php while ( have_posts() ) : the_post(); ?>
<section class="page-hero">
	<div class="container">
		<h1 class="entry-title"><?php the_title(); ?></h1>
		<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?> · <?php the_category( '، ' ); ?></p>
		<p class="breadcrumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'الرئيسية', 'hisham-brand-pro' ); ?></a> / <?php the_title(); ?></p>
	</div>
</section>
<div class="content-area">
	<div class="container layout">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="entry-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="entry-content">
				<?php the_content(); ?>
				<?php
				wp_link_pages( array(
					'before' => '<div class="page-links">' . esc_html__( 'الصفحات:', 'hisham-brand-pro' ),
					'after'  => '</div>',
				) );
				?>
			</div>
			<footer class="entry-footer">
				<span class="tags-links"><?php the_tags( esc_html__( 'الوسوم: ', 'hisham-brand-pro' ), '، ' ); ?></span>
				<?php edit_post_link( esc_html__( 'تعديل', 'hisham-brand-pro' ), '<span class="edit-link">', '</span>' ); ?>
			</footer>
			<?php the_post_navigation( array(
				'prev_text' => esc_html__( '← السابق: %title', 'hisham-brand-pro' ),
				'next_text' => esc_html__( 'التالي: %title →', 'hisham-brand-pro' ),
			) ); ?>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</article>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php endwhile; ?>
<?php
get_footer();
