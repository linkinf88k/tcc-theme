<?php
/**
 * Small helpers used by every template.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

/**
 * URL of a file in assets/.
 *
 * @param string $path Path relative to assets/, e.g. "img/p/g1.jpg".
 */
function tcc_asset( $path ) {
	return get_theme_file_uri( 'assets/' . ltrim( $path, '/' ) );
}

/**
 * <img> for a bundled image in assets/, with its real width/height (no layout shift) and lazy loading
 * unless 'loading' is given (pass 'eager' for the first screen). Attribute order: src, given attributes, size.
 *
 * @param string $path Path relative to assets/, e.g. "img/p/g1.jpg".
 * @param array  $attr Attributes (alt, class, loading, fetchpriority…).
 */
function tcc_asset_img( $path, $attr = array() ) {
	static $sizes = array();
	$file = get_theme_file_path( 'assets/' . ltrim( $path, '/' ) );
	if ( ! isset( $sizes[ $file ] ) ) {
		$sizes[ $file ] = array();
		if ( is_readable( $file ) ) {
			if ( str_ends_with( $file, '.svg' ) ) {
				$svg = (string) file_get_contents( $file, false, null, 0, 2048 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
				if ( preg_match( '~viewBox="[\d.\s-]*?\s([\d.]+)\s+([\d.]+)"~', $svg, $m ) ) {
					$sizes[ $file ] = array( (int) $m[1], (int) $m[2] );
				}
			} else {
				$info = wp_getimagesize( $file );
				if ( $info ) {
					$sizes[ $file ] = array( $info[0], $info[1] );
				}
			}
		}
	}
	$attr = wp_parse_args( $attr, array( 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async' ) );
	if ( $sizes[ $file ] ) {
		$attr += array( 'width' => $sizes[ $file ][0], 'height' => $sizes[ $file ][1] );
	}
	$html = '<img src="' . esc_url( tcc_asset( $path ) ) . '"';
	foreach ( $attr as $key => $val ) {
		$html .= ' ' . esc_attr( $key ) . '="' . esc_attr( $val ) . '"';
	}
	return $html . '>';
}

/**
 * Map a Demo E page name ("khoa-hoc", "giao-vien-chi-tiet"...) to its WordPress URL.
 * Lets the static ports keep working while content moves into post types.
 *
 * @param string $page Demo file name without ".html".
 */
function tcc_url( $page ) {
	$archives = array(
		'giao-vien'       => 'giao_vien',
		'khoa-hoc'        => 'khoa_hoc',
		'lich-khai-giang' => 'lop_hoc',
	);
	$singles  = array(
		'giao-vien-chi-tiet'  => array( 'giao_vien', 'giao-vien' ),
		'khoa-hoc-chi-tiet'   => array( 'khoa_hoc', 'khoa-hoc' ),
		'cau-chuyen-hoc-vien' => array( 'cau_chuyen', 'hoc-vien' ),
		'bai-viet'            => array( 'post', 'tai-lieu' ),
	);

	if ( 'index' === $page ) {
		return home_url( '/' );
	}
	if ( isset( $archives[ $page ] ) ) {
		$link = get_post_type_archive_link( $archives[ $page ] );
		return $link ? $link : home_url( "/{$page}/" );
	}
	if ( isset( $singles[ $page ] ) ) {
		list( $type, $fallback ) = $singles[ $page ];
		$first = get_posts(
			array(
				'post_type'      => $type,
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'orderby'        => 'menu_order date',
				'order'          => 'ASC',
			)
		);
		return $first ? get_permalink( $first[0] ) : tcc_url( $fallback );
	}
	// Pages with a TCC template are found by template, so a renamed slug keeps working (inc/content.php).
	if ( function_exists( 'tcc_page_id' ) && tcc_page_id( $page ) ) {
		return get_permalink( tcc_page_id( $page ) );
	}
	return home_url( "/{$page}/" );
}

/**
 * Read a field. Uses Secure Custom Fields (get_field) when active, falls back to
 * post meta so the theme still renders without the plugin (e.g. right after cloning).
 *
 * @param string   $name    Field name (snake_case, see AGENTS.md).
 * @param int|null $post_id Post ID, defaults to the current post.
 * @param mixed    $fallback Value when the field is empty.
 */
function tcc_field( $name, $post_id = null, $fallback = '' ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $name, $post_id );
	} elseif ( 'option' === $post_id ) {
		$value = get_option( 'options_' . $name );
	} else {
		$value = get_post_meta( $post_id, $name, true );
	}
	return ( '' === $value || null === $value || false === $value ) ? $fallback : $value;
}

/**
 * Featured image, or the bundled demo image stored in "_tcc_demo_img" meta.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Image size.
 * @param array  $attr    Extra attributes (alt, class, loading...).
 */
function tcc_post_image( $post_id, $size = 'tcc-card', $attr = array() ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, $size, $attr );
	}
	$demo = get_post_meta( $post_id, '_tcc_demo_img', true );
	if ( ! $demo ) {
		return '';
	}
	return tcc_asset_img( 'img/' . $demo, $attr );
}

