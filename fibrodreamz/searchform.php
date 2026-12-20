<?php
/**
 * Search form.
 *
 * @package Fibrodreamz
 */

$fd_sid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $fd_sid ); ?>"><?php esc_html_e( 'Search for:', 'fibrodreamz' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $fd_sid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products…', 'fibrodreamz' ); ?>">
	<input type="hidden" name="post_type" value="fd_product">
	<button type="submit" class="btn btn--primary"><?php echo fd_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'fibrodreamz' ); ?></span></button>
</form>
