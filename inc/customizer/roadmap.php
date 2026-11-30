<?php
/**
 * Customizer section "roadmap": Home: roadmap (template-parts/home/roadmap.php).
 * Returned to tcc_customizer_sections() (inc/customizer.php); read with tcc_mod( 'roadmap', 'key' ).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'       => __( 'Trang chủ: Lộ trình', 'tcc' ),
	'description' => __( 'Mục "Lộ trình chinh phục tiếng Trung". Để trống tiêu đề một giai đoạn để ẩn giai đoạn đó; để trống chữ trên nút để ẩn nút. Liên kết nút có thể là URL đầy đủ hoặc #dang-ky; để trống sẽ dùng liên kết mặc định.', 'tcc' ),
	'selector'    => '#lo-trinh',
	'template'    => 'template-parts/home/roadmap',
	'fields'      => array(
		'eyebrow'       => tcc_cf( __( 'Dòng nhỏ trên tiêu đề', 'tcc' ), 'text', 'Lộ trình chinh phục tiếng Trung', true ),
		'title'         => tcc_cf( __( 'Tiêu đề', 'tcc' ), 'text', 'Từ con số 0 đến làm chủ tiếng Trung', true ),
		'intro'         => tcc_cf( __( 'Đoạn giới thiệu', 'tcc' ), 'textarea', 'Dù mới bắt đầu hay hướng đến trình độ nâng cao, bạn có thể lựa chọn hướng học phù hợp với năng lực đầu vào và mục tiêu cá nhân.' ),
		'track'         => tcc_cf( __( 'Các mốc trên thanh lộ trình', 'tcc' ), 'text', 'HSK 1, HSK 2, HSK 3, HSK 4, HSK 5, HSK 6', false, array( 'description' => __( 'Phân cách bằng dấu phẩy. Để trống để ẩn thanh.', 'tcc' ) ) ),
		'stage_1_level' => tcc_cf( __( 'Giai đoạn 1: nhãn cấp độ', 'tcc' ), 'text', 'Giai đoạn 1 · HSK 1–2' ),
		'stage_1_title' => tcc_cf( __( 'Giai đoạn 1: tiêu đề', 'tcc' ), 'text', 'Khởi đầu' ),
		'stage_1_text'  => tcc_cf( __( 'Giai đoạn 1: mô tả', 'tcc' ), 'textarea', 'Làm quen Pinyin, phát âm, thanh điệu, từ vựng và ngữ pháp cơ bản; giao tiếp trong tình huống quen thuộc.' ),
		'stage_2_level' => tcc_cf( __( 'Giai đoạn 2: nhãn cấp độ', 'tcc' ), 'text', 'Giai đoạn 2 · HSK 3–4' ),
		'stage_2_title' => tcc_cf( __( 'Giai đoạn 2: tiêu đề', 'tcc' ), 'text', 'Phát triển' ),
		'stage_2_text'  => tcc_cf( __( 'Giai đoạn 2: mô tả', 'tcc' ), 'textarea', 'Mở rộng từ vựng và cấu trúc ngữ pháp; nâng cao giao tiếp, đọc hiểu và diễn đạt ý tưởng.' ),
		'stage_3_level' => tcc_cf( __( 'Giai đoạn 3: nhãn cấp độ', 'tcc' ), 'text', 'Giai đoạn 3 · HSK 5–6' ),
		'stage_3_title' => tcc_cf( __( 'Giai đoạn 3: tiêu đề', 'tcc' ), 'text', 'Nâng cao' ),
		'stage_3_text'  => tcc_cf( __( 'Giai đoạn 3: mô tả', 'tcc' ), 'textarea', 'Phát triển năng lực ngôn ngữ chuyên sâu, sử dụng tiếng Trung trong học thuật và công việc.' ),
		'cta_text'      => tcc_cf( __( 'Thanh kêu gọi: nội dung', 'tcc' ), 'textarea', 'Mỗi học viên có điểm xuất phát khác nhau. Buổi học thử miễn phí có bài kiểm tra trình độ để chọn hướng học phù hợp.' ),
		'btn_1_text'    => tcc_cf( __( 'Nút chính (vàng): chữ', 'tcc' ), 'text', 'Đăng ký học thử miễn phí' ),
		'btn_1_url'     => tcc_cf( __( 'Nút chính: liên kết', 'tcc' ), 'url', '#dang-ky' ),
		'btn_2_text'    => tcc_cf( __( 'Nút phụ (viền): chữ', 'tcc' ), 'text', 'Nhận tư vấn' ),
		'btn_2_url'     => tcc_cf( __( 'Nút phụ: liên kết', 'tcc' ), 'url', 'lien-he' ),
	),
);
