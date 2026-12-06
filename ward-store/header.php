<?php
/**
 * Header — Ward Store
 *
 * @package Ward_Store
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

<?php $announce = get_theme_mod( 'ward_announce_text', 'شحن مجاني للطلبات فوق 1000 جنيه — الدفع عند الاستلام متاح' ); ?>
<?php if ( $announce ) : ?>
<div class="announce-bar">
    <div class="container">
        <strong><?php echo esc_html( $announce ); ?></strong>
    </div>
</div>
<?php endif; ?>

<header class="site-header" id="site-header">
    <div class="container header-inner">
        <div class="site-branding">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php endif; ?>
            <div>
                <p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
                <?php $tagline = get_bloginfo( 'description', 'display' ); ?>
                <?php if ( $tagline ) : ?>
                    <p class="site-tagline"><?php echo esc_html( $tagline ); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <nav class="main-nav" id="main-nav" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'ward-store' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'container'      => false,
                'fallback_cb'    => 'ward_store_fallback_menu',
            ) );
            ?>
        </nav>

        <div class="header-actions">
            <div class="header-search">
                <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="live-search-form">
                    <label class="screen-reader-text" for="header-search-input"><?php esc_html_e( 'ابحثي في المتجر', 'ward-store' ); ?></label>
                    <input type="search" id="header-search-input" name="s" placeholder="<?php esc_attr_e( 'ابحثي عن فستان، عطر…', 'ward-store' ); ?>" value="<?php echo get_search_query(); ?>" autocomplete="off" />
                    <button type="submit" aria-label="<?php esc_attr_e( 'بحث', 'ward-store' ); ?>">🔍</button>
                    <div class="live-search-results" hidden></div>
                </form>
            </div>
            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <a class="cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'سلة التسوق', 'ward-store' ); ?>">🛍️<?php ward_store_cart_count(); ?></a>
            <?php endif; ?>
            <button class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="<?php esc_attr_e( 'القائمة', 'ward-store' ); ?>">☰</button>
        </div>
    </div>
</header>

<?php
// Fallback menu when no menu is assigned.
function ward_store_fallback_menu() {
    echo '<ul id="primary-menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'الرئيسية', 'ward-store' ) . '</a></li>';
    if ( class_exists( 'WooCommerce' ) ) {
        echo '<li><a href="' . esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) . '">' . esc_html__( 'المتجر', 'ward-store' ) . '</a></li>';
    }
    echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'اتصل بنا', 'ward-store' ) . '</a></li></ul>';
}
?>
