<?php
/**
 * Search form — Ward Store
 *
 * @package Ward_Store
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label class="screen-reader-text" for="search-input"><?php esc_html_e( 'ابحثي في المتجر', 'ward-store' ); ?></label>
    <input type="search" id="search-input" name="s" placeholder="<?php esc_attr_e( 'ابحثي عن فستان، عطر…', 'ward-store' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" />
    <button type="submit" class="search-submit"><?php esc_html_e( 'بحث', 'ward-store' ); ?></button>
</form>
