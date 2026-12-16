<?php
/**
 * Search form.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
$uid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="bbt-search-inline" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $uid ); ?>"><?php esc_html_e( 'Search for:', 'bucks-best' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $uid ); ?>" class="apl-input" placeholder="<?php esc_attr_e( 'Search courses and articles…', 'bucks-best' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="apl-btn apl-btn-primary"><?php esc_html_e( 'Search', 'bucks-best' ); ?></button>
</form>
