<?php
/**
 * One-click demo content: Appearance > "Dữ liệu mẫu TCC" (or `wp tcc demo`).
 * Creates terms, teachers, courses, classes, stories, the pages, the front page
 * setting and the primary menu, using the Demo E copy in inc/demo-data.json.
 * Safe to run twice: existing items (same title) are skipped.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the importer is offered (PLAN.md 4.4): not on production, so nobody fills the live site with
 * sample teachers and classes by mistake. WordPress reports "production" when WP_ENVIRONMENT_TYPE is not set,
 * so a staging server needs `define( 'WP_ENVIRONMENT_TYPE', 'staging' );` (LocalWP sets "local"), or
 * `define( 'TCC_DEMO', true );` to force it.
 */
function tcc_demo_allowed() {
	if ( defined( 'TCC_DEMO' ) ) {
		return (bool) TCC_DEMO;
	}
	return 'production' !== wp_get_environment_type();
}

/**
 * Create or find a post by title.
 *
 * @param string $type  Post type.
 * @param string $title Title.
 * @param array  $extra Extra wp_insert_post args.
 * @return array [ id, created ]
 */
function tcc_demo_post( $type, $title, $extra = array() ) {
	$found = get_posts(
		array(
			'post_type'      => $type,
			'title'          => $title,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( $found ) {
		return array( $found[0], false );
	}
	$id = wp_insert_post(
		array_merge(
			array(
				'post_type'   => $type,
				'post_title'  => $title,
				'post_status' => 'publish',
			),
			$extra
		)
	);
	return array( $id, true );
}

/**
 * Import everything. Returns a short report.
 */
function tcc_import_demo() {
	$data  = json_decode( file_get_contents( TCC_DIR . '/inc/demo-data.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$count = 0;

	$terms = array(
		'nhom_khoa_hoc' => array( 'cert' => 'Nền tảng & chứng chỉ', 'work' => 'Giao tiếp & công việc', 'org' => 'Trẻ em, doanh nghiệp, trường học' ),
		'trinh_do'      => array( '12' => 'HSK 1–2', '34' => 'HSK 3–4', '56' => 'HSK 5–6', 'gt' => 'Giao tiếp – HSKK' ),
		'co_so'         => array( 'cs1' => 'Cơ sở 1', 'cs2' => 'Cơ sở 2', 'online' => 'Online' ),
	);
	foreach ( $terms as $tax => $list ) {
		foreach ( $list as $slug => $name ) {
			if ( ! term_exists( (string) $slug, $tax ) ) {
				wp_insert_term( $name, $tax, array( 'slug' => (string) $slug ) );
			}
		}
	}
	tcc_seed_campuses(); // Campus address, phone, hours, map (inc/contact.php); skips campuses already filled.

	foreach ( $data['teachers'] as $i => $t ) {
		list( $id, $new ) = tcc_demo_post( 'giao_vien', $t['title'], array( 'menu_order' => $i ) );
		if ( ! $new ) {
			continue;
		}
		++$count;
		update_post_meta( $id, '_tcc_demo_img', $t['img'] );
		update_post_meta( $id, 'teacher_degree', $t['degree'] );
		update_post_meta( $id, 'teacher_title', $t['subtitle'] );
		update_post_meta( $id, 'teacher_role', $t['role'] );
		update_post_meta( $id, 'teacher_quote', $t['quote'] );
		update_post_meta( $id, 'teacher_spec', $t['spec'] );
		update_post_meta( $id, 'teacher_is_lead', $t['lead'] );
	}

	foreach ( $data['courses'] as $i => $c ) {
		list( $id, $new ) = tcc_demo_post( 'khoa_hoc', $c['title'], array( 'menu_order' => $i, 'post_excerpt' => $c['excerpt'] ) );
		if ( ! $new ) {
			continue;
		}
		++$count;
		update_post_meta( $id, '_tcc_demo_img', $c['img'] );
		update_post_meta( $id, 'course_han', $c['han'] );
		update_post_meta( $id, 'course_pinyin', $c['pinyin'] );
		update_post_meta( $id, 'course_badge', $c['badge'] );
		wp_set_object_terms( $id, $c['cats'], 'nhom_khoa_hoc' );
	}

	foreach ( $data['classes'] as $c ) {
		list( $id, $new ) = tcc_demo_post( 'lop_hoc', $c['title'] );
		if ( ! $new ) {
			continue;
		}
		++$count;
		update_post_meta( $id, 'class_start_date', str_replace( '-', '', $c['date'] ) );
		update_post_meta( $id, 'class_time', $c['time'] );
		update_post_meta( $id, 'class_mode', $c['mode'] );
		update_post_meta( $id, 'class_seats', $c['seats'] );
		wp_set_object_terms( $id, (string) $c['level'], 'trinh_do' );
		wp_set_object_terms( $id, $c['campus'], 'co_so' );
	}

	foreach ( $data['stories'] as $i => $s ) {
		list( $id, $new ) = tcc_demo_post( 'cau_chuyen', $s['title'], array( 'menu_order' => $i ) );
		if ( ! $new ) {
			continue;
		}
		++$count;
		update_post_meta( $id, '_tcc_demo_img', $s['img'] );
		update_post_meta( $id, 'story_quote', $s['quote'] );
		update_post_meta( $id, 'story_meta', $s['meta'] );
		update_post_meta( $id, 'story_score', $s['score'] );
	}

	// Pages (slug => title). Their layout comes from template-parts/pages/{slug}.php.
	$pages = array(
		'trang-chu'  => 'Trang chủ',
		'gioi-thieu' => 'Giới thiệu',
		'lo-trinh'   => 'Lộ trình học',
		'hoc-vien'   => 'Học viên',
		'tai-lieu'   => 'Tài liệu',
		'lien-he'    => 'Liên hệ',
	);
	$page_ids = array();
	foreach ( $pages as $slug => $title ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$page_ids[ $slug ] = $existing->ID;
			continue;
		}
		$page_ids[ $slug ] = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_title'  => $title,
				'post_name'   => $slug,
				'post_status' => 'publish',
			)
		);
		++$count;
	}
	update_option( 'blogname', 'The Chinese Coach' );
	update_option( 'blogdescription', 'Học tiếng Trung chuẩn HSK 3.0' );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_ids['trang-chu'] );

	tcc_demo_post(
		'post',
		'3 lỗi thanh điệu người Việt hay mắc và cách sửa',
		array(
			'post_name'    => 'bai-viet-mau',
			'post_content' => 'Bài viết mẫu. Nội dung hiển thị theo template của Demo E.',
		)
	);

	$count += tcc_demo_fill();
	tcc_demo_menu( $page_ids );
	flush_rewrite_rules();

	return $count;
}

