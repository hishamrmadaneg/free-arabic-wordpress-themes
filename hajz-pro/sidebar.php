<?php
/**
 * Sidebar — hajz-pro
 *
 * @package Hajz_Pro
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside id="secondary" class="widget-area">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<div class="widget">
		<h3 class="widget-title"><?php esc_html_e( 'احجز موعدك', 'hajz-pro' ); ?></h3>
		<p><?php esc_html_e( 'اختر الخدمة والطبيب والوقت المناسب لك — الحجز يستغرق أقل من دقيقة.', 'hajz-pro' ); ?></p>
		<a class="btn btn-block" href="<?php echo esc_url( home_url( '/booking/' ) ); ?>"><?php esc_html_e( 'احجز الآن', 'hajz-pro' ); ?></a>
	</div>
	<div class="widget">
		<h3 class="widget-title"><?php esc_html_e( 'ساعات العمل', 'hajz-pro' ); ?></h3>
		<p><?php echo esc_html( get_theme_mod( 'hajz_working_hours', 'السبت – الخميس: 9:00 صباحاً – 9:00 مساءً | الجمعة: مغلق' ) ); ?></p>
	</div>
</aside>
