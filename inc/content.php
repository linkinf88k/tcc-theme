<?php
/**
 * Phase 2 content plumbing (PLAN.md phase 2): SCF options pages for the archive pages,
 * page templates, field helpers, and small queries shared by the templates.
 *
 * Field groups: acf-json/group_tcc_*.json (field keys "field_tcc_<name>").
 * Demo E copy for every field: inc/demo-data-content.php, filled by the importer (empty fields only).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

/*
 * Options pages: page text of the three archive pages (they have no WordPress page to hold fields).
 */
add_action(
	'acf/init',
	function () {
		if ( ! function_exists( 'acf_add_options_sub_page' ) ) {
			return;
		}
		$pages = array(
			'tcc-trang-khoa-hoc'  => array( 'edit.php?post_type=khoa_hoc', __( 'Trang danh sách', 'tcc' ) ),
			'tcc-trang-giao-vien' => array( 'edit.php?post_type=giao_vien', __( 'Trang danh sách', 'tcc' ) ),
			'tcc-trang-lich'      => array( 'edit.php?post_type=lop_hoc', __( 'Trang lịch khai giảng', 'tcc' ) ),
		);
		foreach ( $pages as $slug => list( $parent, $title ) ) {
			acf_add_options_sub_page(
				array(
					'page_title'  => $title,
					'menu_title'  => $title,
					'menu_slug'   => $slug,
					'parent_slug' => $parent,
					'capability'  => 'edit_posts',
					'autoload'    => true,
				)
			);
		}
	}
);

/**
 * Autoload the options-page values (kh_ / gv_ / lk_ and their SCF references), so they come with
 * WordPress' first options query instead of one query each. Values saved from the options pages are
 * autoloaded already ('autoload' => true above); this covers values written by update_field() (importer).
 */
function tcc_autoload_options() {
	global $wpdb;
	$names = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		"SELECT option_name FROM {$wpdb->options}
		WHERE option_name REGEXP '^_?options_(kh|gv|lk)_'
		AND autoload NOT IN ('yes','on','auto-on')"
	);
	if ( $names ) {
		wp_set_option_autoload_values( array_fill_keys( $names, true ) );
	}
	return count( $names );
}
add_action(
	'init',
	function () {
		if ( ! get_option( 'tcc_options_autoloaded' ) ) {
			tcc_autoload_options();
			update_option( 'tcc_options_autoloaded', 1, true );
		}
	},
	30
);

/**
 * Value from an options page (archive page text).
 *
 * @param string $name Field name.
 * @param mixed  $fallback Value when empty.
 */
function tcc_opt( $name, $fallback = '' ) {
	return tcc_field( $name, 'option', $fallback );
}

/**
 * Repeater rows as arrays (empty array when none).
 *
 * @param string     $name    Field name.
 * @param int|string $post_id Post ID or "option".
 */
function tcc_rows( $name, $post_id = null ) {
	$rows = tcc_field( $name, $post_id, array() );
	return is_array( $rows ) ? array_values( $rows ) : array();
}

/**
 * Non-empty trimmed lines of a "one per line" textarea.
 *
 * @param string $text Text.
 */
function tcc_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', explode( "\n", (string) $text ) ), 'strlen' ) );
}

/**
 * Print paragraphs from a textarea (blank line = new paragraph).
 *
 * @param string $text  Text.
 * @param string $css_class Optional class for every <p>.
 */
function tcc_paras( $text, $css_class = '' ) {
	foreach ( preg_split( '~\R\s*\R~', trim( (string) $text ) ) as $para ) {
		if ( '' !== trim( $para ) ) {
			printf( '<p%s>%s</p>', $css_class ? ' class="' . esc_attr( $css_class ) . '"' : '', esc_html( trim( $para ) ) );
		}
	}
}

/**
 * Image from an SCF image field (attachment ID), or the bundled demo image.
 *
 * @param int    $id       Attachment ID (0 = none).
 * @param string $fallback Path under assets/, e.g. "img/p/class.jpg".
 * @param array  $attr     Attributes.
 * @param string $size     Image size.
 */
