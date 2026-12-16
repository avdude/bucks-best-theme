<?php
/**
 * Generic archives (category, tag, author, date).
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
get_header();
$has_sb = bbt_has_sidebar();
?>
<div class="apl-container-wide">
	<header class="bbt-page-head">
		<?php the_archive_title( '<h1>', '</h1>' ); ?>
		<?php the_archive_description( '<p class="apl-section-subtitle">', '</p>' ); ?>
	</header>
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
				<p><?php esc_html_e( 'Nothing here yet.', 'bucks-best' ); ?></p>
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
