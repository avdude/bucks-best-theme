<?php
/**
 * Appearance → Theme Options, built with the avd-apl-ui kit.
 *
 * @package Bucks_Best_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Defaults for the theme options.
 *
 * @return array
 */
function bbt_option_defaults() {
	return array(
		'color_mode'    => 'light',
		'sticky_header' => 1,
	);
}

/**
 * Read one theme option.
 *
 * @param string $key Option key.
 * @return mixed
 */
function bbt_get_option( $key ) {
	$options = wp_parse_args( (array) get_option( 'bbt_options', array() ), bbt_option_defaults() );
	if ( 'color_mode' === $key && ! in_array( $options['color_mode'], array( 'light', 'dark', 'auto' ), true ) ) {
		return 'light';
	}
	return isset( $options[ $key ] ) ? $options[ $key ] : null;
}

/**
 * Register the setting.
 */
function bbt_register_settings() {
	register_setting(
		'bbt_options_group',
		'bbt_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'bbt_sanitize_options',
			'default'           => bbt_option_defaults(),
		)
	);
}
add_action( 'admin_init', 'bbt_register_settings' );

/**
 * Sanitize the options.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function bbt_sanitize_options( $input ) {
	$input = is_array( $input ) ? $input : array();
	$mode  = isset( $input['color_mode'] ) ? sanitize_key( $input['color_mode'] ) : 'light';
	return array(
		'color_mode'    => in_array( $mode, array( 'light', 'dark', 'auto' ), true ) ? $mode : 'light',
		'sticky_header' => empty( $input['sticky_header'] ) ? 0 : 1,
	);
}

/**
 * Add the page under Appearance.
 */
function bbt_add_options_page() {
	add_theme_page(
		__( 'Theme Options', 'bucks-best-theme' ),
		__( 'Theme Options', 'bucks-best-theme' ),
		'edit_theme_options',
		'bbt-options',
		'bbt_render_options_page'
	);
}
add_action( 'admin_menu', 'bbt_add_options_page' );

/**
 * Load the kit on this page only.
 *
 * @param string $hook Current admin page.
 */
function bbt_options_assets( $hook ) {
	if ( 'appearance_page_bbt-options' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'avd-apl-ui' );
	wp_add_inline_style(
		'avd-apl-ui',
		'.avd-apl.bbt-options{max-width:720px;margin-top:20px;padding:var(--apl-space-8);border-radius:var(--apl-radius-card)}' .
		'.bbt-options .bbt-stack{display:flex;flex-direction:column;gap:var(--apl-space-6)}' .
		'.bbt-options .bbt-choices{display:flex;flex-direction:column;gap:var(--apl-space-4)}' .
		'.bbt-options .bbt-choice-title{font-size:var(--apl-text-17)}' .
		'.bbt-options .bbt-choice-note{font-size:var(--apl-text-13);color:var(--apl-color-label-secondary)}' .
		'.bbt-options fieldset{border:0;margin:0;padding:0}' .
		'.bbt-options legend{padding:0;margin-bottom:var(--apl-space-3)}'
	);
}
add_action( 'admin_enqueue_scripts', 'bbt_options_assets' );

/**
 * Render the page.
 */
function bbt_render_options_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$mode   = bbt_get_option( 'color_mode' );
	$sticky = (int) bbt_get_option( 'sticky_header' );
	$modes  = array(
		'light' => array( __( 'Light', 'bucks-best-theme' ), __( 'Bright backgrounds and dark text. The default.', 'bucks-best-theme' ) ),
		'dark'  => array( __( 'Dark', 'bucks-best-theme' ), __( 'Dark backgrounds and light text for every visitor.', 'bucks-best-theme' ) ),
		'auto'  => array( __( 'Automatic', 'bucks-best-theme' ), __( 'Follows each visitor\'s device setting.', 'bucks-best-theme' ) ),
	);
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	$saved = isset( $_GET['settings-updated'] ) && 'true' === sanitize_key( wp_unslash( $_GET['settings-updated'] ) );
	?>
	<div class="wrap">
		<div class="avd-apl bbt-options">
			<form method="post" action="options.php" class="bbt-stack">
				<?php settings_fields( 'bbt_options_group' ); ?>

				<div>
					<p class="apl-overline"><?php esc_html_e( 'Bucks Best Theme', 'bucks-best-theme' ); ?></p>
					<h1 class="apl-large-title"><?php esc_html_e( 'Theme Options', 'bucks-best-theme' ); ?></h1>
					<p class="apl-subheadline"><?php esc_html_e( 'Colors, type and layout come from the avd-apl-ui standard. Edit pages, templates and patterns in the Site Editor.', 'bucks-best-theme' ); ?></p>
				</div>

				<?php if ( $saved ) : ?>
					<div class="apl-infobar apl-success apl-compact" role="status">
						<span class="apl-infobar-icon" aria-hidden="true"><svg viewBox="0 0 14 14" fill="none"><path d="M3.5 7.2l2.3 2.3 4.7-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
						<div class="apl-infobar-content"><div class="apl-infobar-title"><?php esc_html_e( 'Settings saved.', 'bucks-best-theme' ); ?></div></div>
					</div>
				<?php endif; ?>

				<div class="apl-card"><div class="apl-card-body">
					<fieldset>
						<legend class="apl-headline-small"><?php esc_html_e( 'Color Mode', 'bucks-best-theme' ); ?></legend>
						<div class="bbt-choices">
							<?php foreach ( $modes as $value => $text ) : ?>
								<label class="apl-radio-wrapper">
									<span class="apl-radio"><input type="radio" name="bbt_options[color_mode]" value="<?php echo esc_attr( $value ); ?>" <?php checked( $mode, $value ); ?>><span class="apl-radio-circle"></span></span>
									<span>
										<span class="bbt-choice-title"><?php echo esc_html( $text[0] ); ?></span><br>
										<span class="bbt-choice-note"><?php echo esc_html( $text[1] ); ?></span>
									</span>
								</label>
							<?php endforeach; ?>
						</div>
					</fieldset>
				</div></div>

				<div class="apl-list-inset-grouped">
					<div class="apl-list-item" style="cursor:default">
						<div class="apl-list-item-content">
							<div class="apl-list-item-title" id="bbt-sticky-label"><?php esc_html_e( 'Sticky Glass Header', 'bucks-best-theme' ); ?></div>
							<div class="apl-list-item-subtitle"><?php esc_html_e( 'Keeps the header at the top of the screen with a frosted-glass background.', 'bucks-best-theme' ); ?></div>
						</div>
						<label class="apl-toggle">
							<input type="checkbox" name="bbt_options[sticky_header]" value="1" aria-labelledby="bbt-sticky-label" <?php checked( 1, $sticky ); ?>>
							<span class="apl-toggle-track"></span>
							<span class="apl-toggle-thumb"></span>
						</label>
					</div>
				</div>

				<div>
					<button type="submit" class="apl-btn apl-btn-primary"><?php esc_html_e( 'Save Changes', 'bucks-best-theme' ); ?></button>
				</div>
			</form>
		</div>
	</div>
	<?php
}
