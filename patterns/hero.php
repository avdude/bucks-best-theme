<?php
/**
 * Title: Hero
 * Slug: bucks-best-theme/hero
 * Categories: bucks-best-theme, banner
 * Description: Headline, two buttons, three quick stats and an illustration.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|16","bottom":"var:preset|spacing|12"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--16);padding-bottom:var(--wp--preset--spacing--12)"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignwide"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|16"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"54%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:54%"><!-- wp:paragraph {"className":"is-style-pill"} -->
<p class="is-style-pill">Spring term · Enrolling now</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size">Learn skills that open new doors.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"label-secondary","fontSize":"headline-small"} -->
<p class="has-label-secondary-color has-text-color has-headline-small-font-size">Live, expert-led courses in small cohorts, with feedback on every assignment and a certificate you can share.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#courses">Browse Courses</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-secondary"} -->
<div class="wp-block-button is-style-secondary"><a class="wp-block-button__link wp-element-button" href="#faq">Talk to an Advisor</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10","margin":{"top":"var:preset|spacing|8"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--8)"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"large-title"} -->
<p class="has-large-title-font-size"><strong>4,800+</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bbt-meta"} -->
<p class="bbt-meta">Students taught</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"large-title"} -->
<p class="has-large-title-font-size"><strong>Since 2009</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bbt-meta"} -->
<p class="bbt-meta">Fully accredited</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"fontSize":"large-title"} -->
<p class="has-large-title-font-size"><strong>4.9 / 5</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bbt-meta"} -->
<p class="bbt-meta">Average rating</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"46%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%"><!-- wp:image {"linkDestination":"none","className":"is-style-soft"} -->
<figure class="wp-block-image is-style-soft"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero.svg' ) ); ?>" alt="Illustration of an online course dashboard with a lesson video, progress bar and rating."/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
