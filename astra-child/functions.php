<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function potencia_astra_child_enqueue_styles() {
	wp_enqueue_style(
		'astra-child-style',
		get_stylesheet_uri(),
		array( 'astra-theme-css' ),
		wp_get_theme()->get( 'Version' )
	);
}
// add_action( 'wp_enqueue_scripts', 'potencia_astra_child_enqueue_styles', 20 );

function potencia_enqueue_downloads_assets() {
	if ( is_page( 'recursos' ) ) {
		$theme_uri = get_stylesheet_directory_uri();
		$theme_dir = get_stylesheet_directory();

		wp_enqueue_style(
			'potencia-downloads-css',
			$theme_uri . '/assets/downloads/css/downloads.css',
			array( 'astra-child-style' ),
			filemtime( $theme_dir . '/assets/downloads/css/downloads.css' )
		);

		wp_enqueue_script(
			'potencia-downloads-page',
			$theme_uri . '/assets/downloads/js/downloads-page.js',
			array(),
			filemtime( $theme_dir . '/assets/downloads/js/downloads-page.js' ),
			true
		);

		// Inline critical overrides — defeat any theme/plugin !important on dark chips.
		wp_add_inline_style( 'potencia-downloads-css', '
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
		' );
	}
}
// add_action( 'wp_enqueue_scripts', 'potencia_enqueue_downloads_assets', 30 );

function potencia_optimize_slug( $slug, $post_ID, $post_status, $post_type ) {
	if ( $post_type !== 'post' || ! $slug ) {
		return $slug;
	}

	$stop_words = [
		'de', 'la', 'el', 'en', 'y', 'a', 'los', 'las', 'del', 'para',
		'con', 'por', 'que', 'es', 'un', 'una', 'al', 'como', 'mas',
		'entre', 'su', 'sus', 'le', 'les', 'lo', 'se', 'no', 'ya',
		'o', 'pero', 'sin', 'este', 'esta', 'esto', 'todo', 'cada',
		'muy', 'si', 'te', 'tu', 'me', 'mi', 'nos', 'os',
	];

	$words = explode( '-', $slug );
	$words = array_filter( $words, function( $w ) use ( $stop_words ) {
		return ! in_array( $w, $stop_words, true );
	} );

	$new_slug = implode( '-', $words );
	$new_slug = substr( $new_slug, 0, 60 );

	return $new_slug ?: $slug;
}
// add_filter( 'wp_unique_post_slug', 'potencia_optimize_slug', 10, 4 );