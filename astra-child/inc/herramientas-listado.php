<?php
/**
 * Listado de herramientas generado desde el registro (inc/herramientas.php).
 *
 * Uso:
 *   [potencia_herramientas]            -> todas las activas (página /herramientas/)
 *   [potencia_herramientas limite="3"] -> las 3 más recientes (home)
 *
 * Solo muestra herramientas con 'estado' => 'activa'. Orden: 'fecha' (Y-m-d) descendente.
 * Marcado con las clases .ia-grid / .ia-card (CSS compartido en style.css).
 *
 * @package Astra Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Iconos disponibles (clave => contenido interno del SVG).
 */
function potencia_herramientas_iconos() {
	return array(
		'calendario' => '<path d="M7 2v2H5a2 2 0 0 0-2 2v2h18V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7zm13 8H4v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10z"/>',
		'marketing'  => '<path d="M3 3v18h18V3H3zm16 16H5V5h14v14zM7 7h10v2H7V7zm0 4h7v2H7v-2zm0 4h5v2H7v-2z"/>',
		'educacion'  => '<path d="M12 2 1 8l11 6 9-4.91V15h2V8L12 2z"/><path d="M7 11.2V15c0 2.2 2.9 4 5 4s5-1.8 5-4v-3.8l-5 2.7-5-2.7z"/><circle cx="22" cy="17" r="1"/><path d="M21.5 14h1v3h-1z"/>',
		'pedidos'    => '<path d="M12 2 3 6.5V17.5L12 22l9-4.5V6.5L12 2zm0 2.2 6.1 3.1L12 10.4 5.9 7.3 12 4.2zM5 8.9l6 3v7.5l-6-3V8.9zm8 10.5v-7.5l6-3v7.5l-6 3z"/><path d="M11 10.8h2v8.4h-2z"/>',
	);
}

function potencia_herramientas_shortcode( $atts ) {
	$atts  = shortcode_atts( array( 'limite' => 0 ), $atts, 'potencia_herramientas' );
	$tools = array();

	foreach ( potencia_herramientas_registry() as $tool ) {
		if ( 'activa' === ( $tool['estado'] ?? '' ) ) {
			$tools[] = $tool;
		}
	}

	usort(
		$tools,
		function ( $a, $b ) {
			return strcmp( $b['fecha'] ?? '', $a['fecha'] ?? '' );
		}
	);

	$limite = (int) $atts['limite'];
	if ( $limite > 0 ) {
		$tools = array_slice( $tools, 0, $limite );
	}

	if ( empty( $tools ) ) {
		return '';
	}

	$iconos = potencia_herramientas_iconos();
	$html   = '<div class="ia-grid">';

	foreach ( $tools as $tool ) {
		// Enlace de la tarjeta: 'card_url' si existe; si no, la landing interna; si no, la app.
		$url = $tool['card_url'] ?? '';
		if ( '' === $url && ! empty( $tool['landing'] ) ) {
			$url = home_url( $tool['landing'] );
		}
		if ( '' === $url ) {
			$url = $tool['app'] ?? '';
		}

		$icono  = $iconos[ $tool['icono'] ?? '' ] ?? '';
		$titulo = $tool['titulo'] ?? $tool['nombre'] ?? '';

		$html .= '<div class="ia-card"><div>';
		if ( $icono ) {
			$html .= '<svg class="ia-icon" viewBox="0 0 24 24" fill="#2235dd" aria-hidden="true">' . $icono . '</svg>';
		}
		$html .= '<h3>' . esc_html( $titulo ) . '</h3>';
		$html .= '<p>' . esc_html( $tool['resumen'] ?? '' ) . '</p></div>';
		$html .= '<a href="' . esc_url( $url ) . '">Ver utilidad →</a></div>';
	}

	return $html . '</div>';
}
add_shortcode( 'potencia_herramientas', 'potencia_herramientas_shortcode' );
