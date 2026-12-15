<?php
/**
 * Footer template for Potencia tu empresa child theme.
 *
 * Replaces the footer content but keeps Astra's required template structure:
 * closing wrappers, theme hooks and wp_footer().
 *
 * @package Astra Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?>
<?php astra_content_bottom(); ?>
	</div> <!-- ast-container -->
	</div><!-- #content -->
<?php
	astra_content_after();

	astra_footer_before();

	// Columna de utilidades generada desde el registro (inc/herramientas.php),
	// fuente única: las nuevas utilidades aparecerán aquí sin tocar el pie.
	$pte_footer_herramientas = function_exists( 'potencia_herramientas_registry' ) ? potencia_herramientas_registry() : array();
	$pte_footer_orden        = array( 'happyschedule', 'everpost', 'clientflow', 'education-hub' );
	$pte_footer_utilidades   = array();

	foreach ( $pte_footer_orden as $pte_footer_slug ) {
		if ( isset( $pte_footer_herramientas[ $pte_footer_slug ] ) ) {
			$pte_footer_utilidades[] = $pte_footer_herramientas[ $pte_footer_slug ];
		}
	}

	foreach ( $pte_footer_herramientas as $pte_footer_slug => $pte_footer_herramienta ) {
		if ( ! in_array( $pte_footer_slug, $pte_footer_orden, true ) ) {
			$pte_footer_utilidades[] = $pte_footer_herramienta;
		}
	}
?>
<footer id="colophon" class="site-footer">
	<div class="site-info">
		<div class="footer-bar">
			<div class="footer-columns">
				<nav class="footer-column" aria-labelledby="footer-utilidades">
					<h2 id="footer-utilidades" class="footer-column-title">Utilidades</h2>
					<ul class="footer-column-links">
						<?php foreach ( $pte_footer_utilidades as $pte_footer_herramienta ) : ?>
							<li><a href="<?php echo esc_url( home_url( $pte_footer_herramienta['landing'] ) ); ?>"><?php echo esc_html( $pte_footer_herramienta['nombre'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
				<nav class="footer-column" aria-labelledby="footer-servicios">
					<h2 id="footer-servicios" class="footer-column-title">Servicios</h2>
					<ul class="footer-column-links">
						<li><a href="<?php echo esc_url( home_url( '/asesoria-acompanamiento-ia/' ) ); ?>">Asesoría y acompañamiento en IA</a></li>
						<li><a href="<?php echo esc_url( home_url( '/test-eficiencia/' ) ); ?>">Test de eficiencia</a></li>
						<li><a href="https://cal.com/skaldcraft-qyjnsb/15min" target="_blank" rel="noopener">Reservar llamada de 15 minutos</a></li>
					</ul>
				</nav>
				<nav class="footer-column" aria-labelledby="footer-empresa-legal">
					<h2 id="footer-empresa-legal" class="footer-column-title">Empresa y legal</h2>
					<ul class="footer-column-links">
						<li><a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Contacto</a></li>
						<li><a href="<?php echo esc_url( home_url( '/aviso-legal/' ) ); ?>">Aviso legal</a></li>
						<li><a href="<?php echo esc_url( home_url( '/politica-de-privacidad/' ) ); ?>">Política de privacidad</a></li>
						<li><a href="<?php echo esc_url( home_url( '/politica-de-cookies/' ) ); ?>">Política de cookies</a></li>
						<li><a href="<?php echo esc_url( home_url( '/condiciones-de-contratacion/' ) ); ?>">Condiciones de contratación</a></li>
					</ul>
				</nav>
			</div>
			<div class="footer-copyright">
				&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <a href="https://skaldcraft.com/" target="_blank" rel="noopener">Skaldcraft</a>
			</div>
		</div>
	</div><!-- .site-info -->
</footer><!-- #colophon -->
<?php
	astra_footer_after();
?>
	</div><!-- #page -->
<?php
	astra_body_bottom();
	wp_footer();
?>
	</body>
</html>
