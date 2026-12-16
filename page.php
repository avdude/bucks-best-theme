<?php
/**
 * Static page.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="apl-container">
		<header class="bbt-page-head"><h1><?php the_title(); ?></h1></header>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'bbt-content' ); ?> style="padding-block:40px">
			<?php
			the_content();
			wp_link_pages( array( 'before' => '<p>' . esc_html__( 'Pages:', 'bucks-best' ), 'after' => '</p>' ) );
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</article>
	</div>
<?php endwhile; ?>
<?php
get_footer();
