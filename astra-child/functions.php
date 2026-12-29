<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/inc/herramientas.php';
require_once get_stylesheet_directory() . '/inc/aviso-skill.php';
require_once get_stylesheet_directory() . '/inc/herramientas-listado.php';
require_once get_stylesheet_directory() . '/inc/skills.php';

/**
 * Enqueue child theme styles.
 */
function potencia_astra_child_enqueue_styles() {
	$style_file    = get_stylesheet_directory() . '/style.css';
	$style_version = file_exists( $style_file )
		? filemtime( $style_file )
		: wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'astra-child-style',
		get_stylesheet_uri(),
		array( 'astra-theme-css' ),
		$style_version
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

add_action( 'wp_enqueue_scripts', function () {
	$path = get_stylesheet_directory() . '/assets/potencia-ce.css';
	wp_enqueue_style(
	'potencia-ce',
	get_stylesheet_directory_uri() . '/assets/potencia-ce.css',
	array( 'astra-child-style' ),
	file_exists( $path )
		? filemtime( $path )
		: wp_get_theme()->get( 'Version' )
);
}, 20 );
add_action( 'wp_enqueue_scripts', function () {
	$js = get_stylesheet_directory() . '/assets/potencia-ce.js';
	wp_enqueue_script( 'potencia-ce', get_stylesheet_directory_uri() . '/assets/potencia-ce.js', array(), file_exists( $js ) ? filemtime( $js ) : null, true );
}, 20 );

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

	$legal_pages = array(
		'aviso-legal',
		'politica-de-privacidad',
		'politica-de-cookies',
		'condiciones-de-contratacion',
	);

	return is_page( $legal_pages );
}
/**
 * Add body classes for contextual styling.
 * Keeps compatibility with any CSS you already use to hide the highlighted CTA.
 */
function potencia_add_body_flags( $classes ) {
	if ( potencia_is_legal_page_context() ) {
		$classes[] = 'pte-hide-highlighted-header-cta';
	}

	return $classes;
}
add_filter( 'body_class', 'potencia_add_body_flags' );

/**
 * Google Analytics 4 measurement ID.
 */
if ( ! defined( 'POTENCIA_GA4_ID' ) ) {
	define( 'POTENCIA_GA4_ID', 'G-827BG0HQ7Z' );
}

/**
 * Add the Google Search Console verification meta tag.
 *
 * The same token is already published as a DNS TXT record. Keep the HTML
 * tag as an additional verification method for the property.
 */
function potencia_google_site_verification() {
	$token = 'zHIRZxGPstl8xL0dESJ_Z5J2fSFXWYCXAvfKulQTZgk';
	echo '<meta name="google-site-verification" content="' . esc_attr( $token ) . '" />' . "\n";
}
add_action( 'wp_head', 'potencia_google_site_verification', 1 );

/**
 * Avoid a trailing separator when WordPress has no site name configured.
 *
 * Once the site name is set in Settings > General this filter stops
 * changing the title.
 */
function potencia_fix_empty_site_name_title( $title ) {
	if ( '' !== trim( (string) get_bloginfo( 'name' ) ) ) {
		return $title;
	}

	$trimmed = preg_replace( '/\s*[-–—|]\s*$/u', '', (string) $title );

	if ( null !== $trimmed ) {
		$title = $trimmed;
	}

	if ( $title && false !== stripos( $title, 'Potencia tu empresa' ) ) {
		return $title;
	}

	return $title ? $title . ' | Potencia tu empresa' : 'Potencia tu empresa';
}
add_filter( 'wpseo_title', 'potencia_fix_empty_site_name_title', 20 );
add_filter( 'wpseo_opengraph_title', 'potencia_fix_empty_site_name_title', 20 );
add_filter( 'wpseo_twitter_title', 'potencia_fix_empty_site_name_title', 20 );
add_filter( 'pre_get_document_title', 'potencia_fix_empty_site_name_title', 20 );

/**
 * Hand-written titles and meta descriptions for the priority landing pages.
 *
 * These pages already rank for real queries but have an empty description, so
 * Google writes its own snippet and the click-through rate stays at zero. A
 * description gives Google a better snippet to show under the page.
 */
function potencia_seo_overrides() {
	return array(
		'test-eficiencia'               => array(
			'title' => 'Test de eficiencia para tu consulta | Potencia tu empresa',
			'desc'  => 'Haz el test de eficiencia gratuito y descubre en 2 minutos qué tareas de tu consulta puedes automatizar para ganar tiempo.',
		),
		'creador-utm'                   => array(
			'title' => 'Creador de UTM gratis para tus campañas | Potencia tu empresa',
			'desc'  => 'Genera UTMs correctas en segundos con este creador gratuito. Etiqueta tus campañas y descubre de dónde llegan tus pacientes.',
		),
		'automatizacion-administrativa' => array(
			'title' => 'Automatización de procesos administrativos',
			'desc'  => 'Cómo automatizar los procesos administrativos de tu consulta: citas, recordatorios y documentación, sin perder el trato humano.',
		),
		'everpost'                      => array(
			'title' => 'EverPost: contenidos para tu negocio de salud',
			'desc'  => 'EverPost organiza tus ideas y prepara contenidos para tu negocio de salud con fuentes confirmadas y revisión humana.',
		),
		'asesoria-acompanamiento-ia'    => array(
			'title' => 'Asesoría y acompañamiento en IA | Potencia tu empresa',
			'desc'  => 'Te acompaño a implantar la IA en tu consulta paso a paso, sin tecnicismos y sin parar tu actividad. Empieza con un diagnóstico.',
		),
		'retencion-pacientes-ia'         => array(
			'title' => 'Retención de pacientes con IA | Potencia tu empresa',
			'desc'  => 'Cómo usar la IA para que tus pacientes vuelvan: seguimiento, mensajes personalizados y más recurrencia sin perder el trato humano.',
		),
		'documentacion-clinica-automatizada' => array(
			'title' => 'Documentación clínica automatizada | Potencia tu empresa',
			'desc'  => 'Transcribe, resume y organiza tus notas clínicas con IA para dedicar menos tiempo a la documentación y más a tus pacientes.',
		),
		'happyschedule'                 => array(
			'title' => 'HappySchedule: agenda y lista de espera | Potencia tu empresa',
			'desc'  => 'Organiza tus citas y gestiona tu lista de espera con HappySchedule. Consulta las opciones de prueba y los planes disponibles para empezar.',
		),
		'education-hub'                 => array(
			'title' => 'Education Hub: gestión para academias y formadores en salud | Potencia tu empresa',
			'desc'  => 'Alumnos, cursos, cobros, horarios y salas en una sola plataforma, pensada para academias y formadores en salud. Prueba gratis 14 días, sin tarjeta.',
		),
		'contacto'                      => array(
			'title' => 'Contacto y cita previa | Potencia tu empresa',
			'desc'  => 'Cuéntame tu situación y te propongo el siguiente paso para aplicar IA en tu consulta. También puedes reservar una llamada de 15 minutos.',
		),
		'skills'                        => array(
			'title' => 'Skills de IA para tu consulta | Potencia tu empresa',
			'desc'  => 'Guías prácticas para aplicar IA en tu consulta: explica tu especialidad, mejora tu ficha de Google o prepara recordatorios de cita.',
		),
		'ficha-de-google'               => array(
			'title' => 'Mejora tu ficha de Google | Potencia tu empresa',
			'desc'  => 'Guía práctica para completar y optimizar tu ficha de Google Business y aparecer mejor en las búsquedas locales de tu zona.',
		),
		'recordatorios-de-cita'         => array(
			'title' => 'Recordatorios de cita que se leen | Potencia tu empresa',
			'desc'  => 'Aprende a escribir recordatorios de cita claros y útiles que reduzcan ausencias y mejoren la experiencia de tus pacientes.',
		),
		'responde-mensajes'             => array(
			'title' => 'Responde mensajes rápido y con criterio | Potencia tu empresa',
			'desc'  => 'Plantilla para responder mensajes de pacientes con rapidez y criterio, sin perder tu tono ni prometer de más.',
		),
		'normas-de-uso'                 => array(
			'title' => 'Normas de uso de las skills | Potencia tu empresa',
			'desc'  => 'Normas de uso de las skills de Potencia tu empresa: qué puedes hacer con las plantillas y qué precauciones tomar con datos de pacientes.',
		),
		'explica-tu-especialidad'       => array(
			'title' => 'Explica tu especialidad | Potencia tu empresa',
			'desc'  => 'Guía para explicar tu especialidad de forma clara y cercana, sin tecnicismos, y atraer a los pacientes adecuados.',
		),
		'aviso-legal'                   => array(
			'desc' => 'Información legal del titular de potenciatuempresa.com: datos identificativos, condiciones de uso y responsabilidades.',
		),
		'politica-de-cookies'           => array(
			'desc' => 'Qué cookies usa potenciatuempresa.com, para qué sirven y cómo puedes aceptarlas, rechazarlas o cambiar tu consentimiento.',
		),
		'condiciones-de-contratacion'   => array(
			'desc' => 'Condiciones de contratación de los servicios y utilidades de Potencia tu empresa: alcance, precios, pagos y cancelación.',
		),
		'politica-de-privacidad'        => array(
			'desc' => 'Cómo tratamos tus datos personales en potenciatuempresa.com: finalidad, base legal, conservación y tus derechos.',
		),
	);
}

