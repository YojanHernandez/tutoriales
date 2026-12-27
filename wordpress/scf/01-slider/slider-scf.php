<?php
/**
 * Plugin Name: Slider con SCF
 * Description: Un bloque de slider creado con Secure Custom Fields y Swiper.
 * Version: 1.0.0
 * Requires Plugins: secure-custom-fields
 * Author: Yojan Hernandez
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registra el bloque con los archivos compilados.
 */
function slider_scf_register_block() {
	register_block_type( __DIR__ . '/build' );
}
add_action( 'init', 'slider_scf_register_block' );

/**
 * Le dice a SCF dónde están los campos del bloque.
 *
 * @param array $paths Las carpetas donde SCF busca campos.
 * @return array
 */
function slider_scf_load_fields( $paths ) {
	$paths[] = __DIR__ . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'slider_scf_load_fields' );
