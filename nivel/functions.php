<?php
/**
 * Funciones del theme Nivel.
 *
 * @package Nivel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NIVEL_VERSION', '1.1.0' );
define( 'NIVEL_DIR', get_template_directory() );
define( 'NIVEL_URI', get_template_directory_uri() );

/**
 * Configuración básica del theme.
 */
function nivel_setup() {
	load_theme_textdomain( 'nivel', NIVEL_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Estilos del contenido dentro del editor (para que se vea igual que la web).
	add_editor_style( 'assets/css/editor.css' );

	// Tamaño de miniatura para tarjetas (clúster, relacionados, archivos).
	add_image_size( 'nivel-card', 600, 338, true );

	register_nav_menus(
		array(
			'primary' => __( 'Menú principal', 'nivel' ),
			'footer'  => __( 'Menú del pie', 'nivel' ),
		)
	);
}
add_action( 'after_setup_theme', 'nivel_setup' );

/**
 * Ancho del contenido.
 */
function nivel_content_width() {
	$GLOBALS['content_width'] = absint( get_theme_mod( 'nivel_content_width', 1200 ) );
}
add_action( 'after_setup_theme', 'nivel_content_width', 0 );

/**
 * Zonas de widgets.
 */
function nivel_widgets_init() {
	$common = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array_merge(
			$common,
			array(
				'name'        => __( 'Barra lateral', 'nivel' ),
				'id'          => 'sidebar-1',
				'description' => __( 'Aparece junto a entradas y archivos. Si está vacía, el contenido ocupa todo el ancho.', 'nivel' ),
			)
		)
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array_merge(
				$common,
				array(
					/* translators: %d: número de columna */
					'name' => sprintf( __( 'Pie de página %d', 'nivel' ), $i ),
					'id'   => 'footer-' . $i,
				)
			)
		);
	}
}
add_action( 'widgets_init', 'nivel_widgets_init' );

/**
 * Scripts y estilos de la parte pública.
 */
function nivel_scripts() {
	$gfont = nivel_google_font_url();
	if ( $gfont ) {
		wp_enqueue_style( 'nivel-font', $gfont, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}
	wp_enqueue_style( 'nivel-main', NIVEL_URI . '/assets/css/main.css', array(), NIVEL_VERSION );
	wp_add_inline_style( 'nivel-main', nivel_custom_css_vars() );

	wp_enqueue_script( 'nivel-main', NIVEL_URI . '/assets/js/main.js', array(), NIVEL_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'nivel_scripts' );

/**
 * Las variables de color también dentro del editor (el editor actual va en un iframe,
 * por eso se usa enqueue_block_assets, que sí llega dentro del iframe).
 */
function nivel_editor_vars() {
	if ( is_admin() ) {
		wp_register_style( 'nivel-editor-vars', false, array(), NIVEL_VERSION );
		wp_enqueue_style( 'nivel-editor-vars' );
		wp_add_inline_style( 'nivel-editor-vars', nivel_custom_css_vars() );
		$gfont = nivel_google_font_url();
		if ( $gfont ) {
			wp_enqueue_style( 'nivel-font', $gfont, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		}
	}
}
add_action( 'enqueue_block_assets', 'nivel_editor_vars' );

/**
 * Quitar peso innecesario: emojis.
 */
function nivel_disable_emojis() {
	if ( ! get_theme_mod( 'nivel_disable_emojis', true ) ) {
		return;
	}
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'nivel_disable_emojis' );

/**
 * Longitud y final del extracto.
 */
add_filter(
	'excerpt_length',
	function () {
		return 22;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/**
 * Tiempo estimado de lectura.
 *
 * @param int|null $post_id ID de la entrada.
 * @return int Minutos.
 */
function nivel_reading_time( $post_id = null ) {
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( strip_shortcodes( $content ) ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

/**
 * Metadatos de una entrada (fecha, autor, lectura).
 */
function nivel_post_meta() {
	$show_author = get_theme_mod( 'nivel_show_author', true );
	echo '<div class="entry-meta">';
	printf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( get_the_modified_date( DATE_W3C ) ),
		/* translators: %s: fecha */
		esc_html( sprintf( __( 'Actualizado: %s', 'nivel' ), get_the_modified_date() ) )
	);
	if ( $show_author && get_the_author() ) {
		printf(
			'<span class="sep">·</span><span class="author"><a href="%1$s">%2$s</a></span>',
			esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
			esc_html( get_the_author() )
		);
	}
	/* translators: %d: minutos */
	printf( '<span class="sep">·</span><span class="reading">%s</span>', esc_html( sprintf( _n( '%d min de lectura', '%d min de lectura', nivel_reading_time(), 'nivel' ), nivel_reading_time() ) ) );
	echo '</div>';
}

/**
 * ¿Hay barra lateral activa en esta vista?
 */
function nivel_has_sidebar() {
	if ( is_page() || is_404() ) {
		return false;
	}
	if ( is_singular( 'post' ) && ! get_theme_mod( 'nivel_sidebar_single', false ) ) {
		return false;
	}
	return is_active_sidebar( 'sidebar-1' );
}

/**
 * Clase en body según layout.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = nivel_has_sidebar() ? 'has-sidebar' : 'no-sidebar';
		return $classes;
	}
);

/**
 * Paginación numerada.
 */
function nivel_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => '&larr; ' . __( 'Anterior', 'nivel' ),
			'next_text' => __( 'Siguiente', 'nivel' ) . ' &rarr;',
		)
	);
}

/**
 * Tarjeta de entrada reutilizable (archivos, búsqueda, clúster, relacionados).
 *
 * @param array $args Opciones: excerpt (bool), heading (string h2/h3).
 */
function nivel_card( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'excerpt' => true,
			'heading' => 'h2',
			'class'   => 'nivel-card',
		)
	);
	$tag = in_array( $args['heading'], array( 'h2', 'h3', 'h4', 'p' ), true ) ? $args['heading'] : 'h2';
	?>
	<article class="<?php echo esc_attr( $args['class'] ); ?>">
		<a class="nivel-card__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'nivel-card', array( 'loading' => 'lazy', 'alt' => '' ) );
			} else {
				echo '<span class="nivel-card__placeholder"></span>';
			}
			?>
		</a>
		<div class="nivel-card__body">
			<<?php echo $tag; // phpcs:ignore ?> class="nivel-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo $tag; // phpcs:ignore ?>>
			<?php if ( $args['excerpt'] ) : ?>
				<p class="nivel-card__excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

require NIVEL_DIR . '/inc/customizer.php';
require NIVEL_DIR . '/inc/seo.php';
require NIVEL_DIR . '/inc/related.php';
require NIVEL_DIR . '/inc/ads.php';
require NIVEL_DIR . '/inc/cluster.php';
require NIVEL_DIR . '/inc/compat.php';
require NIVEL_DIR . '/inc/share.php';
