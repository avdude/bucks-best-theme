<?php
/**
 * Bucks Best Theme functions and definitions.
 *
 * The theme is built on the avd-apl-ui design standard: the kit is bundled in
 * assets/avd-apl-ui/, the whole site is wrapped in the .avd-apl class, and
 * theme.json hands the kit's tokens to the block editor.
 *
 * @package Bucks_Best_Theme
 */

defined( 'ABSPATH' ) || exit;

define( 'BBT_VERSION', '1.0.0' );
define( 'BBT_KIT_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/options.php';
require_once get_template_directory() . '/inc/block-styles.php';

/**
 * Theme supports.
 */
function bbt_setup() {
	load_theme_textdomain( 'bucks-best-theme', get_template_directory() . '/languages' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array( 'comment-form', 'comment-list', 'search-form', 'gallery', 'caption', 'style', 'script' )
	);
}
add_action( 'after_setup_theme', 'bbt_setup' );

/**
 * Register the stylesheets.
 *
 * The kit is registered under the shared handle 'avd-apl-ui'. If a plugin that
 * bundles the same kit registered it first, that copy is used and the kit loads once.
 */
function bbt_register_assets() {
	$uri = get_template_directory_uri();

	wp_register_style( 'bbt-apl-tokens', $uri . '/assets/css/apl-tokens.css', array(), BBT_VERSION );

	if ( ! wp_style_is( 'avd-apl-ui', 'registered' ) ) {
		wp_register_style( 'avd-apl-ui', $uri . '/assets/avd-apl-ui/avd-apl-ui.css', array(), BBT_KIT_VERSION );
	}

	wp_register_style( 'bbt-theme', $uri . '/assets/css/theme.css', array( 'bbt-apl-tokens', 'avd-apl-ui' ), BBT_VERSION );

	wp_register_script( 'bbt-theme', $uri . '/assets/js/theme.js', array(), BBT_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'init', 'bbt_register_assets' );

/**
 * Front end.
 */
function bbt_enqueue_front() {
	wp_enqueue_style( 'bbt-theme' );
	wp_enqueue_script( 'bbt-theme' );
}
add_action( 'wp_enqueue_scripts', 'bbt_enqueue_front' );

/**
 * Editor canvas (the iframe): the same styles as the front end, and the
 * .avd-apl wrapper class on the canvas body so the kit's styles apply.
 */
function bbt_enqueue_block_assets() {
	if ( ! is_admin() ) {
		return;
	}
	wp_enqueue_style( 'bbt-theme' );

	wp_register_script( 'bbt-editor-canvas', false, array(), BBT_VERSION, false );
	wp_enqueue_script( 'bbt-editor-canvas' );
	wp_add_inline_script(
		'bbt-editor-canvas',
		"(function(){function a(){var b=document.body;if(b&&b.classList.contains('editor-styles-wrapper')){b.classList.add('avd-apl');}}if(document.body){a();}else{document.addEventListener('DOMContentLoaded',a);}})();"
	);
}
add_action( 'enqueue_block_assets', 'bbt_enqueue_block_assets' );

/**
 * Editor interface (outside the canvas): only the token variables, so the
 * color swatches in the editor's pickers show the APL colors.
 */
function bbt_enqueue_editor_ui() {
	wp_enqueue_style( 'bbt-apl-tokens' );
}
add_action( 'enqueue_block_editor_assets', 'bbt_enqueue_editor_ui' );

/**
 * Wrap the whole site in the kit's .avd-apl class and set the color mode.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function bbt_body_class( $classes ) {
	$classes[] = 'avd-apl';

	$mode = bbt_get_option( 'color_mode' );
	if ( 'dark' === $mode ) {
		$classes[] = 'avd-apl--dark';
	} elseif ( 'auto' === $mode ) {
		$classes[] = 'avd-apl--auto';
	}

	if ( bbt_get_option( 'sticky_header' ) ) {
		$classes[] = 'bbt-sticky-header';
	}

	return $classes;
}
add_filter( 'body_class', 'bbt_body_class' );

/**
 * Put the color mode on <html> as well, so the token bridge (and every
 * WordPress color preset built on it) switches to dark with the page.
 *
 * @param string $output Language attributes.
 * @return string
 */
function bbt_language_attributes( $output ) {
	if ( is_admin() ) {
		return $output;
	}
	$mode = bbt_get_option( 'color_mode' );
	if ( 'light' !== $mode ) {
		$output .= ' data-apl-mode="' . esc_attr( $mode ) . '"';
	}
	return $output;
}
add_filter( 'language_attributes', 'bbt_language_attributes' );

/**
 * Pattern category.
 */
function bbt_register_pattern_category() {
	register_block_pattern_category(
		'bucks-best-theme',
		array( 'label' => __( 'Bucks Best Theme', 'bucks-best-theme' ) )
	);
}
add_action( 'init', 'bbt_register_pattern_category' );
