<?php
/**
 * Search form — hajz-pro
 *
 * @package Hajz_Pro
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label>
		<span class="screen-reader-text"><?php esc_html_e( 'ابحث في الموقع', 'hajz-pro' ); ?></span>
		<input type="search" class="search-field" placeholder="<?php esc_attr_e( 'ابحث عن خدمة أو طبيب أو مقال…', 'hajz-pro' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	</label>
	<button type="submit" class="btn"><?php esc_html_e( 'بحث', 'hajz-pro' ); ?></button>
</form>
