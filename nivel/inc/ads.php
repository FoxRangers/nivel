<?php
/**
 * Espacios para anuncios.
 *
 * @package Nivel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Posiciones disponibles.
 */
function nivel_ad_positions() {
	return array(
		'header'         => __( 'Bajo la cabecera', 'nivel' ),
		'before_content' => __( 'Antes del contenido de la entrada', 'nivel' ),
		'in_content'     => __( 'Dentro del contenido (tras el párrafo indicado)', 'nivel' ),
		'after_content'  => __( 'Después del contenido de la entrada', 'nivel' ),
		'sidebar'        => __( 'Final de la barra lateral', 'nivel' ),
	);
}

/**
 * ¿Se deben mostrar anuncios?
 */
function nivel_ads_enabled() {
	if ( is_admin() || is_feed() || is_404() ) {
		return false;
	}
	if ( get_theme_mod( 'nivel_ads_hide_logged', false ) && is_user_logged_in() ) {
		return false;
	}
	if ( is_singular() && get_post_meta( get_the_ID(), '_nivel_no_ads', true ) ) {
		return false;
	}
	return true;
}

/**
 * Imprime un anuncio.
 *
 * @param string $position Posición.
 */
function nivel_ad( $position ) {
	echo nivel_get_ad( $position ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- código de anuncios guardado por un administrador.
}

/**
 * Devuelve el HTML de un anuncio.
 *
 * @param string $position Posición.
 * @return string
 */
function nivel_get_ad( $position ) {
	if ( ! nivel_ads_enabled() ) {
		return '';
	}
	$code = get_theme_mod( 'nivel_ad_' . $position, '' );
	if ( '' === trim( (string) $code ) ) {
		return '';
	}
	return '<div class="nivel-ad nivel-ad--' . esc_attr( $position ) . '">' . $code . '</div>';
}

/**
 * Anuncio dentro del contenido, después del párrafo N.
 *
 * @param string $content Contenido.
 * @return string
 */
function nivel_insert_in_content_ad( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$ad = nivel_get_ad( 'in_content' );
	if ( '' === $ad ) {
		return $content;
	}
	$n     = max( 1, absint( get_theme_mod( 'nivel_ad_paragraph', 3 ) ) );
	$parts = explode( '</p>', $content );
	if ( count( $parts ) <= $n ) {
		return $content;
	}
	$out  = '';
	$last = count( $parts ) - 1;
	foreach ( $parts as $i => $part ) {
		$out .= $part;
		if ( $i < $last ) {
			$out .= '</p>';
			if ( $i + 1 === $n ) {
				$out .= $ad;
			}
		}
	}
	return $out;
}
add_filter( 'the_content', 'nivel_insert_in_content_ad', 20 );

/**
 * Código personalizado en <head>.
 */
function nivel_head_code() {
	$code = get_theme_mod( 'nivel_head_code', '' );
	if ( $code ) {
		echo $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'wp_head', 'nivel_head_code', 99 );
