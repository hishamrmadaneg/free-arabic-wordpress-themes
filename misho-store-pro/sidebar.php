<?php
/**
 * Sidebar
 *
 * @package Misho_Store_Pro
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
    return;
}
?>
<aside class="sidebar" aria-label="<?php esc_attr_e( 'الشريط الجانبي', 'misho-store-pro' ); ?>">
    <?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
