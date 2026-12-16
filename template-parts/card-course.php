<?php
/**
 * Course card.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
$id     = get_the_ID();
$price  = get_post_meta( $id, '_bbt_price', true );
$weeks  = get_post_meta( $id, '_bbt_weeks', true );
$less   = get_post_meta( $id, '_bbt_lessons', true );
$level  = get_post_meta( $id, '_bbt_level', true );
$rating = get_post_meta( $id, '_bbt_rating', true );
$terms  = get_the_terms( $id, 'course_subject' );
?>
<article <?php post_class( 'apl-card bbt-course' ); ?>>
	<a class="bbt-course-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'bbt-card', array( 'loading' => 'lazy' ) ); } ?>
	</a>
	<div class="apl-card-body">
		<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
			<div><span class="apl-badge apl-badge-blue"><?php echo esc_html( $terms[0]->name ); ?></span></div>
		<?php endif; ?>
		<h3 class="bbt-course-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="apl-subhead"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
		<div class="bbt-course-meta">
			<?php if ( $weeks ) { /* translators: %s: weeks */ echo '<span>' . esc_html( sprintf( _n( '%s week', '%s weeks', (int) $weeks, 'bucks-best' ), $weeks ) ) . '</span>'; } ?>
			<?php if ( $less ) { echo '<span>' . esc_html( sprintf( _n( '%s lesson', '%s lessons', (int) $less, 'bucks-best' ), $less ) ) . '</span>'; } ?>
			<?php if ( $level ) { echo '<span>' . esc_html( $level ) . '</span>'; } ?>
		</div>
		<div class="bbt-course-foot">
			<span>
				<?php echo wp_kses_post( bbt_stars( $rating ) ); ?>
				<?php if ( $price ) { echo '<span class="bbt-price">' . esc_html( $price ) . '</span>'; } ?>
			</span>
			<a class="apl-btn apl-btn-secondary apl-btn-sm" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View course', 'bucks-best' ); ?></a>
		</div>
	</div>
</article>