/**
 * Titles and descriptions for the category archives.
 *
 * Yoast fallback titles end in "Archives" (in English) and the descriptions
 * are empty, so Google has to invent the snippet.
 */
function potencia_seo_category_overrides() {
	return array(
		'mas-ingresos-estables-retencion-y-estrategia-ia' => array(
			'title' => 'Más ingresos y retención con IA | Potencia tu empresa',
			'desc'  => 'Contenidos sobre retención de pacientes y estrategia con IA para conseguir ingresos más estables en tu consulta.',
		),
		'mas-pacientes-captacion-y-marketing'             => array(
			'title' => 'Más pacientes: captación y marketing | Potencia tu empresa',
			'desc'  => 'Ideas y tácticas de captación y marketing para atraer más pacientes a tu consulta o centro de salud.',
		),
		'mas-tiempo-automatizacion-y-agenda'              => array(
			'title' => 'Más tiempo: automatización y agenda | Potencia tu empresa',
			'desc'  => 'Automatización y gestión de agenda para recuperar tiempo en tu consulta: citas, recordatorios y tareas administrativas.',
		),
	);
}

/**
 * Slug of the category being rendered, or an empty string.
 */
function potencia_seo_current_category_slug() {
	if ( ! is_category() ) {
		return '';
	}

	$term = get_queried_object();

	return $term instanceof WP_Term ? (string) $term->slug : '';
}

/**
 * Slug of the singular page being rendered, used to look up the overrides.
 */
function potencia_seo_current_slug() {
	if ( ! is_singular() ) {
		return '';
	}

	$id = get_queried_object_id();

	return $id ? (string) get_post_field( 'post_name', $id ) : '';
}

/**
 * ¿Yoast ya define este campo ('title'|'desc') para la vista actual?
 * Si es así, el mapa del tema no debe pisarlo: Yoast manda y el mapa
 * queda solo como respaldo sin título/descripción en Yoast.
 */
function potencia_yoast_defines( $field ) {
	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		if ( ! $post_id ) {
			return false;
		}
		$meta_keys = 'title' === $field
			? array( '_yoast_wpseo_title' )
			: array( '_yoast_wpseo_metadesc', '_yoast_wpseo_opengraph-description' );
		foreach ( $meta_keys as $meta_key ) {
			if ( '' !== trim( (string) get_post_meta( $post_id, $meta_key, true ) ) ) {
				return true;
			}
		}
		return false;
	}
	if ( is_category() ) {
		$term = get_queried_object();
		if ( $term && isset( $term->term_id ) ) {
			$taxonomy_meta = get_option( 'wpseo_taxonomy_meta' );
			$term_meta     = isset( $taxonomy_meta['category'][ $term->term_id ] ) ? $taxonomy_meta['category'][ $term->term_id ] : array();
			$term_key      = 'title' === $field ? 'wpseo_title' : 'wpseo_desc';
			return isset( $term_meta[ $term_key ] ) && '' !== trim( (string) $term_meta[ $term_key ] );
		}
	}
	return false;
}

/** Yoast manda si ya define el campo; el mapa es solo respaldo. */
function potencia_seo_override_title( $title ) {
	if ( potencia_yoast_defines( 'title' ) ) {
		return $title;
	}
	$category_overrides = potencia_seo_category_overrides();
	$category_slug      = potencia_seo_current_category_slug();

	if ( '' !== $category_slug && isset( $category_overrides[ $category_slug ]['title'] ) ) {
		return $category_overrides[ $category_slug ]['title'];
	}

	$overrides = potencia_seo_overrides();
	$slug      = potencia_seo_current_slug();

	if ( '' !== $slug && isset( $overrides[ $slug ]['title'] ) ) {
		return $overrides[ $slug ]['title'];
	}

	return $title;
}
add_filter( 'wpseo_title', 'potencia_seo_override_title', 25 );

function potencia_seo_override_description( $description ) {
	if ( potencia_yoast_defines( 'desc' ) ) {
		return $description;
	}
	$category_overrides = potencia_seo_category_overrides();
	$category_slug      = potencia_seo_current_category_slug();

	if ( '' !== $category_slug && isset( $category_overrides[ $category_slug ]['desc'] ) ) {
		return $category_overrides[ $category_slug ]['desc'];
	}

	$overrides = potencia_seo_overrides();
	$slug      = potencia_seo_current_slug();

	if ( '' !== $slug && isset( $overrides[ $slug ]['desc'] ) ) {
		return $overrides[ $slug ]['desc'];
	}

	return $description;
}
add_filter( 'wpseo_metadesc', 'potencia_seo_override_description', 25 );
add_filter( 'wpseo_opengraph_desc', 'potencia_seo_override_description', 25 );

/**
 * Interruptor de publicación de la página de recursos.
 *
 * Mientras sea false, /recursos/ queda en noindex, fuera del sitemap y
 * muestra un aviso de "en construcción". Cuando el contenido real esté
 * listo, define POTENCIA_RECURSOS_PUBLICADO como true en wp-config.php
 * (o cambia el valor por defecto aquí) para publicarla sin más cambios.
 */
if ( ! defined( 'POTENCIA_RECURSOS_PUBLICADO' ) ) {
	define( 'POTENCIA_RECURSOS_PUBLICADO', false );
}

/**
 * Indica si la página de recursos ya puede indexarse y mostrarse completa.
 */
function potencia_recursos_publicado() {
	return (bool) POTENCIA_RECURSOS_PUBLICADO;
}

/**
 * Keep thin archives and unfinished pages out of the index.
 *
 * Tags and the author archive only add one-post pages on this site. The
 * test completion page is a thank-you page. The resources page stays out
 * of the index until its real content is published.
 */
function potencia_noindex_thin_archives( $robots ) {
	if ( is_tag() || is_author() || is_page( 'test-completado' ) ) {
		return 'noindex, follow';
	}

	if ( is_page( 'recursos' ) && ! potencia_recursos_publicado() ) {
		return 'noindex, follow';
	}

	// Categorías con una sola entrada: se quedan fuera hasta que crezcan.
	if ( is_category() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term && (int) $term->count < 2 ) {
			return 'noindex, follow';
		}
	}

	return $robots;
}
add_filter( 'wpseo_robots', 'potencia_noindex_thin_archives', 20 );

/**
 * Keep RSS/Atom feeds out of the index.
 *
 * Feeds are duplicated content and are not useful landing pages. A header
 * works for every feed format without depending on the theme output.
 */
function potencia_noindex_feeds() {
	if ( is_feed() ) {
		header( 'X-Robots-Tag: noindex, follow', true );
	}
}
add_action( 'template_redirect', 'potencia_noindex_feeds', 1 );

/**
 * Elimina el script de emojis de WordPress.
 *
 * Ya no se usa en el contenido y añadía una petición extra que Googlebot
 * rastreaba en cada versión (wp-emoji-release.min.js?ver=...).
 */
function potencia_disable_wp_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
	add_filter(
		'tiny_mce_plugins',
		function ( $plugins ) {
			return is_array( $plugins ) ? array_diff( $plugins, array( 'wpemoji' ) ) : $plugins;
		}
	);
}
add_action( 'init', 'potencia_disable_wp_emoji' );

/**
 * Send the noindex header for the resources page while it is unfinished.
 *
 * The meta tag already covers HTML, but the header keeps the same rule if
 * a cache layer or a crawler reads the response before rendering it.
 */
function potencia_send_recursos_noindex_header() {
	if ( is_page( 'recursos' ) && ! potencia_recursos_publicado() ) {
		header( 'X-Robots-Tag: noindex, follow', true );
	}
}
add_action( 'send_headers', 'potencia_send_recursos_noindex_header' );

/**
 * Remove tag and author archives from the Yoast sitemap.
 */
function potencia_exclude_tags_from_sitemap( $exclude, $taxonomy ) {
	if ( 'post_tag' === $taxonomy ) {
		return true;
	}

	return $exclude;
}
add_filter( 'wpseo_sitemap_exclude_taxonomy', 'potencia_exclude_tags_from_sitemap', 10, 2 );
add_filter( 'wpseo_sitemap_exclude_author', '__return_empty_array' );

/**
 * Keep the test completion page and the unpublished resources page out of
 * the sitemap.
 */
