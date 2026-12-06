<?php
/**
 * Khidma Pro — search.php
 *
 * @package Khidma_Pro
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<h1>نتائج البحث عن: «<?php echo esc_html( get_search_query() ); ?>»</h1>
		<p><?php echo esc_html( $GLOBALS['wp_query']->found_posts ); ?> نتيجة</p>
	</div>
</section>

<div class="container content-area">
	<div class="content-with-sidebar">
		<div>
			<?php get_search_form(); ?>
			<div style="height:24px;"></div>
			<?php if ( have_posts() ) : ?>
				<div class="grid grid-2">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'card post-card' ); ?>>
							<div class="post-card-body">
								<p class="post-meta"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?> — <?php echo esc_html( get_the_date() ); ?></p>
								<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p><?php the_excerpt(); ?></p>
								<p><a class="read-more" href="<?php the_permalink(); ?>">عرض ←</a></p>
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
					<h2>لم نجد نتائج مطابقة</h2>
					<p>جرّب كلمات مختلفة، أو تصفّح خدماتنا وباقات أسعارنا.</p>
					<p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">العودة للرئيسية</a></p>
				</div>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>

<?php
get_footer();
