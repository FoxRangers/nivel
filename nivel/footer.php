<?php
/**
 * Pie de página.
 *
 * @package Nivel
 */
?>
</div><!-- .site-content -->

<footer class="site-footer">
	<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
		<div class="container footer-widgets">
			<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
				<div class="footer-col"><?php dynamic_sidebar( 'footer-' . $i ); ?></div>
			<?php endfor; ?>
		</div>
	<?php endif; ?>

	<div class="container site-footer__bottom">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'footer-menu',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
		?>
		<p class="copyright">
			<?php
			$text = get_theme_mod( 'nivel_footer_text', '' );
			if ( $text ) {
				echo wp_kses_post( $text );
			} else {
				echo '&copy; ' . esc_html( gmdate( 'Y' ) ) . ' ' . esc_html( get_bloginfo( 'name' ) );
			}
			?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
