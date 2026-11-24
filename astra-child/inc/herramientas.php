<?php
/**
 * Registro único de herramientas.
 *
 * Fuente de verdad para URLs, estados y redirecciones. No duplicar estos
 * datos en Elementor ni en un plugin de redirecciones: cambiar este archivo.
 *
 * @package Astra Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'happyschedule' => array(
		'nombre'    => 'HappySchedule',
		'slug'      => 'happyschedule',
		'estado'    => 'activa',
		'landing'   => '/herramientas/happyschedule/',
		'anchor'    => 'planes',
		'app'       => 'https://happyschedule.potenciatuempresa.com/',
		'login'     => 'https://happyschedule.potenciatuempresa.com/login',
		'registro'  => 'https://happyschedule.potenciatuempresa.com/registro',
		'demo'      => 'https://happyschedule.potenciatuempresa.com/demo',
		'precio'    => 'Demo libre sin registro; prueba de 14 dias y plan de pago. Fuente de verdad: la aplicacion.',
		'marca'     => 'Skaldcraft',
		'redirects' => array(
			'/automatizar-agenda-ia/' => '/herramientas/happyschedule/',
		),
	),

	'clientflow' => array(
		'nombre'    => 'ClientFlow',
		'slug'      => 'clientflow',
		'estado'    => 'en revisión',
		'landing'   => '/herramientas/clientflow/',
		'app'       => 'https://clientflow.potenciatuempresa.com/',
		'login'     => 'https://clientflow.potenciatuempresa.com/login',
		'registro'  => 'https://clientflow.potenciatuempresa.com/registro',
		'demo'      => 'https://clientflow.potenciatuempresa.com/demo',
		'precio'    => 'Demo libre sin registro; planes en preparacion. Fuente de verdad: la aplicacion.',
		'marca'     => 'Skaldcraft',
		'redirects' => array(),
		'notas'     => 'La landing publica hoy es la raiz del subdominio. Crear /herramientas/clientflow/ como borrador con noindex; no anadir a tarjetas ni al catalogo hasta pasar a activa.',
	),

	'everpost' => array(
		'nombre'    => 'EverPost',
		'slug'      => 'everpost',
		'estado'    => 'en revisión',
		'landing'   => '/herramientas/everpost/',
		'app'       => 'https://everpost.potenciatuempresa.com/',
		'login'     => 'https://everpost.potenciatuempresa.com/login',
		'registro'  => 'https://everpost.potenciatuempresa.com/registro',
		'demo'      => '',
		'precio'    => 'TBD: pendiente de confirmar modelo y fuente.',
		'marca'     => 'Skaldcraft',
		'redirects' => array(),
		'notas'     => 'Pendiente de confirmar: URL de landing anterior, ruta de demo y modelo de precios.',
	),
);
