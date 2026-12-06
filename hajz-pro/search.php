<?php
/**
 * Search — hajz-pro
 *
 * @package Hajz_Pro
 */

get_header();
?>

<main id="primary" class="site-main">
	<section class="page-hero">
		<div class="container">
			<h1>
				<?php
				/* translators: %s: search query */
				printf( esc_html__( 'نتائج البحث عن: %s', 'hajz-pro' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
				?>
			</h1>
			<?php get_search_form(); ?>
		</div>
	</section>
	<section class="content-area">
		<div class="container">
			<div class="content-with-sidebar">
				<div class="content-main">
					<?php if ( have_posts() ) : ?>
						<p class="search-results-count">
							<?php
							global $wp_query;
							/* translators: %d: number of results */
							printf( esc_html__( 'وجدنا %d نتيجة.', 'hajz-pro' ), (int) $wp_query->found_posts );
							?>
						</p>
						<?php while ( have_posts() ) : the_post(); ?>
							<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?> style="margin-bottom:1.2rem;">
								<p class="post-meta"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?> · <?php echo esc_html( get_the_date() ); ?></p>
								<h2 style="font-size:1.3rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
								<a href="<?php the_permalink(); ?>"><?php esc_html_e( 'عرض التفاصيل ←', 'hajz-pro' ); ?></a>
							</article>
						<?php endwhile; ?>
						<?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '→', 'next_text' => '←' ) ); ?>
					<?php else : ?>
						<p><?php esc_html_e( 'عذراً، لم نجد نتائج مطابقة لبحثك. جرّب كلمة أخرى، أو تصفح الخدمات والأطباء.', 'hajz-pro' ); ?></p>
						<p><a class="btn" href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>"><?php esc_html_e( 'تصفح الخدمات', 'hajz-pro' ); ?></a></p>
					<?php endif; ?>
				</div>
				<?php get_sidebar(); ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
