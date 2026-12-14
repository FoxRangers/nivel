<?php
/**
 * Barra lateral.
 *
 * @package Nivel
 */

if ( ! nivel_has_sidebar() ) {
	return;
}
?>
<aside class="sidebar" aria-label="<?php esc_attr_e( 'Barra lateral', 'nivel' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php nivel_ad( 'sidebar' ); ?>
</aside>
