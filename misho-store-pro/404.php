<?php
/**
 * 404 — page not found
 *
 * @package Misho_Store_Pro
 */

get_header();
?>
<div class="container">
    <section class="section" style="text-align:center">
        <p style="font-size:5rem;line-height:1;margin:0">😕</p>
        <h1><?php esc_html_e( 'الصفحة غير موجودة', 'misho-store-pro' ); ?></h1>
        <p><?php esc_html_e( 'يبدو أن الرابط الذي تبحث عنه غير موجود أو تم نقله. لا تقلق — يمكنك العودة للرئيسية أو البحث عن منتج.', 'misho-store-pro' ); ?></p>
        <?php get_search_form(); ?>
        <p style="margin-top:24px">
            <a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'العودة للرئيسية', 'misho-store-pro' ); ?></a>
            <a class="btn btn-navy" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'تصفح المتجر', 'misho-store-pro' ); ?></a>
        </p>
    </section>
</div>
<?php get_footer(); ?>
