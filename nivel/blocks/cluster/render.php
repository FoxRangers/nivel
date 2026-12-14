<?php
/**
 * Render del bloque Clúster.
 *
 * @package Nivel
 *
 * @var array $attributes Atributos del bloque.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo nivel_render_cluster( array_merge( (array) $attributes, array( '_is_block' => true ) ) );// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
