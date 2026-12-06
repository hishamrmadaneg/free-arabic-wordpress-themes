<?php
/**
 * 404 — hajz-pro
 *
 * @package Hajz_Pro
 */

get_header();
?>

<main id="primary" class="site-main">
	<section class="not-found">
		<div class="container">
			<div class="big-404">404</div>
			<h1><?php esc_html_e( 'عذراً، هذه الصفحة غير موجودة', 'hajz-pro' ); ?></h1>
			<p><?php esc_html_e( 'ربما تم نقل الصفحة أو حذفها، أو أن الرابط غير صحيح. يمكنك البحث أو العودة إلى الصفحة الرئيسية.', 'hajz-pro' ); ?></p>
			<?php get_search_form(); ?>
			<p style="margin-top:1.5rem;">
				<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'العودة للرئيسية', 'hajz-pro' ); ?></a>
				<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/booking/' ) ); ?>"><?php esc_html_e( 'احجز موعدك', 'hajz-pro' ); ?></a>
			</p>
		</div>
	</section>
</main>

<?php
get_footer();
