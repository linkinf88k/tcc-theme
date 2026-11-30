<?php
/**
 * Custom post types and taxonomies (slugs fixed in AGENTS.md).
 * Term slugs are what the front-end JS filters read: keep them stable.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register post types and taxonomies.
 */
function tcc_register_types() {
	$types = array(
		'giao_vien'  => array( __( 'Giáo viên', 'tcc' ), 'giao-vien', 'giao-vien', 'dashicons-welcome-learn-more' ),
		'khoa_hoc'   => array( __( 'Khóa học', 'tcc' ), 'khoa-hoc', 'khoa-hoc', 'dashicons-book-alt' ),
		'lop_hoc'    => array( __( 'Lịch khai giảng', 'tcc' ), 'lop-hoc', 'lich-khai-giang', 'dashicons-calendar-alt' ),
		'cau_chuyen' => array( __( 'Câu chuyện học viên', 'tcc' ), 'cau-chuyen', false, 'dashicons-format-quote' ),
	);
	foreach ( $types as $type => list( $label, $slug, $archive, $icon ) ) {
		register_post_type(
			$type,
			array(
				'label'        => $label,
				'labels'       => array(
					'name'          => $label,
					'singular_name' => $label,
					'add_new_item'  => __( 'Thêm mới', 'tcc' ),
					'edit_item'     => __( 'Sửa', 'tcc' ),
				),
				'public'       => true,
				'show_in_rest' => true,
				'menu_icon'    => $icon,
				'has_archive'  => $archive,
				'rewrite'      => array(
					'slug'       => $slug,
					'with_front' => false,
				),
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			)
		);
	}

	$taxes = array(
		// taxonomy => [label, post type, rewrite slug]. Term slugs: cert | work | org.
		'nhom_khoa_hoc' => array( __( 'Nhóm khóa học', 'tcc' ), 'khoa_hoc', 'nhom-khoa-hoc' ),
		// Term slugs: 12 | 34 | 56 | gt  (tab ids t-12/p-12 ...).
		'trinh_do'      => array( __( 'Trình độ', 'tcc' ), 'lop_hoc', 'trinh-do' ),
		// Term slugs: cs1 | cs2 | online  (data-campus).
		'co_so'         => array( __( 'Cơ sở', 'tcc' ), 'lop_hoc', 'co-so' ),
		// Teacher list chips (data-cat). Term slugs: base | exam | talk | work | kids.
		'chuyen_mon'    => array( __( 'Chuyên môn', 'tcc' ), 'giao_vien', 'chuyen-mon' ),
		// Story chips on the Học viên page (data-cat). Term slugs: hsk | study | work.
		'nhom_cau_chuyen' => array( __( 'Nhóm câu chuyện', 'tcc' ), 'cau_chuyen', 'nhom-cau-chuyen' ),
	);
	foreach ( $taxes as $tax => list( $label, $type, $slug ) ) {
		register_taxonomy(
			$tax,
			$type,
			array(
				'label'             => $label,
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				// No public term pages: the terms only feed filters and tabs (PLAN.md 1.4, thin pages).
				'publicly_queryable' => false,
				'show_in_nav_menus' => false,
				'rewrite'           => false,
			)
		);
	}
}
add_action( 'init', 'tcc_register_types' );

// A class has no page of its own: send /lop-hoc/<slug>/ to the schedule (301).
add_action(
	'template_redirect',
	function () {
		if ( is_singular( 'lop_hoc' ) ) {
			wp_safe_redirect( tcc_url( 'lich-khai-giang' ), 301 );
			exit;
		}
	}
);

// Keep classes out of the WordPress sitemap (taxonomies above drop out by themselves).
add_filter(
	'wp_sitemaps_post_types',
	function ( $types ) {
		unset( $types['lop_hoc'] );
		return $types;
	}
);

// No author sitemap: it only lists admin usernames, there are no author pages worth indexing.
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);

// Rebuild rewrite rules once after an update that changes post types or taxonomies (bump the number).
add_action(
	'init',
	function () {
		$version = '3';
		if ( get_option( 'tcc_rewrite_version' ) !== $version ) {
			flush_rewrite_rules( false );
			update_option( 'tcc_rewrite_version', $version, true );
		}
	},
	99
);

add_action(
	'after_switch_theme',
	function () {
		tcc_register_types();
		flush_rewrite_rules();
	}
);

// Show every item on the archive pages (lists are short, the JS filters them client-side).
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}
		if ( $query->is_post_type_archive( array( 'giao_vien', 'khoa_hoc', 'lop_hoc' ) ) ) {
			$query->set( 'posts_per_page', -1 );
			$query->set( 'orderby', 'menu_order date' );
			$query->set( 'order', 'ASC' );
		}
	}
);
