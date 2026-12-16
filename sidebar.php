<?php
/**
 * Sidebar.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside class="bbt-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'bucks-best' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
