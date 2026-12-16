<?php
/**
 * Course catalog (archive and subject taxonomy) with subject filter chips.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
get_header();
$subjects = get_terms( array( 'taxonomy' => 'course_subject', 'hide_empty' => true ) );
$current  = is_tax( 'course_subject' ) ? get_queried_object_id() : 0;
?>
<div class="apl-container-wide">
	<header class="bbt-page-head">
		<h1><?php echo is_tax() ? esc_html( single_term_title( '', false ) ) : esc_html__( 'All courses', 'bucks-best' ); ?></h1>
		<?php the_archive_description( '<p class="apl-section-subtitle">', '</p>' ); ?>
		<?php if ( ! is_wp_error( $subjects ) && $subjects ) : ?>
			<div class="apl-btn-group" style="flex-wrap:wrap;margin-top:24px">
				<a class="apl-btn apl-btn-sm <?php echo $current ? 'apl-btn-neutral' : 'apl-btn-primary'; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'course' ) ); ?>"><?php esc_html_e( 'All', 'bucks-best' ); ?></a>
				<?php foreach ( $subjects as $t ) : ?>
					<a class="apl-btn apl-btn-sm <?php echo ( $current === $t->term_id ) ? 'apl-btn-primary' : 'apl-btn-neutral'; ?>" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</header>
	<div style="padding-block:48px">
		<?php if ( have_posts() ) : ?>
			<div class="apl-grid-3">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/card', 'course' );
				}
				?>
			</div>
			<nav class="bbt-pagination"><?php bbt_pagination(); ?></nav>
		<?php else : ?>
			<p class="apl-subhead"><?php esc_html_e( 'No courses found.', 'bucks-best' ); ?></p>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