/**
 * Find a post ID by type and exact title (0 if none).
 *
 * @param string $type  Post type.
 * @param string $title Title.
 */
function tcc_demo_find( $type, $title ) {
	$ids = get_posts(
		array(
			'post_type'      => $type,
			'title'          => $title,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Resolve references in demo values: [ post_type, title ] -> ID, [ post_type, [ titles ] ] -> IDs,
 * [ 'url', demo page ] -> URL. Repeater rows are resolved recursively.
 *
 * @param mixed $value Value.
 */
function tcc_demo_resolve( $value ) {
	if ( ! is_array( $value ) ) {
		return $value;
	}
	if ( 2 === count( $value ) && isset( $value[0] ) && in_array( $value[0], array( 'khoa_hoc', 'giao_vien', 'cau_chuyen', 'url' ), true ) ) {
		if ( 'url' === $value[0] ) {
			return tcc_url( $value[1] );
		}
		if ( is_array( $value[1] ) ) {
			return array_values( array_filter( array_map( fn( $t ) => tcc_demo_find( $value[0], $t ), $value[1] ) ) );
		}
		return tcc_demo_find( $value[0], $value[1] );
	}
	return array_map( 'tcc_demo_resolve', $value );
}

/**
 * Set SCF fields (keys field_tcc_<name>) that were never saved on this object. Never overwrites,
 * so client edits (even an emptied field) survive a second import.
 *
 * @param int|string $target Post ID or "option".
 * @param array      $fields Field name => value.
 */
function tcc_demo_set( $target, $fields ) {
	if ( ! function_exists( 'update_field' ) ) {
		return;
	}
	foreach ( $fields as $name => $value ) {
		$saved = 'option' === $target ? false !== get_option( 'options_' . $name ) : metadata_exists( 'post', $target, $name );
		if ( ! $saved ) {
			update_field( 'field_tcc_' . $name, tcc_demo_resolve( $value ), $target );
		}
	}
}

/**
 * Phase-2 demo content (inc/demo-data-content.php): terms, detail fields, extra stories and articles,
 * page fields and templates, options pages. Fills only what is missing. Returns the number of items created.
 */
function tcc_demo_fill() {
	$d     = require TCC_DIR . '/inc/demo-data-content.php';
	$count = 0;

	foreach ( $d['terms'] as $tax => $list ) {
		foreach ( $list as $slug => $name ) {
			if ( ! term_exists( (string) $slug, $tax ) ) {
				wp_insert_term( $name, $tax, array( 'slug' => (string) $slug ) );
			}
		}
	}
	$gt = get_term_by( 'slug', 'gt', 'trinh_do' );
	if ( $gt && '' === $gt->description ) {
		wp_update_term( $gt->term_id, 'trinh_do', array( 'description' => 'Giao tiếp' ) );
	}

	foreach ( $d['courses'] as $title => $fields ) {
		$id = tcc_demo_find( 'khoa_hoc', $title );
		if ( $id ) {
			tcc_demo_set( $id, $fields );
		}
	}
	foreach ( $d['classes'] as $title => $course ) {
		$id = tcc_demo_find( 'lop_hoc', $title );
		if ( $id ) {
			tcc_demo_set( $id, array( 'class_course' => array( 'khoa_hoc', $course ) ) );
		}
	}

	foreach ( $d['teachers'] as $title => $t ) {
		$id = tcc_demo_find( 'giao_vien', $title );
		if ( ! $id ) {
			continue;
		}
		$post = get_post( $id );
		$args = array( 'ID' => $id );
		if ( '' === $post->post_excerpt ) {
			$args['post_excerpt'] = $t[0];
		}
		if ( ! empty( $t[3] ) && '' === trim( $post->post_content ) ) {
			$args['post_content'] = $t[3];
		}
		if ( count( $args ) > 1 ) {
			wp_update_post( $args );
		}
		if ( ! get_the_terms( $id, 'chuyen_mon' ) ) {
			wp_set_object_terms( $id, $t[1], 'chuyen_mon' );
		}
		tcc_demo_set( $id, $t[2] );
	}

	foreach ( $d['stories'] as $title => $s ) {
		$extra = $s[4] ?? array();
		$id    = tcc_demo_find( 'cau_chuyen', $title );
		if ( ! $id && $extra ) {
			$id = wp_insert_post(
				array(
					'post_type'    => 'cau_chuyen',
					'post_title'   => $title,
					'post_status'  => 'publish',
					'menu_order'   => $extra['order'],
					'post_content' => $extra['content'] ?? '',
				)
			);
			update_post_meta( $id, '_tcc_demo_img', $s[2] );
			update_post_meta( $id, 'story_meta', $extra['meta'] );
			update_post_meta( $id, 'story_score', $extra['score'] );
			++$count;
		}
		if ( ! $id ) {
			continue;
		}
		if ( '' === get_post_field( 'post_excerpt', $id ) ) {
			wp_update_post( array( 'ID' => $id, 'post_excerpt' => $s[0] ) );
		}
		if ( ! get_the_terms( $id, 'nhom_cau_chuyen' ) ) {
			wp_set_object_terms( $id, $s[1], 'nhom_cau_chuyen' );
		}
		if ( ! get_post_meta( $id, '_tcc_demo_photo', true ) && get_post_meta( $id, '_tcc_demo_img', true ) ) {
			update_post_meta( $id, '_tcc_demo_photo', $s[2] );
		}
		tcc_demo_set( $id, $s[3] );
	}

	$i = 0;
	foreach ( $d['posts'] as $slug => $p ) {
		$id = (int) ( get_page_by_path( $slug, OBJECT, 'post' )->ID ?? 0 );
		if ( ! $id ) {
			$id = tcc_demo_find( 'post', $p[0] );
		}
		if ( ! $id ) {
			$id = wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_title'   => $p[0],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_date'    => wp_date( 'Y-m-d H:i:s', time() - ( ++$i ) * HOUR_IN_SECONDS ),
					'post_content' => '<p>Bài viết mẫu, nội dung đang được biên soạn.</p>',
				)
			);
			++$count;
		}
		$post = get_post( $id );
		if ( ! empty( $p[6] ) && ( '' === trim( $post->post_content ) || str_starts_with( $post->post_content, 'Bài viết mẫu. Nội dung hiển thị theo template' ) ) ) {
			wp_update_post( array( 'ID' => $id, 'post_content' => $p[6] ) );
		}
		if ( ! empty( $p[5] ) && '' === $post->post_excerpt ) {
			wp_update_post( array( 'ID' => $id, 'post_excerpt' => $p[5] ) );
		}
		$cats = wp_get_post_categories( $id );
		if ( ! $cats || array( (int) get_option( 'default_category' ) ) === $cats ) {
			$term = get_term_by( 'slug', $p[1], 'category' );
			if ( $term ) {
				wp_set_post_categories( $id, array( $term->term_id ) );
			}
		}
		if ( ! get_post_meta( $id, '_tcc_demo_img', true ) && ! has_post_thumbnail( $id ) ) {
			update_post_meta( $id, '_tcc_demo_img', $p[2] );
		}
		tcc_demo_set( $id, array_merge( array( 'image_caption' => $p[3], 'post_read_time' => $p[4] ), $p[7] ?? array() ) );
		if ( ! empty( $p[8] ) && ! get_option( 'sticky_posts' ) ) {
			stick_post( $id );
		}
	}

	foreach ( $d['pages'] as $slug => $fields ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			continue;
		}
		if ( ! get_post_meta( $page->ID, '_wp_page_template', true ) || 'default' === get_post_meta( $page->ID, '_wp_page_template', true ) ) {
			update_post_meta( $page->ID, '_wp_page_template', tcc_page_templates()[ $slug ] );
		}
		tcc_demo_set( $page->ID, $fields );
	}

	tcc_demo_set( 'option', $d['options'] );
	tcc_autoload_options();

	return $count;
}

