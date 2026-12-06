<?php
/**
 * Index — hajz-pro
 *
 * @package Hajz_Pro
 */

get_header();
?>

<main id="primary" class="site-main">
	<section class="page-hero">
		<div class="container">
			<h1><?php esc_html_e( 'المدونة', 'hajz-pro' ); ?></h1>
			<p><?php esc_html_e( 'نصائح صحية ومقالات طبية مبسطة من فريقنا.', 'hajz-pro' ); ?></p>
		</div>
	</section>
	<section class="content-area">
		<div class="container">
			<div class="content-with-sidebar">
				<div class="content-main">
					<?php if ( have_posts() ) : ?>
						<div class="cards-grid" style="grid-template-columns:repeat(2,1fr);">
							<?php while ( have_posts() ) : the_post(); ?>
								<article id="post-<?php the_ID(); ?>" <?php post_class( 'card post-card' ); ?>>
									<?php if ( has_post_thumbnail() ) : ?>
										<div class="post-thumb"><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'hajz-card' ); ?></a></div>
									<?php endif; ?>
									<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_category( ', ' ); ?> · <?php comments_number( '0', '1', '%' ); ?></p>
									<h2 style="font-size:1.3rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
									<p><?php echo esc_html( get_the_excerpt() ); ?></p>
									<a href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرأ المزيد ←', 'hajz-pro' ); ?></a>
								</article>
							<?php endwhile; ?>
						</div>
						<?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '→', 'next_text' => '←' ) ); ?>
					<?php else : ?>
						<p><?php esc_html_e( 'لا توجد مقالات بعد.', 'hajz-pro' ); ?></p>
					<?php endif; ?>
				</div>
				<?php get_sidebar(); ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
