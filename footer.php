<?php
/**
 * Footer.
 *
 * @package bucks-best
 */

defined( 'ABSPATH' ) || exit;
$social = array( 'facebook' => 'Facebook', 'x' => 'X', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube' );
$copy   = bbt_opt( 'bbt_footer_copy' );
?>
</main>
<footer class="bbt-footer" id="contact">
	<div class="apl-container-wide">
		<div class="bbt-footer-cols">
			<div>
				<h2 class="widget-title"><?php bloginfo( 'name' ); ?></h2>
				<p class="apl-subhead"><?php echo esc_html( bbt_opt( 'bbt_footer_about', get_bloginfo( 'description' ) ) ); ?></p>
				<div class="bbt-social">
					<?php
					foreach ( $social as $slug => $label ) {
						$u = bbt_opt( "bbt_social_{$slug}" );
						if ( $u ) {
							printf( '<a class="apl-btn apl-btn-neutral apl-btn-sm" href="%s" rel="noopener" target="_blank">%s</a>', esc_url( $u ), esc_html( $label ) );
						}
					}
					?>
				</div>
			</div>
			<?php
			for ( $i = 1; $i <= 3; $i++ ) {
				echo '<div>';
				if ( is_active_sidebar( 'footer-' . $i ) ) {
					dynamic_sidebar( 'footer-' . $i );
				}
				echo '</div>';
			}
			?>
		</div>
		<div class="bbt-footer-bottom">
			<span>
				<?php
				echo $copy ? esc_html( $copy ) : esc_html( sprintf( '© %1$s %2$s', gmdate( 'Y' ), get_bloginfo( 'name' ) ) );
				?>
			</span>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'bbt-footer-menu',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
	</div>
</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
