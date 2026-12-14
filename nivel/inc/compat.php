<?php
/**
 * Compatibilidad con clústeres antiguos.
 *
 * Al cambiar de theme, los bloques de clúster del theme anterior dejan de estar
 * registrados y no mostrarían nada. Este filtro intenta leer sus atributos
 * (IDs de entradas, categorías o etiquetas) y mostrarlos con el clúster de Nivel,
 * para que las entradas antiguas sigan funcionando mientras las vas actualizando.
 *
 * @package Nivel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Extrae enteros de un valor (array de números, array de objetos con id/value, o cadena "1,2,3").
 *
 * @param mixed $value Valor.
 * @return int[]
 */
function nivel_compat_extract_ids( $value ) {
	$ids = array();
	if ( is_numeric( $value ) ) {
		$ids[] = (int) $value;
	} elseif ( is_string( $value ) && preg_match( '/^\s*\d+(\s*,\s*\d+)*\s*$/', $value ) ) {
		$ids = array_map( 'intval', explode( ',', $value ) );
	} elseif ( is_array( $value ) ) {
		foreach ( $value as $item ) {
			if ( is_numeric( $item ) ) {
				$ids[] = (int) $item;
			} elseif ( is_array( $item ) ) {
				foreach ( array( 'id', 'ID', 'value', 'postId', 'post_id' ) as $k ) {
					if ( isset( $item[ $k ] ) && is_numeric( $item[ $k ] ) ) {
						$ids[] = (int) $item[ $k ];
						break;
					}
				}
			}
		}
	}
	return array_values( array_filter( $ids ) );
}

/**
 * Renderiza bloques de clúster de otros themes que ya no están registrados.
 *
 * @param string|null $pre   Contenido previo.
 * @param array       $block Bloque parseado.
 * @return string|null
 */
function nivel_compat_legacy_cluster( $pre, $block ) {
	if ( null !== $pre || empty( $block['blockName'] ) ) {
		return $pre;
	}
	$name = $block['blockName'];
	if ( 'nivel/cluster' === $name || false === stripos( $name, 'cluster' ) ) {
		return $pre;
	}
	if ( WP_Block_Type_Registry::get_instance()->is_registered( $name ) ) {
		return $pre;
	}

	$attrs = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
	$out   = array(
		'categories' => array(),
		'tags'       => array(),
		'posts'      => array(),
	);

	foreach ( $attrs as $key => $value ) {
		$k   = strtolower( $key );
		$ids = nivel_compat_extract_ids( $value );
		if ( empty( $ids ) || in_array( $k, array( 'number', 'columns', 'cols', 'limit', 'count', 'posts_per_page', 'perpage' ), true ) ) {
			continue;
		}
		if ( false !== strpos( $k, 'cat' ) ) {
			$out['categories'] = array_merge( $out['categories'], $ids );
		} elseif ( false !== strpos( $k, 'tag' ) ) {
			$out['tags'] = array_merge( $out['tags'], $ids );
		} elseif ( preg_match( '/post|entr|item|id|select|page|article/', $k ) ) {
			$out['posts'] = array_merge( $out['posts'], $ids );
		}
	}

	$number = 6;
	foreach ( array( 'number', 'limit', 'count', 'posts_per_page', 'perPage' ) as $k ) {
		if ( isset( $attrs[ $k ] ) && is_numeric( $attrs[ $k ] ) ) {
			$number = (int) $attrs[ $k ];
			break;
		}
	}
	$columns = 3;
	foreach ( array( 'columns', 'cols' ) as $k ) {
		if ( isset( $attrs[ $k ] ) && is_numeric( $attrs[ $k ] ) ) {
			$columns = (int) $attrs[ $k ];
			break;
		}
	}
	$title = '';
	foreach ( array( 'title', 'titulo', 'heading' ) as $k ) {
		if ( ! empty( $attrs[ $k ] ) && is_string( $attrs[ $k ] ) ) {
			$title = $attrs[ $k ];
			break;
		}
	}

	$args = array(
		'title'   => $title,
		'number'  => $number,
		'columns' => $columns,
	);

	if ( $out['posts'] ) {
		$args['source'] = 'manual';
		$args['posts']  = array_unique( $out['posts'] );
	} elseif ( $out['categories'] ) {
		$args['source']     = 'category';
		$args['categories'] = array_unique( $out['categories'] );
	} elseif ( $out['tags'] ) {
		$args['source'] = 'tag';
		$args['tags']   = array_unique( $out['tags'] );
	} else {
		// No se reconoce el formato: se deja que WordPress muestre lo guardado.
		return $pre;
	}

	return nivel_render_cluster( $args );
}
add_filter( 'pre_render_block', 'nivel_compat_legacy_cluster', 10, 2 );