/**
 * Inline SVG icon from the Demo E set (24×24, stroke 1.8, decorative: aria-hidden).
 * Every icon in the theme comes from here; add new ones to this list instead of pasting SVG into templates.
 *
 * @param string $name Icon name.
 */
function tcc_icon( $name ) {
	$paths = array(
		// Arrows and UI.
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'prev'      => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
		'check'     => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'     => '<path d="M6 6l12 12M18 6L6 18"/>',
		'play'      => '<circle cx="12" cy="12" r="9"/><path d="M10 8.5l5.5 3.5-5.5 3.5z"/>',
		// Contact and social.
		'phone'     => '<path d="M6.5 3.5h3l1.5 4.5-2 1.5a11 11 0 0 0 5.5 5.5l1.5-2 4.5 1.5v3a2 2 0 0 1-2 2A16 16 0 0 1 4.5 5.5a2 2 0 0 1 2-2z"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3.5 6l8.5 7 8.5-7"/>',
		'zalo'      => '<rect x="3" y="4" width="18" height="16" rx="5"/><path d="M8 9.5h5l-5 5h5M15.5 9.5v5"/>',
		'messenger' => '<path d="M12 3.5c-4.8 0-8.5 3.5-8.5 8 0 2.5 1.2 4.7 3 6.2V21l3-1.6c.8.2 1.6.3 2.5.3 4.8 0 8.5-3.5 8.5-8s-3.7-8.2-8.5-8.2z"/><path d="M7.5 13.5l3-3 2.5 2 3.5-3"/>',
		'facebook'  => '<path d="M14 21v-7.5h2.6l.4-3H14V8.7c0-.9.3-1.5 1.6-1.5H17V4.5c-.3 0-1.2-.1-2.3-.1-2.3 0-3.7 1.4-3.7 3.9v2.2H8.5v3H11V21"/>',
		'tiktok'    => '<path d="M14 3.5v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3.5c.5 2.6 2.4 4.3 5 4.5"/>',
		'pin'       => '<path d="M12 21s-6.5-6-6.5-11a6.5 6.5 0 0 1 13 0c0 5-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
		'clock'     => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		// Content.
		'folder'    => '<path d="M3 6.5h6l2 2.5h10v10H3z"/>',
		'medal'     => '<circle cx="12" cy="9" r="5.5"/><path d="M8.5 13.5L7 21l5-2.5 5 2.5-1.5-7.5"/>',
		'coach'     => '<circle cx="12" cy="7" r="3.5"/><path d="M4.5 20c.8-4 3.8-6 7.5-6s6.7 2 7.5 6"/><path d="M17 4.5l3-1.5v4"/>',
		'book'      => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 0 6.5 23H20v-5"/><path d="M9 8h7M9 11.5h5"/>',
		'audio'     => '<path d="M4 10v4h3l5 4V6L7 10z"/><path d="M16 9a4 4 0 0 1 0 6M18.5 6.5a7.5 7.5 0 0 1 0 11"/>',
		'chat'      => '<path d="M4 5h16v11H9l-5 4z"/><path d="M8 9.5h8M8 12.5h5"/>',
		'chart'     => '<path d="M4 20V4M4 20h16"/><path d="M8 16l4-5 3 3 5-7"/>',
		'target'    => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $paths[ $name ] . '</svg>';
}

/**
 * Message shown only to editors when a dynamic section has no posts yet.
 *
 * @param string $what What is missing, e.g. "giáo viên".
 */
function tcc_empty_note( $what ) {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	/* translators: %s: content type */
	$text = esc_html( sprintf( __( 'Chưa có %s.', 'tcc' ), $what ) );
	if ( function_exists( 'tcc_demo_allowed' ) && tcc_demo_allowed() ) {
		$text .= sprintf( ' <a href="%s">%s</a>', esc_url( admin_url( 'themes.php?page=tcc-demo' ) ), esc_html__( 'Nhập dữ liệu mẫu', 'tcc' ) );
	}
	echo '<p class="tcc-empty-note">' . $text . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
}

/**
 * "Sample content" reminder (Demo E's .x-sample / .demo-flag notes), shown only to logged-in editors
 * so visitors never see it. Remove the call once the real content is in.
 *
 * @param string $text  Note text.
 * @param string $css_class CSS class (x-sample or demo-flag).
 * @param string $style Optional inline style kept from Demo E.
 */
function tcc_sample_note( $text, $css_class = 'x-sample', $style = '' ) {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	printf(
		'<p class="%s"%s>%s</p>',
		esc_attr( $css_class ),
		$style ? ' style="' . esc_attr( $style ) . '"' : '',
		esc_html( $text )
	);
}

/**
 * Render a static demo port from template-parts/pages/{slug}.php.
 *
 * @param string $slug Demo page name.
 * @return bool Whether a port exists.
 */
function tcc_static_page( $slug ) {
	if ( ! locate_template( "template-parts/pages/{$slug}.php" ) ) {
		return false;
	}
	get_template_part( "template-parts/pages/{$slug}" );
	return true;
}
