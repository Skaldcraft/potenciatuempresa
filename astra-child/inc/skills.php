<?php
/**
 * Registro único de skills y tarjetas del catálogo /skills/.
 *
 * Fuente única de datos: cada skill se da de alta una sola vez en
 * potencia_skills_registro() y su tarjeta (y el chip de su categoría)
 * aparece sola en el catálogo mediante el shortcode
 * [potencia_skills_tarjetas]. El hero de la página de la skill debe usar
 * el mismo título y la misma descripción corta del registro.
 *
 * estado: 'activa' (publicada y visible en el catálogo) o
 * 'en revisión' (registrada pero todavía no se muestra).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Categorías del catálogo, en el orden en que se muestran:
 * id (ancla del chip) => nombre visible.
 */
function potencia_skills_categorias() {
    return array(
        'comunicacion' => 'Comunicación',
        'captacion'    => 'Captación',
        'atencion'     => 'Atención y agenda',
        'analisis-y-mejora' => 'Análisis y mejora',
    );
}

/**
 * Registro único de skills: slug de la página hija de /skills/ => datos.
 * Los textos son los que ya mostraban las tarjetas del catálogo.
 */
function potencia_skills_registro() {
    return array(
        'explica-tu-especialidad' => array(
            'slug'        => 'explica-tu-especialidad',
            'titulo'      => 'Explica tu especialidad',
            'descripcion' => 'Convierte lo que haces en un mensaje claro, creíble y fácil de entender.',
            'categoria'   => 'comunicacion',
            'para_quien'  => 'Profesionales y negocios locales que sienten que su web o sus redes no transmiten bien su valor.',
            'beneficios'  => array(
                'Mensaje principal: a quién ayudas y por qué contactarte',
                'Versiones para web, Google, Instagram y WhatsApp',
                'Llamada a la acción sencilla e información que falta',
            ),
            'estado'      => 'activa',
        ),
        'responde-mensajes' => array(
            'slug'        => 'responde-mensajes',
            'titulo'      => 'Responde mensajes rápido y con criterio',
            'descripcion' => 'Respuestas profesionales y cercanas a los mensajes que recibes por WhatsApp, email o redes.',
            'categoria'   => 'comunicacion',
            'para_quien'  => 'Quien recibe consultas y no sabe cómo contestar sin sonar frío ni improvisado.',
            'beneficios'  => array(
                'Borrador en tu tono, en versión breve y detallada',
                'Propuesta de siguiente paso: agendar, llamar o ampliar',
                'Aviso si falta información para responder bien',
            ),
            'estado'      => 'activa',
        ),
        'ficha-de-google' => array(
            'slug'        => 'ficha-de-google',
            'titulo'      => 'Tu ficha de Google, a punto',
            'descripcion' => 'Redacta o mejora la descripción, los servicios y las publicaciones de tu perfil de Google Business.',
            'categoria'   => 'captacion',
            'para_quien'  => 'Negocios locales que quieren que los encuentren cerca.',
            'beneficios'  => array(
                'Descripción clara con tu zona y tus servicios',
                'Lista de servicios bien redactada',
                'Ideas de publicaciones para tu ficha',
            ),
            'estado'      => 'activa',
        ),
        'servicio-que-convence' => array( 'slug' => 'servicio-que-convence', 			'titulo' => 'Página de servicio que convence', 			'descripcion' => 'Recibes el esquema por bloques, los textos principales y las preguntas frecuentes propuestas para una página que explique tu servicio y facilite el contacto, a partir de los datos que aportes.', 			'categoria' => 'captacion', 			'para_quien' => 'Clínicas, centros y consultas que quieren explicar un servicio sin exagerarlo.', 			'beneficios' => array( 				'Esquema por bloques con los textos principales', 				'Preguntas frecuentes propuestas a partir de tus datos', 				'Lista de datos que faltan por confirmar', 			), 			'estado' => 'activa', 		), 		'recordatorios-de-cita' => array(
            'slug'        => 'recordatorios-de-cita',
            'titulo'      => 'Recordatorios de cita que se leen',
            'descripcion' => 'Mensajes de confirmación, recordatorio y reprogramación claros y amables.',
            'categoria'   => 'atencion',
            'para_quien'  => 'Consultas y centros con huecos por olvidos o cancelaciones.',
            'beneficios'  => array(
                'Plantillas para WhatsApp, SMS o email',
                'Mensaje para cubrir un hueco de última hora',
                'Versión para tu lista de espera',
            ),
            'estado'      => 'activa',
        ),
        'detecta-tareas-repetidas' => array(
            'slug' => 'detecta-tareas-repetidas',
            'titulo' => 'Detecta tus tareas repetidas',
            'descripcion' => 'Revisa cómo se va tu tiempo y señala qué tareas puedes simplificar o automatizar',
            'categoria' => 'analisis-y-mejora',
            'para_quien' => 'Profesionales con la agenda llena y poco tiempo para gestión',
            'beneficios' => array(
                'Mapa de tus tareas repetidas',
                'Priorización por tiempo ahorrado y esfuerzo',
                'Un primer paso concreto para empezar',
                ),
            'estado' => 'en revisión',
            ),
    );
}

/**
 * Skills activas agrupadas por categoría, en el orden del registro de
 * categorías. Una categoría nueva en una skill se añade al final con su
 * propio id como nombre visible hasta darla de alta arriba.
 */