/**
 * Primary menu matching Demo E. "Khóa học" gets the CSS class has-mega.
 *
 * @param array $page_ids Page IDs by slug.
 */
function tcc_demo_menu( $page_ids ) {
	if ( has_nav_menu( 'primary' ) ) {
		return;
	}
	$menu_id = wp_create_nav_menu( 'Menu chính' );
	if ( is_wp_error( $menu_id ) ) {
		$menu    = wp_get_nav_menu_object( 'Menu chính' );
		$menu_id = $menu ? $menu->term_id : 0;
	}
	if ( ! $menu_id ) {
		return;
	}
	$add = function ( $title, $args, $parent_id = 0 ) use ( $menu_id ) {
		return wp_update_nav_menu_item(
			$menu_id,
			0,
			array_merge(
				array(
					'menu-item-title'     => $title,
					'menu-item-status'    => 'publish',
					'menu-item-parent-id' => $parent_id,
				),
				$args
			)
		);
	};
	$page    = function ( $slug ) use ( $page_ids ) {
		return array(
			'menu-item-type'      => 'post_type',
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $page_ids[ $slug ],
		);
	};
	$archive = function ( $type ) {
		return array(
			'menu-item-type'   => 'post_type_archive',
			'menu-item-object' => $type,
		);
	};

	$add( 'Trang chủ', $page( 'trang-chu' ) );
	$about = $add( 'Giới thiệu', $page( 'gioi-thieu' ) );
	$add( 'Về The Chinese Coach', $page( 'gioi-thieu' ), $about );
	$add( 'Đội ngũ giáo viên', $archive( 'giao_vien' ), $about );
	$add( 'Khóa học', array_merge( $archive( 'khoa_hoc' ), array( 'menu-item-classes' => 'has-mega' ) ) );
	$add( 'Lộ trình', $page( 'lo-trinh' ) );
	$add( 'Lịch khai giảng', $archive( 'lop_hoc' ) );
	$add( 'Học viên', $page( 'hoc-vien' ) );
	$add( 'Tài liệu', $page( 'tai-lieu' ) );
	$add( 'Liên hệ', $page( 'lien-he' ) );

	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

add_action(
	'admin_menu',
	function () {
		if ( ! tcc_demo_allowed() ) {
			return;
		}
		add_theme_page( 'Dữ liệu mẫu TCC', 'Dữ liệu mẫu TCC', 'manage_options', 'tcc-demo', 'tcc_demo_screen' );
	}
);

/**
 * Admin screen with one button.
 */
function tcc_demo_screen() {
	$done = null;
	if ( isset( $_POST['tcc_demo'] ) && check_admin_referer( 'tcc_demo' ) && current_user_can( 'manage_options' ) && tcc_demo_allowed() ) {
		$done = tcc_import_demo();
	}
	echo '<div class="wrap"><h1>Dữ liệu mẫu TCC</h1>';
	if ( null !== $done ) {
		printf( '<div class="notice notice-success"><p>%s</p></div>', esc_html( sprintf( 'Đã tạo %d mục. Xem trang chủ để kiểm tra.', $done ) ) );
	}
	echo '<p>Tạo giáo viên, khóa học, lịch khai giảng, câu chuyện học viên, các trang và menu chính theo nội dung Demo E. Mục nào đã có (trùng tiêu đề) sẽ được bỏ qua.</p>';
	echo '<form method="post">';
	wp_nonce_field( 'tcc_demo' );
	submit_button( 'Nhập dữ liệu mẫu', 'primary', 'tcc_demo' );
	echo '</form></div>';
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'tcc demo',
		function () {
			if ( ! tcc_demo_allowed() ) {
				WP_CLI::error( 'Demo import is off on production. Set WP_ENVIRONMENT_TYPE to local/staging or define TCC_DEMO as true.' );
			}
			WP_CLI::success( sprintf( 'Imported %d items.', tcc_import_demo() ) );
		}
	);
}
