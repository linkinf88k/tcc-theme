<?php
/**
 * Customizer section "schedule": Home: schedule (template-parts/home/schedule.php).
 * Returned to tcc_customizer_sections() (inc/customizer.php); read with tcc_mod( 'schedule', 'key' ).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

// The tabs/filters JS binds once on load, so this section previews with a full reload.
return array(
	'title'       => __( 'Trang chủ: Lịch khai giảng', 'tcc' ),
	'description' => __( 'Phần chữ của mục Lịch khai giảng. Từng lớp sửa ở menu Lớp học (trình độ, cơ sở, ngày khai giảng…). Để trống chữ trên nút để ẩn nút.', 'tcc' ),
	'refresh'     => true,
	'fields'      => array(
		'eyebrow'    => tcc_cf( __( 'Dòng nhỏ trên tiêu đề', 'tcc' ), 'text', 'Lịch khai giảng', true ),
		'title'      => tcc_cf( __( 'Tiêu đề', 'tcc' ), 'text', 'Lịch khai giảng các khóa tiếng Trung', true ),
		'intro'      => tcc_cf( __( 'Đoạn giới thiệu', 'tcc' ), 'textarea', 'Cập nhật lịch học mới nhất ở mọi trình độ. Chọn khóa học, hình thức và khung giờ phù hợp với thời gian biểu của bạn.' ),
		'limit'      => tcc_cf( __( 'Số lớp mỗi trình độ', 'tcc' ), 'number', 3, true, array( 'input_attrs' => array( 'min' => 1, 'max' => 12 ), 'description' => __( 'Các lớp sắp khai giảng gần nhất. Trang Lịch khai giảng luôn hiện tất cả.', 'tcc' ) ) ),
		'btn_1_text' => tcc_cf( __( 'Nút chính (vàng): chữ', 'tcc' ), 'text', 'Đăng ký học thử miễn phí' ),
		'btn_1_url'  => tcc_cf( __( 'Nút chính: liên kết', 'tcc' ), 'url', '#dang-ky' ),
		'btn_2_text' => tcc_cf( __( 'Nút phụ (viền): chữ', 'tcc' ), 'text', 'Xem toàn bộ lịch khai giảng' ),
		'btn_2_url'  => tcc_cf( __( 'Nút phụ: liên kết', 'tcc' ), 'url', 'lich-khai-giang', false, array( 'description' => __( 'Để trống sẽ dẫn tới trang Lịch khai giảng.', 'tcc' ) ) ),
	),
);
