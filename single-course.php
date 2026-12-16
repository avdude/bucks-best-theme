<?php
/**
 * Single course.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$id       = get_the_ID();
	$price    = get_post_meta( $id, '_bbt_price', true );
	$weeks    = get_post_meta( $id, '_bbt_weeks', true );
	$lessons  = get_post_meta( $id, '_bbt_lessons', true );
	$level    = get_post_meta( $id, '_bbt_level', true );
	$rating   = get_post_meta( $id, '_bbt_rating', true );
	$enrol    = get_post_meta( $id, '_bbt_enrol', true );
	$inst_id  = (int) get_post_meta( $id, '_bbt_instructor', true );
	$subjects = get_the_term_list( $id, 'course_subject', '', ', ' );
	?>
	<section class="bbt-course-hero">
		<div class="apl-container-wide bbt-course-grid">
			<div>
				<nav class="apl-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'bucks-best' ); ?>" style="margin-bottom:16px">
					<span class="apl-breadcrumb-item"><a href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>"><?php esc_html_e( 'Courses', 'bucks-best' ); ?></a></span>
				</nav>
				<?php if ( $subjects && ! is_wp_error( $subjects ) ) : ?>
					<div class="bbt-meta"><?php echo wp_kses_post( $subjects ); ?></div>
				<?php endif; ?>
				<h1 style="font-size:clamp(32px,5vw,48px);margin:8px 0 16px"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="apl-section-subtitle"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<p><?php echo wp_kses_post( bbt_stars( $rating ) ); ?></p>
			</div>
			<aside class="apl-card bbt-enrol">
				<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'bbt-card' ); } ?>
				<div class="apl-card-body">
					<?php if ( $price ) : ?><div class="bbt-price"><?php echo esc_html( $price ); ?></div><?php endif; ?>
					<ul class="bbt-facts">
						<?php if ( $weeks ) : ?><li><span><?php esc_html_e( 'Duration', 'bucks-best' ); ?></span><span><?php echo esc_html( sprintf( _n( '%s week', '%s weeks', (int) $weeks, 'bucks-best' ), $weeks ) ); ?></span></li><?php endif; ?>
						<?php if ( $lessons ) : ?><li><span><?php esc_html_e( 'Lessons', 'bucks-best' ); ?></span><span><?php echo esc_html( $lessons ); ?></span></li><?php endif; ?>
						<?php if ( $level ) : ?><li><span><?php esc_html_e( 'Level', 'bucks-best' ); ?></span><span><?php echo esc_html( $level ); ?></span></li><?php endif; ?>
						<?php if ( $inst_id && 'publish' === get_post_status( $inst_id ) ) : ?><li><span><?php esc_html_e( 'Instructor', 'bucks-best' ); ?></span><a href="<?php echo esc_url( get_permalink( $inst_id ) ); ?>"><?php echo esc_html( get_the_title( $inst_id ) ); ?></a></li><?php endif; ?>
					</ul>
					<a class="apl-btn apl-btn-primary apl-btn-lg" style="width:100%" href="<?php echo esc_url( $enrol ? $enrol : home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Enrol now', 'bucks-best' ); ?></a>
				</div>
			</aside>
		</div>
	</section>
	<div class="apl-container" style="padding-block:48px">
		<div class="bbt-content"><?php the_content(); ?></div>
	</div>
<?php endwhile; ?>
<?php
get_footer();