function potencia_skills_por_categoria() {
    $categorias = potencia_skills_categorias();
    $grupos     = array();

    foreach ( potencia_skills_registro() as $skill ) {
        if ( 'activa' !== $skill['estado'] ) {
            continue;
        }
        $categoria = $skill['categoria'];
        if ( ! isset( $grupos[ $categoria ] ) ) {
            $grupos[ $categoria ] = array(
                'nombre' => isset( $categorias[ $categoria ] ) ? $categorias[ $categoria ] : $categoria,
                'skills' => array(),
            );
        }
        $grupos[ $categoria ]['skills'][] = $skill;
    }

    $ordenados = array();
    foreach ( array_keys( $categorias ) as $categoria ) {
        if ( isset( $grupos[ $categoria ] ) ) {
            $ordenados[ $categoria ] = $grupos[ $categoria ];
            unset( $grupos[ $categoria ] );
        }
    }

    return array_merge( $ordenados, $grupos );
}

/**
 * Chips de categoría del catálogo: un chip por categoría con skills
 * activas, enlazando al ancla de su bloque de tarjetas.
 */
function potencia_skills_chips_html() {
    $html = '<nav class="ce-skills-nav" aria-label="Tipos de skills">' . "\n";
    $html .= '<span class="ce-label ce-label--indigo">Tipos de skills</span>' . "\n";
    $html .= '<div class="ce-chips">' . "\n";
    foreach ( potencia_skills_por_categoria() as $id => $grupo ) {
        $html .= '<a href="#' . esc_attr( $id ) . '" class="ce-chip">' . esc_html( $grupo['nombre'] ) . '</a>' . "\n";
    }
    $html .= '</div>' . "\n";
    $html .= '</nav>';

    return $html;
}

/**
 * Tarjetas del catálogo agrupadas por categoría, con el mismo aspecto
 * (clases ce-*) que tenían escritas a mano en el widget HTML.
 */
function potencia_skills_tarjetas_html() {
    $html = '';

    foreach ( potencia_skills_por_categoria() as $id => $grupo ) {
        $html .= '<div class="ce-skill-category" id="' . esc_attr( $id ) . '">' . "\n";
        $html .= '<span class="ce-label ce-label--indigo">' . esc_html( $grupo['nombre'] ) . '</span>' . "\n";
        $html .= '<div class="ce-skills-list">' . "\n";

        foreach ( $grupo['skills'] as $skill ) {
            $html .= '<article class="ce-card ce-skill">' . "\n";
            $html .= '<div class="ce-skill-main">' . "\n";
            $html .= '<h3>' . esc_html( $skill['titulo'] ) . '</h3>' . "\n";
            $html .= '<p>' . esc_html( $skill['descripcion'] ) . '</p>' . "\n";
            $html .= '<p class="ce-small ce-skill-who"><strong>Para quién:</strong> ' . esc_html( $skill['para_quien'] ) . '</p>' . "\n";
            $html .= '<ul class="ce-list ce-list--check">' . "\n";
            foreach ( $skill['beneficios'] as $beneficio ) {
                $html .= '<li>' . esc_html( $beneficio ) . '</li>' . "\n";
            }
            $html .= '</ul>' . "\n";
            $html .= '</div>' . "\n";
            $html .= '<div class="ce-skill-foot">' . "\n";
            $html .= '<a class="ce-btn ce-btn--secondary" href="' . esc_url( home_url( '/skills/' . $skill['slug'] . '/' ) ) . '">Probar skill</a>' . "\n";
            $html .= '<span class="ce-tag ce-skill-price">Gratis</span>' . "\n";
            $html .= '</div>' . "\n";
            $html .= '</article>' . "\n";
        }

        $html .= '</div>' . "\n";
        $html .= '</div>' . "\n";
    }

    return $html;
}

/**
 * Shortcode [potencia_skills_tarjetas]: por defecto renderiza los bloques
 * de tarjetas por categoría; con parte="chips" renderiza la navegación
 * de chips de categoría que va en la intro del catálogo.
 */
function potencia_skills_tarjetas_shortcode( $atts ) {
    $atts = shortcode_atts( array( 'parte' => 'tarjetas' ), $atts, 'potencia_skills_tarjetas' );

    if ( 'chips' === $atts['parte'] ) {
        return potencia_skills_chips_html();
    }

    return potencia_skills_tarjetas_html();
}
add_shortcode( 'potencia_skills_tarjetas', 'potencia_skills_tarjetas_shortcode' );

/**
 * Elementor no ejecuta shortcodes dentro del widget HTML, así que se
 * procesa solo este shortcode (igual que el aviso en aviso-skill.php),
 * sin activar do_shortcode para el resto del contenido del widget.
 */
add_filter( 'elementor/widget/render_content', function ( $content, $widget ) {
    if ( 'html' !== $widget->get_name() || false === strpos( $content, '[potencia_skills_tarjetas' ) ) {
        return $content;
    }

    return preg_replace_callback(
        '/\[potencia_skills_tarjetas(?:\s+parte="(chips|tarjetas)")?\s*\]/',
        function ( $coincidencia ) {
            $parte = isset( $coincidencia[1] ) && '' !== $coincidencia[1] ? $coincidencia[1] : 'tarjetas';
            return potencia_skills_tarjetas_shortcode( array( 'parte' => $parte ) );
        },
        $content
    );
}, 10, 2 );
