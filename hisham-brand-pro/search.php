<?php
/**
 * Search results template.
 *
 * @package Hisham_Brand_Pro
 */

get_header();
?>
<section class="page-hero">
	<div class="container">
		<h1>
			<?php
			/* translators: %s: search query. */
			printf( esc_html__( 'نتائج البحث عن: %s', 'hisham-brand-pro' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
			?>
		</h1>
		<p><?php esc_html_e( 'تصفّح النتائج أدناه أو جرّب كلمة بحث أخرى.', 'hisham-brand-pro' ); ?></p>
	</div>
</section>
<div class="content-area">
	<div class="container layout">
		<div class="archive-list">
			<?php get_search_form(); ?>
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></p>
						<div class="entry-summary"><?php the_excerpt(); ?></div>
						<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرأ المزيد ←', 'hisham-brand-pro' ); ?></a>
					</article>
				<?php endwhile; ?>
				<?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => esc_html__( 'السابق', 'hisham-brand-pro' ), 'next_text' => esc_html__( 'التالي', 'hisham-brand-pro' ) ) ); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'عذراً، لم نعثر على نتائج مطابقة. جرّب كلمة أخرى.', 'hisham-brand-pro' ); ?></p>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php
get_footer();
