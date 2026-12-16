<?php
/**
 * Home page: hero, features, courses, subjects, stats, testimonials, posts, CTA.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;

// If the site is set to show posts on the front page, still render the landing page layout.
get_header();

$courses_url = get_post_type_archive_link( 'course' );
$btn1_url    = bbt_opt( 'bbt_hero_btn1_url' ) ? bbt_opt( 'bbt_hero_btn1_url' ) : $courses_url;
$hero_img    = bbt_opt( 'bbt_hero_image' );
?>
<section class="apl-hero bbt-hero">
	<div class="apl-hero-bg"></div>
	<?php if ( $hero_img ) : ?>
		<div class="bbt-hero-bgimg" style="background-image:url('<?php echo esc_url( $hero_img ); ?>')"></div>
	<?php endif; ?>
	<div class="apl-hero-content">
		<?php if ( bbt_opt( 'bbt_hero_badge', __( 'Now enrolling', 'bucks-best' ) ) ) : ?>
			<span class="apl-hero-badge"><span class="apl-hero-badge-dot"></span><?php echo esc_html( bbt_opt( 'bbt_hero_badge', __( 'Now enrolling', 'bucks-best' ) ) ); ?></span>
		<?php endif; ?>
		<h1 class="apl-hero-title"><?php echo esc_html( bbt_opt( 'bbt_hero_title', __( 'Learn the skills your next step asks for', 'bucks-best' ) ) ); ?></h1>
		<p class="apl-hero-subtitle"><?php echo esc_html( bbt_opt( 'bbt_hero_subtitle', __( 'Live, expert-led courses with certificates you can show an employer.', 'bucks-best' ) ) ); ?></p>
		<div class="bbt-hero-actions">
			<?php if ( bbt_opt( 'bbt_hero_btn1', __( 'Browse courses', 'bucks-best' ) ) ) : ?>
				<a class="apl-btn apl-btn-primary apl-btn-lg" href="<?php echo esc_url( $btn1_url ); ?>"><?php echo esc_html( bbt_opt( 'bbt_hero_btn1', __( 'Browse courses', 'bucks-best' ) ) ); ?></a>
			<?php endif; ?>
			<?php if ( bbt_opt( 'bbt_hero_btn2', __( 'Talk to an advisor', 'bucks-best' ) ) ) : ?>
				<a class="apl-btn apl-btn-glass apl-btn-lg" href="<?php echo esc_url( bbt_opt( 'bbt_hero_btn2_url', '#contact' ) ); ?>"><?php echo esc_html( bbt_opt( 'bbt_hero_btn2', __( 'Talk to an advisor', 'bucks-best' ) ) ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php if ( bbt_opt( 'bbt_show_features', true ) ) : ?>
<section class="apl-section-sm bbt-features">
	<div class="apl-container-wide">
		<div class="apl-grid-3">
			<?php for ( $n = 1; $n <= 3; $n++ ) : ?>
				<div class="apl-card"><div class="apl-card-body">
					<div class="bbt-icon" aria-hidden="true"><?php echo esc_html( bbt_opt( "bbt_feat{$n}_icon" ) ); ?></div>
					<h3 class="apl-card-title"><?php echo esc_html( bbt_opt( "bbt_feat{$n}_title" ) ); ?></h3>
					<p class="apl-subhead"><?php echo esc_html( bbt_opt( "bbt_feat{$n}_text" ) ); ?></p>
				</div></div>
			<?php endfor; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
if ( bbt_opt( 'bbt_show_courses', true ) ) :
	$q = new WP_Query(
		array(
			'post_type'           => 'course',
			'posts_per_page'      => max( 3, (int) bbt_opt( 'bbt_courses_count', 6 ) ),
			'ignore_sticky_posts' => true,
		)
	);
	?>
<section class="apl-section" id="courses">
	<div class="apl-container-wide">
		<div class="bbt-section-head">
			<div class="apl-section-header">
				<span class="apl-section-overline"><?php esc_html_e( 'Open for enrolment', 'bucks-best' ); ?></span>
				<h2 class="apl-section-title"><?php esc_html_e( 'Popular courses', 'bucks-best' ); ?></h2>
			</div>
			<a class="apl-btn apl-btn-secondary" href="<?php echo esc_url( $courses_url ); ?>"><?php esc_html_e( 'See every course', 'bucks-best' ); ?></a>
		</div>
		<?php if ( $q->have_posts() ) : ?>
			<div class="apl-grid-3">
				<?php
				while ( $q->have_posts() ) {
					$q->the_post();
					get_template_part( 'template-parts/card', 'course' );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p class="apl-subhead"><?php esc_html_e( 'No courses yet. Add some under Courses in the dashboard.', 'bucks-best' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<?php
if ( bbt_opt( 'bbt_show_subjects', true ) ) :
	$subjects = get_terms( array( 'taxonomy' => 'course_subject', 'hide_empty' => false, 'number' => 9 ) );
	if ( ! is_wp_error( $subjects ) && $subjects ) :
		?>
<section class="apl-section bbt-alt">
	<div class="apl-container-wide">
		<div class="apl-section-header">
			<span class="apl-section-overline"><?php esc_html_e( 'Subjects', 'bucks-best' ); ?></span>
			<h2 class="apl-section-title"><?php esc_html_e( 'Find your field', 'bucks-best' ); ?></h2>
		</div>
		<div class="apl-grid-3">
			<?php foreach ( $subjects as $t ) : ?>
				<a class="bbt-subject" href="<?php echo esc_url( get_term_link( $t ) ); ?>">
					<span class="bbt-icon" style="margin:0" aria-hidden="true">📚</span>
					<span><strong><?php echo esc_html( $t->name ); ?></strong><small><?php echo esc_html( sprintf( _n( '%s course', '%s courses', $t->count, 'bucks-best' ), number_format_i18n( $t->count ) ) ); ?></small></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
		<?php
	endif;
endif;
?>

<?php if ( bbt_opt( 'bbt_show_stats', true ) ) : ?>
<section class="bbt-stats apl-section-sm">
	<div class="apl-container-wide">
		<div class="apl-grid-4">
			<?php for ( $n = 1; $n <= 4; $n++ ) : ?>
				<div>
					<div class="bbt-stat-num"><?php echo esc_html( bbt_opt( "bbt_stat{$n}_num" ) ); ?></div>
					<div class="bbt-stat-label"><?php echo esc_html( bbt_opt( "bbt_stat{$n}_label" ) ); ?></div>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
if ( bbt_opt( 'bbt_show_testimonials', true ) ) :
	$tq = new WP_Query( array( 'post_type' => 'testimonial', 'posts_per_page' => 3, 'no_found_rows' => true ) );
	if ( $tq->have_posts() ) :
		?>
<section class="apl-section">
	<div class="apl-container-wide">
		<div class="apl-section-header">
			<span class="apl-section-overline"><?php esc_html_e( 'Student stories', 'bucks-best' ); ?></span>
			<h2 class="apl-section-title"><?php esc_html_e( 'What learners say', 'bucks-best' ); ?></h2>
		</div>
		<div class="apl-grid-3">
			<?php
			while ( $tq->have_posts() ) :
				$tq->the_post();
				?>
				<blockquote class="bbt-quote" style="margin:0">
					<?php the_content(); ?>
					<div class="bbt-quote-by">
						<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy' ) ); } ?>
						<span><strong style="font-style:normal"><?php the_title(); ?></strong><small><?php echo esc_html( get_post_meta( get_the_ID(), '_bbt_role', true ) ); ?></small></span>
					</div>
				</blockquote>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
		<?php
	endif;
endif;
?>

<?php
if ( bbt_opt( 'bbt_show_blog', true ) ) :
	$bq = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	if ( $bq->have_posts() ) :
		?>
<section class="apl-section bbt-alt">
	<div class="apl-container-wide">
		<div class="bbt-section-head">
			<div class="apl-section-header">
				<span class="apl-section-overline"><?php esc_html_e( 'From the blog', 'bucks-best' ); ?></span>
				<h2 class="apl-section-title"><?php esc_html_e( 'Latest articles', 'bucks-best' ); ?></h2>
			</div>
			<?php if ( get_option( 'page_for_posts' ) ) : ?>
				<a class="apl-btn apl-btn-secondary" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All articles', 'bucks-best' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="apl-grid-3">
			<?php
			while ( $bq->have_posts() ) :
				$bq->the_post();
				?>
				<article class="apl-card bbt-course">
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="bbt-course-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'bbt-card', array( 'loading' => 'lazy' ) ); ?></a>
					<?php endif; ?>
					<div class="apl-card-body">
						<div class="bbt-meta"><span><?php echo esc_html( get_the_date() ); ?></span></div>
						<h3 class="bbt-course-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p class="apl-subhead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					</div>
				</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
		<?php
	endif;
endif;
?>

<?php if ( bbt_opt( 'bbt_show_pricing', true ) ) : ?>
<section class="apl-section bbt-alt" id="pricing">
	<div class="apl-container-wide">
		<div class="apl-section-header">
			<span class="apl-section-overline"><?php esc_html_e( 'Fees', 'bucks-best' ); ?></span>
			<h2 class="apl-section-title"><?php echo esc_html( bbt_opt( 'bbt_price_title' ) ); ?></h2>
			<?php if ( bbt_opt( 'bbt_price_sub' ) ) : ?><p class="apl-section-subtitle"><?php echo esc_html( bbt_opt( 'bbt_price_sub' ) ); ?></p><?php endif; ?>
		</div>
		<div class="apl-grid-3 bbt-plans">
			<?php
			$featured = (int) bbt_opt( 'bbt_plan_featured', 2 );
			for ( $n = 1; $n <= 3; $n++ ) :
				if ( ! bbt_opt( "bbt_plan{$n}_name" ) ) {
					continue;
				}
				$feats = array_filter( array_map( 'trim', explode( "\n", bbt_opt( "bbt_plan{$n}_feats" ) ) ) );
				$purl  = bbt_opt( "bbt_plan{$n}_url" ) ? bbt_opt( "bbt_plan{$n}_url" ) : $courses_url;
				$is_f  = ( $featured === $n );
				?>
				<div class="apl-card bbt-plan<?php echo $is_f ? ' bbt-plan-featured' : ''; ?>">
					<div class="apl-card-body">
						<?php if ( $is_f ) : ?><span class="apl-badge apl-badge-solid-blue"><?php esc_html_e( 'Best value', 'bucks-best' ); ?></span><?php endif; ?>
						<h3 class="apl-card-title"><?php echo esc_html( bbt_opt( "bbt_plan{$n}_name" ) ); ?></h3>
						<div class="bbt-plan-price"><?php echo esc_html( bbt_opt( "bbt_plan{$n}_price" ) ); ?> <small><?php echo esc_html( bbt_opt( "bbt_plan{$n}_period" ) ); ?></small></div>
						<ul class="bbt-plan-feats">
							<?php foreach ( $feats as $f ) : ?><li><?php echo esc_html( $f ); ?></li><?php endforeach; ?>
						</ul>
						<a class="apl-btn <?php echo $is_f ? 'apl-btn-primary' : 'apl-btn-secondary'; ?>" style="width:100%" href="<?php echo esc_url( $purl ); ?>"><?php echo esc_html( bbt_opt( "bbt_plan{$n}_btn" ) ); ?></a>
					</div>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
if ( bbt_opt( 'bbt_show_faq', true ) ) :
	$faqs = array();
	for ( $n = 1; $n <= 5; $n++ ) {
		if ( bbt_opt( "bbt_faq{$n}_q" ) ) {
			$faqs[] = array( bbt_opt( "bbt_faq{$n}_q" ), bbt_opt( "bbt_faq{$n}_a" ) );
		}
	}
	if ( $faqs ) :
		?>
<section class="apl-section" id="faq">
	<div class="apl-container">
		<div class="apl-section-header">
			<span class="apl-section-overline"><?php esc_html_e( 'Questions', 'bucks-best' ); ?></span>
			<h2 class="apl-section-title"><?php echo esc_html( bbt_opt( 'bbt_faq_title' ) ); ?></h2>
		</div>
		<div class="bbt-faq">
			<?php foreach ( $faqs as $i => $faq ) : ?>
				<details class="bbt-faq-item"<?php echo 0 === $i ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $faq[0] ); ?></summary>
					<p><?php echo esc_html( $faq[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
		<?php
	endif;
endif;
?>

<?php if ( bbt_opt( 'bbt_show_cta', true ) ) : ?>
<section class="apl-section bbt-cta">
	<div class="apl-container">
		<h2 class="apl-section-title"><?php echo esc_html( bbt_opt( 'bbt_cta_title', __( 'The next term starts soon', 'bucks-best' ) ) ); ?></h2>
		<p class="apl-subhead" style="margin:0 auto 32px;max-width:520px"><?php echo esc_html( bbt_opt( 'bbt_cta_text', __( 'Seats are limited. Reserve yours today.', 'bucks-best' ) ) ); ?></p>
		<div class="apl-btn-group">
			<a class="apl-btn apl-btn-primary apl-btn-lg" href="<?php echo esc_url( $courses_url ); ?>"><?php esc_html_e( 'Browse courses', 'bucks-best' ); ?></a>
			<a class="apl-btn apl-btn-neutral apl-btn-lg" href="#contact"><?php esc_html_e( 'Ask a question', 'bucks-best' ); ?></a>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
get_footer();
