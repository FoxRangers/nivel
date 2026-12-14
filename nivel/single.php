<?php
/**
 * Entrada individual.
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
			<?php nivel_breadcrumbs(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
					<?php nivel_post_meta(); ?>
				</header>

				<?php if ( has_post_thumbnail() && get_theme_mod( 'nivel_single_thumb', true ) ) : ?>
					<figure class="entry-thumbnail">
						<?php the_post_thumbnail( 'large', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?>
					</figure>
				<?php endif; ?>

				<?php nivel_share_buttons( 'top' ); ?>

				<?php nivel_ad( 'before_content' ); ?>

				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<nav class="page-links">' . esc_html__( 'Páginas:', 'nivel' ),
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php nivel_share_buttons( 'bottom' ); ?>

				<?php nivel_ad( 'after_content' ); ?>

				<footer class="entry-footer">
					<?php
					$tags = get_the_tag_list( '', '' );
					if ( $tags ) {
						echo '<div class="entry-tags">' . wp_kses_post( $tags ) . '</div>';
					}
					?>
				</footer>
			</article>

			<?php nivel_related_posts(); ?>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
