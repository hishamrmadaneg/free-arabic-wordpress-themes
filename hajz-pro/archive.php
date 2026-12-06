<?php
/**
 * Archive — hajz-pro
 *
 * @package Hajz_Pro
 */

get_header();
?>

<main id="primary" class="site-main">
	<section class="page-hero">
		<div class="container">
			<h1><?php the_archive_title(); ?></h1>
			<?php if ( get_the_archive_description() ) : ?>
				<p><?php echo wp_kses_post( get_the_archive_description() ); ?></p>
			<?php endif; ?>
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
									<?php if ( 'service' === get_post_type() ) : ?>
										<?php
										$price    = get_post_meta( get_the_ID(), '_hajz_price', true );
										$duration = get_post_meta( get_the_ID(), '_hajz_duration', true );
										?>
										<p>
											<?php if ( $duration ) : ?><span class="service-duration">⏱ <?php echo esc_html( $duration ); ?> <?php esc_html_e( 'دقيقة', 'hajz-pro' ); ?></span><?php endif; ?>
											<?php if ( $price ) : ?><span class="service-price"><?php echo esc_html( $price ); ?> <small><?php esc_html_e( 'جنيه', 'hajz-pro' ); ?></small></span><?php endif; ?>
										</p>
									<?php endif; ?>
									<?php if ( 'doctor' === get_post_type() ) : ?>
										<p class="doctor-specialty"><?php echo esc_html( get_post_meta( get_the_ID(), '_hajz_doctor_specialty', true ) ); ?></p>
									<?php endif; ?>
									<?php if ( 'post' === get_post_type() ) : ?>
										<p class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_category( ', ' ); ?></p>
									<?php endif; ?>
									<h2 style="font-size:1.3rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
									<p><?php echo esc_html( get_the_excerpt() ); ?></p>
									<?php if ( in_array( get_post_type(), array( 'service', 'doctor' ), true ) ) : ?>
										<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/booking/' ) ); ?>"><?php esc_html_e( 'احجز الآن', 'hajz-pro' ); ?></a>
									<?php else : ?>
										<a href="<?php the_permalink(); ?>"><?php esc_html_e( 'اقرأ المزيد ←', 'hajz-pro' ); ?></a>
									<?php endif; ?>
								</article>
							<?php endwhile; ?>
						</div>
						<?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '→', 'next_text' => '←' ) ); ?>
					<?php else : ?>
						<p><?php esc_html_e( 'لا يوجد محتوى في هذا القسم بعد.', 'hajz-pro' ); ?></p>
					<?php endif; ?>
				</div>
				<?php get_sidebar(); ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
