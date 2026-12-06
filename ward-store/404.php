<?php
/**
 * 404 — Ward Store
 *
 * @package Ward_Store
 */

get_header();
?>

<main class="container">
    <div class="error-404">
        <p class="big-404">404</p>
        <h1><?php esc_html_e( 'عذراً، الصفحة غير موجودة', 'ward-store' ); ?></h1>
        <p><?php esc_html_e( 'يبدو أن الرابط الذي تبحثين عنه غير موجود أو تم نقله.', 'ward-store' ); ?></p>
        <div style="display:flex;gap:.7rem;justify-content:center;flex-wrap:wrap;margin-top:1.5rem;">
            <a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'العودة للرئيسية', 'ward-store' ); ?></a>
            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <a class="btn btn-outline" href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"><?php esc_html_e( 'تصفحي المتجر', 'ward-store' ); ?></a>
            <?php endif; ?>
        </div>
        <div style="margin-top:2rem;">
            <?php get_search_form(); ?>
        </div>
    </div>
</main>

<?php
get_footer();
