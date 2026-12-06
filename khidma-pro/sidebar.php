<?php
/**
 * Khidma Pro — sidebar.php
 *
 * @package Khidma_Pro
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	?>
	<aside class="widget-area">
		<section class="widget">
			<h3 class="widget-title">خدماتنا</h3>
			<ul>
				<?php
				$services = get_posts( array(
					'post_type'      => 'service',
					'posts_per_page' => 6,
					'post_status'    => 'publish',
				) );
				foreach ( $services as $svc ) {
					echo '<li><a href="' . esc_url( get_permalink( $svc ) ) . '">' . esc_html( get_the_title( $svc ) ) . '</a></li>';
				}
				if ( empty( $services ) ) {
					echo '<li>أضف خدماتك من لوحة التحكم ← الخدمات.</li>';
				}
				?>
			</ul>
		</section>
		<section class="widget">
			<h3 class="widget-title">اطلب عرض سعر</h3>
			<p>أخبرنا عن مشروعك وسنرد عليك خلال يوم عمل واحد.</p>
			<p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>">اطلب عرض سعر</a></p>
		</section>
		<section class="widget">
			<h3 class="widget-title">تواصل معنا</h3>
			<ul>
				<li>واتساب: <a href="https://wa.me/201002204213" target="_blank" rel="noopener">201002204213</a></li>
				<li>البريد: <a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a></li>
			</ul>
		</section>
	</aside>
	<?php
	return;
}
?>
<aside class="widget-area">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
