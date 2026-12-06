<?php
/**
 * Page: full booking page template.
 * Template Name: صفحة الحجز الكاملة
 * Template Post Type: page
 *
 * @package Hajz_Pro
 */

get_header();
?>

<main id="primary" class="site-main">
	<section class="page-hero">
		<div class="container">
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e( 'احجز موعدك في أربع خطوات بسيطة — اختر الخدمة والطبيب والتاريخ والوقت، ثم أكّد بياناتك.', 'hajz-pro' ); ?></p>
		</div>
	</section>

	<section class="content-area">
		<div class="container">
			<div class="content-with-sidebar">
				<div class="content-main">
					<div class="steps-grid" style="margin-bottom:2rem;">
						<div class="step"><div class="step-number">1</div><h3><?php esc_html_e( 'اختر الخدمة', 'hajz-pro' ); ?></h3></div>
						<div class="step"><div class="step-number">2</div><h3><?php esc_html_e( 'اختر الطبيب', 'hajz-pro' ); ?></h3></div>
						<div class="step"><div class="step-number">3</div><h3><?php esc_html_e( 'حدد التاريخ والوقت', 'hajz-pro' ); ?></h3></div>
						<div class="step"><div class="step-number">4</div><h3><?php esc_html_e( 'أكّد بياناتك', 'hajz-pro' ); ?></h3></div>
					</div>

					<?php while ( have_posts() ) : the_post(); ?>
						<?php if ( get_the_content() ) : ?>
							<div class="entry-content"><?php the_content(); ?></div>
						<?php endif; ?>
					<?php endwhile; ?>

					<div class="hero-card">
						<h2><?php esc_html_e( 'نموذج حجز موعد', 'hajz-pro' ); ?></h2>
						<?php
						$preselected = 0;
						if ( isset( $_GET['service'] ) ) {
							$preselected = absint( $_GET['service'] );
						}
						if ( function_exists( 'hajz_pro_booking_form' ) ) {
							hajz_pro_booking_form( $preselected );
						}
						?>
					</div>

					<div class="hours-note" style="margin-top:2rem;">
						<p><strong><?php esc_html_e( 'ساعات العمل:', 'hajz-pro' ); ?></strong> <?php echo esc_html( get_theme_mod( 'hajz_working_hours', 'السبت – الخميس: 9:00 صباحاً – 9:00 مساءً | الجمعة: مغلق' ) ); ?></p>
						<p><?php esc_html_e( 'المواعيد المتاحة من 9:00 صباحاً حتى 9:00 مساءً كل 30 دقيقة، مع استراحة غداء من 1:00 إلى 2:00 ظهراً. المواعيد المحجوزة لنفس الطبيب والتاريخ تظهر معطّلة تلقائياً.', 'hajz-pro' ); ?></p>
						<p><?php esc_html_e( 'للاستفسار أو تغيير موعدك، راسلنا عبر واتساب مع ذكر مرجع الحجز.', 'hajz-pro' ); ?> <a href="https://wa.me/201002204213" target="_blank" rel="noopener"><?php esc_html_e( 'واتساب', 'hajz-pro' ); ?></a></p>
					</div>
				</div>
				<?php get_sidebar(); ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
