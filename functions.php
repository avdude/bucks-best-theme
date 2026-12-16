<?php
/**
 * Bucks Best Theme functions.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;

define( 'BBT_VERSION', '1.0.0' );

/* ------------------------------------------------------------------ Setup */

function bbt_setup() {
	load_theme_textdomain( 'bucks-best', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 56, 'width' => 56, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_image_size( 'bbt-card', 640, 400, true );
	add_image_size( 'bbt-wide', 1200, 640, true );
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'bucks-best' ),
			'footer'  => __( 'Footer Bottom Menu', 'bucks-best' ),
		)
	);
	if ( ! isset( $GLOBALS['content_width'] ) ) {
		$GLOBALS['content_width'] = 760;
	}
}
add_action( 'after_setup_theme', 'bbt_setup' );

function bbt_scripts() {
	wp_enqueue_style( 'avd-apl-ui', get_theme_file_uri( 'assets/avd-apl-ui/avd-apl-ui.css' ), array(), '1.0.0' );
	wp_enqueue_style( 'bucks-best', get_stylesheet_uri(), array( 'avd-apl-ui' ), BBT_VERSION );
	wp_enqueue_script( 'bucks-best', get_theme_file_uri( 'assets/js/theme.js' ), array(), BBT_VERSION, true );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'bbt_scripts' );

/** The APL kit is scoped under .avd-apl, so the body carries it. */
function bbt_body_class( $classes ) {
	$classes[] = 'avd-apl';
	$mode      = get_theme_mod( 'bbt_color_mode', 'auto' );
	if ( 'auto' === $mode ) {
		$classes[] = 'avd-apl--auto';
	} elseif ( 'dark' === $mode ) {
		$classes[] = 'avd-apl--dark';
	}
	if ( ! bbt_has_sidebar() ) {
		$classes[] = 'bbt-no-sidebar-page';
	}
	return $classes;
}
add_filter( 'body_class', 'bbt_body_class' );

function bbt_has_sidebar() {
	if ( is_singular( array( 'course', 'page' ) ) || is_post_type_archive( 'course' ) || is_tax( 'course_subject' ) || is_404() ) {
		return false;
	}
	return is_active_sidebar( 'sidebar-1' );
}

function bbt_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog Sidebar', 'bucks-best' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Shown beside blog posts and archives.', 'bucks-best' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer column number */
				'name'          => sprintf( __( 'Footer Column %d', 'bucks-best' ), $i ),
				'id'            => 'footer-' . $i,
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'bbt_widgets_init' );

/* ----------------------------------------------- Post types and taxonomies */

