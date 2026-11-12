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
			<div class="footer-links">
				<a href="<?php echo esc_url( home_url( '/aviso-legal/' ) ); ?>" rel="nofollow">Aviso legal</a>
				<a href="<?php echo esc_url( home_url( '/politica-de-privacidad/' ) ); ?>" rel="nofollow">Política de privacidad</a>
				<a href="<?php echo esc_url( home_url( '/politica-de-cookies/' ) ); ?>" rel="nofollow">Política de cookies</a>
				<a href="<?php echo esc_url( home_url( '/condiciones-de-contratacion/' ) ); ?>" rel="nofollow">Condiciones de contratación</a>
			</div>
			<div class="footer-copyright">
				&copy; 2026 Skaldcraft <a href="https://skaldcraft.com/" target="_blank" rel="noopener">https://skaldcraft.com/</a> | Education Hub &mdash; Plataforma de gestión para academias y centros de formación.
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
