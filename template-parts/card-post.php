<?php
/**
 * Blog post summary.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'apl-card bbt-post' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="bbt-post-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'bbt-wide', array( 'loading' => 'lazy' ) ); ?></a>
	<?php endif; ?>
	<div class="apl-card-body">
		<div class="bbt-meta"><?php bbt_posted_on(); ?></div>
		<h2 class="bbt-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<div class="bbt-content"><?php the_excerpt(); ?></div>
		<p><a class="apl-btn apl-btn-ghost" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more →', 'bucks-best' ); ?></a></p>
	</div>
</article>
