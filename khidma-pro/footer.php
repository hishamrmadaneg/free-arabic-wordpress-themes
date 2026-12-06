<?php
/**
 * Khidma Pro — footer.php
 *
 * @package Khidma_Pro
 */
?>
</main><!-- #primary -->

<footer class="site-footer">
	<div class="container">
		<div class="footer-widgets">
			<div class="footer-col">
				<h3><?php bloginfo( 'name' ); ?></h3>
				<p><?php echo esc_html( get_theme_mod( 'khidma_footer_text', 'شركة الأفق للخدمات الرقمية — خدمات رقمية واستشارات بجودة احترافية وأسعار واضحة.' ) ); ?></p>
				<div class="footer-social">
					<?php
					$whatsapp = get_theme_mod( 'khidma_whatsapp', 'https://wa.me/201002204213' );
					$linkedin = get_theme_mod( 'khidma_linkedin', 'https://linkedin.com/in/hishamrmadan' );
					$email    = get_theme_mod( 'khidma_email', 'hisham0rmadan@gmail.com' );
					$yt1      = get_theme_mod( 'khidma_youtube_1', 'https://www.youtube.com/@leshkedha' );
					$yt2      = get_theme_mod( 'khidma_youtube_2', 'https://www.youtube.com/@AlQissaAlKamilaTV' );
					if ( $whatsapp ) {
						echo '<a href="' . esc_url( $whatsapp ) . '" target="_blank" rel="noopener">واتساب</a>';
					}
					if ( $linkedin ) {
						echo '<a href="' . esc_url( $linkedin ) . '" target="_blank" rel="noopener">لينكدإن</a>';
					}
					if ( $email ) {
						echo '<a href="mailto:' . esc_attr( $email ) . '">البريد</a>';
					}
					if ( $yt1 ) {
						echo '<a href="' . esc_url( $yt1 ) . '" target="_blank" rel="noopener">يوتيوب — ليش كذا؟</a>';
					}
					if ( $yt2 ) {
						echo '<a href="' . esc_url( $yt2 ) . '" target="_blank" rel="noopener">يوتيوب — القصة الكاملة</a>';
					}
					?>
				</div>
				<p class="demo-note">محتوى تجريبي — الأسماء والأرقام الواردة في هذا القالب لأغراض العرض فقط.</p>
			</div>

			<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
				<div class="footer-col"><?php dynamic_sidebar( 'footer-1' ); ?></div>
			<?php else : ?>
				<div class="footer-col">
					<h3 class="widget-title">روابط سريعة</h3>
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'fallback_cb'    => false,
					) );
					?>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">الرئيسية</a></li>
						<li><a href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>">خدماتنا</a></li>
						<li><a href="<?php echo esc_url( get_post_type_archive_link( 'pricing_plan' ) ); ?>">باقات الأسعار</a></li>
						<li><a href="<?php echo esc_url( home_url( '/#quote' ) ); ?>">اطلب عرض سعر</a></li>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
				<div class="footer-col"><?php dynamic_sidebar( 'footer-2' ); ?></div>
			<?php else : ?>
				<div class="footer-col">
					<h3 class="widget-title">تواصل معنا</h3>
					<ul>
						<li>واتساب: <a href="https://wa.me/201002204213" target="_blank" rel="noopener">201002204213</a></li>
						<li>البريد: <a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a></li>
						<li>الموقع: <a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">hisham-6wn.pages.dev</a></li>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
				<div class="footer-col"><?php dynamic_sidebar( 'footer-3' ); ?></div>
			<?php endif; ?>
		</div>

		<div class="footer-bottom">
			<p>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> — جميع الحقوق محفوظة. | <a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">Designed by Hisham Ramadan</a></p>
		</div>
	</div>
</footer>

<button class="back-to-top" type="button" aria-label="<?php esc_attr_e( 'العودة إلى الأعلى', 'khidma-pro' ); ?>">↑</button>

<?php wp_footer(); ?>
</body>
</html>
