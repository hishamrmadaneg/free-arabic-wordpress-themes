<?php
/**
 * Header — Misho Store Pro
 *
 * @package Misho_Store_Pro
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="https://gmpg.org/xfn/11">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="topbar">
    <div class="container">
        <p><?php echo esc_html( get_theme_mod( 'misho_announcement_text', 'الدفع عند الاستلام • شحن سريع • منتجات أصلية 100%' ) ); ?></p>
        <ul class="topbar-links">
            <li><a href="<?php echo esc_url( get_theme_mod( 'misho_whatsapp', 'https://wa.me/201002204213' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'واتساب', 'misho-store-pro' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'تواصل معنا', 'misho-store-pro' ); ?></a></li>
        </ul>
    </div>
</div>

<header class="site-header" id="site-header">
    <div class="container header-inner">
        <div class="site-branding">
            <?php if ( has_custom_logo() ) : ?>
                <div class="site-logo"><?php the_custom_logo(); ?></div>
            <?php endif; ?>
            <div>
                <p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?><span> <?php esc_html_e( 'ستور', 'misho-store-pro' ); ?></span></a></p>
                <?php $tagline = get_bloginfo( 'description' ); ?>
                <?php if ( $tagline ) : ?>
                    <p class="site-tagline"><?php echo esc_html( $tagline ); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <form role="search" method="get" class="header-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <label class="screen-reader-text" for="header-search-input"><?php esc_html_e( 'ابحث عن منتج', 'misho-store-pro' ); ?></label>
            <input type="search" id="header-search-input" name="s" placeholder="<?php esc_attr_e( 'ابحث عن هاتف، إكسسوار، سماعة…', 'misho-store-pro' ); ?>" value="<?php echo get_search_query(); ?>">
            <input type="hidden" name="post_type" value="product">
            <button type="submit"><?php esc_html_e( 'بحث', 'misho-store-pro' ); ?></button>
        </form>

        <div class="header-actions">
            <?php if ( function_exists( 'WC' ) && WC()->cart ) : ?>
                <a class="cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
                    <?php esc_html_e( 'السلة', 'misho-store-pro' ); ?>
                    <span class="cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
                </a>
            <?php endif; ?>
            <button class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="primary-menu"><?php esc_html_e( 'القائمة', 'misho-store-pro' ); ?> ☰</button>
        </div>
    </div>

    <nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'misho-store-pro' ); ?>">
        <div class="container">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'fallback_cb'    => 'misho_store_pro_fallback_menu',
            ) );
            ?>
        </div>
    </nav>
</header>

<?php
/** Fallback menu when no menu is assigned yet. */
function misho_store_pro_fallback_menu() {
    echo '<ul id="primary-menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'الرئيسية', 'misho-store-pro' ) . '</a></li>';
    if ( function_exists( 'wc_get_page_id' ) ) {
        echo '<li><a href="' . esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) . '">' . esc_html__( 'المتجر', 'misho-store-pro' ) . '</a></li>';
        echo '<li><a href="' . esc_url( wc_get_cart_url() ) . '">' . esc_html__( 'السلة', 'misho-store-pro' ) . '</a></li>';
        echo '<li><a href="' . esc_url( wc_get_checkout_url() ) . '">' . esc_html__( 'إتمام الشراء', 'misho-store-pro' ) . '</a></li>';
    }
    echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'تواصل معنا', 'misho-store-pro' ) . '</a></li></ul>';
}
?>

<main id="main" class="site-main">
