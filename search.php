<?php
/**
 * Search results.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="apl-container-wide">
	<header class="bbt-page-head">
		<h1><?php echo esc_html( sprintf( /* translators: %s: query */ __( 'Results for “%s”', 'bucks-best' ), get_search_query( false ) ) ); ?></h1>
	</header>
	<div class="bbt-layout bbt-no-sidebar">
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
					<p class="apl-subhead"><?php esc_html_e( 'No matches. Try different keywords.', 'bucks-best' ); ?></p>
					<?php get_search_form(); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php
get_footer();
