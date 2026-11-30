<?php
/**
 * Customizer section "hero": Home: hero (template-parts/home/hero.php, read with tcc_hero()).
 * Returned to tcc_customizer_sections() (inc/customizer.php); read with tcc_mod( 'hero', 'key' ).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'       => __( 'Trang chủ: Hero', 'tcc' ),
	'description' => __( 'Phần đầu trang chủ. Tiêu đề có thể bọc chữ nổi bật bằng <mark class="e-hl">…</mark>. Để trống ý chính, huy hiệu hoặc chữ trên nút để ẩn. Liên kết nút có thể là URL đầy đủ hoặc #dang-ky (form đăng ký); để trống sẽ dùng liên kết mặc định.', 'tcc' ),
	'selector'    => '.e-hero',
	'template'    => 'template-parts/home/hero',
	'fields'      => array(
		'title'         => tcc_cf( __( 'Tiêu đề', 'tcc' ), 'html', 'Không đạt mục tiêu, hoàn <mark class="e-hl">100% học phí</mark>', true ),
		'lead'          => tcc_cf( __( 'Mô tả ngắn', 'tcc' ), 'textarea', 'Học tiếng Trung chuẩn HSK 3.0 cùng các Thạc sĩ, Tiến sĩ Hán ngữ.', true ),
		'btn_1_text'    => tcc_cf( __( 'Nút chính (vàng): chữ', 'tcc' ), 'text', 'Đăng ký học thử miễn phí' ),
		'btn_1_url'     => tcc_cf( __( 'Nút chính: liên kết', 'tcc' ), 'url', '#dang-ky' ),
		'btn_2_text'    => tcc_cf( __( 'Nút phụ (viền): chữ', 'tcc' ), 'text', 'Nhận tư vấn' ),
		'btn_2_url'     => tcc_cf( __( 'Nút phụ: liên kết', 'tcc' ), 'url', 'lien-he' ),
		'tick_1'        => tcc_cf( __( 'Ý chính 1', 'tcc' ), 'text', 'Lộ trình học phù hợp với trình độ và mục tiêu cá nhân hoá' ),
		'tick_2'        => tcc_cf( __( 'Ý chính 2', 'tcc' ), 'text', 'Phát triển toàn diện 4 kỹ năng Nghe – Nói – Đọc – Viết' ),
		'tick_3'        => tcc_cf( __( 'Ý chính 3', 'tcc' ), 'text', 'Luyện thi HSK – HSKK và ứng dụng tiếng Trung thực tế' ),
		'image'         => tcc_cf( __( 'Ảnh hero (tỉ lệ 4:5)', 'tcc' ), 'media', 'img/p/hero-coach.jpg' ),
		'image_alt'     => tcc_cf( __( 'Mô tả ảnh (alt)', 'tcc' ), 'text', 'Coach của The Chinese Coach đang mỉm cười', true ),
		'badge_1_title' => tcc_cf( __( 'Huy hiệu 1: tiêu đề', 'tcc' ), 'text', 'Chuẩn HSK 3.0' ),
		'badge_1_text'  => tcc_cf( __( 'Huy hiệu 1: dòng phụ', 'tcc' ), 'text', 'Giáo trình mới nhất' ),
		'badge_2_title' => tcc_cf( __( 'Huy hiệu 2: tiêu đề', 'tcc' ), 'text', 'ThS, TS Hán ngữ' ),
		'badge_2_text'  => tcc_cf( __( 'Huy hiệu 2: dòng phụ', 'tcc' ), 'text', 'trực tiếp đứng lớp' ),
	),
);
