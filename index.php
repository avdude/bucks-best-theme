<?php
/**
 * Blog index / fallback.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
get_header();
$has_sb = bbt_has_sidebar();
?>
<div class="apl-container-wide">
	<?php if ( is_home() && ! is_front_page() ) : ?>
		<header class="bbt-page-head"><h1><?php single_post_title(); ?></h1></header>
	<?php endif; ?>
	<div class="bbt-layout<?php echo $has_sb ? '' : ' bbt-no-sidebar'; ?>">
		<div>
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/card', 'post' );
				}
				?>
				<nav class="bbt-pagination"><?php bbt_pagination(); ?></nav>
			<?php else : ?>
				<div class="bbt-empty">
					<h2><?php esc_html_e( 'Nothing found', 'bucks-best' ); ?></h2>
					<p class="apl-subhead"><?php esc_html_e( 'Try a search instead.', 'bucks-best' ); ?></p>
					<?php get_search_form(); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
		if ( $has_sb ) {
			get_sidebar();
		}
		?>
	</div>
</div>
<?php
get_footer();
