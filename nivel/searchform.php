<?php
/**
 * Formulario de búsqueda.
 *
 * @package Nivel
 */

$nivel_uid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $nivel_uid ); ?>" class="screen-reader-text"><?php esc_html_e( 'Buscar', 'nivel' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $nivel_uid ); ?>" class="search-field" placeholder="<?php esc_attr_e( 'Buscar…', 'nivel' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	<button type="submit" class="search-submit" aria-label="<?php esc_attr_e( 'Buscar', 'nivel' ); ?>">
		<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M10 2a8 8 0 0 1 6.32 12.9l5.39 5.4-1.42 1.4-5.39-5.38A8 8 0 1 1 10 2zm0 2a6 6 0 1 0 0 12 6 6 0 0 0 0-12z"/></svg>
	</button>
</form>
