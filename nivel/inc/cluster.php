<?php
/**
 * Clúster de contenidos: bloque "Clúster (Nivel)" + shortcode [cluster].
 *
 * @package Nivel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra estilos de tarjetas y el bloque.
 */
function nivel_register_cluster() {
	// Estilo compartido de tarjetas: lo usan el bloque (también dentro del editor),
	// los archivos, la búsqueda y las relacionadas.
	wp_register_style( 'nivel-cards', NIVEL_URI . '/assets/css/cards.css', array(), NIVEL_VERSION );

	register_block_type( NIVEL_DIR . '/blocks/cluster' );

	add_shortcode( 'cluster', 'nivel_cluster_shortcode' );
	add_shortcode( 'nivel_cluster', 'nivel_cluster_shortcode' );
}
add_action( 'init', 'nivel_register_cluster' );

/**
 * Las tarjetas se usan en todo el sitio, así que se cargan siempre en la parte pública.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'nivel-cards' );
	},
	5
);

/**
 * Normaliza una lista de IDs.
 *
 * @param mixed $value Lista o cadena separada por comas.
 * @return int[]
 */
function nivel_ids( $value ) {
	if ( is_string( $value ) ) {
		$value = explode( ',', $value );
	}
	return array_values( array_filter( array_map( 'absint', (array) $value ) ) );
}

/**
 * Renderiza un clúster.
 *
 * @param array $atts Atributos (los mismos que el bloque).
 * @return string HTML.
 */
function nivel_render_cluster( $atts ) {
	$atts = wp_parse_args(
		$atts,
		array(
			'title'          => '',
			'titleLevel'     => 'h2',
			'source'         => 'latest',
			'categories'     => array(),
			'tags'           => array(),
			'posts'          => array(),
			'number'         => 6,
			'columns'        => 3,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'showExcerpt'    => true,
			'showImage'      => true,
			'excludeCurrent' => true,
			'layout'         => 'grid',
			'className'      => '',
		)
	);

	$number  = min( 50, max( 1, absint( $atts['number'] ) ) );
	$columns = min( 4, max( 1, absint( $atts['columns'] ) ) );
	$current = get_the_ID();

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $number,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => in_array( $atts['orderby'], array( 'date', 'modified', 'title', 'rand', 'menu_order', 'comment_count' ), true ) ? $atts['orderby'] : 'date',
		'order'               => 'ASC' === strtoupper( $atts['order'] ) ? 'ASC' : 'DESC',
	);

	switch ( $atts['source'] ) {
		case 'category':
			$ids = nivel_ids( $atts['categories'] );
			if ( empty( $ids ) ) {
				return nivel_cluster_notice( __( 'Elige al menos una categoría en el panel lateral.', 'nivel' ) );
			}
			$args['category__in'] = $ids;
			break;

		case 'tag':
			$ids = nivel_ids( $atts['tags'] );
			if ( empty( $ids ) ) {
				return nivel_cluster_notice( __( 'Elige al menos una etiqueta en el panel lateral.', 'nivel' ) );
			}
			$args['tag__in'] = $ids;
			break;

		case 'manual':
			$ids = nivel_ids( $atts['posts'] );
			if ( empty( $ids ) ) {
				return nivel_cluster_notice( __( 'Busca y añade entradas en el panel lateral.', 'nivel' ) );
			}
			$args['post_type']      = array( 'post', 'page' );
			$args['post__in']       = $ids;
			$args['orderby']        = 'post__in';
			$args['posts_per_page'] = count( $ids );
			break;

		case 'children':
			if ( ! $current ) {
				return nivel_cluster_notice( __( 'Este modo muestra las páginas hijas de la página actual.', 'nivel' ) );
			}
			$args['post_type']   = 'page';
			$args['post_parent'] = $current;
			if ( 'date' === $atts['orderby'] ) {
				$args['orderby'] = 'menu_order';
				$args['order']   = 'ASC';
			}
			break;
	}

	if ( $atts['excludeCurrent'] && $current && 'manual' !== $atts['source'] ) {
		$args['post__not_in'] = array( $current );
	}

	$query = new WP_Query( $args );

	if ( ! $query->have_posts() ) {
		return nivel_cluster_notice( __( 'No hay entradas que coincidan con este clúster.', 'nivel' ) );
	}

	$layout  = 'list' === $atts['layout'] ? 'list' : 'grid';
	$classes = array( 'nivel-cluster', 'nivel-cluster--' . $layout );
	if ( ! $atts['showImage'] ) {
		$classes[] = 'nivel-cluster--no-image';
	}
	if ( $atts['className'] ) {
		$classes[] = $atts['className'];
	}

	$level         = in_array( $atts['titleLevel'], array( 'h2', 'h3', 'h4', 'p' ), true ) ? $atts['titleLevel'] : 'h2';
	$card_heading  = 'h2' === $level ? 'h3' : 'h4';
	$wrapper_attrs = 'class="' . esc_attr( implode( ' ', $classes ) ) . '"';
	if ( ! empty( $atts['_is_block'] ) && function_exists( 'get_block_wrapper_attributes' ) ) {
		$wrapper_attrs = get_block_wrapper_attributes( array( 'class' => implode( ' ', $classes ) ) );
	}

	ob_start();
	?>
	<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php if ( '' !== trim( (string) $atts['title'] ) ) : ?>
			<<?php echo $level; // phpcs:ignore ?> class="nivel-cluster__title"><?php echo esc_html( $atts['title'] ); ?></<?php echo $level; // phpcs:ignore ?>>
		<?php endif; ?>
		<div class="nivel-grid nivel-grid--cols-<?php echo esc_attr( 'list' === $layout ? 1 : $columns ); ?>">
			<?php
			while ( $query->have_posts() ) {
				$query->the_post();
				nivel_card(
					array(
						'excerpt' => (bool) $atts['showExcerpt'],
						'heading' => $card_heading,
					)
				);
			}
			?>
		</div>
	</section>
	<?php
	wp_reset_postdata();
	return ob_get_clean();
}