function bbt_register_content() {
	register_post_type(
		'course',
		array(
			'labels'       => array(
				'name'          => __( 'Courses', 'bucks-best' ),
				'singular_name' => __( 'Course', 'bucks-best' ),
				'add_new_item'  => __( 'Add New Course', 'bucks-best' ),
				'edit_item'     => __( 'Edit Course', 'bucks-best' ),
				'all_items'     => __( 'All Courses', 'bucks-best' ),
			),
			'public'       => true,
			'has_archive'  => 'courses',
			'rewrite'      => array( 'slug' => 'courses' ),
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		)
	);
	register_taxonomy(
		'course_subject',
		'course',
		array(
			'labels'       => array(
				'name'          => __( 'Subjects', 'bucks-best' ),
				'singular_name' => __( 'Subject', 'bucks-best' ),
			),
			'hierarchical' => true,
			'public'       => true,
			'rewrite'      => array( 'slug' => 'subject' ),
			'show_in_rest' => true,
			'show_admin_column' => true,
		)
	);
	register_post_type(
		'testimonial',
		array(
			'labels'       => array(
				'name'          => __( 'Testimonials', 'bucks-best' ),
				'singular_name' => __( 'Testimonial', 'bucks-best' ),
				'add_new_item'  => __( 'Add New Testimonial', 'bucks-best' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'exclude_from_search' => true,
			'menu_icon'           => 'dashicons-format-quote',
			'show_in_rest'        => true,
			'supports'            => array( 'title', 'editor', 'thumbnail' ),
		)
	);
	register_post_type(
		'instructor',
		array(
			'labels'       => array(
				'name'          => __( 'Instructors', 'bucks-best' ),
				'singular_name' => __( 'Instructor', 'bucks-best' ),
				'add_new_item'  => __( 'Add New Instructor', 'bucks-best' ),
			),
			'public'       => true,
			'has_archive'  => 'instructors',
			'rewrite'      => array( 'slug' => 'instructors' ),
			'menu_icon'    => 'dashicons-businessperson',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		)
	);
}
add_action( 'init', 'bbt_register_content' );

function bbt_rewrite_flush() {
	bbt_register_content();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'bbt_rewrite_flush' );

/* ------------------------------------------------------------- Meta boxes */

function bbt_course_fields() {
	return array(
		'_bbt_price'    => array( 'label' => __( 'Price (e.g. $149)', 'bucks-best' ), 'type' => 'text' ),
		'_bbt_weeks'    => array( 'label' => __( 'Duration in weeks', 'bucks-best' ), 'type' => 'number' ),
		'_bbt_lessons'  => array( 'label' => __( 'Number of lessons', 'bucks-best' ), 'type' => 'number' ),
		'_bbt_level'    => array( 'label' => __( 'Level (Beginner, Intermediate, Advanced)', 'bucks-best' ), 'type' => 'text' ),
		'_bbt_rating'   => array( 'label' => __( 'Rating (0 to 5)', 'bucks-best' ), 'type' => 'number', 'step' => '0.1' ),
		'_bbt_enrol'    => array( 'label' => __( 'Enrol / purchase URL', 'bucks-best' ), 'type' => 'url' ),
		'_bbt_instructor' => array( 'label' => __( 'Instructor ID', 'bucks-best' ), 'type' => 'instructor' ),
	);
}

function bbt_add_meta_boxes() {
	add_meta_box( 'bbt_course', __( 'Course details', 'bucks-best' ), 'bbt_course_box', 'course', 'side' );
	add_meta_box( 'bbt_testimonial', __( 'Testimonial details', 'bucks-best' ), 'bbt_testimonial_box', 'testimonial', 'side' );
	add_meta_box( 'bbt_instructor', __( 'Instructor details', 'bucks-best' ), 'bbt_instructor_box', 'instructor', 'side' );
}
add_action( 'add_meta_boxes', 'bbt_add_meta_boxes' );

function bbt_course_box( $post ) {
	wp_nonce_field( 'bbt_save', 'bbt_nonce' );
	foreach ( bbt_course_fields() as $key => $f ) {
		$val = get_post_meta( $post->ID, $key, true );
		echo '<p><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $f['label'] ) . '</strong></label><br>';
		if ( 'instructor' === $f['type'] ) {
			wp_dropdown_pages(
				array(
					'post_type'        => 'instructor',
					'name'             => $key,
					'id'               => $key,
					'selected'         => (int) $val,
					'show_option_none' => __( '— None —', 'bucks-best' ),
				)
			);
		} else {
			printf(
				'<input class="widefat" type="%s" id="%s" name="%s" value="%s"%s></p>',
				esc_attr( $f['type'] ),
				esc_attr( $key ),
				esc_attr( $key ),
				esc_attr( $val ),
				isset( $f['step'] ) ? ' step="' . esc_attr( $f['step'] ) . '" min="0" max="5"' : ''
			);
			continue;
		}
		echo '</p>';
	}
}

function bbt_testimonial_box( $post ) {
	wp_nonce_field( 'bbt_save', 'bbt_nonce' );
	$val = get_post_meta( $post->ID, '_bbt_role', true );
	echo '<p><label for="_bbt_role"><strong>' . esc_html__( 'Role / company', 'bucks-best' ) . '</strong></label><br><input class="widefat" type="text" id="_bbt_role" name="_bbt_role" value="' . esc_attr( $val ) . '"></p>';
}

function bbt_instructor_box( $post ) {
	wp_nonce_field( 'bbt_save', 'bbt_nonce' );
	$val = get_post_meta( $post->ID, '_bbt_title', true );
	echo '<p><label for="_bbt_title"><strong>' . esc_html__( 'Job title', 'bucks-best' ) . '</strong></label><br><input class="widefat" type="text" id="_bbt_title" name="_bbt_title" value="' . esc_attr( $val ) . '"></p>';
}

function bbt_save_meta( $post_id ) {
	if ( ! isset( $_POST['bbt_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bbt_nonce'] ) ), 'bbt_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$keys = array_merge( array_keys( bbt_course_fields() ), array( '_bbt_role', '_bbt_title' ) );
	foreach ( $keys as $key ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] );
		if ( '_bbt_enrol' === $key ) {
			$val = esc_url_raw( $raw );
		} elseif ( '_bbt_instructor' === $key ) {
			$val = absint( $raw );
		} elseif ( '_bbt_rating' === $key ) {
			$val = (string) max( 0, min( 5, (float) $raw ) );
		} else {
			$val = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, $key, $val );
	}
}
add_action( 'save_post', 'bbt_save_meta' );

