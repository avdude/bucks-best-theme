<?php
/**
 * Header.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
$cta_label = bbt_opt( 'bbt_cta_label', __( 'Enrol now', 'bucks-best' ) );
$cta_url   = bbt_opt( 'bbt_cta_url' ) ? bbt_opt( 'bbt_cta_url' ) : get_post_type_archive_link( 'course' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="bbt-skip" href="#content"><?php esc_html_e( 'Skip to content', 'bucks-best' ); ?></a>
<div class="bbt-site">
<header class="apl-navbar bbt-navbar" id="bbt-header">
	<div class="apl-navbar-inner">
		<a class="apl-navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<span class="apl-navbar-brand-mark"><?php echo wp_kses_post( get_custom_logo() ); ?></span>
			<?php endif; ?>
			<span><?php bloginfo( 'name' ); ?></span>
		</a>
		<nav aria-label="<?php esc_attr_e( 'Primary', 'bucks-best' ); ?>" style="display:contents">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'apl-navbar-nav',
					'menu_id'        => 'bbt-primary-menu',
					'fallback_cb'    => 'bbt_menu_fallback',
				)
			);
			?>
		</nav>
		<div class="apl-navbar-actions">
			<?php if ( bbt_opt( 'bbt_show_search', true ) ) : ?>
				<button type="button" class="apl-btn apl-btn-ghost apl-btn-icon apl-btn-sm" id="bbt-search-toggle" aria-expanded="false" aria-controls="bbt-search-form" aria-label="<?php esc_attr_e( 'Search', 'bucks-best' ); ?>">&#128269;</button>
			<?php endif; ?>
			<?php if ( $cta_label ) : ?>
				<a class="apl-btn apl-btn-primary apl-btn-sm bbt-cta-nav" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
			<?php endif; ?>
			<button type="button" class="apl-btn apl-btn-neutral apl-btn-icon apl-btn-sm bbt-menu-toggle" id="bbt-menu-toggle" aria-expanded="false" aria-controls="bbt-primary-menu" aria-label="<?php esc_attr_e( 'Menu', 'bucks-best' ); ?>">&#9776;</button>
		</div>
	</div>
	<div class="bbt-search-form" id="bbt-search-form"><?php get_search_form(); ?></div>
</header>
<main id="content" class="bbt-main">
