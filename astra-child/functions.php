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

/**
 * Determine if current request is a legal page where the header CTA must be hidden.
 */
function potencia_is_legal_page_context() {
	return is_page( [
		'aviso-legal',
		'politica-privacida',
		'politica-de-privacidad',
		'politica-privacidad',
		'politica-de-cookies',
		'politica-cookies',
		'cookies',
		'terminos-y-condiciones',
		'condiciones-generales',
	] );
}

/**
 * Add body flag to hide the highlighted header CTA where needed.
 */
function potencia_add_body_flags( $classes ) {
	if ( is_page( 'diagnostico-personalizado' ) || potencia_is_legal_page_context() ) {
		$classes[] = 'pte-hide-highlighted-header-cta';
	}

	return $classes;
}
add_filter( 'body_class', 'potencia_add_body_flags' );

/**
 * Rename legacy menu item title globally.
 */
function potencia_rename_menu_diagnostico_item( $title, $menu_item, $args, $depth ) {
	$normalized = remove_accents( wp_strip_all_tags( (string) $title ) );
	$normalized = strtolower( trim( preg_replace( '/\s+/', ' ', $normalized ) ) );

	if ( $normalized === 'diagnostico expres' ) {
		return 'Test de eficiencia';
	}

	return $title;
}
add_filter( 'nav_menu_item_title', 'potencia_rename_menu_diagnostico_item', 10, 4 );

/**
 * Ensure legacy menu item points to the updated Test de eficiencia URL.
 */
function potencia_update_menu_diagnostico_href( $atts, $menu_item, $args, $depth ) {
	$title = isset( $menu_item->title ) ? (string) $menu_item->title : '';
	$normalized = strtolower( trim( preg_replace( '/\s+/', ' ', remove_accents( wp_strip_all_tags( $title ) ) ) ) );

	if ( $normalized === 'diagnostico expres' || $normalized === 'test de eficiencia' ) {
		$atts['href'] = 'https://potenciatuempresa.com/test-eficiencia';
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'potencia_update_menu_diagnostico_href', 10, 4 );

/**
 * Normalize labels to compare accents/case consistently.
 */
function potencia_normalize_label( $value ) {
	$normalized = remove_accents( wp_strip_all_tags( (string) $value ) );
	$normalized = strtolower( trim( preg_replace( '/\s+/', ' ', $normalized ) ) );

	return $normalized;
}

/**
 * Replace anchor href and preserve existing classes/attributes.
 */
function potencia_replace_anchor_href( $anchor_html, $new_href ) {
	if ( strpos( $anchor_html, 'href=' ) !== false ) {
		return preg_replace( '/href=("|\')[^"\']*("|\')/i', 'href="' . esc_url( $new_href ) . '"', $anchor_html, 1 );
	}

	return preg_replace( '/<a\b/i', '<a href="' . esc_url( $new_href ) . '"', $anchor_html, 1 );
}

/**
 * Server-side content fixes for specific pages.
 */
function potencia_filter_page_content( $content ) {
	if ( is_admin() || ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$apply_soluciones_fix = is_page( [ 'soluciones-ia', 'sector-salud-soluciones-ia' ] );
	$apply_camino_fix     = is_page( [ 'tu-camino-ia', 'contacto' ] );

	if ( ! $apply_soluciones_fix && ! $apply_camino_fix ) {
		return $content;
	}

	$content = preg_replace_callback(
		'/<a\b[^>]*>.*?<\/a>/is',
		function ( $matches ) {
			$anchor_html = $matches[0];
			$text_only   = trim( wp_strip_all_tags( $anchor_html ) );
			$normalized  = potencia_normalize_label( $text_only );

			if ( $normalized === 'diagnostico expres' ) {
				$anchor_html = preg_replace( '/>(.*?)<\/a>/is', '>Test de eficiencia</a>', $anchor_html, 1 );
				$anchor_html = potencia_replace_anchor_href( $anchor_html, 'https://potenciatuempresa.com/test-eficiencia' );
			}

			if ( $normalized === 'reservar cita' || $normalized === 'concertar cita' ) {
				$anchor_html = potencia_replace_anchor_href( $anchor_html, 'https://potenciatuempresa.com/diagnostico-personalizado' );
			}

			return $anchor_html;
		},
		$content
	);

	if ( $apply_camino_fix ) {
		$content = preg_replace(
			'/<section\b[^>]*>[\s\S]*?Empieza\s+a\s+transformar\s+tu\s+cl[ií]nica[\s\S]*?<\/section>/iu',
			'',
			$content,
			1
		);

		$content = preg_replace(
			'/<div\b[^>]*class=("|\')[^"\']*(wp-block-group|elementor-section|uagb-section__wrap)[^"\']*("|\')[^>]*>[\s\S]*?Empieza\s+a\s+transformar\s+tu\s+cl[ií]nica[\s\S]*?<\/div>/iu',
			'',
			$content,
			1
		);
	}

	return $content;
}
add_filter( 'the_content', 'potencia_filter_page_content', 99 );

/**
 * Start output buffering to update the highlighted Astra header CTA server-side.
 */
function potencia_start_output_buffer_for_header_cta() {
	if ( is_admin() || wp_doing_ajax() || is_feed() || is_robots() || is_trackback() ) {
		return;
	}

	ob_start( 'potencia_filter_final_html_output' );
}
add_action( 'template_redirect', 'potencia_start_output_buffer_for_header_cta', 0 );

/**
 * Update or remove highlighted header CTA depending on current page context.
 */
function potencia_filter_final_html_output( $html ) {
	$header_button_pattern = '/<div\b[^>]*class=("|\')[^"\']*ast-header-button-1[^"\']*("|\')[^>]*>[\s\S]*?<\/div>/i';

	if ( is_page( 'diagnostico-personalizado' ) || potencia_is_legal_page_context() ) {
		return preg_replace( $header_button_pattern, '', $html );
	}

	return preg_replace_callback(
		$header_button_pattern,
		function ( $matches ) {
			$block = $matches[0];

			$block = preg_replace_callback(
				'/<a\b[^>]*>.*?<\/a>/is',
				function ( $anchor_matches ) {
					$anchor = $anchor_matches[0];
					$anchor = potencia_replace_anchor_href( $anchor, 'https://potenciatuempresa.com/diagnostico-personalizado' );
					$anchor = preg_replace( '/>(.*?)<\/a>/is', '>Diagnóstico personalizado</a>', $anchor, 1 );

					return $anchor;
				},
				$block,
				1
			);

			return $block;
		},
		$html,
		1
	);
}