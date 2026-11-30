<?php
/**
 * Customizer section "results": Home: results + testimonials (template-parts/home/results.php, reviews.php).
 * Returned to tcc_customizer_sections() (inc/customizer.php); read with tcc_mod( 'results', 'key' ).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$results = array(
	'eyebrow' => tcc_cf( __( 'Dòng nhỏ trên tiêu đề', 'tcc' ), 'text', 'Thành tích & cảm nhận học viên', true ),
	'title'   => tcc_cf( __( 'Tiêu đề', 'tcc' ), 'text', 'Thành quả học viên, minh chứng cho chất lượng', true ),
	'intro'   => tcc_cf( __( 'Đoạn giới thiệu', 'tcc' ), 'textarea', 'Mỗi chứng chỉ, lần giao tiếp tự tin và bước tiến trong học tập đều là thành quả đáng tự hào.' ),
);
$wins    = array(
	1 => array( 'img/p/exam.jpg', 'Kết quả HSK – HSKK', 'HSK 5', '· 268/300', 'Bảng điểm HSK 4, 5, 6 và HSKK có thể xác minh.' ),
	2 => array( 'img/p/abroad.jpg', 'Học bổng & du học', 'CSC', '· Bắc Kinh', 'Học viên nhận học bổng sau lộ trình HSK 4–5.' ),
	3 => array( 'img/p/office.jpg', 'Ứng dụng trong công việc', 'FDI', '· phiên dịch', 'Chuyển sang vị trí phiên dịch tại doanh nghiệp FDI.' ),
);
foreach ( $wins as $n => $win ) {
	/* translators: %d: achievement number. */
	$results[ "win_{$n}_image" ] = tcc_cf( sprintf( __( 'Thành tích %d: ảnh', 'tcc' ), $n ), 'media', $win[0] );
	/* translators: %d: achievement number. */
	$results[ "win_{$n}_kicker" ] = tcc_cf( sprintf( __( 'Thành tích %d: nhãn', 'tcc' ), $n ), 'text', $win[1] );
	/* translators: %d: achievement number. */
	$results[ "win_{$n}_big" ] = tcc_cf( sprintf( __( 'Thành tích %d: kết quả nổi bật (chữ lớn)', 'tcc' ), $n ), 'text', $win[2] );
	/* translators: %d: achievement number. */
	$results[ "win_{$n}_small" ] = tcc_cf( sprintf( __( 'Thành tích %d: chữ nhỏ cạnh kết quả', 'tcc' ), $n ), 'text', $win[3] );
	/* translators: %d: achievement number. */
	$results[ "win_{$n}_text" ] = tcc_cf( sprintf( __( 'Thành tích %d: mô tả', 'tcc' ), $n ), 'text', $win[4] );
}
$results += array(
	'reviews_title' => tcc_cf( __( 'Tiêu đề phần cảm nhận', 'tcc' ), 'text', 'Học viên nói gì về chúng tôi?' ),
	'count'         => tcc_cf( __( 'Số cảm nhận trong thanh trượt', 'tcc' ), 'number', 6, true, array( 'input_attrs' => array( 'min' => 1, 'max' => 20 ), 'description' => __( 'Thứ tự theo "Thứ tự" của từng câu chuyện.', 'tcc' ) ) ),
	'video_image'   => tcc_cf( __( 'Video: ảnh bìa', 'tcc' ), 'media', 'img/p/video.jpg' ),
	'video_title'   => tcc_cf( __( 'Video: tiêu đề', 'tcc' ), 'text', 'Video: Một buổi học giao tiếp tại Coach' ),
	'video_meta'    => tcc_cf( __( 'Video: dòng phụ', 'tcc' ), 'text', '2:14 · Video mẫu' ),
	'video_url'     => tcc_cf( __( 'Video: liên kết', 'tcc' ), 'url', 'hoc-vien#cam-nhan', false, array( 'description' => __( 'Ví dụ link YouTube. Để trống sẽ dẫn tới phần cảm nhận trên trang Học viên.', 'tcc' ) ) ),
	'btn_1_text'    => tcc_cf( __( 'Nút chính (tím): chữ', 'tcc' ), 'text', 'Xem thêm thành tích' ),
	'btn_1_url'     => tcc_cf( __( 'Nút chính: liên kết', 'tcc' ), 'url', 'hoc-vien', false, array( 'description' => __( 'Để trống sẽ dẫn tới trang Học viên.', 'tcc' ) ) ),
	'btn_2_text'    => tcc_cf( __( 'Nút phụ (viền): chữ', 'tcc' ), 'text', 'Xem cảm nhận học viên' ),
	'btn_2_url'     => tcc_cf( __( 'Nút phụ: liên kết', 'tcc' ), 'url', 'hoc-vien#cam-nhan', false, array( 'description' => __( 'Để trống sẽ dẫn tới phần cảm nhận trên trang Học viên.', 'tcc' ) ) ),
);

// The testimonial slider JS binds once on load, so this section previews with a full reload.
return array(
	'title'       => __( 'Trang chủ: Thành tích', 'tcc' ),
	'description' => __( 'Mục "Thành tích & cảm nhận học viên". Cảm nhận trong thanh trượt lấy từ menu Câu chuyện học viên. Để trống "Kết quả nổi bật" của một thành tích, tiêu đề video, tiêu đề phụ hoặc chữ trên nút để ẩn. Không chọn ảnh sẽ dùng ảnh mẫu.', 'tcc' ),
	'refresh'     => true,
	'fields'      => $results,
);