/**
 * Aviso visible solo en el editor; en la web pública no se muestra nada.
 *
 * @param string $msg Mensaje.
 * @return string
 */
function nivel_cluster_notice( $msg ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return '<div class="nivel-cluster-notice">' . esc_html( $msg ) . '</div>';
	}
	return '';
}

/**
 * Shortcode:
 * [cluster titulo="Topografía" categoria="topografia" numero="6" columnas="3" extracto="si"]
 * [cluster ids="12,45,78"]
 * [cluster etiqueta="nivelacion,taquimetria" orden="titulo"]
 *
 * @param array $atts Atributos.
 * @return string
 */
function nivel_cluster_shortcode( $atts ) {
	$a = shortcode_atts(
		array(
			'titulo'   => '',
			'categoria' => '',
			'etiqueta' => '',
			'ids'      => '',
			'hijas'    => '',
			'numero'   => 6,
			'columnas' => 3,
			'orden'    => 'fecha',
			'extracto' => 'si',
			'imagen'   => 'si',
			'estilo'   => 'cuadricula',
		),
		$atts,
		'cluster'
	);

	$orden = array(
		'fecha'       => 'date',
		'actualizado' => 'modified',
		'titulo'      => 'title',
		'aleatorio'   => 'rand',
		'menu'        => 'menu_order',
	);

	$to_ids = function ( $list, $tax ) {
		$ids = array();
		foreach ( array_filter( array_map( 'trim', explode( ',', $list ) ) ) as $item ) {
			if ( is_numeric( $item ) ) {
				$ids[] = (int) $item;
			} else {
				$term = get_term_by( 'slug', sanitize_title( $item ), $tax );
				if ( $term ) {
					$ids[] = $term->term_id;
				}
			}
		}
		return $ids;
	};

	$atts_out = array(
		'title'       => $a['titulo'],
		'number'      => $a['numero'],
		'columns'     => $a['columnas'],
		'orderby'     => isset( $orden[ $a['orden'] ] ) ? $orden[ $a['orden'] ] : 'date',
		'order'       => 'titulo' === $a['orden'] || 'menu' === $a['orden'] ? 'ASC' : 'DESC',
		'showExcerpt' => 'no' !== strtolower( $a['extracto'] ),
		'showImage'   => 'no' !== strtolower( $a['imagen'] ),
		'layout'      => 'lista' === strtolower( $a['estilo'] ) ? 'list' : 'grid',
	);

	if ( $a['ids'] ) {
		$atts_out['source'] = 'manual';
		$atts_out['posts']  = nivel_ids( $a['ids'] );
	} elseif ( $a['categoria'] ) {
		$atts_out['source']     = 'category';
		$atts_out['categories'] = $to_ids( $a['categoria'], 'category' );
	} elseif ( $a['etiqueta'] ) {
		$atts_out['source'] = 'tag';
		$atts_out['tags']   = $to_ids( $a['etiqueta'], 'post_tag' );
	} elseif ( 'si' === strtolower( $a['hijas'] ) ) {
		$atts_out['source'] = 'children';
	}

	return nivel_render_cluster( $atts_out );
}
