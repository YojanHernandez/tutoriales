<?php
/**
 * Plugin Name: Pop-up de Gutenberg
 * Description: Un bloque de pop-up creado con la etiqueta dialog del navegador.
 * Version: 1.0.0
 * Author: Yojan Hernandez
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registra el bloque con los archivos compilados.
 */
function pop_up_register_block() {
	register_block_type( __DIR__ . '/build' );
}
add_action( 'init', 'pop_up_register_block' );
