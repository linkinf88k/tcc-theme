<?php
/**
 * Make wp_nav_menu() print the Demo E menu markup:
 *  - items with children get "has-sub", their sub-menu gets class "sub";
 *  - an item with the CSS class "has-mega" (Appearance > Menus > CSS Classes)
 *    prints template-parts/nav-mega.php instead of a sub-menu.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'nav_menu_css_class',
	function ( $classes, $item, $args ) {
		if ( isset( $args->theme_location ) && 'primary' === $args->theme_location
			&& ( in_array( 'menu-item-has-children', $classes, true ) || in_array( 'has-mega', $classes, true ) ) ) {
			$classes[] = 'has-sub';
		}
		return $classes;
	},
	10,
	3
);

add_filter(
	'nav_menu_submenu_css_class',
	function ( $classes, $args ) {
		return ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) ? array( 'sub' ) : $classes;
	},
	10,
	2
);

add_filter(
	'walker_nav_menu_start_el',
	function ( $output, $item, $depth, $args ) {
		if ( 0 === $depth && isset( $args->theme_location ) && 'primary' === $args->theme_location
			&& in_array( 'has-mega', (array) $item->classes, true ) ) {
			ob_start();
			get_template_part( 'template-parts/nav-mega' );
			$output .= ob_get_clean();
		}
		return $output;
	},
	10,
	4
);

/**
 * Primary menu, or the Demo E menu when none is assigned yet.
 */
function tcc_primary_menu() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'items_wrap'     => '<ul>%3$s</ul>',
				'depth'          => 2,
			)
		);
		return;
	}
	get_template_part( 'template-parts/nav-fallback' );
}

/**
 * Footer column: assigned menu, or the given fallback links.
 *
 * @param string $location Menu location.
 * @param array  $fallback [ label => demo page ].
 */
function tcc_footer_menu( $location, $fallback ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'depth'          => 1,
			)
		);
		return;
	}
	echo '<ul>';
	foreach ( $fallback as $label => $page ) {
		list( $slug, $hash ) = array_pad( explode( '#', $page, 2 ), 2, '' );
		printf( '<li><a href="%s">%s</a></li>', esc_url( tcc_url( $slug ) . ( $hash ? '#' . $hash : '' ) ), esc_html( $label ) );
	}
	echo '</ul>';
}
