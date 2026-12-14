<?php
/**
 * Cabecera.
 *
 * @package Nivel
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#contenido"><?php esc_html_e( 'Saltar al contenido', 'nivel' ); ?></a>

<header class="site-header">
	<div class="container site-header__inner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
				<?php if ( get_bloginfo( 'description' ) ) : ?>
					<span class="site-description"><?php bloginfo( 'description' ); ?></span>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<button class="menu-toggle" aria-controls="menu-principal" aria-expanded="false">
			<span class="menu-toggle__bars" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menú', 'nivel' ); ?></span>
		</button>

		<nav id="menu-principal" class="main-nav" aria-label="<?php esc_attr_e( 'Principal', 'nivel' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => false,
					'depth'          => 2,
				)
			);
			?>
			<?php if ( get_theme_mod( 'nivel_header_search', true ) ) : ?>
				<?php get_search_form(); ?>
			<?php endif; ?>
		</nav>
	</div>
</header>

<?php nivel_ad( 'header' ); ?>

<div id="contenido" class="site-content container">
