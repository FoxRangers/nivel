<?php
/**
 * Páginas.
 *
 * @package Nivel
 */

get_header();
?>
<div class="layout">
	<main class="content-area">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<?php if ( ! is_front_page() ) : ?>
				<?php nivel_breadcrumbs(); ?>
			<?php endif; ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<?php if ( ! is_front_page() || get_theme_mod( 'nivel_front_title', false ) ) : ?>
					<header class="entry-header">
						<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
					</header>
				<?php endif; ?>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</main>
</div>
<?php
get_footer();
