<?php
/**
 * Entradas relacionadas.
 *
 * @package Nivel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Muestra entradas relacionadas por etiquetas y categorías.
 */
function nivel_related_posts() {
	if ( ! get_theme_mod( 'nivel_related', true ) || ! is_singular( 'post' ) ) {
		return;
	}

	$post_id = get_the_ID();
	$number  = max( 2, absint( get_theme_mod( 'nivel_related_number', 4 ) ) );
	$found   = array();

	// 1º etiquetas (más precisas), 2º categorías.
	$tax_sets = array(
		'post_tag' => wp_get_post_terms( $post_id, 'post_tag', array( 'fields' => 'ids' ) ),
		'category' => wp_get_post_terms( $post_id, 'category', array( 'fields' => 'ids' ) ),
	);

	foreach ( $tax_sets as $tax => $terms ) {
		if ( count( $found ) >= $number || empty( $terms ) || is_wp_error( $terms ) ) {
			continue;
		}
		$q = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => $number - count( $found ),
				'post__not_in'        => array_merge( array( $post_id ), $found ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'fields'              => 'ids',
				'tax_query'           => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy' => $tax,
						'terms'    => $terms,
					),
				),
			)
		);
		$found = array_merge( $found, $q->posts );
	}

	if ( empty( $found ) ) {
		return;
	}

	echo nivel_render_cluster( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		array(
			'title'          => get_theme_mod( 'nivel_related_title', __( 'También te puede interesar', 'nivel' ) ),
			'source'         => 'manual',
			'posts'          => $found,
			'number'         => $number,
			'columns'        => min( 4, $number ),
			'showExcerpt'    => false,
			'className'      => 'nivel-related',
			'excludeCurrent' => false,
		)
	);
}
