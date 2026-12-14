<?php
/**
 * Block style variations. Their CSS is in assets/css/theme.css.
 *
 * @package Bucks_Best_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the theme's block styles.
 */
function bbt_register_block_styles() {
	$styles = array(
		'core/button'    => array(
			'secondary' => __( 'Secondary', 'bucks-best-theme' ),
			'ghost'     => __( 'Ghost', 'bucks-best-theme' ),
			'on-dark'   => __( 'On Dark', 'bucks-best-theme' ),
		),
		'core/group'     => array(
			'card'      => __( 'Card', 'bucks-best-theme' ),
			'glass'     => __( 'Glass', 'bucks-best-theme' ),
			'featured'  => __( 'Featured Card', 'bucks-best-theme' ),
		),
		'core/image'     => array(
			'soft'      => __( 'Soft Card', 'bucks-best-theme' ),
		),
		'core/paragraph' => array(
			'pill'      => __( 'Pill Label', 'bucks-best-theme' ),
			'overline'  => __( 'Overline', 'bucks-best-theme' ),
		),
		'core/list'      => array(
			'checks'    => __( 'Checks', 'bucks-best-theme' ),
			'plain'     => __( 'Plain Links', 'bucks-best-theme' ),
		),
	);

	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style( $block, array( 'name' => $name, 'label' => $label ) );
		}
	}
}
add_action( 'init', 'bbt_register_block_styles' );
