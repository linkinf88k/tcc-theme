<?php
/**
 * Customizer section "header": Header on every page (header.php, template-parts/nav-mega.php).
 * Returned to tcc_customizer_sections() (inc/customizer.php); read with tcc_mod( 'header', 'key' ).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

// Menu links are edited in Appearance > Menus. The mobile menu JS binds once on load, so it previews with a full reload.
return array(
	'title'       => __( 'Đầu trang (mọi trang)', 'tcc' ),
	'description' => __( 'Thanh ưu đãi trên cùng và nút ở đầu trang. Các mục menu sửa ở Giao diện › Menu. Để trống cả tiêu đề và nội dung ưu đãi để ẩn thanh ưu đãi; để trống chữ liên kết để ẩn liên kết.', 'tcc' ),
	'refresh'     => true,
	'everywhere'  => true,
	'fields'      => array(
		'topbar_title'     => tcc_cf( __( 'Thanh ưu đãi: tiêu đề (chữ đậm)', 'tcc' ), 'text', 'Ưu đãi khai giảng tháng 12' ),
		'topbar_text'      => tcc_cf( __( 'Thanh ưu đãi: nội dung', 'tcc' ), 'text', 'Giảm học phí cho học viên đăng ký sớm, tặng bộ giáo trình HSK 3.0', false, array( 'description' => __( 'Ẩn trên điện thoại.', 'tcc' ) ) ),
		'topbar_link_text' => tcc_cf( __( 'Thanh ưu đãi: chữ liên kết', 'tcc' ), 'text', 'Xem ưu đãi' ),
		'topbar_link_url'  => tcc_cf( __( 'Thanh ưu đãi: liên kết', 'tcc' ), 'url', 'lich-khai-giang', false, array( 'description' => __( 'Để trống sẽ dẫn tới trang Lịch khai giảng.', 'tcc' ) ) ),
		'cta_text'         => tcc_cf( __( 'Nút đầu trang (vàng): chữ', 'tcc' ), 'text', 'Đăng ký học thử miễn phí', true ),
		'cta_url'          => tcc_cf( __( 'Nút đầu trang: liên kết', 'tcc' ), 'url', '#dang-ky', false, array( 'description' => __( 'Mặc định #dang-ky (form đăng ký cuối trang).', 'tcc' ) ) ),
		'mega_title'       => tcc_cf( __( 'Menu Khóa học, khối bên phải: tiêu đề', 'tcc' ), 'text', 'Chưa biết chọn khóa nào?', false, array( 'description' => __( 'Các khóa trong menu: sửa từng khóa học › tab "Menu Khóa học".', 'tcc' ) ) ),
		'mega_text'        => tcc_cf( __( 'Menu Khóa học, khối bên phải: mô tả', 'tcc' ), 'textarea', 'Buổi học thử có bài kiểm tra trình độ 15 phút, Coach gợi ý lộ trình cho bạn.' ),
		'mega_all'         => tcc_cf( __( 'Menu Khóa học: chữ liên kết "tất cả"', 'tcc' ), 'text', 'Xem tất cả khóa học', true ),
	),
);