function tcc_image( $id, $fallback, $attr = array(), $size = 'large' ) {
	if ( $id && wp_attachment_is_image( $id ) ) {
		return wp_get_attachment_image( $id, $size, false, $attr );
	}
	if ( ! $fallback ) {
		return '';
	}
	return tcc_asset_img( $fallback, $attr );
}

/**
 * Large story photo: the "Ảnh lớn" field, the demo photo, or the featured image (avatar).
 *
 * @param int   $story_id Story ID.
 * @param array $attr     Attributes.
 */
function tcc_story_photo( $story_id, $attr = array() ) {
	$photo = (int) tcc_field( 'story_photo', $story_id, 0 );
	if ( $photo ) {
		return tcc_image( $photo, '', $attr, 'large' );
	}
	$demo = get_post_meta( $story_id, '_tcc_demo_photo', true );
	return $demo ? tcc_image( 0, 'img/' . $demo, $attr ) : tcc_post_image( $story_id, 'large', $attr );
}

/*
 * Page templates. Pages are matched to their layout by template (Page attributes › Template),
 * so renaming a page or its slug no longer drops the design.
 */

/**
 * TCC page templates: Demo E page name => template file.
 */
function tcc_page_templates() {
	return array(
		'gioi-thieu' => 'page-templates/tpl-gioi-thieu.php',
		'lo-trinh'   => 'page-templates/tpl-lo-trinh.php',
		'hoc-vien'   => 'page-templates/tpl-hoc-vien.php',
		'tai-lieu'   => 'page-templates/tpl-tai-lieu.php',
		'lien-he'    => 'page-templates/tpl-lien-he.php',
	);
}

/**
 * ID of the published page using a TCC template (0 if none).
 *
 * @param string $page Demo E page name, e.g. "lien-he".
 */
function tcc_page_id( $page ) {
	static $map = null;
	if ( null === $map ) {
		// One query for all TCC templates (oldest page wins if two use the same template).
		$map = array();
		$ids = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'ID',
				'order'          => 'DESC',
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => array_values( tcc_page_templates() ), // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_compare'   => 'IN',
			)
		);
		$by_tpl = array_flip( tcc_page_templates() );
		foreach ( $ids as $p ) {
			$tpl = get_post_meta( $p->ID, '_wp_page_template', true );
			if ( isset( $by_tpl[ $tpl ] ) ) {
				$map[ $by_tpl[ $tpl ] ] = $p->ID;
			}
		}
	}
	return $map[ $page ] ?? 0;
}

// Existing sites: give the pages created before phase 2 their template once (matched by slug).
add_action(
	'init',
	function () {
		if ( get_option( 'tcc_page_templates_set' ) ) {
			return;
		}
		foreach ( tcc_page_templates() as $slug => $tpl ) {
			$page = get_page_by_path( $slug );
			if ( $page && ! get_post_meta( $page->ID, '_wp_page_template', true ) ) {
				update_post_meta( $page->ID, '_wp_page_template', $tpl );
			}
		}
		// Short mobile label of the "gt" level tab (schedule-board.php reads the term description).
		$gt = get_term_by( 'slug', 'gt', 'trinh_do' );
		if ( $gt && '' === $gt->description ) {
			wp_update_term( $gt->term_id, 'trinh_do', array( 'description' => 'Giao tiếp' ) );
		}
		update_option( 'tcc_page_templates_set', 1, false );
	},
	20
);

// Pages built from fields (TCC templates) and the homepage (Customizer) do not show the editor text:
// hide the editor there and say where the content is edited.
add_action(
	'load-post.php',
	function () {
		$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
		if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
			return;
		}
		$is_front = (int) get_option( 'page_on_front' ) === $post_id;
		if ( ! $is_front && ! in_array( get_page_template_slug( $post_id ), tcc_page_templates(), true ) ) {
			return;
		}
		remove_post_type_support( 'page', 'editor' );
		add_action(
			'admin_notices',
			function () use ( $is_front ) {
				$text = $is_front
					? __( 'Nội dung trang chủ sửa ở Giao diện › Tùy biến (các mục "Trang chủ: …").', 'tcc' )
					: __( 'Trang này dùng mẫu TCC: nội dung sửa ở các ô bên dưới (Đầu trang và các mục của trang).', 'tcc' );
				echo '<div class="notice notice-info"><p>' . esc_html( $text ) . '</p></div>';
			}
		);
	}
);

