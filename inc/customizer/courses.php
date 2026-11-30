<?php
/**
 * Customizer section "courses": Home: courses + opportunities (template-parts/home/courses.php).
 * Returned to tcc_customizer_sections() (inc/customizer.php); read with tcc_mod( 'courses', 'key' ).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

// The chip filter JS binds once on load, so this section previews with a full reload.
return array(
	'title'       => __( 'Trang chủ: Khóa học', 'tcc' ),
	'description' => __( 'Phần chữ của mục Khóa học. Từng khóa học sửa ở menu Khóa học; nút lọc dựa theo "Nhóm khóa học" (slug cert, work, org) của mỗi khóa. Để trống tiêu đề một cơ hội, nhãn một nút lọc hoặc chữ trên nút để ẩn.', 'tcc' ),
	'refresh'     => true,
	'fields'      => array(
		'eyebrow'      => tcc_cf( __( 'Dòng nhỏ trên tiêu đề', 'tcc' ), 'text', 'Các khóa học nổi bật', true ),
		'title'        => tcc_cf( __( 'Tiêu đề', 'tcc' ), 'text', 'Khóa học phù hợp, chinh phục đúng mục tiêu', true ),
		'intro'        => tcc_cf( __( 'Đoạn giới thiệu', 'tcc' ), 'textarea', 'Tiếng Trung là công cụ giúp bạn kết nối, khám phá tri thức và mở rộng cơ hội trong học tập, công việc và cuộc sống. Hãy chọn chương trình tương ứng với nhu cầu của bạn.' ),
		'opp_1_title'  => tcc_cf( __( 'Cơ hội 1 (考试): tiêu đề', 'tcc' ), 'text', 'Chinh phục HSK – HSKK' ),
		'opp_1_text'   => tcc_cf( __( 'Cơ hội 1: mô tả', 'tcc' ), 'text', 'Tự tin tham gia kỳ thi' ),
		'opp_2_title'  => tcc_cf( __( 'Cơ hội 2 (留学): tiêu đề', 'tcc' ), 'text', 'Du học và học bổng' ),
		'opp_2_text'   => tcc_cf( __( 'Cơ hội 2: mô tả', 'tcc' ), 'text', 'Cơ hội học tập tại Trung Quốc' ),
		'opp_3_title'  => tcc_cf( __( 'Cơ hội 3 (工作): tiêu đề', 'tcc' ), 'text', 'Phát triển sự nghiệp' ),
		'opp_3_text'   => tcc_cf( __( 'Cơ hội 3: mô tả', 'tcc' ), 'text', 'Lợi thế khi ứng tuyển' ),
		'opp_4_title'  => tcc_cf( __( 'Cơ hội 4 (交流): tiêu đề', 'tcc' ), 'text', 'Tự tin giao tiếp' ),
		'opp_4_text'   => tcc_cf( __( 'Cơ hội 4: mô tả', 'tcc' ), 'text', 'Du lịch, giao lưu văn hóa' ),
		'chip_all'     => tcc_cf( __( 'Nút lọc "Tất cả"', 'tcc' ), 'text', 'Tất cả', true ),
		'chip_1'       => tcc_cf( __( 'Nút lọc nhóm "cert"', 'tcc' ), 'text', 'Nền tảng & chứng chỉ' ),
		'chip_1_short' => tcc_cf( __( 'Nút lọc "cert": nhãn ngắn trên điện thoại', 'tcc' ), 'text', '', false, array( 'description' => __( 'Không bắt buộc.', 'tcc' ) ) ),
		'chip_2'       => tcc_cf( __( 'Nút lọc nhóm "work"', 'tcc' ), 'text', 'Giao tiếp & công việc' ),
		'chip_2_short' => tcc_cf( __( 'Nút lọc "work": nhãn ngắn trên điện thoại', 'tcc' ), 'text', '', false, array( 'description' => __( 'Không bắt buộc.', 'tcc' ) ) ),
		'chip_3'       => tcc_cf( __( 'Nút lọc nhóm "org"', 'tcc' ), 'text', 'Trẻ em, doanh nghiệp, trường học' ),
		'chip_3_short' => tcc_cf( __( 'Nút lọc "org": nhãn ngắn trên điện thoại', 'tcc' ), 'text', 'Trẻ em & tổ chức', false, array( 'description' => __( 'Không bắt buộc.', 'tcc' ) ) ),
		'count'        => tcc_cf( __( 'Số khóa học hiển thị', 'tcc' ), 'number', 8, true, array( 'input_attrs' => array( 'min' => 1, 'max' => 30 ), 'description' => __( 'Thứ tự theo "Thứ tự" của từng khóa học.', 'tcc' ) ) ),
		'btn_1_text'   => tcc_cf( __( 'Nút chính (tím): chữ', 'tcc' ), 'text', 'Tìm hiểu khóa học' ),
		'btn_1_url'    => tcc_cf( __( 'Nút chính: liên kết', 'tcc' ), 'url', 'khoa-hoc', false, array( 'description' => __( 'Để trống sẽ dẫn tới trang danh sách khóa học.', 'tcc' ) ) ),
		'btn_2_text'   => tcc_cf( __( 'Nút phụ (viền): chữ', 'tcc' ), 'text', 'Nhận tư vấn' ),
		'btn_2_url'    => tcc_cf( __( 'Nút phụ: liên kết', 'tcc' ), 'url', 'lien-he', false, array( 'description' => __( 'Để trống sẽ dẫn tới trang Liên hệ.', 'tcc' ) ) ),
	),
);
