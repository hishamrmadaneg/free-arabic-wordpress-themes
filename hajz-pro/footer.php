<?php
/**
 * Footer — hajz-pro
 *
 * @package Hajz_Pro
 */
?>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-col">
				<h3><?php bloginfo( 'name' ); ?></h3>
				<p><?php echo esc_html( get_theme_mod( 'hajz_footer_text', 'عيادة الشفاء — رعاية طبية بمعايير عالية، فريق متميز، وحجز إلكتروني سريع.' ) ); ?></p>
				<div class="social-links">
					<?php
					$socials = array(
						'hajz_facebook'  => __( 'فيسبوك', 'hajz-pro' ),
						'hajz_whatsapp'  => __( 'واتساب', 'hajz-pro' ),
						'hajz_youtube'   => __( 'يوتيوب', 'hajz-pro' ),
						'hajz_instagram' => __( 'إنستغرام', 'hajz-pro' ),
					);
					foreach ( $socials as $key => $label ) {
						$url = get_theme_mod( $key, '' );
						if ( $url ) {
							echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>';
						}
					}
					?>
				</div>
			</div>
			<div class="footer-col">
				<h3><?php esc_html_e( 'روابط سريعة', 'hajz-pro' ); ?></h3>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'fallback_cb'    => false,
				) );
				if ( ! has_nav_menu( 'footer' ) ) {
					echo '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'الرئيسية', 'hajz-pro' ) . '</a></li>';
					echo '<li><a href="' . esc_url( get_post_type_archive_link( 'service' ) ) . '">' . esc_html__( 'الخدمات', 'hajz-pro' ) . '</a></li>';
					echo '<li><a href="' . esc_url( get_post_type_archive_link( 'doctor' ) ) . '">' . esc_html__( 'الأطباء', 'hajz-pro' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/booking/' ) ) . '">' . esc_html__( 'الحجز', 'hajz-pro' ) . '</a></li></ul>';
				}
				?>
			</div>
			<div class="footer-col">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php else : ?>
					<h3><?php esc_html_e( 'ساعات العمل', 'hajz-pro' ); ?></h3>
					<p><?php echo esc_html( get_theme_mod( 'hajz_working_hours', 'السبت – الخميس: 9:00 صباحاً – 9:00 مساءً | الجمعة: مغلق' ) ); ?></p>
					<p><?php esc_html_e( 'استراحة الغداء: 1:00 – 2:00 ظهراً', 'hajz-pro' ); ?></p>
				<?php endif; ?>
			</div>
			<div class="footer-col">
				<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				<?php else : ?>
					<h3><?php esc_html_e( 'تواصل معنا', 'hajz-pro' ); ?></h3>
					<?php $phone = get_theme_mod( 'hajz_phone', '01002204213' ); ?>
					<?php if ( $phone ) : ?>
						<p><?php esc_html_e( 'الهاتف:', 'hajz-pro' ); ?> <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
					<?php endif; ?>
					<p><?php esc_html_e( 'واتساب:', 'hajz-pro' ); ?> <a href="https://wa.me/201002204213" target="_blank" rel="noopener">201002204213</a></p>
					<p><?php esc_html_e( 'البريد:', 'hajz-pro' ); ?> <a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a></p>
					<p><a class="btn" href="<?php echo esc_url( home_url( '/booking/' ) ); ?>"><?php esc_html_e( 'احجز موعدك الآن', 'hajz-pro' ); ?></a></p>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
			<?php dynamic_sidebar( 'footer-3' ); ?>
		<?php endif; ?>
	</div>
	<div class="footer-bottom">
		<div class="container">
			<span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> — <?php esc_html_e( 'جميع الحقوق محفوظة.', 'hajz-pro' ); ?></span>
			<span> | <a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">Designed by Hisham Ramadan</a></span>
			<span class="demo-note"><?php esc_html_e( 'محتوى تجريبي — اسم العيادة والبيانات المعروضة لأغراض العرض فقط.', 'hajz-pro' ); ?></span>
		</div>
	</div>
</footer>

<button class="back-to-top" id="back-to-top" aria-label="<?php esc_attr_e( 'العودة للأعلى', 'hajz-pro' ); ?>">↑</button>

<?php wp_footer(); ?>
</body>
</html>
