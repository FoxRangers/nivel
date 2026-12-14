<?php
/**
 * Botones para compartir en redes sociales (sin scripts externos).
 *
 * @package Nivel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Redes disponibles.
 *
 * @return array
 */
function nivel_share_networks() {
	return array(
		'facebook' => array(
			'label'   => 'Facebook',
			'default' => true,
			'url'     => 'https://www.facebook.com/sharer/sharer.php?u=%1$s',
			'icon'    => '<path d="M13.5 21v-8.2h2.8l.4-3.2h-3.2V7.5c0-.9.3-1.6 1.6-1.6h1.7V3.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.3v3.2h2.8V21h3.4z"/>',
		),
		'twitter'  => array(
			'label'   => 'X (Twitter)',
			'default' => true,
			'url'     => 'https://twitter.com/intent/tweet?url=%1$s&text=%2$s',
			'icon'    => '<path d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.2-8.3L1.8 3h6.4l4.4 5.8L17.8 3zm-1.1 16.2h1.7L7.4 4.7H5.6l11.1 14.5z"/>',
		),
		'linkedin' => array(
			'label'   => 'LinkedIn',
			'default' => true,
			'url'     => 'https://www.linkedin.com/sharing/share-offsite/?url=%1$s',
			'icon'    => '<path d="M6.9 8.6H3.4V20h3.5V8.6zM5.2 3.2a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM20.6 13.7c0-3.1-.7-5.4-4.3-5.4-1.7 0-2.9.9-3.4 1.8h-.1V8.6H9.5V20H13v-5.6c0-1.5.3-2.9 2.1-2.9 1.8 0 1.8 1.7 1.8 3V20h3.6v-6.3z"/>',
		),
		'whatsapp' => array(
			'label'   => 'WhatsApp',
			'default' => true,
			'url'     => 'https://api.whatsapp.com/send?text=%2$s%%20%1$s',
			'icon'    => '<path d="M12 2.2A9.8 9.8 0 0 0 3.6 17l-1.4 4.9 5-1.3A9.8 9.8 0 1 0 12 2.2zm0 17.9c-1.5 0-3-.4-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3a8.1 8.1 0 1 1 6.9 3.7zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.6 6.6 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.1-.7.3-.2.3-.9.9-.9 2.2s1 2.6 1.1 2.7c.1.2 1.9 2.9 4.6 4 1.7.7 2.4.8 3.2.7.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/>',
		),
		'telegram' => array(
			'label'   => 'Telegram',
			'default' => false,
			'url'     => 'https://t.me/share/url?url=%1$s&text=%2$s',
			'icon'    => '<path d="M21.4 4.3 18.3 19c-.2 1-.8 1.3-1.7.8l-4.6-3.4-2.2 2.1c-.2.2-.5.5-1 .5l.3-4.7 8.6-7.8c.4-.3-.1-.5-.6-.2L6.5 13 2 11.6c-1-.3-1-1 .2-1.5l17.7-6.8c.8-.3 1.6.2 1.5 1z"/>',
		),
		'email'    => array(
			'label'   => __( 'Correo electrónico', 'nivel' ),
			'default' => false,
			'url'     => 'mailto:?subject=%2$s&body=%1$s',
			'icon'    => '<path d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm1 2.4V17h16V7.4l-8 5.3-8-5.3zM5.2 7l6.8 4.5L18.8 7H5.2z"/>',
		),
	);
}

/**
 * Imprime los botones.
 *
 * @param string $where 'top' (bajo la imagen) o 'bottom' (final del artículo).
 */
function nivel_share_buttons( $where = 'top' ) {
	if ( ! is_singular( 'post' ) ) {
		return;
	}
	$position = get_theme_mod( 'nivel_share_position', 'before' );
	if ( 'none' === $position ) {
		return;
	}
	if ( 'top' === $where && ! in_array( $position, array( 'before', 'both' ), true ) ) {
		return;
	}
	if ( 'bottom' === $where && ! in_array( $position, array( 'after', 'both' ), true ) ) {
		return;
	}

	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( html_entity_decode( wp_strip_all_tags( get_the_title() ), ENT_QUOTES, 'UTF-8' ) );
	$style = 'label' === get_theme_mod( 'nivel_share_style', 'square' ) ? 'label' : 'square';

	$items = '';
	foreach ( nivel_share_networks() as $id => $net ) {
		if ( ! get_theme_mod( 'nivel_share_' . $id, $net['default'] ) ) {
			continue;
		}
		$href   = sprintf( $net['url'], $url, $title );
		$target = 'email' === $id ? '' : ' target="_blank" rel="noopener nofollow"';
		$items .= sprintf(
			'<a class="nivel-share__btn nivel-share__btn--%1$s" href="%2$s"%3$s aria-label="%4$s"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" fill="currentColor">%5$s</svg>%6$s</a>',
			esc_attr( $id ),
			esc_url( $href, array( 'https', 'mailto' ) ),
			$target,
			/* translators: %s: red social */
			esc_attr( sprintf( __( 'Compartir en %s', 'nivel' ), $net['label'] ) ),
			$net['icon'],
			'label' === $style ? '<span>' . esc_html( $net['label'] ) . '</span>' : ''
		);
	}

	if ( '' === $items ) {
		return;
	}

	printf(
		'<div class="nivel-share nivel-share--%1$s nivel-share--%2$s">%3$s</div>',
		esc_attr( $style ),
		esc_attr( $where ),
		$items // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado arriba.
	);
}