function potencia_exclude_test_page_from_sitemap( $ids ) {
	$slugs = array( 'test-completado' );

	if ( ! potencia_recursos_publicado() ) {
		$slugs[] = 'recursos';
	}

	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( $slug );

		if ( $page instanceof WP_Post ) {
			$ids[] = (int) $page->ID;
		}
	}

	return $ids;
}
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', 'potencia_exclude_test_page_from_sitemap' );

/**
 * Keep categories with fewer than two posts out of the XML sitemap.
 *
 * The rule reads the live term count, so a category re-enters the sitemap
 * automatically as soon as it reaches two published posts.
 */
function potencia_exclude_thin_categories_from_sitemap( $url, $type, $term ) {
	if ( 'term' === $type && $term instanceof WP_Term && 'category' === $term->taxonomy && (int) $term->count < 2 ) {
		return false;
	}

	return $url;
}
add_filter( 'wpseo_sitemap_entry', 'potencia_exclude_thin_categories_from_sitemap', 10, 3 );

/**
 * Set Consent Mode v2 defaults and keep them in sync with CookieAlert.
 *
 * This runs before the analytics placeholder is activated, so Google tags
 * never use analytics or advertising storage without consent.
 */
function potencia_consent_mode_defaults() {
	?>
	<script>
	window.dataLayer = window.dataLayer || [];
	window.gtag = window.gtag || function () { window.dataLayer.push(arguments); };
	gtag('consent', 'default', {
		ad_storage: 'denied',
		ad_user_data: 'denied',
		ad_personalization: 'denied',
		analytics_storage: 'denied',
		functionality_storage: 'granted',
		personalization_storage: 'denied',
		security_storage: 'granted',
		wait_for_update: 500
	});
	(function () {
		function readConsent() {
			try {
				var match = document.cookie.match(/(?:^|;\s*)cookiealert_consent=([^;]+)/);
				return match ? JSON.parse(decodeURIComponent(match[1])) : null;
			} catch (e) {
				return null;
			}
		}
		function updateConsent(state) {
			if (!state || typeof state.analytics !== 'boolean') { return; }
			var analytics = state.analytics === true ? 'granted' : 'denied';
			var marketing = state.marketing === true ? 'granted' : 'denied';
			gtag('consent', 'update', {
				analytics_storage: analytics,
				ad_storage: marketing,
				ad_user_data: marketing,
				ad_personalization: marketing,
				personalization_storage: marketing
			});
		}
		updateConsent(readConsent());
		window.addEventListener('cookiealert:updated', function (event) {
			updateConsent(event && event.detail ? event.detail : null);
		});
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'potencia_consent_mode_defaults', 2 );

/**
 * Add guarded tracking scripts to the head.
 *
 * Site Kit first-party mode may already load gtag.js from /04z5/. In that
 * case we only send the consent-gated config command and avoid a second
 * gtag.js download. The external loader remains as a fallback.
 */
function potencia_cookiealert_head_scripts() {
	$ga4_id = defined( 'POTENCIA_GA4_ID' ) ? POTENCIA_GA4_ID : 'G-827BG0HQ7Z';
	?>
	<script type="text/plain" data-cookiealert-category="analytics">
	(function () {
		var id = <?php echo wp_json_encode( $ga4_id ); ?>;

		function readConsent() {
			try {
				var match = document.cookie.match(/(?:^|;\s*)cookiealert_consent=([^;]+)/);
				return match ? JSON.parse(decodeURIComponent(match[1])) : null;
			} catch (e) {
				return null;
			}
		}

		function alreadyConfigured() {
			try {
				return (window.dataLayer || []).some(function (entry) {
					return entry && entry[0] === 'config' && entry[1] === id;
				});
			} catch (e) {
				return false;
			}
		}

		function configure() {
			if (alreadyConfigured()) { return; }
			var state = readConsent();
			if (!state || state.analytics !== true) { return; }
			var marketing = state.marketing === true;
			gtag('consent', 'update', {
				analytics_storage: 'granted',
				ad_storage: marketing ? 'granted' : 'denied',
				ad_user_data: marketing ? 'granted' : 'denied',
				ad_personalization: marketing ? 'granted' : 'denied',
				personalization_storage: marketing ? 'granted' : 'denied'
			});
			gtag('config', id, {
				allow_google_signals: marketing,
				allow_ad_personalization_signals: marketing
			});
		}

		var fallbackRequested = false;

		function loadFallback() {
			if (window.google_tag_manager) {
				configure();
				return;
			}
			if (fallbackRequested) { return; }
			fallbackRequested = true;
			var script = document.createElement('script');
			script.async = true;
			script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
			script.onload = function () {
				gtag('js', new Date());
				configure();
			};
			(document.head || document.body).appendChild(script);
		}

		if (window.google_tag_manager) {
			configure();
			return;
		}

		var siteKitTag = document.querySelector('script[src*="/04z5/"]')
			|| (Array.isArray(window.google_tags_first_party) && window.google_tags_first_party.indexOf(id) !== -1);

		if (siteKitTag) {
			// The Site Kit container is asynchronous. Give it a few seconds
			// to register before falling back to a second gtag.js download.
			var siteKitWaits = 0;
			(function waitForSiteKit() {
				if (window.google_tag_manager) {
					configure();
					return;
				}
				if (siteKitWaits++ < 20) {
					window.setTimeout(waitForSiteKit, 250);
					return;
				}
				loadFallback();
			})();
			return;
		}

		loadFallback();
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'potencia_cookiealert_head_scripts' );

/**
 * Send GA4 conversion events for contact, booking and tools usage.
 *
 * The form submission uses the GA4 recommended event `generate_lead`.
 * Phone, WhatsApp, email and contact-form clicks use `contact` with a
 * `method` parameter. Additional funnel events track form start, booking
 * start and tool usage start.
 * Events are only pushed once analytics consent has been granted.
 */
function potencia_ga4_event_tracking_footer() {
	?>
	<script>
	(function () {
		'use strict';

		function readConsent() {
			try {
				var match = document.cookie.match(/(?:^|;\s*)cookiealert_consent=([^;]+)/);
				return match ? JSON.parse(decodeURIComponent(match[1])) : null;
			} catch (e) {
				return null;
			}
		}

		function analyticsAllowed() {
			var state = readConsent();
			return !!(state && state.analytics === true);
		}

		function track(name, params) {
			if (!analyticsAllowed()) { return; }
			if (typeof window.gtag === 'function') {
				window.gtag('event', name, params || {});
				return;
			}
			window.dataLayer = window.dataLayer || [];
			var payload = params || {};
			payload.event = name;
			window.dataLayer.push(payload);
		}

		function currentPage() {
			return window.location && window.location.pathname ? window.location.pathname : '';
		}

		function parsePath(href) {
			try {
				return new URL(href, window.location.origin).pathname || '';
			} catch (e) {
				return '';
			}
		}

		function parseHash(href) {
			try {
				return new URL(href, window.location.origin).hash || '';
			} catch (e) {
				return '';
			}
		}

		function readToolFromPath(pathname) {
			var match = pathname.match(/^\/herramientas\/([^/]+)\/?$/i);
			return match && match[1] ? match[1].toLowerCase() : '';
		}

		function isContactFormLink(pathname, hash) {
			var isContactPage = /^\/contacto\/?$/i.test(pathname);
			return isContactPage && /^#contactar$/i.test(hash || '');
		}

		// Clicks on phone, WhatsApp, email, booking and contact-form links.
		document.addEventListener('click', function (event) {
			var target = event.target;
			if (!target || !target.closest) { return; }
			var link = target.closest('a[href]');
			if (!link) { return; }

			var href = link.getAttribute('href') || '';
			var method = '';
			var pathname = parsePath(href);
			var hash = parseHash(href);
			var tool = readToolFromPath(pathname);

			if (/^tel:/i.test(href)) {
				method = 'phone';
			} else if (/^mailto:/i.test(href)) {
				method = 'email';
			} else if (/(?:wa\.me|whatsapp\.com|whatsapp:\/\/)/i.test(href)) {
				method = 'whatsapp';
			} else if (/cal\.com/i.test(href)) {
				method = 'booking';
			} else if (/\/cdn-cgi\/l\/email-protection/i.test(href)) {
				// Cloudflare rewrites mailto: links to this obfuscated URL.
				method = 'email';
			} else if (isContactFormLink(pathname, hash)) {
				method = 'form';
			}

			if (method) {
				track('contact', { method: method, page: currentPage() });
				if (method === 'booking') {
					track('booking_start', { page: currentPage() });
				}
			}

			if (tool) {
				track('tool_start', { tool: tool, page: currentPage() });
			}
		}, true);

		var genericLeadFired = false;

		function bindFormStart(form) {
			if (!form || form.getAttribute('data-potencia-form-start-bound') === '1') {
				return;
			}

			form.setAttribute('data-potencia-form-start-bound', '1');

			var fireStart = function () {
				if (form.getAttribute('data-potencia-form-start-fired') === '1') {
					return;
				}
				form.setAttribute('data-potencia-form-start-fired', '1');
				track('contact_form_start', { page: currentPage() });
			};

			form.addEventListener('focusin', fireStart, true);
			form.addEventListener('input', fireStart, true);
		}

		function fireLead(form) {
			if (!form) {
				if (genericLeadFired) { return; }
				genericLeadFired = true;
			} else {
				if (form.getAttribute && form.getAttribute('data-potencia-lead-fired') === '1') {
					return;
				}
				if (form.setAttribute) {
					form.setAttribute('data-potencia-lead-fired', '1');
				}
			}

			track('generate_lead', {
				form_id: form && form.getAttribute ? (form.getAttribute('data-id') || form.getAttribute('id') || '') : '',
				form_name: form && form.getAttribute ? (form.getAttribute('data-form-name') || '') : '',
				page: currentPage()
			});
		}

		function watchAtomicForm(form) {
			bindFormStart(form);

			function check() {
				if (form.classList && form.classList.contains('form-state-success')) {
					fireLead(form);
				}
			}

			if (window.MutationObserver) {
				var observer = new MutationObserver(check);
				observer.observe(form, { attributes: true, attributeFilter: ['class'] });
			}

			check();
		}

		function init() {
			var forms = document.querySelectorAll('form[data-element_type="e-form"], form.e-form-base');
			for (var i = 0; i < forms.length; i++) {
				watchAtomicForm(forms[i]);
			}
		}

		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', init);
		} else {
			init();
		}

		// Elementor Pro classic forms (fallback for other pages).
		if (window.jQuery) {
			window.jQuery(document).on('focusin', 'form.elementor-form :input', function () {
				var form = this && this.form ? this.form : null;
				bindFormStart(form);
			});
			window.jQuery(document).on('submit_success', function (event) {
				var form = event && event.target && event.target.tagName === 'FORM'
					? event.target
					: document.querySelector('form.elementor-form');
				bindFormStart(form);
				fireLead(form || null);
			});
		}

		// Fluent Forms (fallback if a form is added with that plugin).
		document.addEventListener('fluentform_submission_success', function (event) {
			var form = event.target && event.target.closest ? event.target.closest('form') : null;
			bindFormStart(form);
			fireLead(form || null);
		}, true);
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'potencia_ga4_event_tracking_footer', 20 );

/**
 * Ajusta robots.txt: excluye rutas que no deben rastrearse.
 *
 * /cdn-cgi/l/email-protection lo genera Cloudflare al ofuscar el correo y
 * devuelve 404 en el origen: bloquearlo evita que Google lo registre como
 * página no encontrada. Los feeds ya llevan noindex; aquí se ahorra rastreo.
 */
function potencia_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}

	$extra = array(
		'Disallow: /cdn-cgi/l/email-protection',
		'Disallow: /feed/',
		'Disallow: /*/feed/',
		'Disallow: /comments/feed/',
		'Disallow: /author/',
		'Disallow: /wp-login.php',
	);

	foreach ( $extra as $line ) {
		if ( false === strpos( $output, $line ) ) {
			$output .= $line . "\n";
		}
	}

	return $output;
}
add_filter( 'robots_txt', 'potencia_robots_txt', 20, 2 );

/**
 * Add a booking/contact block to the main landing pages.
 *
 * The booking link and the email link are the trigger for the GA4 `contact`
 * event. They are rendered inside the page content (not floating) so they
 * never overlap the cookie banner or the scroll-to-top button.
 */
function potencia_contact_cta_block( $content ) {
	if ( is_admin() || ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	if ( ! ( is_front_page() || is_page( 'contacto' ) ) ) {
		return $content;
	}

	$booking_href = 'https://cal.com/skaldcraft-qyjnsb/15min';
	$form_href    = home_url( '/contacto/#contactar' );
	$is_contact   = is_page( 'contacto' );

	ob_start();
	?>
	<section class="ptc-contact-cta" aria-labelledby="ptc-contact-cta-title">
		<h2 class="ptc-contact-cta__title" id="ptc-contact-cta-title">¿Hablamos?</h2>
		<p class="ptc-contact-cta__subtitle"><?php echo $is_contact ? 'Reserva una llamada de 15 minutos y vemos tu caso en directo.' : 'Reserva una llamada de 15 minutos o escríbeme desde el formulario de contacto.'; ?></p>
		<div class="ptc-contact-cta__actions">
			<a class="ptc-contact-cta__btn ptc-contact-cta__btn--booking" href="<?php echo esc_url( $booking_href ); ?>" target="_blank" rel="noopener noreferrer">
				<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1zm14 8H3v9a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-9zM5 6a1 1 0 0 0-1 1v1h16V7a1 1 0 0 0-1-1H5z"/><path fill="currentColor" d="M11 11h2v2h-2zm-4 0h2v2H7zm8 0h2v2h-2zm-4 4h2v2h-2zm-4 0h2v2H7z"/></svg>
				<span>Concertar cita</span>
			</a>
			<?php if ( ! $is_contact ) : ?>
			<a class="ptc-contact-cta__btn ptc-contact-cta__btn--email" href="<?php echo esc_url( $form_href ); ?>">
				<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm1.5 2L12 12.4 19.5 7h-15zM4 8.4V17h16V8.4l-8 5.8-8-5.8z"/></svg>
				<span>Escríbeme por email</span>
			</a>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return $content . ob_get_clean();
}
add_filter( 'the_content', 'potencia_contact_cta_block', 20 );

/**
 * Fix legacy links that bypass the_content.
 *
 * The homepage stores /contacto//#contactar inside an Elementor widget and
 * the Astra header button points to the retired /automatizar-agenda-ia/
 * landing. Both are rendered outside the_content (Elementor element cache and
 * the theme header), so rewrite the final HTML as a safety net.
 */
function potencia_start_link_rewrite_buffer() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || is_feed() || is_robots() || is_trackback() ) {
		return;
	}

	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return;
	}

	ob_start( 'potencia_rewrite_output_links' );
}
add_action( 'template_redirect', 'potencia_start_link_rewrite_buffer', 1 );

function potencia_rewrite_output_links( $html ) {
	if ( ! is_string( $html ) || '' === $html ) {
		return $html;
	}

	$html = str_replace( '/contacto//#contactar', '/contacto/#contactar', $html );
	$html = str_replace( '/automatizar-agenda-ia/', '/herramientas/happyschedule/', $html );

	// Homepage CTA: "Contáctame" must behave like "Saber más" (same tab, same URL).
	$html = str_replace(
		' href="https://potenciatuempresa.com/contacto/#contactar" target="_blank"',
		' href="https://potenciatuempresa.com/contacto/"',
		$html
	);

	return $html;
}

/**
 * Add the CookieAlert banner to the footer.
 */
function potencia_cookiealert_banner_footer() {
    ?>
    <!--
      Widget de consentimiento de cookies generado por CookieAlert.
    -->
    <!-- CookieAlert cookie consent widget. Paste this block immediately before </body>. -->
    <div id="cookiealert-root"></div>
    <style>#cookiealert-root, #cookiealert-root * { margin: 0; padding: 0; box-sizing: border-box; }
    #cookiealert-root { position: absolute; top: 0; left: 0; width: 0; height: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; font-size: 15px; line-height: 1.5; color: #1F2937; -webkit-font-smoothing: antialiased; }
    #cookiealert-root .cookiealert-hidden { display: none !important; }

    #cookiealert-root .cookiealert-notice { position: fixed; z-index: 2147483000; background-color: #FFFFFF; color: #1F2937; overflow: auto; }
    #cookiealert-root .cookiealert-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 2147482999; }

    #cookiealert-root.cookiealert-layout-bottom-bar .cookiealert-notice { left: 0; right: 0; bottom: 0; width: 100%; border-top: 1px solid rgba(31, 41, 55, 0.15); box-shadow: 0 -4px 24px rgba(0, 0, 0, 0.1); }
    #cookiealert-root.cookiealert-layout-bottom-bar .cookiealert-notice-inner { max-width: 1100px; margin: 0 auto; padding: 16px 24px; }

    #cookiealert-root.cookiealert-layout-floating-card .cookiealert-notice { width: 380px; max-width: calc(100vw - 24px); bottom: 20px; border-radius: 12px; border: 1px solid rgba(31, 41, 55, 0.15); box-shadow: 0 12px 40px rgba(0, 0, 0, 0.18); }
    #cookiealert-root.cookiealert-layout-floating-card .cookiealert-notice-inner { padding: 22px; }
    #cookiealert-root.cookiealert-layout-floating-card.cookiealert-position-bottom-left .cookiealert-notice { left: 20px; }
    #cookiealert-root.cookiealert-layout-floating-card.cookiealert-position-bottom-right .cookiealert-notice { right: 20px; }
    @media (max-width: 544px) {
      #cookiealert-root.cookiealert-layout-floating-card .cookiealert-notice { left: 12px; right: 12px; bottom: 12px; width: auto; max-width: none; }
    }

    #cookiealert-root.cookiealert-layout-centered-modal .cookiealert-overlay { background-color: rgba(15, 23, 42, 0.55); animation: cookiealert-fade-in 0.2s ease-out; }
    #cookiealert-root.cookiealert-layout-centered-modal .cookiealert-notice { top: 50%; left: 50%; transform: translate(-50%, -50%); width: 480px; max-width: calc(100vw - 32px); max-height: calc(100vh - 32px); border-radius: 14px; border: 1px solid rgba(31, 41, 55, 0.15); box-shadow: 0 24px 64px rgba(0, 0, 0, 0.28); }
    #cookiealert-root.cookiealert-layout-centered-modal .cookiealert-notice-inner { padding: 26px; }

    #cookiealert-root .cookiealert-notice-inner { padding: 22px 24px; }
    #cookiealert-root .cookiealert-title { font-size: 17px; font-weight: 700; margin-bottom: 8px; color: #1F2937; }
    #cookiealert-root .cookiealert-description { font-size: 14px; opacity: 0.9; }
    #cookiealert-root .cookiealert-policy-link { display: inline-block; font-size: 14px; margin-top: 8px; color: #2563EB; text-decoration: underline; }
    #cookiealert-root .cookiealert-policy-link:hover { text-decoration-thickness: 2px; }

    #cookiealert-root .cookiealert-actions { margin-top: 18px; display: flex; flex-wrap: wrap; }
    #cookiealert-root .cookiealert-btn { display: inline-block; flex: 1 1 auto; padding: 11px 18px; margin: 0 10px 10px 0; font-family: inherit; font-size: 14px; font-weight: 600; line-height: 1.2; text-align: center; border: 1px solid #2563EB; border-radius: 8px; background-color: #2563EB; color: #ffffff; cursor: pointer; }
    #cookiealert-root .cookiealert-btn:last-child { margin-right: 0; }
    #cookiealert-root .cookiealert-btn:hover { filter: brightness(0.94); }
    #cookiealert-root .cookiealert-btn:active { filter: brightness(0.88); transform: translateY(1px); }
    #cookiealert-root .cookiealert-btn:focus { outline: 3px solid rgba(37, 99, 235, 0.45); outline-offset: 2px; }
    #cookiealert-root .cookiealert-btn-secondary { background-color: transparent; color: #1F2937; border-color: rgba(31, 41, 55, 0.35); }

    #cookiealert-root .cookiealert-category { padding: 14px 0; border-bottom: 1px solid rgba(31, 41, 55, 0.15); }
    #cookiealert-root .cookiealert-category:last-of-type { border-bottom: 0; }
    #cookiealert-root .cookiealert-category-label { display: flex; align-items: center; font-size: 14px; font-weight: 600; cursor: pointer; }
    #cookiealert-root .cookiealert-category-label input { -webkit-appearance: none; appearance: none; flex: none; width: 20px; height: 20px; margin: 0 10px 0 0; border: 2px solid rgba(31, 41, 55, 0.35); border-radius: 6px; background-color: #FFFFFF; cursor: pointer; }
    #cookiealert-root .cookiealert-category-label input:hover { border-color: #2563EB; }
    #cookiealert-root .cookiealert-category-label input:checked { background-color: #2563EB; border-color: #2563EB; box-shadow: inset 0 0 0 2px #FFFFFF; }
    #cookiealert-root .cookiealert-category-label input:disabled { opacity: 0.55; cursor: not-allowed; }
    #cookiealert-root .cookiealert-category-label input:focus { outline: 3px solid rgba(37, 99, 235, 0.45); outline-offset: 2px; }
    #cookiealert-root .cookiealert-category-text { font-size: 13px; opacity: 0.85; margin: 6px 0 0 27px; }

    #cookiealert-root .cookiealert-reload-note { margin-top: 14px; padding: 10px 12px; font-size: 13px; border-radius: 8px; background-color: rgba(31, 41, 55, 0.06); }

    #cookiealert-root .cookiealert-manage-tab { position: fixed; bottom: 0; z-index: 2147483000; padding: 9px 18px; font-family: inherit; font-size: 13px; font-weight: 600; line-height: 1.2; color: #2563EB; background-color: #FFFFFF; border: 1px solid rgba(31, 41, 55, 0.15); cursor: pointer; }
    #cookiealert-root .cookiealert-manage-tab:focus { outline: 3px solid rgba(37, 99, 235, 0.45); outline-offset: -1px; }
    #cookiealert-root .cookiealert-manage-tab.cookiealert-position-bottom-left { left: 0; border-left: 0; border-radius: 0 12px 0 0; }
    #cookiealert-root .cookiealert-manage-tab.cookiealert-position-bottom-right { right: 0; border-right: 0; border-radius: 12px 0 0 0; }

    #cookiealert-root .cookiealert-notice:not(.cookiealert-hidden) { animation: cookiealert-fade-in 0.25s ease-out; }
    @keyframes cookiealert-fade-in { from { opacity: 0; } to { opacity: 1; } }
    @media (prefers-reduced-motion: reduce) {
      #cookiealert-root * { animation: none !important; transition: none !important; }
    }
    </style>
    <script>
    (function (window, document) {
      'use strict';

      <?php
      $current_locale = get_locale();
      $is_spanish = ( strpos( $current_locale, 'es' ) === 0 );

      $translations = [
          'en' => [
              'texts' => [
                  'title' => 'Cookie Preferences',
                  'description' => 'We use cookies necessary for the site to function and, with your permission, analytics and marketing cookies. You can accept, reject, or configure your preferences.',
                  'accept' => 'Accept',
                  'reject' => 'Reject',
                  'configure' => 'Manage preferences',
                  'savePreferences' => 'Save preferences',
                  'manageCookies' => 'Manage cookies',
                  'necessaryTitle' => 'Essential',
                  'necessaryDescription' => 'These cookies are necessary for the basic functioning of the site and remain active.',
                  'analyticsTitle' => 'Analytics',
                  'analyticsDescription' => 'They help us understand how the site is used and improve its performance.',
                  'marketingTitle' => 'Marketing',
                  'marketingDescription' => 'Used to show more relevant content or advertising.',
                  'back' => 'Back',
                  'reloadMessage' => 'It may be necessary to reload the page for all changes to take effect.',
              ],
              'policy' => [
                  'text' => 'Cookie Policy',
                  'url' => '/cookie-policy/',
              ],
          ],
          'es' => [
              'texts' => [
                  'title' => 'Tus preferencias de cookies',
                  'description' => 'Utilizamos cookies necesarias para el funcionamiento del sitio y, con tu permiso, cookies analíticas y de marketing. Puedes aceptar, rechazar o configurar tus preferencias.',
                  'accept' => 'Aceptar',
                  'reject' => 'Rechazar',
                  'configure' => 'Configurar preferencias',
                  'savePreferences' => 'Guardar preferencias',
                  'manageCookies' => 'Gestionar cookies',
                  'necessaryTitle' => 'Esenciales',
                  'necessaryDescription' => 'Estas cookies son necesarias para el funcionamiento básico del sitio y permanecen activas.',
                  'analyticsTitle' => 'Analíticas',
                  'analyticsDescription' => 'Nos ayudan a entender cómo se utiliza el sitio y a mejorar su funcionamiento.',
                  'marketingTitle' => 'Marketing',
                  'marketingDescription' => 'Se utilizan para mostrar contenido o publicidad más relevante.',
                  'back' => 'Volver',
                  'reloadMessage' => 'Es posible que sea necesario recargar la página para que todos los cambios se apliquen.',
              ],
              'policy' => [
                  'text' => 'Política de cookies',
                  'url' => '/politica-de-cookies/',
              ],
          ],
      ];

      $lang = $is_spanish ? 'es' : 'en';
      $config = [
          'displayType' => 'floating-card',
          'position' => 'bottom-right',
          'manageTabPosition' => 'bottom-left',
          'cookieName' => 'cookiealert_consent',
          // 180 días: no se vuelve a mostrar hasta que expire o el usuario cambie preferencias.
          // Cumple la normativa (consentimiento revocable en cualquier momento desde la pestaña)
          // y minimiza molestias. Si cambias la política/categorías, sube consentVersion.
          'cookieMaxAge' => 15552000,
          'consentVersion' => 1,
          'showManageTab' => true,
          'texts' => $translations[$lang]['texts'],
          'policy' => $translations[$lang]['policy'],
      ];
      ?>
      var CONFIG = <?php echo wp_json_encode( $config ); ?>;
      var DEBUG = 0;
    

      var root = null;
      var notice = null;
      var overlay = null;
      var manageTab = null;
      var categoryCheckboxes = null;
      var madeDecision = false;
      var openedFromManage = false;
      var lastTrigger = null;
      var priorOverflow = '';
      var uiVisible = false;
      var sessionLoaded = {};

      var detectedLanguage =
	CONFIG.texts.analyticsTitle === 'Analíticas'
		? 'es'
		: 'en';

      var consent = readConsent();

      function currentLanguage() {
	return detectedLanguage;
      }

      function texts() {
        return CONFIG.texts;
      }

      function policyLink() {
        return CONFIG.policy;
      }

      function now() {
        try { return new Date().toISOString(); } catch (e) { return ''; }
      }

      function readConsent() {
        try {
          var parts = String(document.cookie).split(';');
          var i;
          for (i = 0; i < parts.length; i++) {
            var part = parts[i].replace(/^\\s+|\\s+$/g, '');
            if (part.indexOf(CONFIG.cookieName + '=') === 0) {
              var value = decodeURIComponent(part.substring(CONFIG.cookieName.length + 1));
              var parsed = JSON.parse(value);
              if (parsed && parsed.necessary === true &&
                  typeof parsed.analytics === 'boolean' &&
                  typeof parsed.marketing === 'boolean' &&
                  parsed.version === CONFIG.consentVersion) {
                return parsed;
              }
            }
          }
        } catch (e) {}
        return null;
      }

      function writeConsent(data) {
        var payload = '';
        try { payload = encodeURIComponent(JSON.stringify(data)); } catch (e) { return; }
        var secure = '';
        try { if (window.location.protocol === 'https:') { secure = '; Secure'; } } catch (e) {}
        var cookie = CONFIG.cookieName + '=' + payload + '; Max-Age=' + CONFIG.cookieMaxAge + '; Path=/; Domain=.potenciatuempresa.com; SameSite=Lax' + secure;
        try { document.cookie = cookie; } catch (e) {}
        consent = data;
      }

      function dispatchUpdate(state) {
        var detail = state;
        try { detail = JSON.parse(JSON.stringify(state)); } catch (e) {}
        try {
          if (window.CustomEvent && typeof window.CustomEvent === 'function') {
            window.dispatchEvent(new CustomEvent('cookiealert:updated', { detail: detail }));
          } else {
            window['cookiealert:updated'] = detail;
            var evt = document.createEvent('Event');
            evt.initEvent('cookiealert:updated', false, false);
            window.dispatchEvent(evt);
          }
        } catch (e) {}
      }

      function allowedFromState(st) {
        var cats = [];
        if (st && st.analytics === true) { cats.push('analytics'); }
        if (st && st.marketing === true) { cats.push('marketing'); }
        return cats;
      }

      function loadGuardedScripts(categories) {
        try {
          var placeholders = document.querySelectorAll('script[type="text/plain"][data-cookiealert-category]');
          var i;
          for (i = 0; i < placeholders.length; i++) {
            var ph = placeholders[i];
            var cat = ph.getAttribute('data-cookiealert-category');
            if (cat !== 'analytics' && cat !== 'marketing') { continue; }
            if (ph.getAttribute('data-cookiealert-loaded') === 'true') { continue; }
            if (categories.indexOf(cat) === -1) { continue; }
            createRealScript(ph, cat);
          }
        } catch (e) {}
      }

      function createRealScript(ph, cat) {
        try {
          var src = ph.getAttribute('data-cookiealert-src');
          var s = document.createElement('script');
          if (src) {
            s.src = src;
            if (ph.getAttribute('data-cookiealert-async') === 'true') { s.async = true; }
          } else {
            s.text = ph.textContent || '';
          }
          ph.setAttribute('data-cookiealert-loaded', 'true');
          sessionLoaded[cat] = true;
          var target = document.head || document.body;
          try { target.appendChild(s); } catch (e) {}
        } catch (e) {}
      }

      function el(tag, className) {
        var e = document.createElement(tag);
        if (className) { e.className = className; }
        return e;
      }

      function clearChildren(node) {
        while (node.firstChild) { node.removeChild(node.firstChild); }
      }

      function toggleHidden(elem, hidden) {
        if (!elem) { return; }
        if (!elem.getAttribute('data-cookiealert-base')) {
          elem.setAttribute('data-cookiealert-base', elem.className || '');
        }
        var base = elem.getAttribute('data-cookiealert-base') || '';
        elem.className = base + (hidden ? ' cookiealert-hidden' : '');
      }

      function functionBtn(action, label) {
        var b = el('button', 'cookiealert-btn');
        b.type = 'button';
        b.setAttribute('data-cookiealert-action', action);
        b.textContent = label;
        return b;
      }

      function buildNotice() {
        clearChildren(notice);
        var t = texts();
        var inner = el('div', 'cookiealert-notice-inner');
        var h = el('h2', 'cookiealert-title');
        h.id = 'cookiealert-title';
        h.textContent = t.title;
        var p = el('p', 'cookiealert-description');
        p.textContent = t.description;
        var a = el('a', 'cookiealert-policy-link');
        a.href = policyLink().url;
        a.textContent = policyLink().text;
        var actions = el('div', 'cookiealert-actions');
        actions.appendChild(functionBtn('accept', t.accept));
        actions.appendChild(functionBtn('reject', t.reject));
        actions.appendChild(functionBtn('configure', t.configure));
        inner.appendChild(h);
        inner.appendChild(p);
        inner.appendChild(a);
        inner.appendChild(actions);
        notice.appendChild(inner);
      }

      function buildCategory(id, title, desc, locked, checked) {
        var box = el('div', 'cookiealert-category');
        var label = el('label', 'cookiealert-category-label');
        var input = el('input');
        input.type = 'checkbox';
        input.setAttribute('data-cookiealert-category', id);
        input.checked = !!checked;
        if (locked) { input.disabled = true; }
        var name = el('span', 'cookiealert-category-name');
        name.textContent = title;
        label.appendChild(input);
        label.appendChild(name);
        var text = el('p', 'cookiealert-category-text');
        text.textContent = desc;
        box.appendChild(label);
        box.appendChild(text);
        return box;
      }

      function buildPreferences() {
        clearChildren(notice);
        var t = texts();
        var inner = el('div', 'cookiealert-notice-inner');
        var h = el('h2', 'cookiealert-title');
        h.id = 'cookiealert-title';
        h.textContent = t.title;
        inner.appendChild(h);

        inner.appendChild(buildCategory('necessary', t.necessaryTitle, t.necessaryDescription, true, true));
        inner.appendChild(buildCategory('analytics', t.analyticsTitle, t.analyticsDescription, false, consent ? consent.analytics === true : false));
        inner.appendChild(buildCategory('marketing', t.marketingTitle, t.marketingDescription, false, consent ? consent.marketing === true : false));

        var actions = el('div', 'cookiealert-actions');
        var save = functionBtn('save', t.savePreferences);
        var back = functionBtn('back', t.back);
        back.className += ' cookiealert-btn-secondary';
        actions.appendChild(save);
        actions.appendChild(back);
        inner.appendChild(actions);
        notice.appendChild(inner);
        categoryCheckboxes = notice.querySelectorAll('input[type="checkbox"]');
      }

      function focusFirst() {
        try {
          var focusables = notice.querySelectorAll('button, a[href], input');
          if (focusables.length) { focusables[0].focus(); }
        } catch (e) {}
      }

      function lockScroll() {
        try {
          if (document.body) {
            priorOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
          }
        } catch (e) {}
      }

      function unlockScroll() {
        try {
          if (document.body) { document.body.style.overflow = priorOverflow; }
        } catch (e) {}
      }

      function setUiVisible(visible) {
        uiVisible = visible;
        toggleHidden(notice, !visible);
        if (overlay) { toggleHidden(overlay, !visible); }
        if (manageTab) {
          toggleHidden(manageTab, !(!visible && !!consent && CONFIG.showManageTab));
        }
      }

      function present() {
        setUiVisible(true);
        if (CONFIG.displayType === 'centered-modal') { lockScroll(); }
        setTimeout(focusFirst, 0);
      }

      function closeAfterDecision() {
        if (CONFIG.displayType === 'centered-modal') { unlockScroll(); }
        setUiVisible(false);
        if (openedFromManage && lastTrigger) {
          try { lastTrigger.focus(); } catch (e) {}
        }
        lastTrigger = null;
        openedFromManage = false;
      }

      function createConsentState(analytics, marketing) {
        return {
          necessary: true,
          analytics: analytics,
          marketing: marketing,
          timestamp: now(),
          language: currentLanguage(),
          version: CONFIG.consentVersion
        };
      }

      function actionAccept() {
        madeDecision = true;
        var data = createConsentState(true, true);
        writeConsent(data);
        loadGuardedScripts(allowedFromState(data));
        dispatchUpdate(data);
        closeAfterDecision();
      }

      function actionReject() {
        madeDecision = true;
        var data = createConsentState(false, false);
        writeConsent(data);
        loadGuardedScripts([]);
        dispatchUpdate(data);
        closeAfterDecision();
      }

      function openPreferences(fromManage) {
        openedFromManage = !!fromManage;
        if (fromManage) { lastTrigger = document.activeElement; }
        buildPreferences();
        present();
      }

      function openFromManage() {
        openPreferences(true);
      }

      function actionConfigure() {
        openPreferences(false);
      }

      function showReloadNote() {
        var note = el('p', 'cookiealert-reload-note');
        note.textContent = texts().reloadMessage;
        notice.appendChild(note);
      }

      function actionSave() {
        var analytics = false;
        var marketing = false;
        var cb, cat, i;
        for (i = 0; i < categoryCheckboxes.length; i++) {
          cb = categoryCheckboxes[i];
          if (!cb.checked) { continue; }
          cat = cb.getAttribute('data-cookiealert-category');
          if (cat === 'analytics') { analytics = true; }
          else if (cat === 'marketing') { marketing = true; }
        }
        var prev = consent;
        var needsReload = false;
        if (prev) {
          if (prev.analytics === true && analytics !== true && sessionLoaded.analytics) { needsReload = true; }
          if (prev.marketing === true && marketing !== true && sessionLoaded.marketing) { needsReload = true; }
        }
        var data = createConsentState(analytics, marketing);
        writeConsent(data);
        loadGuardedScripts(allowedFromState(data));
        madeDecision = true;
        dispatchUpdate(data);
        if (needsReload) {
          showReloadNote();
        } else {
          closeAfterDecision();
        }
      }

      function actionBack() {
        if (consent) { closeAfterDecision(); return; }
        buildNotice();
        present();
      }

      function buildDOM() {
        root = document.getElementById('cookiealert-root');
        if (!root) { return; }
        root.className = 'cookiealert-layout-' + CONFIG.displayType +
          (CONFIG.displayType === 'floating-card' ? ' cookiealert-position-' + CONFIG.position : '');

        notice = el('div', 'cookiealert-notice');
        notice.id = 'cookiealert-notice';
        if (CONFIG.displayType === 'centered-modal') {
          overlay = el('div', 'cookiealert-overlay');
          overlay.id = 'cookiealert-overlay';
          root.appendChild(overlay);
          notice.setAttribute('role', 'dialog');
          notice.setAttribute('aria-modal', 'true');
          notice.setAttribute('aria-labelledby', 'cookiealert-title');
        }
        root.appendChild(notice);

        if (CONFIG.showManageTab) {
          manageTab = el('button', 'cookiealert-manage-tab cookiealert-position-' + CONFIG.manageTabPosition);
          manageTab.type = 'button';
          manageTab.id = 'cookiealert-manage-tab';
          manageTab.textContent = texts().manageCookies;
          manageTab.setAttribute('aria-label', texts().manageCookies);
          manageTab.addEventListener('click', openFromManage, false);
          root.appendChild(manageTab);
        }

        if (overlay) {
          overlay.addEventListener('click', function (e) {
            if (e.target !== overlay) { return; }
            if (consent && openedFromManage && uiVisible) { closeAfterDecision(); }
          }, false);
        }

        notice.addEventListener('click', function (e) {
          var t = e.target;
          var btn = null;
          while (t && t !== notice) {
            if (t.getAttribute && t.getAttribute('data-cookiealert-action')) { btn = t; break; }
            t = t.parentNode;
          }
          if (!btn) { return; }
          var action = btn.getAttribute('data-cookiealert-action');
          if (action === 'accept') { actionAccept(); }
          else if (action === 'reject') { actionReject(); }
          else if (action === 'configure') { openPreferences(false); }
          else if (action === 'save') { actionSave(); }
          else if (action === 'back') { actionBack(); }
        }, false);

        notice.addEventListener('keydown', function (e) {
          if (CONFIG.displayType !== 'centered-modal') { return; }
          if (e.key !== 'Tab' && e.keyCode !== 9) { return; }
          var focusables = notice.querySelectorAll('button, a[href], input');
          if (!focusables.length) { return; }
          var first = focusables[0];
          var last = focusables[focusables.length - 1];
          if (e.shiftKey) {
            if (document.activeElement === first || !notice.contains(document.activeElement)) {
              e.preventDefault();
              last.focus();
            }
          } else {
            if (document.activeElement === last || !notice.contains(document.activeElement)) {
              e.preventDefault();
              first.focus();
            }
          }
        }, false);

        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape' || e.keyCode === 27) {
            if (consent && openedFromManage && uiVisible) { closeAfterDecision(); }
          }
        }, false);
      }

      function exposeDebug() {
        if (!DEBUG) { return; }
        var dbg = {
          showNotice: function () {
            consent = null;
            madeDecision = false;
            openedFromManage = false;
            if (CONFIG.displayType === 'centered-modal') { unlockScroll(); }
            buildNotice();
            present();
          },
          openPreferences: function () {
            openPreferences(false);
          },
          reset: function () {
            consent = null;
            madeDecision = false;
            openedFromManage = false;
            if (CONFIG.displayType === 'centered-modal') { unlockScroll(); }
            buildNotice();
            setUiVisible(false);
            setTimeout(function () { present(); }, 300);
          }
        };
        window.__cookieAlertDebug = dbg;
        window.addEventListener('message', function (evt) {
          var d = evt.data;
          if (!d || d.type !== 'cookiealert-preview') { return; }
          if (d.action === 'showNotice' && dbg.showNotice) { dbg.showNotice(); }
          else if (d.action === 'openPreferences' && dbg.openPreferences) { dbg.openPreferences(); }
          else if (d.action === 'reset' && dbg.reset) { dbg.reset(); }
        }, false);
      }

      function init() {
        buildDOM();
        if (!root) { return; }
        buildNotice();
        exposeDebug();
        setUiVisible(false);

        if (consent) {
          loadGuardedScripts(allowedFromState(consent));
          dispatchUpdate(consent);
          return;
        }

        dispatchUpdate({ necessary: true, analytics: false, marketing: false, timestamp: now(), language: detectedLanguage });
        setTimeout(function () {
          if (consent) { return; }
          if (!uiVisible) { buildNotice(); present(); }
        }, 300);
      }

      function boot() {
        init();
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot, false);
      } else {
        boot();
      }
    })(window, document);
    </script>
    <?php
}
add_action( 'wp_footer', 'potencia_cookiealert_banner_footer' );

