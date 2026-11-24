<?php
/**
 * ACF Pro: field groups are stored as JSON in acf-json/ so they travel with git.
 * After pulling on another machine: Custom Fields > Field Groups > "Sync available".
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'acf/settings/save_json',
	function () {
		return TCC_DIR . '/acf-json';
	}
);

add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		$paths[] = TCC_DIR . '/acf-json';
		return $paths;
	}
);

add_action(
	'admin_notices',
	function () {
		if ( function_exists( 'acf_add_local_field_group' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Theme The Chinese Coach cần plugin ACF Pro để sửa nội dung trong trang quản trị. Giao diện vẫn hiển thị được khi chưa cài.', 'tcc' ) . '</p></div>';
	}
);
