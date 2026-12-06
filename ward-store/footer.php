<?php
/**
 * Footer — Ward Store
 *
 * @package Ward_Store
 */
?>

<footer class="site-footer">
    <div class="container">
        <div class="footer-widgets">
            <div class="footer-col">
                <h3><?php bloginfo( 'name' ); ?></h3>
                <p><?php echo esc_html( get_theme_mod( 'ward_footer_text', 'متجر ورد — وجهتك الأولى للأزياء النسائية والعطور والعناية بالبشرة. جودة تستحقينها، وأسعار تناسبك.' ) ); ?></p>
                <div class="social-links">
                    <?php
                    $whatsapp = get_theme_mod( 'ward_social_whatsapp', 'https://wa.me/201002204213' );
                    $facebook = get_theme_mod( 'ward_social_facebook', '' );
                    $instagram = get_theme_mod( 'ward_social_instagram', '' );
                    $youtube = get_theme_mod( 'ward_social_youtube', 'https://www.youtube.com/@leshkedha' );
                    ?>
                    <?php if ( $whatsapp ) : ?><a href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">💬</a><?php endif; ?>
                    <?php if ( $facebook ) : ?><a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener" aria-label="Facebook">f</a><?php endif; ?>
                    <?php if ( $instagram ) : ?><a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener" aria-label="Instagram">📷</a><?php endif; ?>
                    <?php if ( $youtube ) : ?><a href="<?php echo esc_url( $youtube ); ?>" target="_blank" rel="noopener" aria-label="YouTube">▶</a><?php endif; ?>
                </div>
            </div>

            <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
                <?php if ( is_active_sidebar( 'footer-' . $i ) ) : ?>
                    <div class="footer-col">
                        <?php dynamic_sidebar( 'footer-' . $i ); ?>
                    </div>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ( ! is_active_sidebar( 'footer-1' ) && ! is_active_sidebar( 'footer-2' ) && ! is_active_sidebar( 'footer-3' ) ) : ?>
                <div class="footer-col">
                    <h3><?php esc_html_e( 'روابط سريعة', 'ward-store' ); ?></h3>
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'footer',
                        'container'      => false,
                        'fallback_cb'    => false,
                    ) );
                    ?>
                </div>
                <div class="footer-col">
                    <h3><?php esc_html_e( 'خدمة العملاء', 'ward-store' ); ?></h3>
                    <ul>
                        <li><?php esc_html_e( 'الدفع عند الاستلام متاح', 'ward-store' ); ?></li>
                        <li><?php esc_html_e( 'شحن مجاني للطلبات فوق 1000 جنيه', 'ward-store' ); ?></li>
                        <li><?php esc_html_e( 'استبدال خلال 14 يوماً', 'ward-store' ); ?></li>
                        <li><?php esc_html_e( 'منتجات أصلية 100%', 'ward-store' ); ?></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3><?php esc_html_e( 'تواصل معنا', 'ward-store' ); ?></h3>
                    <ul>
                        <li><a href="https://wa.me/201002204213" target="_blank" rel="noopener"><?php esc_html_e( 'واتساب', 'ward-store' ); ?></a></li>
                        <li><a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a></li>
                        <li><a href="https://www.youtube.com/@leshkedha" target="_blank" rel="noopener">@leshkedha</a></li>
                        <li><a href="https://www.youtube.com/@AlQissaAlKamilaTV" target="_blank" rel="noopener">@AlQissaAlKamilaTV</a></li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <div class="footer-bottom">
            <p>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> — <?php esc_html_e( 'جميع الحقوق محفوظة.', 'ward-store' ); ?></p>
            <p class="demo-note"><?php esc_html_e( 'محتوى تجريبي — الأسعار بالجنيه المصري.', 'ward-store' ); ?></p>
            <p><a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">Designed by Hisham Ramadan</a></p>
        </div>
    </div>
</footer>

<button class="back-to-top" id="back-to-top" aria-label="<?php esc_attr_e( 'العودة للأعلى', 'ward-store' ); ?>">↑</button>

<?php wp_footer(); ?>
</body>
</html>