/**
 * Astra puede mostrar un encabezado móvil sin menú cuando
 * no existe una asignación específica para móvil.
 *
 * Para mantener una única fuente de navegación se clona
 * el menú principal del escritorio y se inserta en el panel móvil.
 *
 * Revisar tras actualizaciones importantes de Astra.
 */
function potencia_sync_mobile_menu() {
	?>
	<script>
	(function () {
		function syncMobileMenu() {

	if ( window.potenciaMobileMenuSynced ) {
		return;
	}

	window.potenciaMobileMenuSynced = true;

	var panel = document.querySelector(
		'#ast-mobile-header .ast-mobile-header-content'
	);

			if ( ! panel || panel.querySelector( '.main-header-menu' ) ) {
				return;
			}

			var source = document.querySelector( '#ast-desktop-header #ast-hf-menu-1' )
				|| document.querySelector( '#ast-desktop-header .main-header-menu' );
			if ( ! source ) {
				return;
			}

			var list = source.cloneNode( true );
			list.removeAttribute( 'id' );

			var nodes = list.querySelectorAll( '[id]' );
			for ( var i = 0; i < nodes.length; i++ ) {
				nodes[ i ].removeAttribute( 'id' );
			}

			var wrap = document.createElement( 'div' );
			wrap.className = 'ast-builder-menu ast-builder-menu-mobile ast-builder-layout-element site-header-focus-item';
			wrap.innerHTML = '<div class="ast-main-header-bar-alignment"><div class="main-header-bar-navigation"><nav class="site-navigation" aria-label="Navegación del sitio principal"><div class="main-navigation"></div></nav></div></div>';
			wrap.querySelector( '.main-navigation' ).appendChild( list );
			panel.appendChild( wrap );
		}

		if ( document.readyState === 'loading' ) {
			document.addEventListener( 'DOMContentLoaded', syncMobileMenu );
		} else {
			syncMobileMenu();
		}
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'potencia_sync_mobile_menu', 99 );

/**
 * Purge LiteSpeed Cache when the child theme version changes.
 *
 * Theme files are deployed over FTP, so WordPress does not fire its regular
 * update hooks and LiteSpeed would keep serving pages with the old markup.
 * Bump the "Version" in style.css on each deploy to trigger a full purge on
 * the first request that reaches PHP.
 */
function potencia_purge_cache_on_theme_update() {
	if ( ! has_action( 'litespeed_purge_all' ) ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	if ( ! $version || get_option( 'potencia_theme_cache_version' ) === $version ) {
		return;
	}

	do_action( 'litespeed_purge_all' );
	update_option( 'potencia_theme_cache_version', $version );
}
add_action( 'init', 'potencia_purge_cache_on_theme_update', 99 );

/**
 * Devuelve el registro unico de herramientas.
 */
function potencia_herramientas_registry() {
	static $registry = null;

	if ( null === $registry ) {
		$file     = get_stylesheet_directory() . '/inc/herramientas.php';
		$registry = file_exists( $file ) ? require $file : array();
	}

	return is_array( $registry ) ? $registry : array();
}

/**
 * Redirige las URLs antiguas de landing a las nuevas rutas /herramientas/.
 *
 * Las redirecciones se definen en inc/herramientas.php. No crear una
 * redireccion duplicada en el plugin SEO.
 */
function potencia_redirect_legacy_herramientas() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path        = $request_uri ? wp_parse_url( $request_uri, PHP_URL_PATH ) : '';

	if ( ! $path ) {
		return;
	}

	$registry = potencia_herramientas_registry();

	foreach ( $registry as $tool ) {
		if ( empty( $tool['redirects'] ) || ! is_array( $tool['redirects'] ) ) {
			continue;
		}

		foreach ( $tool['redirects'] as $from => $to ) {
			if ( untrailingslashit( $path ) === untrailingslashit( $from ) ) {
				wp_redirect( home_url( $to ), 301 );
				exit;
			}
		}
	}
}
add_action( 'template_redirect', 'potencia_redirect_legacy_herramientas', 5 );

/**
 * Redirige URLs antiguas o rotas a su página actual más cercana.
 */
function potencia_redirect_known_404s() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path        = $request_uri ? wp_parse_url( $request_uri, PHP_URL_PATH ) : '';

	if ( ! $path ) {
		return;
	}

	$path    = untrailingslashit( $path );
	$decoded = rawurldecode( $path );

	$redirects = array(
		'/automatizacion-administrativa-salud'                     => '/automatizacion-administrativa/',
		'/diagnostico-personalizado'                               => '/contacto/',
		'/prueba-aplicacion-salud'                                 => '/herramientas/happyschedule/',
		'/wp-content/uploads/descargables/guia-resenas-google.pdf' => '/recursos/',
		'/category/general'                                        => '/category/mas-ingresos-estables-retencion-y-estrategia-ia/',
		'/category/uncategorized'                                  => '/',
		'/index.html'                                              => '/',
		'/gestion-automatica-citas'                                => '/herramientas/happyschedule/',
		'/asesoría-acompañamiento-ia'                              => '/asesoria-acompanamiento-ia/',
		'/10-articulos/15-el-costo-de-ventas-parte-i'              => '/category/mas-ingresos-estables-retencion-y-estrategia-ia/',
		'/10-'                                                     => '/category/mas-ingresos-estables-retencion-y-estrategia-ia/',
		'/fidelizar-clientes-con-newsletter'                       => '/category/mas-pacientes-captacion-y-marketing/',
		'/beneficios-email-marketing-en-construccion-sostenible'   => '/herramientas/everpost/',
		'/lecciones-liderazgo-resiliencia-lincoln'                 => '/',
		'/casos-de-uso-ia-salud'                                   => '/',
	);

	foreach ( array( $path, $decoded ) as $candidate ) {
		if ( isset( $redirects[ $candidate ] ) ) {
			wp_redirect( home_url( $redirects[ $candidate ] ), 301 );
			exit;
		}
	}

	$external_redirects = array(
		'/edu.potenciatuempresa.com'      => 'https://edu.potenciatuempresa.com/',
		'/everpost.potenciatuempresa.com' => 'https://everpost.potenciatuempresa.com/',
	);

	if ( isset( $external_redirects[ $path ] ) ) {
		wp_redirect( $external_redirects[ $path ], 301 );
		exit;
	}
}
add_action( 'template_redirect', 'potencia_redirect_known_404s', 4 );

/**
 * Registra /herramientas/<slug>/ para las Entradas que son herramientas.
 */
function potencia_add_herramientas_rewrite_rules() {
	$registry = potencia_herramientas_registry();

	foreach ( $registry as $slug => $tool ) {
		if ( empty( $tool['landing'] ) ) {
			continue;
		}

		add_rewrite_rule(
			'^herramientas/' . preg_quote( $slug, '/' ) . '/?$',
			'index.php?name=' . $slug,
			'top'
		);
	}
}
add_action( 'init', 'potencia_add_herramientas_rewrite_rules' );

/**
 * Volca las reglas cuando cambia el conjunto de landings del registro.
 *
 * Sin esto, una herramienta nueva (o trasladada a /herramientas/) no
 * resolveria su URL hasta guardar los enlaces permanentes a mano.
 */
function potencia_flush_herramientas_rewrites() {
	$registry = potencia_herramientas_registry();
	$slugs    = array();

	foreach ( $registry as $slug => $tool ) {
		if ( ! empty( $tool['landing'] ) ) {
			$slugs[] = $slug;
		}
	}

	sort( $slugs );
	$hash = md5( implode( ',', $slugs ) );

	if ( get_option( 'potencia_herramientas_rewrites_flushed' ) === $hash ) {
		return;
	}

	flush_rewrite_rules( false );
	update_option( 'potencia_herramientas_rewrites_flushed', $hash );
}
add_action( 'init', 'potencia_flush_herramientas_rewrites', 20 );

/**
 * Canonical y enlaces internos: /herramientas/<slug>/ en lugar del permalink viejo.
 */
function potencia_herramientas_post_link( $permalink, $post, $leavename ) {
	if ( $leavename || ! isset( $post->post_type, $post->post_name ) || 'post' !== $post->post_type ) {
		return $permalink;
	}

	$registry = potencia_herramientas_registry();

	if ( ! isset( $registry[ $post->post_name ] ) ) {
		return $permalink;
	}

	return home_url( $registry[ $post->post_name ]['landing'] );
}
add_filter( 'post_link', 'potencia_herramientas_post_link', 10, 3 );

/**
 * Visibilidad IA: Organization completo con datos reales y enlace Markdown.
 * Sin teléfono, dirección ni precios: no constan y la oferta es PARA clínicas
 * de salud y belleza, no un negocio local.
 */
add_filter( 'wpseo_schema_organization', 'potencia_schema_organization_completo' );
function potencia_schema_organization_completo( $data ) {
	$data['description'] = 'IA, automatización y estrategia digital práctica para clínicas de salud y belleza, profesionales y negocios locales: ahorrar tiempo, mejorar la visibilidad y captar más clientes.';
	$data['email'] = 'hola@potenciatuempresa.com';
	$data['sameAs'] = array( 'https://www.linkedin.com/company/potencia-tu-empresa/' );
	$data['contactPoint'] = array(
		'@type' => 'ContactPoint',
		'email' => 'hola@potenciatuempresa.com',
		'contactType' => 'sales',
		'url' => 'https://potenciatuempresa.com/contacto/',
		'availableLanguage' => array( 'es' ),
	);
	$data['knowsAbout'] = array( 'Inteligencia artificial aplicada a clínicas', 'Automatización administrativa', 'Gestión de citas y recordatorios', 'Retención de pacientes', 'Estrategia digital para clínicas de salud y belleza' );
	return $data;
}

add_action( 'wp_head', 'potencia_enlace_markdown_llms', 5 );
function potencia_enlace_markdown_llms() {
	echo '<link rel="alternate" type="text/markdown" href="https://potenciatuempresa.com/llms.txt" />' . "\n";
}
add_filter( 'wpseo_schema_website', 'potencia_schema_website_nombre' );
function potencia_schema_website_nombre( $data ) {
	if ( empty( $data['name'] ) ) {
		$data['name'] = 'Potencia tu empresa';
	}
	$data['alternateName'] = 'Potencia tu empresa';
	return $data;
}

/**
 * ClientFlow: la landing guardada en WordPress aún enlaza a /entrar;
 * la ruta de acceso vigente es /login (ver inc/herramientas.php).
 */
function pte_clientflow_login_url( $content ) {
	return str_replace(
		'https://clientflow.potenciatuempresa.com/entrar',
		'https://clientflow.potenciatuempresa.com/login',
		$content
	);
}
add_filter( 'the_content', 'pte_clientflow_login_url', 99 );
add_filter( 'elementor/frontend/the_content', 'pte_clientflow_login_url', 99 );
