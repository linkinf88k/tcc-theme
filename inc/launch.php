<?php
/**
 * Go-live checklist on the Dashboard (PLAN.md 1.7): lists Demo E placeholders that are still live,
 * with a link to where each one is fixed. Shown to administrators only; disappears when everything is filled.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

/**
 * Placeholders still on the site.
 *
 * @return array[] Each: [ message, fix URL ].
 */
function tcc_launch_issues() {
	$issues  = array();
	$contact = admin_url( 'customize.php?autofocus[section]=tcc_contact' );

	if ( str_starts_with( preg_replace( '~\D~', '', tcc_contact( 'hotline' ) ), '0900000' ) ) {
		$issues[] = array( __( 'Hotline vẫn là số mẫu 0900 000 …', 'tcc' ), $contact );
	}
	$links = array(
		'zalo_url'      => 'Zalo',
		'messenger_url' => 'Messenger',
		'facebook_url'  => 'Facebook',
		'tiktok_url'    => 'TikTok',
	);
	$todo  = array();
	foreach ( $links as $key => $label ) {
		if ( '#' === tcc_contact( $key ) ) {
			$todo[] = $label;
		}
	}
	if ( $todo ) {
		/* translators: %s: list of networks. */
		$issues[] = array( sprintf( __( 'Chưa có link thật: %s (để trống nếu không dùng).', 'tcc' ), implode( ', ', $todo ) ), $contact );
	}

	foreach ( tcc_campuses() as $campus ) {
		if ( $campus['online'] ) {
			continue;
		}
		if ( str_contains( $campus['address'], 'cập nhật sau' ) || '#' === $campus['map'] || '0900 000 002' === $campus['phone'] ) {
			/* translators: %s: campus name. */
			$issues[] = array( sprintf( __( '%s: địa chỉ, điện thoại hoặc link bản đồ vẫn là thông tin mẫu.', 'tcc' ), $campus['name'] ), admin_url( 'edit-tags.php?taxonomy=co_so&post_type=lop_hoc' ) );
		}
	}

	foreach ( array( 1, 2 ) as $n ) {
		if ( tcc_mod( 'footer', "comm_link_{$n}_text" ) && '#' === tcc_mod( 'footer', "comm_link_{$n}_url" ) ) {
			/* translators: %s: link label. */
			$issues[] = array( sprintf( __( 'Chân trang, dải cộng đồng: link "%s" chưa có địa chỉ.', 'tcc' ), tcc_mod( 'footer', "comm_link_{$n}_text" ) ), admin_url( 'customize.php?autofocus[section]=tcc_footer' ) );
		}
	}

	if ( ! get_privacy_policy_url() ) {
		$issues[] = array( __( 'Chưa xuất bản trang Chính sách bảo mật (form đăng ký sẽ hiện link tới trang này).', 'tcc' ), admin_url( 'options-privacy.php' ) );
	}

	if ( ! is_email( tcc_mod( 'register', 'notify_email' ) ) ) {
		/* translators: %s: admin email. */
		$issues[] = array( sprintf( __( 'Đăng ký mới đang gửi tới email quản trị %s. Đặt email nhận thông báo nếu cần.', 'tcc' ), get_option( 'admin_email' ) ), admin_url( 'customize.php?autofocus[section]=tcc_register' ) );
	}

	// WordPress's own sample post/page (English or Vietnamese install): they end up in the sitemap.
	$samples = get_posts(
		array(
			'post_type'      => array( 'post', 'page' ),
			'post_name__in'  => array( 'hello-world', 'chao-moi-nguoi', 'sample-page', 'trang-mau' ),
			'posts_per_page' => 4,
		)
	);
	foreach ( $samples as $sample ) {
		/* translators: %s: post title. */
		$issues[] = array( sprintf( __( 'Xóa bài/trang mặc định của WordPress: "%s".', 'tcc' ), get_the_title( $sample ) ), get_edit_post_link( $sample->ID, 'url' ) );
	}

	if ( ! get_option( 'blog_public' ) ) {
		$issues[] = array( __( 'Website đang chặn Google (Cài đặt › Đọc). Bỏ chặn khi ra mắt.', 'tcc' ), admin_url( 'options-reading.php' ) );
	}

	return $issues;
}

add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'dashboard' !== $screen->id || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$issues = tcc_launch_issues();
		if ( ! $issues ) {
			return;
		}
		echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'Trước khi ra mắt website: còn thông tin mẫu', 'tcc' ) . '</strong></p><ul style="list-style:disc;padding-left:1.5em">';
		foreach ( $issues as $issue ) {
			printf( '<li>%s <a href="%s">%s</a></li>', esc_html( $issue[0] ), esc_url( $issue[1] ), esc_html__( 'Sửa', 'tcc' ) );
		}
		echo '</ul><p>' . esc_html__( 'Ngoài ra: bộ phận học thuật kiểm tra chữ Hán và pinyin; chốt điều kiện "hoàn 100% học phí" bằng văn bản.', 'tcc' ) . '</p></div>';
	}
);
