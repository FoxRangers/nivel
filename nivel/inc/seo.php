<?php
/**
 * SEO básico: meta description, Open Graph, schema y migas de pan.
 * Si usas Yoast SEO o Rank Math, el theme desactiva su propio SEO para no duplicar.
 *
 * @package Nivel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ¿Hay un plugin de SEO activo?
 */
function nivel_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

/**
 * Campo "Descripción SEO" en entradas y páginas.
 */
function nivel_seo_meta_box() {
	if ( nivel_seo_plugin_active() ) {
		return;
	}
	foreach ( array( 'post', 'page' ) as $type ) {
		add_meta_box( 'nivel_seo', __( 'SEO y anuncios (Nivel)', 'nivel' ), 'nivel_seo_meta_box_html', $type, 'side', 'low' );
	}
}
add_action( 'add_meta_boxes', 'nivel_seo_meta_box' );

/**
 * Anuncios en entradas: casilla también cuando hay plugin SEO.
 */
function nivel_ads_meta_box() {
	if ( ! nivel_seo_plugin_active() ) {
		return;
	}
	foreach ( array( 'post', 'page' ) as $type ) {
		add_meta_box( 'nivel_seo', __( 'Anuncios (Nivel)', 'nivel' ), 'nivel_seo_meta_box_html', $type, 'side', 'low' );
	}
}
add_action( 'add_meta_boxes', 'nivel_ads_meta_box' );

/**
 * HTML de la caja.
 *
 * @param WP_Post $post Entrada.
 */
function nivel_seo_meta_box_html( $post ) {
	wp_nonce_field( 'nivel_seo_save', 'nivel_seo_nonce' );
	if ( ! nivel_seo_plugin_active() ) {
		$desc = get_post_meta( $post->ID, '_nivel_meta_desc', true );
		echo '<p><label for="nivel_meta_desc"><strong>' . esc_html__( 'Meta descripción', 'nivel' ) . '</strong></label></p>';
		echo '<textarea id="nivel_meta_desc" name="nivel_meta_desc" rows="4" maxlength="170" style="width:100%">' . esc_textarea( $desc ) . '</textarea>';
		echo '<p class="description">' . esc_html__( '150–160 caracteres. Si la dejas vacía se usa el extracto.', 'nivel' ) . '</p>';
		$noindex = get_post_meta( $post->ID, '_nivel_noindex', true );
		echo '<p><label><input type="checkbox" name="nivel_noindex" value="1" ' . checked( $noindex, '1', false ) . '> ' . esc_html__( 'No indexar en Google', 'nivel' ) . '</label></p>';
	}
	$noads = get_post_meta( $post->ID, '_nivel_no_ads', true );
	echo '<p><label><input type="checkbox" name="nivel_no_ads" value="1" ' . checked( $noads, '1', false ) . '> ' . esc_html__( 'Sin anuncios en esta página', 'nivel' ) . '</label></p>';
}

/**
 * Guardado.
 *
 * @param int $post_id ID.
 */
function nivel_seo_save( $post_id ) {
	if ( ! isset( $_POST['nivel_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nivel_seo_nonce'] ) ), 'nivel_seo_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['nivel_meta_desc'] ) ) {
		update_post_meta( $post_id, '_nivel_meta_desc', sanitize_textarea_field( wp_unslash( $_POST['nivel_meta_desc'] ) ) );
	}
	if ( ! nivel_seo_plugin_active() ) {
		update_post_meta( $post_id, '_nivel_noindex', isset( $_POST['nivel_noindex'] ) ? '1' : '' );
	}
	update_post_meta( $post_id, '_nivel_no_ads', isset( $_POST['nivel_no_ads'] ) ? '1' : '' );
}
add_action( 'save_post', 'nivel_seo_save' );

/**
 * Descripción de la página actual.
 */
