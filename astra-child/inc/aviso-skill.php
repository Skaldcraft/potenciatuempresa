<?php
/**
 * Aviso reutilizable en dos niveles para las skills.
 *
 * Nivel 1 (fijo, junto a la plantilla de cada skill):
 *   [potencia_aviso_skill]
 *
 * Nivel 2 (opcional, una frase específica de la skill):
 *   [potencia_aviso_skill aviso="Si la reseña menciona a una persona, no copies su nombre."]
 *   [potencia_aviso_skill aviso="Evita nombres de pacientes y motivos de consulta en el recordatorio."]
 *
 * La redacción fija y el enlace a las normas viven solo en este archivo:
 * cambiarlos aquí actualiza el aviso en todas las skills a la vez.
 */

if (!defined('ABSPATH')) {
    exit;
}

/** Texto fijo del nivel 1, sin el enlace a las normas. */
const POTENCIA_AVISO_SKILL_TEXTO = 'Antes de usar: no incluyas datos de pacientes ni información clínica, y revisa siempre el resultado.';

/** Destino del enlace «Normas de uso» del nivel 1. */
const POTENCIA_AVISO_SKILL_NORMAS_URL = 'https://potenciatuempresa.com/skills/normas-de-uso/';

/**
 * Renderiza el aviso de la skill.
 *
 * @param array|string $atts Atributos del shortcode. «aviso» es la frase
 *                           específica opcional del nivel 2 (texto plano).
 * @return string HTML del aviso.
 */
function potencia_aviso_skill_shortcode($atts) {
    $atts = shortcode_atts(
        array('aviso' => ''),
        $atts,
        'potencia_aviso_skill'
    );

    $especifico = trim(sanitize_text_field($atts['aviso']));
    if ('' !== $especifico && !preg_match('/[.!?…]$/u', $especifico)) {
        $especifico .= '.';
    }

    $texto = POTENCIA_AVISO_SKILL_TEXTO;
    $corte = strpos($texto, ':');
    $etiqueta = false !== $corte ? substr($texto, 0, $corte + 1) : '';
    $resto = false !== $corte ? trim(substr($texto, $corte + 1)) : $texto;

    $html = '<p class="ce-skills-aviso" role="note">';
    $html .= '<svg class="ce-skills-aviso__icono" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>';
    $html .= '<span class="ce-skills-aviso__texto">';
    if ('' !== $etiqueta) {
        $html .= '<strong>' . esc_html($etiqueta) . '</strong> ';
    }
    $html .= esc_html($resto);
    if ('' !== $especifico) {
        $html .= ' <span class="ce-skills-aviso__especifico">' . esc_html($especifico) . '</span>';
    }
    $html .= ' <a class="ce-skills-aviso__enlace" href="' . esc_url(POTENCIA_AVISO_SKILL_NORMAS_URL) . '">Normas de uso</a>';
    $html .= '</span></p>';

    return $html;
}
add_shortcode('potencia_aviso_skill', 'potencia_aviso_skill_shortcode');


/**
 * Las páginas de skill son un único widget HTML de Elementor, que no
 * ejecuta shortcodes: se procesa solo este aviso dentro de ese widget,
 * para poder colocarlo junto a la plantilla dentro del bloque ce-*.
 *
 * @param string $content Contenido renderizado del widget.
 * @param object $widget  Widget de Elementor.
 * @return string
 */
function potencia_aviso_skill_en_elementor($content, $widget) {
    if (!is_object($widget) || 'html' !== $widget->get_name() || false === strpos($content, '[potencia_aviso_skill')) {
        return $content;
    }

    $resultado = preg_replace_callback(
        '/\[potencia_aviso_skill(?:\s+aviso=(?:"([^"]*)"|\'([^\']*)\'))?\s*\]/',
        function ($coincidencia) {
            $aviso = isset($coincidencia[1]) && '' !== $coincidencia[1]
                ? $coincidencia[1]
                : (isset($coincidencia[2]) ? $coincidencia[2] : '');
            return potencia_aviso_skill_shortcode(
                array('aviso' => html_entity_decode($aviso, ENT_QUOTES, 'UTF-8'))
            );
        },
        $content
    );

    return null !== $resultado ? $resultado : $content;
}
add_filter('elementor/widget/render_content', 'potencia_aviso_skill_en_elementor', 10, 2);
