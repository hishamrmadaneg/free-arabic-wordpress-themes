<?php
/**
 * WooCommerce shop archive override (minimal).
 * Keeps WooCommerce's own loop; adds the live-filter input + COD/shipping
 * note above the product grid, and reuses the theme's header/footer.
 *
 * @package Misho_Store_Pro
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>
<div class="container" style="padding-top:32px">
    <?php
    /**
     * Hook: woocommerce_before_main_content.
     *
     * @hooked woocommerce_output_content_wrapper - 10
     * @hooked woocommerce_breadcrumb - 20
     */
    do_action( 'woocommerce_before_main_content' );
    ?>
    <h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
    <div class="cod-note"><?php esc_html_e( 'الدفع عند الاستلام متاح — ادفع فقط عندما يصلك طلبك.', 'misho-store-pro' ); ?></div>
    <p class="shipping-note"><?php esc_html_e( 'الشحن بسعر ثابت 50 جنيه، والتوصيل خلال 2–3 أيام عمل.', 'misho-store-pro' ); ?></p>

    <div class="shop-filter">
        <label class="screen-reader-text" for="shop-live-filter"><?php esc_html_e( 'ابحث داخل المنتجات', 'misho-store-pro' ); ?></label>
        <input type="search" id="shop-live-filter" placeholder="<?php esc_attr_e( 'ابحث داخل هذه المنتجات…', 'misho-store-pro' ); ?>">
    </div>
    <p class="no-results" id="shop-no-results" style="display:none"><?php esc_html_e( 'لا توجد منتجات مطابقة لبحثك.', 'misho-store-pro' ); ?></p>

    <?php
    if ( woocommerce_product_loop() ) {
        do_action( 'woocommerce_before_shop_loop' );
        woocommerce_product_loop_start();
        if ( wc_get_loop_prop( 'total' ) ) {
            while ( have_posts() ) {
                the_post();
                do_action( 'woocommerce_shop_loop' );
                wc_get_template_part( 'content', 'product' );
            }
        }
        woocommerce_product_loop_end();
        do_action( 'woocommerce_after_shop_loop' );
    } else {
        do_action( 'woocommerce_no_products_found' );
    }
    do_action( 'woocommerce_after_main_content' );
    ?>
</div>
<?php
get_footer( 'shop' );
