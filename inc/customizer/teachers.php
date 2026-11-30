<?php
/**
 * Customizer section "teachers": Home: teachers (template-parts/home/teachers.php).
 * Returned to tcc_customizer_sections() (inc/customizer.php); read with tcc_mod( 'teachers', 'key' ).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

// The rail slider JS binds once on load, so this section previews with a full reload.
return array(
	'title'       => __( 'Trang chủ: Giáo viên', 'tcc' ),
	'description' => __( 'Phần chữ của mục Giáo viên. Thông tin từng giáo viên (ảnh, học vị, chuyên môn…) sửa ở menu Giáo viên trong trang quản trị. Để trống chữ trên nút để ẩn nút.', 'tcc' ),
	'refresh'     => true,
	'fields'      => array(
		'eyebrow'  => tcc_cf( __( 'Dòng nhỏ trên tiêu đề', 'tcc' ), 'text', 'Bảo trợ học thuật & giáo viên 5 sao', true ),
		'title'    => tcc_cf( __( 'Tiêu đề', 'tcc' ), 'text', 'Truyền cảm hứng, dẫn lối thành công', true ),
		'intro'    => tcc_cf( __( 'Đoạn giới thiệu', 'tcc' ), 'textarea', 'Đằng sau hành trình tiến bộ của học viên là đội ngũ bảo trợ học thuật và giáo viên giàu chuyên môn, tận tâm và không ngừng đổi mới phương pháp giảng dạy.' ),
		'lead'     => tcc_cf( __( 'Giáo viên nổi bật (khối lớn bên trái)', 'tcc' ), 'select', 'auto', true, array( 'choices' => 'tcc_teacher_choices' ) ),
		'count'    => tcc_cf( __( 'Số giáo viên hiển thị', 'tcc' ), 'number', 12, true, array( 'input_attrs' => array( 'min' => 1, 'max' => 30 ), 'description' => __( 'Tính cả giáo viên nổi bật. Thứ tự theo "Thứ tự" của từng giáo viên.', 'tcc' ) ) ),
		'spec'     => tcc_cf( __( 'Nhãn trước chuyên môn (khối nổi bật)', 'tcc' ), 'text', 'Chuyên môn:' ),
		'btn_text' => tcc_cf( __( 'Nút: chữ', 'tcc' ), 'text', 'Xem thông tin giáo viên' ),
		'btn_url'  => tcc_cf( __( 'Nút: liên kết', 'tcc' ), 'url', 'giao-vien', false, array( 'description' => __( 'Để trống sẽ dẫn tới trang danh sách giáo viên.', 'tcc' ) ) ),
	),
);
