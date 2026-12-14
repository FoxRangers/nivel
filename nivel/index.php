<?php
/**
 * Plantilla general: portada del blog, archivos y búsqueda.
 *
 * @package Nivel
 */

get_header();
?>
<div class="layout">
	<main class="content-area">
		<?php nivel_breadcrumbs(); ?>

		<?php if ( is_home() && ! is_front_page() ) : ?>
			<header class="page-header"><h1 class="page-title"><?php single_post_title(); ?></h1></header>
		<?php elseif ( is_archive() ) : ?>
			<header class="page-header">
				<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
				<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
			</header>
		<?php elseif ( is_search() ) : ?>
			<header class="page-header">
				<h1 class="page-title">
					<?php
					/* translators: %s: término buscado */
					printf( esc_html__( 'Resultados para: %s', 'nivel' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
					?>
				</h1>
			</header>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="nivel-grid nivel-grid--cols-2">
				<?php
				while ( have_posts() ) :
					the_post();
					nivel_card();
				endwhile;
				?>
			</div>
			<?php nivel_pagination(); ?>
		<?php else : ?>
			<div class="no-results">
				<p><?php esc_html_e( 'No se encontraron entradas. Prueba con otra búsqueda.', 'nivel' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
