<?php
/**
 * 404.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="apl-container bbt-empty">
	<span class="apl-section-overline">404</span>
	<h1><?php esc_html_e( 'Page not found', 'bucks-best' ); ?></h1>
	<p class="apl-subhead" style="margin:16px 0 32px"><?php esc_html_e( 'The page you wanted has moved or never existed.', 'bucks-best' ); ?></p>
	<?php get_search_form(); ?>
	<p style="margin-top:24px"><a class="apl-btn apl-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back home', 'bucks-best' ); ?></a></p>
</div>
<?php
get_footer();