// Category archives: same 3-column grid as the Tài liệu page (9 per page).
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && $query->is_category() ) {
			$query->set( 'posts_per_page', 9 );
		}
	}
);

/*
 * Shared small queries and text helpers.
 */

/**
 * Next classes (start date today or later), optionally only for some courses.
 *
 * @param int[] $course_ids Course IDs (empty = all).
 * @param int   $limit      Max classes.
 * @return WP_Post[]
 */
function tcc_upcoming_classes( $course_ids = array(), $limit = 3 ) {
	$meta = array(
		array(
			'key'     => 'class_start_date',
			'value'   => wp_date( 'Ymd' ),
			'compare' => '>=',
		),
	);
	if ( $course_ids ) {
		$meta[] = array(
			'key'     => 'class_course',
			'value'   => array_map( 'intval', $course_ids ),
			'compare' => 'IN',
		);
	}
	return get_posts(
		array(
			'post_type'      => 'lop_hoc',
			'posts_per_page' => $limit,
			'meta_key'       => 'class_start_date', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => $meta, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

/**
 * Start date of a class as "d/m" ('' if not set).
 *
 * @param int $class_id Class ID.
 */
function tcc_class_date( $class_id ) {
	$date = DateTime::createFromFormat( 'Ymd', (string) tcc_field( 'class_start_date', $class_id ) );
	return $date ? $date->format( 'd/m' ) : '';
}

/**
 * Teacher name without the degree prefix ("ThS. Lê Gia Hân" -> "Lê Gia Hân").
 *
 * @param int $teacher_id Teacher ID.
 */
function tcc_teacher_name( $teacher_id ) {
	return preg_replace( '~^(?:PGS\.\s*)?(?:TS|ThS|CN|GS)\.\s*~u', '', get_the_title( $teacher_id ) );
}

/**
 * Reading time in minutes: the post's own number, or about 200 words per minute.
 *
 * @param int $post_id Post ID.
 */
function tcc_read_time( $post_id ) {
	$set = (int) tcc_field( 'post_read_time', $post_id, 0 );
	if ( $set > 0 ) {
		return $set;
	}
	$words = count( preg_split( '~\s+~u', trim( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) ), -1, PREG_SPLIT_NO_EMPTY ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Add ids to the h2 headings of a post and return [ content, [ id => heading text ] ] for the table of contents.
 *
 * @param string $content Rendered post content.
 */
function tcc_toc( $content ) {
	$toc     = array();
	$content = preg_replace_callback(
		'~<h2([^>]*)>(.*?)</h2>~is',
		function ( $m ) use ( &$toc ) {
			$text = trim( wp_strip_all_tags( $m[2] ) );
			if ( preg_match( '~\sid="([^"]+)"~', $m[1], $id ) ) {
				$id = $id[1];
			} else {
				$id = sanitize_title( $text );
				$m[1] .= ' id="' . esc_attr( $id ) . '"';
			}
			$toc[ $id ] = preg_replace( '~^\d+\.\s*~', '', $text );
			return '<h2' . $m[1] . '>' . $m[2] . '</h2>';
		},
		$content
	);
	return array( $content, $toc );
}

/**
 * Initials for the small avatar ("Khánh Vy" -> "KV", "ThS. Trần Hoài An" -> "TA").
 *
 * @param string $name Name.
 */
function tcc_initials( $name ) {
	$words = preg_split( '~\s+~u', trim( preg_replace( '~^(?:PGS\.\s*)?(?:TS|ThS|CN|GS)\.\s*~u', '', $name ) ) );
	$first = mb_substr( (string) reset( $words ), 0, 1 );
	$last  = count( $words ) > 1 ? mb_substr( (string) end( $words ), 0, 1 ) : '';
	return mb_strtoupper( $first . $last );
}
