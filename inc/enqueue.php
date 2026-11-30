<?php
/**
 * Styles and scripts. assets/css/style.css and assets/js/script.js are the
 * Demo E files, enqueued unchanged. Put WordPress-only CSS in theme.css.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		$ver = TCC_VERSION;
		wp_enqueue_style( 'tcc-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@500;600;700;800;900&family=Noto+Sans+SC:wght@500;700&family=Noto+Serif+SC:wght@700&display=swap', array(), null );
		wp_enqueue_style( 'tcc-style', tcc_asset( 'css/style.css' ), array( 'tcc-fonts' ), $ver );
		wp_enqueue_style( 'tcc-theme', tcc_asset( 'css/theme.css' ), array( 'tcc-style' ), $ver );
		wp_enqueue_script( 'tcc-script', tcc_asset( 'js/script.js' ), array(), $ver, array( 'in_footer' => true ) );
		// WordPress-only behaviour (lead form submission); script.js stays the Demo E file.
		wp_enqueue_script( 'tcc-theme', tcc_asset( 'js/theme.js' ), array( 'tcc-script' ), $ver, array( 'in_footer' => true ) );
	}
);

add_filter(
	'wp_resource_hints',
	function ( $urls, $relation ) {
		if ( 'preconnect' === $relation ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		}
		return $urls;
	},
	10,
	2
);

// Demo E styles WordPress' block library does not need on the front end.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_singular( 'post' ) ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
	},
	100
);
