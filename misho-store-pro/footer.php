<?php
/**
 * Footer — Misho Store Pro
 *
 * @package Misho_Store_Pro
 */
?>
</main>

<footer class="site-footer">
    <div class="container footer-widgets">
        <div class="footer-col">
            <h3><?php esc_html_e( 'عن المتجر', 'misho-store-pro' ); ?></h3>
            <p><?php echo esc_html( get_theme_mod( 'misho_footer_text', 'ميشو ستور — متجر إلكتروني يوفر أحدث الهواتف والإكسسوارات الأصلية بأفضل الأسعار، مع الدفع عند الاستلام وشحن سريع.' ) ); ?></p>
            <p class="shipping-note" style="color:#E9E2FF"><?php esc_html_e( 'الدفع عند الاستلام • شحن ثابت 50 جنيه • التوصيل خلال 2–3 أيام عمل', 'misho-store-pro' ); ?></p>
        </div>
        <div class="footer-col">
            <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                <?php dynamic_sidebar( 'footer-1' ); ?>
            <?php else : ?>
                <h3><?php esc_html_e( 'روابط سريعة', 'misho-store-pro' ); ?></h3>
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'fallback_cb'    => 'misho_store_pro_footer_fallback_menu',
                ) );
                ?>
            <?php endif; ?>
        </div>
        <div class="footer-col">
            <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                <?php dynamic_sidebar( 'footer-2' ); ?>
            <?php else : ?>
                <h3><?php esc_html_e( 'خدمة العملاء', 'misho-store-pro' ); ?></h3>
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'تواصل معنا', 'misho-store-pro' ); ?></a></li>
                    <?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
                        <li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'السلة', 'misho-store-pro' ); ?></a></li>
                        <li><a href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e( 'إتمام الشراء', 'misho-store-pro' ); ?></a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'كل المنتجات', 'misho-store-pro' ); ?></a></li>
                </ul>
            <?php endif; ?>
        </div>
        <div class="footer-col">
            <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                <?php dynamic_sidebar( 'footer-3' ); ?>
            <?php else : ?>
                <h3><?php esc_html_e( 'تواصل معنا', 'misho-store-pro' ); ?></h3>
                <ul>
                    <li><a href="<?php echo esc_url( get_theme_mod( 'misho_whatsapp', 'https://wa.me/201002204213' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'واتساب', 'misho-store-pro' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_theme_mod( 'misho_linkedin', 'https://linkedin.com/in/hishamrmadan' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'لينكدإن', 'misho-store-pro' ); ?></a></li>
                    <li><a href="mailto:hisham0rmadan@gmail.com">hisham0rmadan@gmail.com</a></li>
                    <li><a href="<?php echo esc_url( get_theme_mod( 'misho_youtube', 'https://www.youtube.com/@leshkedha' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'يوتيوب', 'misho-store-pro' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_theme_mod( 'misho_youtube_2', 'https://www.youtube.com/@AlQissaAlKamilaTV' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'يوتيوب — القناة الثانية', 'misho-store-pro' ); ?></a></li>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> — <?php esc_html_e( 'جميع الحقوق محفوظة.', 'misho-store-pro' ); ?></p>
            <p><a href="https://hisham-6wn.pages.dev" target="_blank" rel="noopener">Designed by Hisham Ramadan</a></p>
            <p class="demo-note"><?php esc_html_e( 'محتوى تجريبي — الأسعار والمنتجات المعروضة لأغراض العرض فقط.', 'misho-store-pro' ); ?></p>
        </div>
    </div>
</footer>

<a class="whatsapp-float" href="<?php echo esc_url( get_theme_mod( 'misho_whatsapp', 'https://wa.me/201002204213' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'تواصل واتساب', 'misho-store-pro' ); ?>">✆</a>
<button class="back-to-top" id="back-to-top" aria-label="<?php esc_attr_e( 'العودة للأعلى', 'misho-store-pro' ); ?>">↑</button>

<?php
/** Footer fallback menu. */
function misho_store_pro_footer_fallback_menu() {
    echo '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'الرئيسية', 'misho-store-pro' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/shop/' ) ) . '">' . esc_html__( 'المتجر', 'misho-store-pro' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'تواصل معنا', 'misho-store-pro' ) . '</a></li></ul>';
}
?>

<?php wp_footer(); ?>
</body>
</html>
