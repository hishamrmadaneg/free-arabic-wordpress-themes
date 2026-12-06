<?php
/**
 * Footer template.
 *
 * @package Hisham_Brand_Pro
 */
?>
</main><!-- #primary -->
<footer class="site-footer">
	<div class="container">
		<div class="footer-widgets">
			<div class="footer-col">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php else : ?>
					<h3 class="widget-title"><?php bloginfo( 'name' ); ?></h3>
					<p><?php echo esc_html( get_theme_mod( 'hbp_footer_text', esc_html__( 'محتوى رقمي وتسويق ومواقع إلكترونية — حضور رقمي يليق بخبرتك.', 'hisham-brand-pro' ) ) ); ?></p>
					<div class="social-links"><?php echo hbp_social_links(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
			</div>
			<div class="footer-col">
				<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				<?php else : ?>
					<h3 class="widget-title"><?php esc_html_e( 'روابط سريعة', 'hisham-brand-pro' ); ?></h3>
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'fallback_cb'    => false,
						'container'      => false,
					) );
					?>
				<?php endif; ?>
			</div>
			<div class="footer-col">
				<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
					<?php dynamic_sidebar( 'footer-3' ); ?>
				<?php else : ?>
					<h3 class="widget-title"><?php esc_html_e( 'تواصل', 'hisham-brand-pro' ); ?></h3>
					<p>
						WhatsApp: <a href="<?php echo esc_url( HBP_CONTACT_WHATSAPP ); ?>" target="_blank" rel="noopener"><?php echo esc_html( HBP_CONTACT_WHATSAPP ); ?></a><br>
						LinkedIn: <a href="<?php echo esc_url( HBP_CONTACT_LINKEDIN ); ?>" target="_blank" rel="noopener"><?php echo esc_html( HBP_CONTACT_LINKEDIN ); ?></a><br>
						<?php esc_html_e( 'البريد:', 'hisham-brand-pro' ); ?> <a href="mailto:<?php echo esc_attr( HBP_CONTACT_EMAIL ); ?>"><?php echo esc_html( HBP_CONTACT_EMAIL ); ?></a><br>
						<?php esc_html_e( 'الموقع:', 'hisham-brand-pro' ); ?> <a href="<?php echo esc_url( HBP_CONTACT_WEBSITE ); ?>" target="_blank" rel="noopener"><?php echo esc_html( HBP_CONTACT_WEBSITE ); ?></a><br>
						YouTube: <a href="https://www.youtube.com/@leshkedha" target="_blank" rel="noopener">@leshkedha</a> · <a href="https://www.youtube.com/@AlQissaAlKamilaTV" target="_blank" rel="noopener">@AlQissaAlKamilaTV</a>
					</p>
				<?php endif; ?>
			</div>
		</div>
		<div class="footer-bottom">
			<span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> — <?php esc_html_e( 'جميع الحقوق محفوظة.', 'hisham-brand-pro' ); ?></span>
			<span class="credit"><a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">Designed by Hisham Ramadan</a></span>
		</div>
		<p class="demo-note"><?php esc_html_e( 'محتوى تجريبي: الأسماء والأعمال المعروضة أمثلة توضيحية للقالب.', 'hisham-brand-pro' ); ?></p>
	</div>
</footer>
<button class="back-to-top" id="back-to-top" aria-label="<?php esc_attr_e( 'العودة للأعلى', 'hisham-brand-pro' ); ?>">↑</button>
<?php wp_footer(); ?>
</body>
</html>
