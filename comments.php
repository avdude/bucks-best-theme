<?php
/**
 * Comments.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="bbt-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="apl-large-title">
			<?php echo esc_html( sprintf( _n( '%s comment', '%s comments', get_comments_number(), 'bucks-best' ), number_format_i18n( get_comments_number() ) ) ); ?>
		</h2>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 48, 'short_ping' => true ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="apl-subhead"><?php esc_html_e( 'Comments are closed.', 'bucks-best' ); ?></p>
	<?php endif; ?>
	<?php
	comment_form(
		array(
			'class_submit' => 'apl-btn apl-btn-primary',
			'class_form'   => 'comment-form',
		)
	);
	?>
</section>
