<?php
/**
 * Single post / service / doctor — hajz-pro
 *
 * @package Hajz_Pro
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="page-hero">
			<div class="container">
				<p class="post-meta">
					<?php
					if ( 'post' === get_post_type() ) {
						echo esc_html( get_the_date() ) . ' · ';
						the_category( ', ' );
					} elseif ( 'service' === get_post_type() ) {
						echo esc_html__( 'خدمة طبية', 'hajz-pro' );
					} elseif ( 'doctor' === get_post_type() ) {
						echo esc_html__( 'طبيب', 'hajz-pro' );
					}
					?>
				</p>
				<h1><?php the_title(); ?></h1>
			</div>
		</section>
		<section class="content-area">
			<div class="container">
				<div class="content-with-sidebar">
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'content-main' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="post-thumb" style="margin-bottom:1.5rem; border-radius:16px; overflow:hidden;"><?php the_post_thumbnail( 'large' ); ?></div>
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
							<?php
							$spec = get_post_meta( get_the_ID(), '_hajz_doctor_specialty', true );
							$days = get_post_meta( get_the_ID(), '_hajz_working_days', true );
							$exp  = get_post_meta( get_the_ID(), '_hajz_experience', true );
							?>
							<p class="doctor-specialty"><?php echo esc_html( $spec ); ?></p>
							<p class="doctor-exp">
								<?php if ( $exp ) : ?><?php /* translators: %d: years of experience */ printf( esc_html__( 'خبرة %d سنوات', 'hajz-pro' ), (int) $exp ); ?><?php endif; ?>
								<?php if ( $days ) : ?> · <?php esc_html_e( 'أيام العمل:', 'hajz-pro' ); ?> <?php echo esc_html( $days ); ?><?php endif; ?>
							</p>
						<?php endif; ?>

						<div class="entry-content">
							<?php the_content(); ?>
						</div>

						<?php if ( 'post' === get_post_type() ) : ?>
							<?php the_tags( '<p class="post-tags">' . esc_html__( 'الوسوم:', 'hajz-pro' ) . ' ', '', '</p>' ); ?>
						<?php endif; ?>

						<?php if ( in_array( get_post_type(), array( 'service', 'doctor' ), true ) ) : ?>
							<p style="margin-top:2rem;"><a class="btn" href="<?php echo esc_url( home_url( '/booking/' ) ); ?>"><?php esc_html_e( 'احجز موعدك الآن', 'hajz-pro' ); ?></a></p>
						<?php endif; ?>

						<?php
						the_post_navigation( array(
							'prev_text' => '→ %title',
							'next_text' => '%title ←',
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
