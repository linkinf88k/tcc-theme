<?php
/**
 * Theme supports, menus, image sizes.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'tcc', TCC_DIR . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );

		register_nav_menus(
			array(
				'primary'        => __( 'Menu chính', 'tcc' ),
				'footer_about'   => __( 'Footer: Về chúng tôi', 'tcc' ),
				'footer_courses' => __( 'Footer: Khóa học', 'tcc' ),
				'footer_support' => __( 'Footer: Hỗ trợ', 'tcc' ),
			)
		);

		add_image_size( 'tcc-card', 640, 480, true );
		add_image_size( 'tcc-portrait', 480, 600, true );
	}
);

// Vietnamese is the site language: make sure <html lang> is "vi" even on a fresh install.
add_filter(
	'language_attributes',
	function ( $output ) {
		return preg_replace( '/lang="[^"]*"/', 'lang="vi"', $output );
	}
);