/* --------------------------------------------------------------- Helpers */

function bbt_stars( $rating ) {
	$rating = (float) $rating;
	if ( $rating <= 0 ) {
		return '';
	}
	$full = (int) round( $rating );
	return '<span class="bbt-stars" aria-label="' . esc_attr( sprintf( /* translators: %s: rating */ __( 'Rated %s out of 5', 'bucks-best' ), $rating ) ) . '">' . str_repeat( '★', $full ) . str_repeat( '☆', 5 - $full ) . '</span>';
}

function bbt_posted_on() {
	printf(
		'<span><time datetime="%1$s">%2$s</time></span><span>%3$s</span>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		esc_html( sprintf( /* translators: %s: author */ __( 'by %s', 'bucks-best' ), get_the_author() ) )
	);
}

function bbt_excerpt_length() {
	return 28;
}
add_filter( 'excerpt_length', 'bbt_excerpt_length' );
add_filter( 'excerpt_more', '__return_empty_string' );

/** Make nav menu markup match the APL navbar. */
function bbt_nav_item_class( $classes, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$classes[] = 'apl-navbar-nav-item';
		if ( in_array( 'current-menu-item', $classes, true ) ) {
			$classes[] = 'apl-active';
		}
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'bbt_nav_item_class', 10, 3 );

function bbt_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => __( '&larr; Prev', 'bucks-best' ),
			'next_text' => __( 'Next &rarr;', 'bucks-best' ),
		)
	);
}

/** Default primary menu fallback. */
function bbt_menu_fallback() {
	echo '<ul class="apl-navbar-nav" id="bbt-primary-menu">';
	echo '<li class="apl-navbar-nav-item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'bucks-best' ) . '</a></li>';
	echo '<li class="apl-navbar-nav-item"><a href="' . esc_url( get_post_type_archive_link( 'course' ) ) . '">' . esc_html__( 'Courses', 'bucks-best' ) . '</a></li>';
	echo '<li class="apl-navbar-nav-item"><a href="' . esc_url( get_post_type_archive_link( 'instructor' ) ) . '">' . esc_html__( 'Instructors', 'bucks-best' ) . '</a></li>';
	echo '<li class="apl-navbar-nav-item"><a href="' . esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/?post_type=post' ) ) . '">' . esc_html__( 'Blog', 'bucks-best' ) . '</a></li>';
	echo '</ul>';
}

/* ------------------------------------------------------------ Customizer */

