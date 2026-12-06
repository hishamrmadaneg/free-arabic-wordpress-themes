<?php
/**
 * Khidma Pro — 404.php
 *
 * @package Khidma_Pro
 */

get_header();
?>

<div class="container">
	<div class="not-found">
		<div class="big-404">404</div>
		<h1>عذراً، الصفحة غير موجودة</h1>
		<p>يبدو أن الرابط الذي تبحث عنه نُقل أو حُذف. جرّب البحث، أو عُد إلى الصفحة الرئيسية.</p>
		<?php get_search_form(); ?>
		<p style="margin-top:24px;">
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">العودة للرئيسية</a>
			<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>">اطلب عرض سعر</a>
		</p>
	</div>
</div>

<?php
get_footer();
