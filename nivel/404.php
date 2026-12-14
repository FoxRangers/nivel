<?php
/**
 * Página no encontrada.
 *
 * @package Nivel
 */

get_header();
?>
<div class="layout">
	<main class="content-area error-404">
		<h1 class="page-title"><?php esc_html_e( 'Página no encontrada', 'nivel' ); ?></h1>
		<p><?php esc_html_e( 'Lo que buscas no está aquí. Prueba con el buscador o revisa las últimas entradas.', 'nivel' ); ?></p>
		<?php get_search_form(); ?>
		<?php
		echo nivel_render_cluster( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			array(
				'title'   => __( 'Últimas entradas', 'nivel' ),
				'source'  => 'latest',
				'number'  => 4,
				'columns' => 2,
			)
		);
		?>
	</main>
</div>
<?php
get_footer();