function bbt_defaults() {
	return array(
		'bbt_feat1_icon'  => '🎓',
		'bbt_feat1_title' => __( 'Taught live', 'bucks-best' ),
		'bbt_feat1_text'  => __( 'Small live classes with real instructors, not recordings.', 'bucks-best' ),
		'bbt_feat2_icon'  => '📜',
		'bbt_feat2_title' => __( 'Verified certificate', 'bucks-best' ),
		'bbt_feat2_text'  => __( 'Every completion comes with a certificate employers can check.', 'bucks-best' ),
		'bbt_feat3_icon'  => '👥',
		'bbt_feat3_title' => __( 'Small cohorts', 'bucks-best' ),
		'bbt_feat3_text'  => __( 'Cohorts of sixteen keep feedback personal.', 'bucks-best' ),
		'bbt_stat1_num'   => '4,800+',
		'bbt_stat1_label' => __( 'Students', 'bucks-best' ),
		'bbt_stat2_num'   => '96%',
		'bbt_stat2_label' => __( 'Completion', 'bucks-best' ),
		'bbt_stat3_num'   => '320',
		'bbt_stat3_label' => __( 'Tutors', 'bucks-best' ),
		'bbt_stat4_num'   => '4.9/5',
		'bbt_stat4_label' => __( 'Average rating', 'bucks-best' ),
		'bbt_footer_about' => get_bloginfo( 'description' ),
		'bbt_price_title' => __( 'Simple, honest fees', 'bucks-best' ),
		'bbt_price_sub'   => __( 'Pay per course, or save with a full year or team plan.', 'bucks-best' ),
		'bbt_faq_title'   => __( 'Questions, answered', 'bucks-best' ),
	) + bbt_plan_defaults() + bbt_faq_defaults();
}

function bbt_plan_defaults() {
	$d = array(
		1 => array( __( 'Single course', 'bucks-best' ), '$149', __( 'one-off', 'bucks-best' ), __( "One course of your choice\nLive classes and recordings\nVerified certificate", 'bucks-best' ), __( 'Choose a course', 'bucks-best' ), '' ),
		2 => array( __( 'Full year', 'bucks-best' ), '$690', __( 'per year', 'bucks-best' ), __( "Unlimited courses for 12 months\nPriority seats in every cohort\nOne-to-one advisor sessions\nVerified certificates", 'bucks-best' ), __( 'Start the full year', 'bucks-best' ), '' ),
		3 => array( __( 'Team', 'bucks-best' ), '$120', __( 'per seat', 'bucks-best' ), __( "Five or more seats\nShared progress dashboard\nInvoice billing", 'bucks-best' ), __( 'Contact us', 'bucks-best' ), '#contact' ),
	);
	$out = array();
	foreach ( $d as $n => $v ) {
		$out[ "bbt_plan{$n}_name" ]   = $v[0];
		$out[ "bbt_plan{$n}_price" ]  = $v[1];
		$out[ "bbt_plan{$n}_period" ] = $v[2];
		$out[ "bbt_plan{$n}_feats" ]  = $v[3];
		$out[ "bbt_plan{$n}_btn" ]    = $v[4];
		$out[ "bbt_plan{$n}_url" ]    = $v[5];
	}
	return $out;
}

function bbt_faq_defaults() {
	$d = array(
		1 => array( __( 'Are the classes live or recorded?', 'bucks-best' ), __( 'Both. Every class runs live with an instructor, and the recording is available afterwards.', 'bucks-best' ) ),
		2 => array( __( 'Do I get a certificate?', 'bucks-best' ), __( 'Yes. Each completed course comes with a certificate that employers can verify online.', 'bucks-best' ) ),
		3 => array( __( 'Can I get a refund?', 'bucks-best' ), __( 'You can cancel for a full refund within the first two weeks of any course.', 'bucks-best' ) ),
		4 => array( __( 'How much time does a course take?', 'bucks-best' ), __( 'Most courses run four to eight weeks with about four hours of work a week.', 'bucks-best' ) ),
		5 => array( __( 'Is there a payment plan?', 'bucks-best' ), __( 'The full-year plan can be paid in monthly instalments at no extra cost.', 'bucks-best' ) ),
	);
	$out = array();
	foreach ( $d as $n => $v ) {
		$out[ "bbt_faq{$n}_q" ] = $v[0];
		$out[ "bbt_faq{$n}_a" ] = $v[1];
	}
	return $out;
}

