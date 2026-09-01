<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue child theme styles.
 */
function potencia_astra_child_enqueue_styles() {
	wp_enqueue_style(
		'astra-child-style',
		get_stylesheet_uri(),
		array( 'astra-theme-css' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'potencia_astra_child_enqueue_styles', 20 );

/**
 * Enqueue page-specific assets for /recursos.
 */
function potencia_enqueue_downloads_assets() {
	if ( ! is_page( 'recursos' ) ) {
		return;
	}

	$theme_uri = get_stylesheet_directory_uri();
	$theme_dir = get_stylesheet_directory();

	$css_file = $theme_dir . '/assets/downloads/css/downloads.css';
	$js_file  = $theme_dir . '/assets/downloads/js/downloads-page.js';

	if ( file_exists( $css_file ) ) {
		wp_enqueue_style(
			'potencia-downloads-css',
			$theme_uri . '/assets/downloads/css/downloads.css',
			array( 'astra-child-style' ),
			filemtime( $css_file )
		);

		wp_add_inline_style(
			'potencia-downloads-css',
			'
			body .downloads-page .downloads-chip.is-active,
			body .downloads-page .downloads-chip[aria-pressed="true"],
			body .downloads-page .downloads-chip[aria-selected="true"] {
				color: #f8f3ea !important;
			}

			body .downloads-page .downloads-chip.is-active span,
			body .downloads-page .downloads-chip.is-active strong,
			body .downloads-page .downloads-chip.is-active small,
			body .downloads-page .downloads-chip[aria-pressed="true"] span,
			body .downloads-page .downloads-chip[aria-selected="true"] span {
				color: #f8f3ea !important;
			}
			'
		);
	}

	if ( file_exists( $js_file ) ) {
		wp_enqueue_script(
			'potencia-downloads-page',
			$theme_uri . '/assets/downloads/js/downloads-page.js',
			array(),
			filemtime( $js_file ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'potencia_enqueue_downloads_assets', 30 );

/**
 * Optional: optimize post slugs by removing common stopwords.
 * Disabled by default.
 */
function potencia_optimize_slug( $slug, $post_ID, $post_status, $post_type ) {
	if ( 'post' !== $post_type || ! $slug ) {
		return $slug;
	}

	$stop_words = array(
		'de', 'la', 'el', 'en', 'y', 'a', 'los', 'las', 'del', 'para',
		'con', 'por', 'que', 'es', 'un', 'una', 'al', 'como', 'mas',
		'entre', 'su', 'sus', 'le', 'les', 'lo', 'se', 'no', 'ya', 'o',
		'pero', 'sin', 'este', 'esta', 'esto', 'todo', 'cada', 'muy',
		'si', 'te', 'tu', 'me', 'mi', 'nos', 'os',
	);

	$words    = explode( '-', $slug );
	$words    = array_filter(
		$words,
		function ( $word ) use ( $stop_words ) {
			return ! in_array( $word, $stop_words, true );
		}
	);
	$new_slug = implode( '-', $words );
	$new_slug = substr( $new_slug, 0, 60 );

	return $new_slug ? $new_slug : $slug;
}
// add_filter( 'wp_unique_post_slug', 'potencia_optimize_slug', 10, 4 );

/**
 * Determine if current request is a legal page where the highlighted CTA can be hidden.
 */
function potencia_is_legal_page_context() {
	return is_page(
		array(
			'aviso-legal',
			'politica-privacida',
			'politica-de-privacidad',
			'politica-privacidad',
			'politica-de-cookies',
			'politica-cookies',
			'cookies',
			'terminos-y-condiciones',
			'condiciones-generales',
		)
	);
}

/**
 * Add body classes for contextual styling.
 * Keeps compatibility with any CSS you already use to hide the highlighted CTA.
 */
function potencia_add_body_flags( $classes ) {
	if ( is_page( 'diagnostico-personalizado' ) || potencia_is_legal_page_context() ) {
		$classes[] = 'pte-hide-highlighted-header-cta';
	}

	return $classes;
}
add_filter( 'body_class', 'potencia_add_body_flags' );