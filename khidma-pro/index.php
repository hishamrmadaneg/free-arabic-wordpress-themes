<?php
/**
 * Khidma Pro — index.php (blog home fallback)
 *
 * @package Khidma_Pro
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<h1><?php esc_html_e( 'المدونة', 'khidma-pro' ); ?></h1>
		<p>مقالات ونصائح عملية في التسويق والمواقع والتجارة الإلكترونية.</p>
	</div>
</section>

<div class="container content-area">
	<div class="content-with-sidebar">
		<div>
			<?php if ( have_posts() ) : ?>
				<div class="grid grid-2">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'card post-card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a class="post-thumb" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'khidma-card' ); ?></a>
							<?php endif; ?>
							<div class="post-card-body">
								<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> — <?php the_author(); ?> — <?php the_category( '، ' ); ?></p>
								<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p><?php the_excerpt(); ?></p>
								<p><a class="read-more" href="<?php the_permalink(); ?>">اقرأ المقال ←</a></p>
							</div>
						</article>
						<?php
					endwhile;
					?>
				</div>
				<div class="pagination">
					<?php
					echo paginate_links( array(
						'prev_text' => '→ السابق',
						'next_text' => 'التالي ←',
					) );
					?>
				</div>
			<?php else : ?>
				<div class="entry-content">
					<h2>لا توجد مقالات بعد</h2>
					<p>لم يتم نشر أي مقال حتى الآن. عُد لاحقاً، أو تصفّح خدماتنا وباقات أسعارنا.</p>
					<p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">العودة للرئيسية</a></p>
				</div>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>

<?php
get_footer();
