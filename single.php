<?php
/**
 * Single post.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
get_header();
$has_sb = bbt_has_sidebar();
?>
<div class="apl-container-wide">
	<div class="bbt-layout<?php echo $has_sb ? '' : ' bbt-no-sidebar'; ?>">
		<div>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header style="margin-bottom:24px">
						<div class="bbt-meta"><?php bbt_posted_on(); ?><span><?php the_category( ', ' ); ?></span></div>
						<h1 style="font-size:clamp(32px,5vw,48px);margin-top:8px"><?php the_title(); ?></h1>
					</header>
					<?php if ( has_post_thumbnail() ) : ?>
						<div style="margin-bottom:24px"><?php the_post_thumbnail( 'bbt-wide', array( 'style' => 'border-radius:var(--apl-radius-lg);width:100%;height:auto' ) ); ?></div>
					<?php endif; ?>
					<div class="bbt-content">
						<?php
						the_content();
						wp_link_pages( array( 'before' => '<p>' . esc_html__( 'Pages:', 'bucks-best' ), 'after' => '</p>' ) );
						?>
					</div>
					<footer class="bbt-tags" style="margin-top:24px"><?php the_tags( '<span class="apl-badge apl-badge-gray">', '</span> <span class="apl-badge apl-badge-gray">', '</span>' ); ?></footer>
				</article>
				<nav class="apl-list-inset-grouped" style="margin-top:32px" aria-label="<?php esc_attr_e( 'Post navigation', 'bucks-best' ); ?>">
					<?php
					the_post_navigation(
						array(
							'prev_text' => '&larr; %title',
							'next_text' => '%title &rarr;',
						)
					);
					?>
				</nav>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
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