function nivel_get_description() {
	if ( is_singular() ) {
		$id   = get_queried_object_id();
		$desc = get_post_meta( $id, '_nivel_meta_desc', true );
		if ( ! $desc ) {
			$post = get_post( $id );
			if ( $post->post_excerpt ) {
				$desc = $post->post_excerpt;
			} else {
				$text = strip_shortcodes( excerpt_remove_blocks( $post->post_content ) );
				$text = preg_replace( '/<[^>]+>/', ' ', $text ); // Espacio entre párrafos.
				$desc = wp_trim_words( $text, 28, '…' );
			}
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	} else {
		$desc = get_bloginfo( 'description' );
	}
	return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
}

/**
 * Etiquetas en <head>.
 */
function nivel_seo_head() {
	if ( nivel_seo_plugin_active() ) {
		return;
	}

	$desc = nivel_get_description();
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( mb_substr( $desc, 0, 170 ) ) . '">' . "\n";
	}

	// Open Graph.
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
	echo '<meta property="og:locale" content="' . esc_attr( get_locale() ) . '">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( mb_substr( $desc, 0, 200 ) ) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	if ( is_singular() && has_post_thumbnail() ) {
		echo '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( null, 'large' ) ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}

	// Schema Article.
	if ( is_singular( 'post' ) ) {
		$post   = get_queried_object();
		$schema = array(
			'@context'         => 'https://schema.org',
			'@type'            => 'Article',
			'headline'         => get_the_title( $post ),
			'datePublished'    => get_the_date( DATE_W3C, $post ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $post ),
			'mainEntityOfPage' => get_permalink( $post ),
			'author'           => array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', $post->post_author ),
				'url'   => get_author_posts_url( $post->post_author ),
			),
			'publisher'        => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
			),
		);
		if ( $desc ) {
			$schema['description'] = mb_substr( $desc, 0, 200 );
		}
		if ( has_post_thumbnail( $post ) ) {
			$schema['image'] = get_the_post_thumbnail_url( $post, 'large' );
		}
		$logo_id = get_theme_mod( 'custom_logo' );
		if ( $logo_id ) {
			$schema['publisher']['logo'] = array(
				'@type' => 'ImageObject',
				'url'   => wp_get_attachment_image_url( $logo_id, 'full' ),
			);
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'nivel_seo_head', 1 );

/**
 * "No indexar" por entrada, usando la etiqueta robots nativa de WordPress
 * (WordPress ya marca las búsquedas como noindex por sí solo).
 *
 * @param array $robots Directivas.
 * @return array
 */
function nivel_robots( $robots ) {
	if ( ! nivel_seo_plugin_active() && is_singular() && get_post_meta( get_queried_object_id(), '_nivel_noindex', true ) ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'nivel_robots' );

/**
 * Migas de pan con schema BreadcrumbList.
 * Si Yoast o Rank Math tienen sus migas activas, se usan las del plugin.
 */
function nivel_breadcrumbs() {
	if ( ! get_theme_mod( 'nivel_breadcrumbs', true ) || is_front_page() ) {
		return;
	}

	if ( function_exists( 'rank_math_the_breadcrumbs' ) && class_exists( 'RankMath\\Helper' ) && \RankMath\Helper::is_breadcrumbs_enabled() ) {
		rank_math_the_breadcrumbs();
		return;
	}
	if ( function_exists( 'yoast_breadcrumb' ) ) {
		$opts = get_option( 'wpseo_titles' );
		if ( ! empty( $opts['breadcrumbs-enable'] ) ) {
			yoast_breadcrumb( '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Migas de pan', 'nivel' ) . '">', '</nav>' );
			return;
		}
	}

	$items   = array();
	$items[] = array( __( 'Inicio', 'nivel' ), home_url( '/' ) );

	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( $cats ) {
			$cat = $cats[0];
			foreach ( array_reverse( get_ancestors( $cat->term_id, 'category' ) ) as $anc ) {
				$items[] = array( get_cat_name( $anc ), get_category_link( $anc ) );
			}
			$items[] = array( $cat->name, get_category_link( $cat ) );
		}
		$items[] = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $anc ) {
			$items[] = array( get_the_title( $anc ), get_permalink( $anc ) );
		}
		$items[] = array( get_the_title(), '' );
	} elseif ( is_category() ) {
		$cat = get_queried_object();
		foreach ( array_reverse( get_ancestors( $cat->term_id, 'category' ) ) as $anc ) {
			$items[] = array( get_cat_name( $anc ), get_category_link( $anc ) );
		}
		$items[] = array( $cat->name, '' );
	} elseif ( is_tag() || is_tax() ) {
		$items[] = array( single_term_title( '', false ), '' );
	} elseif ( is_search() ) {
		/* translators: %s: búsqueda */
		$items[] = array( sprintf( __( 'Búsqueda: %s', 'nivel' ), get_search_query() ), '' );
	} elseif ( is_author() ) {
		$items[] = array( get_the_author_meta( 'display_name', get_queried_object_id() ), '' );
	} elseif ( is_home() ) {
		$items[] = array( single_post_title( '', false ), '' );
	} elseif ( is_archive() ) {
		$items[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	}

	$list = array();
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Migas de pan', 'nivel' ) . '"><ol>';
	foreach ( $items as $i => $item ) {
		$pos = $i + 1;
		if ( $item[1] ) {
			echo '<li><a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a></li>';
		} else {
			echo '<li aria-current="page">' . esc_html( $item[0] ) . '</li>';
		}
		$entry = array(
			'@type'    => 'ListItem',
			'position' => $pos,
			'name'     => $item[0],
		);
		if ( $item[1] ) {
			$entry['item'] = $item[1];
		}
		$list[] = $entry;
	}
	echo '</ol></nav>';

	if ( ! nivel_seo_plugin_active() ) {
		echo '<script type="application/ld+json">' . wp_json_encode(
			array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $list,
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		) . '</script>';
	}
}
