<?php
/**
 * Single instructor with their courses.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$cq = new WP_Query(
		array(
			'post_type'      => 'course',
			'posts_per_page' => 12,
			'meta_key'       => '_bbt_instructor', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => get_the_ID(), // phpcs:ignore WordPress.DB.SlowDBQuery
			'no_found_rows'  => true,
		)
	);
	?>
	<div class="apl-container" style="padding-block:48px">
		<div style="display:flex;gap:24px;align-items:center;flex-wrap:wrap;margin-bottom:32px">
			<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium', array( 'style' => 'width:120px;height:120px;border-radius:50%;object-fit:cover' ) ); } ?>
			<div>
				<h1 style="font-size:clamp(32px,5vw,48px)"><?php the_title(); ?></h1>
				<p class="apl-subhead"><?php echo esc_html( get_post_meta( get_the_ID(), '_bbt_title', true ) ); ?></p>
			</div>
		</div>
		<div class="bbt-content"><?php the_content(); ?></div>
	</div>
	<?php if ( $cq->have_posts() ) : ?>
		<section class="apl-section bbt-alt"><div class="apl-container-wide">
			<h2 class="apl-section-title" style="font-size:var(--apl-text-28)"><?php esc_html_e( 'Courses taught', 'bucks-best' ); ?></h2>
			<div class="apl-grid-3">
				<?php
				while ( $cq->have_posts() ) {
					$cq->the_post();
					get_template_part( 'template-parts/card', 'course' );
				}
				wp_reset_postdata();
				?>
			</div>
		</div></section>
	<?php endif; ?>
<?php endwhile; ?>
<?php
get_footer();
