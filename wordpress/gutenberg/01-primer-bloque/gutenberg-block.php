<?php
/**
 * Plugin Name: Mi bloque Gutenberg
 * Description: Un primer bloque de Gutenberg que muestra un saludo.
 * Version: 1.0.0
 * Author: Yojan Hernandez
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registra el bloque con los archivos compilados.
 */
function gutenberg_block_init() {
	register_block_type( __DIR__ . '/build/blocks/hello-world' );
}
add_action( 'init', 'gutenberg_block_init' );
