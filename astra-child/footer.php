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
?>
<footer id="colophon" class="site-footer">
	<div class="site-info">
		<div class="footer-bar">
			<div class="footer-links footer-guides">
				<a href="<?php echo esc_url( home_url( '/category/mas-ingresos-estables-retencion-y-estrategia-ia/' ) ); ?>">Más ingresos y retención con IA</a>
				<a href="<?php echo esc_url( home_url( '/category/mas-pacientes-captacion-y-marketing/' ) ); ?>">Más pacientes y captación</a>
				<a href="<?php echo esc_url( home_url( '/category/mas-tiempo-automatizacion-y-agenda/' ) ); ?>">Más tiempo y automatización</a>
			</div>
			<div class="footer-links">
				<a href="<?php echo esc_url( home_url( '/aviso-legal/' ) ); ?>">Aviso legal</a>
				<a href="<?php echo esc_url( home_url( '/politica-de-privacidad/' ) ); ?>">Política de privacidad</a>
				<a href="<?php echo esc_url( home_url( '/politica-de-cookies/' ) ); ?>">Política de cookies</a>
				<a href="<?php echo esc_url( home_url( '/condiciones-de-contratacion/' ) ); ?>">Condiciones de contratación</a>
			</div>
			<div class="footer-copyright">
				&copy; 2026 Skaldcraft <a href="https://skaldcraft.com/" target="_blank" rel="noopener">https://skaldcraft.com/</a> | <a href="<?php echo esc_url( home_url( '/herramientas/education-hub/' ) ); ?>">Education Hub</a> &mdash; Plataforma de gestión para academias y centros de formación.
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
