<?php
/**
 * Styles and scripts. assets/css/style.css and assets/js/script.js are the
 * Demo E files, enqueued unchanged. Put WordPress-only CSS in theme.css, JS in theme.js.
 *
 * - Inter + Montserrat are self-hosted (assets/css/fonts.css, assets/fonts/); only the Chinese fonts
 *   (Noto Sans SC 500/700, Noto Serif SC 700) load from Google Fonts, which slices them so a page only
 *   downloads the characters it shows.
 * - Every asset is versioned by its modification time, so a deploy reaches visitors at once.
 * - Scripts are deferred (they only enhance the page).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for an asset: its modification time (falls back to the theme version).
 *
 * @param string $path Path relative to assets/.
 */
function tcc_asset_ver( $path ) {
	$file = get_theme_file_path( 'assets/' . $path );
	return file_exists( $file ) ? (string) filemtime( $file ) : TCC_VERSION;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'tcc-fonts', tcc_asset( 'css/fonts.css' ), array(), tcc_asset_ver( 'css/fonts.css' ) );
		wp_enqueue_style( 'tcc-fonts-han', 'https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@500;700&family=Noto+Serif+SC:wght@700&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_enqueue_style( 'tcc-style', tcc_asset( 'css/style.css' ), array( 'tcc-fonts' ), tcc_asset_ver( 'css/style.css' ) );
		wp_enqueue_style( 'tcc-theme', tcc_asset( 'css/theme.css' ), array( 'tcc-style' ), tcc_asset_ver( 'css/theme.css' ) );
		wp_enqueue_script( 'tcc-script', tcc_asset( 'js/script.js' ), array(), tcc_asset_ver( 'js/script.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		// WordPress-only behaviour (lead form, accessibility, share); script.js stays the Demo E file.
		wp_enqueue_script( 'tcc-theme', tcc_asset( 'js/theme.js' ), array( 'tcc-script' ), tcc_asset_ver( 'js/theme.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

// Preload the two font files every page needs first (Latin + Vietnamese body text; headings load next).
add_action(
	'wp_head',
	function () {
		foreach ( array( 'inter-latin', 'inter-vietnamese' ) as $font ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( tcc_asset( "fonts/{$font}.woff2" ) ) );
		}
	},
	2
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
