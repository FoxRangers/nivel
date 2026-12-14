<?php
/**
 * Opciones del theme en Apariencia → Personalizar.
 *
 * @package Nivel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Valores por defecto (paleta terracota inspirada en las ilustraciones de topografía).
 */
function nivel_defaults() {
	return array(
		'nivel_color_primary'   => '#b5481a',
		'nivel_color_accent'    => '#e8a77f',
		'nivel_color_text'      => '#2b2420',
		'nivel_color_bg'        => '#ffffff',
		'nivel_color_soft'      => '#faf1eb',
		'nivel_color_header'    => '#ffffff',
		'nivel_font'            => 'sans',
		'nivel_container'       => 1240,
		'nivel_content_width'   => 1200,
		'nivel_thumb_width'     => 1024,
		'nivel_text_size'       => 17,
		'nivel_radius'          => 10,
	);
}

/**
 * Obtiene una opción con su valor por defecto.
 *
 * @param string $key Clave.
 * @return mixed
 */
function nivel_mod( $key ) {
	$d = nivel_defaults();
	return get_theme_mod( $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

/**
 * Variables CSS a partir de las opciones.
 */
function nivel_custom_css_vars() {
	$sys   = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';
	$fonts = array(
		'sans'  => $sys,
		'serif' => 'Georgia, Cambria, "Times New Roman", Times, serif',
		'mixed' => $sys,
	);
	foreach ( nivel_google_fonts() as $key => $name ) {
		$fonts[ $key ] = '"' . $name . '", ' . $sys;
	}
	$font    = nivel_mod( 'nivel_font' );
	$body    = isset( $fonts[ $font ] ) ? $fonts[ $font ] : $fonts['sans'];
	$heading = 'mixed' === $font ? $fonts['serif'] : $body;

	// Ancho del editor: igual al de la entrada publicada.
	$content_w = absint( nivel_mod( 'nivel_content_width' ) );
	$editor_w  = get_theme_mod( 'nivel_sidebar_single', false ) ? min( $content_w, 860 ) : $content_w;

	$vars = array(
		'--nivel-primary'   => sanitize_hex_color( nivel_mod( 'nivel_color_primary' ) ),
		'--nivel-accent'    => sanitize_hex_color( nivel_mod( 'nivel_color_accent' ) ),
		'--nivel-text'      => sanitize_hex_color( nivel_mod( 'nivel_color_text' ) ),
		'--nivel-bg'        => sanitize_hex_color( nivel_mod( 'nivel_color_bg' ) ),
		'--nivel-soft'      => sanitize_hex_color( nivel_mod( 'nivel_color_soft' ) ),
		'--nivel-header-bg' => sanitize_hex_color( nivel_mod( 'nivel_color_header' ) ),
		'--nivel-container' => absint( nivel_mod( 'nivel_container' ) ) . 'px',
		'--nivel-radius'    => absint( nivel_mod( 'nivel_radius' ) ) . 'px',
		'--nivel-content-width' => $content_w . 'px',
		'--nivel-editor-width'  => $editor_w . 'px',
		'--nivel-thumb-width'   => absint( nivel_mod( 'nivel_thumb_width' ) ) . 'px',
		'--nivel-text-size'     => absint( nivel_mod( 'nivel_text_size' ) ) . 'px',
		'--nivel-font'      => $body,
		'--nivel-font-head' => $heading,
	);

	$css = ':root{';
	foreach ( $vars as $k => $v ) {
		if ( '' !== (string) $v ) {
			$css .= $k . ':' . $v . ';';
		}
	}
	return $css . '}';
}

/**
 * Fuentes de Google disponibles (opcionales: añaden una petición externa).
 */
function nivel_google_fonts() {
	return array(
		'ubuntu'     => 'Ubuntu',
		'opensans'   => 'Open Sans',
		'roboto'     => 'Roboto',
		'lato'       => 'Lato',
		'sourcesans' => 'Source Sans 3',
		'montserrat' => 'Montserrat',
		'poppins'    => 'Poppins',
	);
}

/**
 * URL de Google Fonts para la fuente elegida, o vacío si es del sistema.
 */
function nivel_google_font_url() {
	$fonts = nivel_google_fonts();
	$font  = nivel_mod( 'nivel_font' );
	if ( ! isset( $fonts[ $font ] ) ) {
		return '';
	}
	$family = str_replace( ' ', '+', $fonts[ $font ] );
	$weights = 'ubuntu' === $font ? 'wght@400;500;700' : 'wght@400;600;700';
	return 'https://fonts.googleapis.com/css2?family=' . $family . ':' . $weights . '&display=swap';
}

/**
 * Sanitiza listas desplegables.
 *
 * @param string               $value   Valor.
 * @param WP_Customize_Setting $setting Ajuste.
 * @return string
 */
function nivel_sanitize_select( $value, $setting ) {
	$control = $setting->manager->get_control( $setting->id );
	$choices = $control ? $control->choices : array();
	return array_key_exists( $value, $choices ) ? $value : $setting->default;
}

/**
 * Sanitiza código de anuncios: HTML completo solo para quien puede usarlo.
 *
 * @param string $value Código.
 * @return string
 */
function nivel_sanitize_code( $value ) {
	return current_user_can( 'unfiltered_html' ) ? $value : wp_kses_post( $value );
}

/**
 * Sanitiza casillas.
 *
 * @param mixed $v Valor.
 * @return bool
 */
function nivel_sanitize_bool( $v ) {
	return (bool) $v;
}

/**
 * Registro de opciones.
 *
 * @param WP_Customize_Manager $wp_customize Gestor.
 */
function nivel_customize_register( $wp_customize ) {
	$d = nivel_defaults();

	$wp_customize->add_panel(
		'nivel_panel',
		array(
			'title'    => __( 'Opciones de Nivel', 'nivel' ),
			'priority' => 30,
		)
	);

	/* ---------- Colores y tipografía ---------- */
	$wp_customize->add_section( 'nivel_design', array( 'title' => __( 'Colores y tipografía', 'nivel' ), 'panel' => 'nivel_panel' ) );

	$colors = array(
		'nivel_color_primary' => __( 'Color principal (enlaces, botones)', 'nivel' ),
		'nivel_color_accent'  => __( 'Color de acento', 'nivel' ),
		'nivel_color_text'    => __( 'Color del texto', 'nivel' ),
		'nivel_color_bg'      => __( 'Fondo de la página', 'nivel' ),
		'nivel_color_soft'    => __( 'Fondo suave (cajas, tarjetas)', 'nivel' ),
		'nivel_color_header'  => __( 'Fondo de la cabecera', 'nivel' ),
	);
	foreach ( $colors as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'default' => $d[ $id ], 'sanitize_callback' => 'sanitize_hex_color' ) );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array( 'label' => $label, 'section' => 'nivel_design' ) ) );
	}

	$wp_customize->add_setting( 'nivel_font', array( 'default' => $d['nivel_font'], 'sanitize_callback' => 'nivel_sanitize_select' ) );
	$wp_customize->add_control(
		'nivel_font',
		array(
			'label'   => __( 'Tipografía', 'nivel' ),
			'section' => 'nivel_design',
			'type'    => 'select',
			'choices' => array(
				'sans'  => __( 'Sans-serif del sistema (la más rápida)', 'nivel' ),
				'serif' => __( 'Serif clásica', 'nivel' ),
				'mixed' => __( 'Títulos serif + texto sans-serif', 'nivel' ),
			) + array_map(
				function ( $n ) {
					/* translators: %s: nombre de la fuente */
					return sprintf( __( '%s (Google Fonts)', 'nivel' ), $n );
				},
				nivel_google_fonts()
			),
		)
	);

	$wp_customize->add_setting( 'nivel_container', array( 'default' => $d['nivel_container'], 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'nivel_container',
		array(
			'label'       => __( 'Ancho máximo del sitio (px)', 'nivel' ),
			'section'     => 'nivel_design',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 900, 'max' => 1600, 'step' => 10 ),
		)
	);

	$wp_customize->add_setting( 'nivel_text_size', array( 'default' => $d['nivel_text_size'], 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'nivel_text_size',
		array(
			'label'       => __( 'Tamaño del texto (px)', 'nivel' ),
			'section'     => 'nivel_design',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 14, 'max' => 22 ),
		)
	);

	$wp_customize->add_setting( 'nivel_radius', array( 'default' => $d['nivel_radius'], 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'nivel_radius',
		array(
			'label'       => __( 'Redondeo de esquinas (px)', 'nivel' ),
			'section'     => 'nivel_design',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 0, 'max' => 24 ),
		)
	);

	/* ---------- Diseño ---------- */
	$wp_customize->add_section( 'nivel_layout', array( 'title' => __( 'Diseño y entradas', 'nivel' ), 'panel' => 'nivel_panel' ) );

	$checks = array(
		'nivel_sidebar_single'  => array( __( 'Mostrar barra lateral en entradas (desactivado = contenido ancho, como Orbital)', 'nivel' ), false ),
		'nivel_single_thumb'    => array( __( 'Mostrar imagen destacada al inicio de la entrada', 'nivel' ), true ),
		'nivel_show_author'     => array( __( 'Mostrar autor en entradas', 'nivel' ), true ),
		'nivel_header_search'   => array( __( 'Buscador en la cabecera', 'nivel' ), true ),
		'nivel_front_title'     => array( __( 'Mostrar título en la página de inicio estática', 'nivel' ), false ),
		'nivel_breadcrumbs'     => array( __( 'Mostrar migas de pan', 'nivel' ), true ),
		'nivel_related'         => array( __( 'Mostrar entradas relacionadas', 'nivel' ), true ),
		'nivel_disable_emojis'  => array( __( 'Desactivar emojis de WordPress (más velocidad)', 'nivel' ), true ),
	);
	foreach ( $checks as $id => $c ) {
		$wp_customize->add_setting( $id, array( 'default' => $c[1], 'sanitize_callback' => 'nivel_sanitize_bool' ) );
		$wp_customize->add_control( $id, array( 'label' => $c[0], 'section' => 'nivel_layout', 'type' => 'checkbox' ) );
	}

	$wp_customize->add_setting( 'nivel_content_width', array( 'default' => $d['nivel_content_width'], 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'nivel_content_width',
		array(
			'label'       => __( 'Ancho del texto en entradas y páginas (px)', 'nivel' ),
			'description' => __( 'Solo cuando no hay barra lateral. 1200 = ancho tipo Orbital · 780 = lectura cómoda.', 'nivel' ),
			'section'     => 'nivel_layout',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 680, 'max' => 1500, 'step' => 10 ),
		)
	);

	$wp_customize->add_setting( 'nivel_thumb_width', array( 'default' => $d['nivel_thumb_width'], 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'nivel_thumb_width',
		array(
			'label'       => __( 'Ancho máximo de la imagen destacada (px, centrada)', 'nivel' ),
			'section'     => 'nivel_layout',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 400, 'max' => 1500, 'step' => 10 ),
		)
	);

	$wp_customize->add_setting( 'nivel_related_title', array( 'default' => __( 'También te puede interesar', 'nivel' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'nivel_related_title', array( 'label' => __( 'Título de relacionadas', 'nivel' ), 'section' => 'nivel_layout' ) );

	$wp_customize->add_setting( 'nivel_related_number', array( 'default' => 4, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'nivel_related_number',
		array(
			'label'       => __( 'Número de relacionadas', 'nivel' ),
			'section'     => 'nivel_layout',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 2, 'max' => 12 ),
		)
	);

	$wp_customize->add_setting( 'nivel_footer_text', array( 'default' => '', 'sanitize_callback' => 'wp_kses_post' ) );
	$wp_customize->add_control( 'nivel_footer_text', array( 'label' => __( 'Texto del pie (vacío = © año + nombre)', 'nivel' ), 'section' => 'nivel_layout', 'type' => 'textarea' ) );

	/* ---------- Botones para compartir ---------- */
	$wp_customize->add_section( 'nivel_share', array( 'title' => __( 'Botones para compartir', 'nivel' ), 'panel' => 'nivel_panel' ) );

	$wp_customize->add_setting( 'nivel_share_position', array( 'default' => 'before', 'sanitize_callback' => 'sanitize_key' ) );
	$wp_customize->add_control(
		'nivel_share_position',
		array(
			'label'   => __( 'Dónde mostrarlos', 'nivel' ),
			'section' => 'nivel_share',
			'type'    => 'select',
			'choices' => array(
				'before' => __( 'Bajo la imagen destacada', 'nivel' ),
				'after'  => __( 'Al final del artículo', 'nivel' ),
				'both'   => __( 'En ambos sitios', 'nivel' ),
				'none'   => __( 'No mostrar', 'nivel' ),
			),
		)
	);

	$wp_customize->add_setting( 'nivel_share_style', array( 'default' => 'square', 'sanitize_callback' => 'sanitize_key' ) );
	$wp_customize->add_control(
		'nivel_share_style',
		array(
			'label'   => __( 'Estilo', 'nivel' ),
			'section' => 'nivel_share',
			'type'    => 'select',
			'choices' => array(
				'square' => __( 'Cuadrados de color (solo icono)', 'nivel' ),
				'label'  => __( 'Botones con icono y nombre', 'nivel' ),
			),
		)
	);

	foreach ( nivel_share_networks() as $id => $net ) {
		$wp_customize->add_setting( 'nivel_share_' . $id, array( 'default' => $net['default'], 'sanitize_callback' => 'nivel_sanitize_bool' ) );
		$wp_customize->add_control( 'nivel_share_' . $id, array( 'label' => $net['label'], 'section' => 'nivel_share', 'type' => 'checkbox' ) );
	}

	/* ---------- Anuncios ---------- */
	$wp_customize->add_section(
		'nivel_ads',
		array(
			'title'       => __( 'Anuncios', 'nivel' ),
			'panel'       => 'nivel_panel',
			'description' => __( 'Pega aquí el código de AdSense u otra red. Deja vacío para no mostrar nada.', 'nivel' ),
		)
	);

	foreach ( nivel_ad_positions() as $id => $label ) {
		$wp_customize->add_setting( 'nivel_ad_' . $id, array( 'default' => '', 'sanitize_callback' => 'nivel_sanitize_code' ) );
		$wp_customize->add_control( 'nivel_ad_' . $id, array( 'label' => $label, 'section' => 'nivel_ads', 'type' => 'textarea' ) );
	}

	$wp_customize->add_setting( 'nivel_ad_paragraph', array( 'default' => 3, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'nivel_ad_paragraph',
		array(
			'label'       => __( 'Anuncio dentro del texto: después del párrafo nº', 'nivel' ),
			'section'     => 'nivel_ads',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 1, 'max' => 20 ),
		)
	);

	$wp_customize->add_setting( 'nivel_ads_hide_logged', array( 'default' => false, 'sanitize_callback' => 'nivel_sanitize_bool' ) );
	$wp_customize->add_control( 'nivel_ads_hide_logged', array( 'label' => __( 'Ocultar anuncios a usuarios conectados', 'nivel' ), 'section' => 'nivel_ads', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'nivel_head_code', array( 'default' => '', 'sanitize_callback' => 'nivel_sanitize_code' ) );
	$wp_customize->add_control(
		'nivel_head_code',
		array(
			'label'       => __( 'Código en <head> (Analytics, verificación AdSense…)', 'nivel' ),
			'section'     => 'nivel_ads',
			'type'        => 'textarea',
		)
	);
}
add_action( 'customize_register', 'nivel_customize_register' );
