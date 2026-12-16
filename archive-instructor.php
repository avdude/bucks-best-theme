<?php
/**
 * Instructors grid.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="apl-container-wide">
	<header class="bbt-page-head"><h1><?php esc_html_e( 'Our instructors', 'bucks-best' ); ?></h1></header>
	<div style="padding-block:48px">
		<div class="apl-grid-4">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<a class="apl-card apl-hover-lift" href="<?php the_permalink(); ?>" style="color:inherit;text-align:center">
					<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'bbt-card', array( 'style' => 'width:100%;aspect-ratio:1;object-fit:cover' ) ); } ?>
					<div class="apl-card-body">
						<h2 class="apl-card-title"><?php the_title(); ?></h2>
						<p class="apl-subhead"><?php echo esc_html( get_post_meta( get_the_ID(), '_bbt_title', true ) ); ?></p>
					</div>
				</a>
			<?php endwhile; ?>
		</div>
		<nav class="bbt-pagination"><?php bbt_pagination(); ?></nav>
	</div>
</div>
<?php
get_footer();