/** Theme mod with fallback to the built-in default (get_theme_mod ignores Customizer defaults until saved). */
function bbt_opt( $key, $default = '' ) {
	$defs = bbt_defaults();
	if ( '' === $default && isset( $defs[ $key ] ) ) {
		$default = $defs[ $key ];
	}
	return get_theme_mod( $key, $default );
}

function bbt_customize( $wp_customize ) {
	$text = array( 'sanitize_callback' => 'sanitize_text_field' );
	$url  = array( 'sanitize_callback' => 'esc_url_raw' );

	$wp_customize->add_panel( 'bbt', array( 'title' => __( 'Bucks Best Theme', 'bucks-best' ), 'priority' => 30 ) );

	/* General */
	$wp_customize->add_section( 'bbt_general', array( 'title' => __( 'General', 'bucks-best' ), 'panel' => 'bbt' ) );
	$wp_customize->add_setting( 'bbt_color_mode', array( 'default' => 'auto', 'sanitize_callback' => 'bbt_sanitize_mode' ) );
	$wp_customize->add_control( 'bbt_color_mode', array( 'section' => 'bbt_general', 'label' => __( 'Color mode', 'bucks-best' ), 'type' => 'select', 'choices' => array( 'light' => __( 'Light', 'bucks-best' ), 'dark' => __( 'Dark', 'bucks-best' ), 'auto' => __( 'Follow visitor\'s device', 'bucks-best' ) ) ) );
	$wp_customize->add_setting( 'bbt_cta_label', array( 'default' => __( 'Enrol now', 'bucks-best' ) ) + $text );
	$wp_customize->add_control( 'bbt_cta_label', array( 'section' => 'bbt_general', 'label' => __( 'Header button label (blank hides it)', 'bucks-best' ), 'type' => 'text' ) );
	$wp_customize->add_setting( 'bbt_cta_url', array( 'default' => '' ) + $url );
	$wp_customize->add_control( 'bbt_cta_url', array( 'section' => 'bbt_general', 'label' => __( 'Header button URL (blank = course archive)', 'bucks-best' ), 'type' => 'url' ) );
	$wp_customize->add_setting( 'bbt_show_search', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
	$wp_customize->add_control( 'bbt_show_search', array( 'section' => 'bbt_general', 'label' => __( 'Show search button in header', 'bucks-best' ), 'type' => 'checkbox' ) );

	/* Hero */
	$wp_customize->add_section( 'bbt_hero', array( 'title' => __( 'Home: Hero', 'bucks-best' ), 'panel' => 'bbt' ) );
	$hero = array(
		'bbt_hero_badge'    => array( __( 'Badge', 'bucks-best' ), __( 'Now enrolling', 'bucks-best' ), 'text' ),
		'bbt_hero_title'    => array( __( 'Headline', 'bucks-best' ), __( 'Learn the skills your next step asks for', 'bucks-best' ), 'text' ),
		'bbt_hero_subtitle' => array( __( 'Subheading', 'bucks-best' ), __( 'Live, expert-led courses with certificates you can show an employer.', 'bucks-best' ), 'textarea' ),
		'bbt_hero_btn1'     => array( __( 'Primary button label', 'bucks-best' ), __( 'Browse courses', 'bucks-best' ), 'text' ),
		'bbt_hero_btn1_url' => array( __( 'Primary button URL (blank = course archive)', 'bucks-best' ), '', 'url' ),
		'bbt_hero_btn2'     => array( __( 'Secondary button label', 'bucks-best' ), __( 'Talk to an advisor', 'bucks-best' ), 'text' ),
		'bbt_hero_btn2_url' => array( __( 'Secondary button URL', 'bucks-best' ), '#contact', 'url' ),
	);
	foreach ( $hero as $id => $d ) {
		$wp_customize->add_setting( $id, array( 'default' => $d[1], 'sanitize_callback' => ( 'url' === $d[2] ) ? 'bbt_sanitize_url_or_anchor' : 'sanitize_text_field' ) );
		$wp_customize->add_control( $id, array( 'section' => 'bbt_hero', 'label' => $d[0], 'type' => ( 'url' === $d[2] ) ? 'text' : $d[2] ) );
	}
	$wp_customize->add_setting( 'bbt_hero_image', array( 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'bbt_hero_image', array( 'section' => 'bbt_hero', 'label' => __( 'Background image (optional)', 'bucks-best' ) ) ) );

	/* Features */
	$wp_customize->add_section( 'bbt_features', array( 'title' => __( 'Home: Feature Cards', 'bucks-best' ), 'panel' => 'bbt' ) );
	$wp_customize->add_setting( 'bbt_show_features', array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
	$wp_customize->add_control( 'bbt_show_features', array( 'section' => 'bbt_features', 'label' => __( 'Show this section', 'bucks-best' ), 'type' => 'checkbox' ) );
	$feat_defaults = array(
		1 => array( '🎓', __( 'Taught live', 'bucks-best' ), __( 'Small live classes with real instructors, not recordings.', 'bucks-best' ) ),
		2 => array( '📜', __( 'Verified certificate', 'bucks-best' ), __( 'Every completion comes with a certificate employers can check.', 'bucks-best' ) ),
		3 => array( '👥', __( 'Small cohorts', 'bucks-best' ), __( 'Cohorts of sixteen keep feedback personal.', 'bucks-best' ) ),
	);
	foreach ( $feat_defaults as $n => $d ) {
		$wp_customize->add_setting( "bbt_feat{$n}_icon", array( 'default' => $d[0] ) + $text );
		$wp_customize->add_control( "bbt_feat{$n}_icon", array( 'section' => 'bbt_features', 'label' => sprintf( /* translators: %d: card number */ __( 'Card %d icon (emoji)', 'bucks-best' ), $n ), 'type' => 'text' ) );
		$wp_customize->add_setting( "bbt_feat{$n}_title", array( 'default' => $d[1] ) + $text );
		$wp_customize->add_control( "bbt_feat{$n}_title", array( 'section' => 'bbt_features', 'label' => sprintf( __( 'Card %d title', 'bucks-best' ), $n ), 'type' => 'text' ) );
		$wp_customize->add_setting( "bbt_feat{$n}_text", array( 'default' => $d[2] ) + $text );
		$wp_customize->add_control( "bbt_feat{$n}_text", array( 'section' => 'bbt_features', 'label' => sprintf( __( 'Card %d text', 'bucks-best' ), $n ), 'type' => 'textarea' ) );
	}

	/* Courses / subjects / blog toggles */
	$wp_customize->add_section( 'bbt_sections', array( 'title' => __( 'Home: Sections', 'bucks-best' ), 'panel' => 'bbt' ) );
	$toggles = array(
		'bbt_show_courses'      => __( 'Show courses', 'bucks-best' ),
		'bbt_show_subjects'     => __( 'Show subjects', 'bucks-best' ),
		'bbt_show_stats'        => __( 'Show stats band', 'bucks-best' ),
		'bbt_show_testimonials' => __( 'Show testimonials', 'bucks-best' ),
		'bbt_show_pricing'      => __( 'Show pricing', 'bucks-best' ),
		'bbt_show_faq'          => __( 'Show FAQ', 'bucks-best' ),
		'bbt_show_blog'         => __( 'Show latest posts', 'bucks-best' ),
		'bbt_show_cta'          => __( 'Show closing call to action', 'bucks-best' ),
	);
	foreach ( $toggles as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'default' => true, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
		$wp_customize->add_control( $id, array( 'section' => 'bbt_sections', 'label' => $label, 'type' => 'checkbox' ) );
	}
	$wp_customize->add_setting( 'bbt_courses_count', array( 'default' => 6, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'bbt_courses_count', array( 'section' => 'bbt_sections', 'label' => __( 'Number of courses on home page', 'bucks-best' ), 'type' => 'number', 'input_attrs' => array( 'min' => 3, 'max' => 12 ) ) );
	$wp_customize->add_setting( 'bbt_cta_title', array( 'default' => __( 'The next term starts soon', 'bucks-best' ) ) + $text );
	$wp_customize->add_control( 'bbt_cta_title', array( 'section' => 'bbt_sections', 'label' => __( 'Closing CTA headline', 'bucks-best' ), 'type' => 'text' ) );
	$wp_customize->add_setting( 'bbt_cta_text', array( 'default' => __( 'Seats are limited. Reserve yours today.', 'bucks-best' ) ) + $text );
	$wp_customize->add_control( 'bbt_cta_text', array( 'section' => 'bbt_sections', 'label' => __( 'Closing CTA text', 'bucks-best' ), 'type' => 'text' ) );

	/* Stats */
	$wp_customize->add_section( 'bbt_stats', array( 'title' => __( 'Home: Stats', 'bucks-best' ), 'panel' => 'bbt' ) );
	$stat_defaults = array( 1 => array( '4,800+', __( 'Students', 'bucks-best' ) ), 2 => array( '96%', __( 'Completion', 'bucks-best' ) ), 3 => array( '320', __( 'Tutors', 'bucks-best' ) ), 4 => array( '4.9/5', __( 'Average rating', 'bucks-best' ) ) );
	foreach ( $stat_defaults as $n => $d ) {
		$wp_customize->add_setting( "bbt_stat{$n}_num", array( 'default' => $d[0] ) + $text );
		$wp_customize->add_control( "bbt_stat{$n}_num", array( 'section' => 'bbt_stats', 'label' => sprintf( __( 'Stat %d value', 'bucks-best' ), $n ), 'type' => 'text' ) );
		$wp_customize->add_setting( "bbt_stat{$n}_label", array( 'default' => $d[1] ) + $text );
		$wp_customize->add_control( "bbt_stat{$n}_label", array( 'section' => 'bbt_stats', 'label' => sprintf( __( 'Stat %d label', 'bucks-best' ), $n ), 'type' => 'text' ) );
	}

	/* Pricing */
	$wp_customize->add_section( 'bbt_pricing', array( 'title' => __( 'Home: Pricing', 'bucks-best' ), 'panel' => 'bbt' ) );
	$wp_customize->add_setting( 'bbt_price_title', array( 'default' => bbt_defaults()['bbt_price_title'] ) + $text );
	$wp_customize->add_control( 'bbt_price_title', array( 'section' => 'bbt_pricing', 'label' => __( 'Section headline', 'bucks-best' ), 'type' => 'text' ) );
	$wp_customize->add_setting( 'bbt_price_sub', array( 'default' => bbt_defaults()['bbt_price_sub'] ) + $text );
	$wp_customize->add_control( 'bbt_price_sub', array( 'section' => 'bbt_pricing', 'label' => __( 'Section subheading', 'bucks-best' ), 'type' => 'text' ) );
	$wp_customize->add_setting( 'bbt_plan_featured', array( 'default' => 2, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'bbt_plan_featured', array( 'section' => 'bbt_pricing', 'label' => __( 'Highlighted plan (0 = none)', 'bucks-best' ), 'type' => 'select', 'choices' => array( 0 => __( 'None', 'bucks-best' ), 1 => '1', 2 => '2', 3 => '3' ) ) );
	$pd = bbt_plan_defaults();
	foreach ( array( 1, 2, 3 ) as $n ) {
		$fields = array(
			'name'   => array( __( 'name', 'bucks-best' ), 'text', 'sanitize_text_field' ),
			'price'  => array( __( 'price', 'bucks-best' ), 'text', 'sanitize_text_field' ),
			'period' => array( __( 'period (e.g. per year)', 'bucks-best' ), 'text', 'sanitize_text_field' ),
			'feats'  => array( __( 'features (one per line)', 'bucks-best' ), 'textarea', 'sanitize_textarea_field' ),
			'btn'    => array( __( 'button label', 'bucks-best' ), 'text', 'sanitize_text_field' ),
			'url'    => array( __( 'button URL (blank = course archive)', 'bucks-best' ), 'text', 'bbt_sanitize_url_or_anchor' ),
		);
		foreach ( $fields as $k => $f ) {
			$id = "bbt_plan{$n}_{$k}";
			$wp_customize->add_setting( $id, array( 'default' => $pd[ $id ], 'sanitize_callback' => $f[2] ) );
			/* translators: 1: plan number, 2: field name */
			$wp_customize->add_control( $id, array( 'section' => 'bbt_pricing', 'label' => sprintf( __( 'Plan %1$d %2$s', 'bucks-best' ), $n, $f[0] ), 'type' => $f[1] ) );
		}
	}

	/* FAQ */
	$wp_customize->add_section( 'bbt_faq', array( 'title' => __( 'Home: FAQ', 'bucks-best' ), 'panel' => 'bbt' ) );
	$wp_customize->add_setting( 'bbt_faq_title', array( 'default' => bbt_defaults()['bbt_faq_title'] ) + $text );
	$wp_customize->add_control( 'bbt_faq_title', array( 'section' => 'bbt_faq', 'label' => __( 'Section headline', 'bucks-best' ), 'type' => 'text' ) );
	$fd = bbt_faq_defaults();
	for ( $n = 1; $n <= 5; $n++ ) {
		$wp_customize->add_setting( "bbt_faq{$n}_q", array( 'default' => $fd[ "bbt_faq{$n}_q" ] ) + $text );
		$wp_customize->add_control( "bbt_faq{$n}_q", array( 'section' => 'bbt_faq', 'label' => sprintf( __( 'Question %d (blank hides it)', 'bucks-best' ), $n ), 'type' => 'text' ) );
		$wp_customize->add_setting( "bbt_faq{$n}_a", array( 'default' => $fd[ "bbt_faq{$n}_a" ], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( "bbt_faq{$n}_a", array( 'section' => 'bbt_faq', 'label' => sprintf( __( 'Answer %d', 'bucks-best' ), $n ), 'type' => 'textarea' ) );
	}

	/* Footer */
	$wp_customize->add_section( 'bbt_footer', array( 'title' => __( 'Footer & Social', 'bucks-best' ), 'panel' => 'bbt' ) );
	$wp_customize->add_setting( 'bbt_footer_about', array( 'default' => get_bloginfo( 'description' ) ) + $text );
	$wp_customize->add_control( 'bbt_footer_about', array( 'section' => 'bbt_footer', 'label' => __( 'About text', 'bucks-best' ), 'type' => 'textarea' ) );
	$wp_customize->add_setting( 'bbt_footer_copy', array( 'default' => '' ) + $text );
	$wp_customize->add_control( 'bbt_footer_copy', array( 'section' => 'bbt_footer', 'label' => __( 'Copyright text (blank = automatic)', 'bucks-best' ), 'type' => 'text' ) );
	foreach ( array( 'facebook' => 'Facebook', 'x' => 'X', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube' ) as $slug => $label ) {
		$wp_customize->add_setting( "bbt_social_{$slug}", array( 'default' => '' ) + $url );
		$wp_customize->add_control( "bbt_social_{$slug}", array( 'section' => 'bbt_footer', 'label' => $label . ' URL', 'type' => 'url' ) );
	}
}
add_action( 'customize_register', 'bbt_customize' );

function bbt_sanitize_mode( $v ) {
	return in_array( $v, array( 'light', 'dark', 'auto' ), true ) ? $v : 'auto';
}

function bbt_sanitize_url_or_anchor( $v ) {
	$v = trim( (string) $v );
	return ( '' !== $v && '#' === $v[0] ) ? '#' . sanitize_html_class( substr( $v, 1 ) ) : esc_url_raw( $v );
}
