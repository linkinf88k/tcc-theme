<?php
/**
 * Customizer section "why": Home: "Vì sao chọn" + method (template-parts/home/why.php).
 * Returned to tcc_customizer_sections() (inc/customizer.php); read with tcc_mod( 'why', 'key' ).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$why_items = array(
	1 => array( 'Giáo viên chuyên môn cao', 'Chuyên môn vững, truyền đạt dễ hiểu.' ),
	2 => array( 'Chương trình bài bản', 'Giáo trình theo cấp độ, gắn với ứng dụng.' ),
	3 => array( 'Chú trọng phát âm, giao tiếp', 'Rèn Pinyin, thanh điệu ngay từ buổi đầu.' ),
	4 => array( 'Lớp học tương tác cao', 'Hỏi đáp, hội thoại, thực hành tình huống.' ),
	5 => array( 'Theo sát tiến độ', 'Kiểm tra, đánh giá và phản hồi thường xuyên.' ),
	6 => array( 'Học để ứng dụng thực tế', 'Cho cả chứng chỉ HSK – HSKK và công việc.' ),
);
$why_steps = array(
	1 => array( 'img/p/g1.jpg', 'Giáo trình khoa học', 'Hệ thống theo trình độ: từ vựng, ngữ pháp, bài luyện.' ),
	2 => array( 'img/p/g2.jpg', 'Giáo viên tận tâm', 'Giải thích dễ hiểu, sửa phát âm, đồng hành xuyên suốt.' ),
	3 => array( 'img/p/talk.jpg', 'Thực hành thường xuyên', 'Luyện nghe – nói, phản xạ trong tình huống thực tế.' ),
	4 => array( 'img/p/exam.jpg', 'Đánh giá tiến bộ', 'Kiểm tra định kỳ, nhận xét và định hướng cải thiện.' ),
);

$why = array(
	'eyebrow'       => tcc_cf( __( 'Dòng nhỏ trên tiêu đề', 'tcc' ), 'text', 'Vì sao chọn The Chinese Coach', true ),
	'title'         => tcc_cf( __( 'Tiêu đề', 'tcc' ), 'text', 'Khởi đầu đúng cách, tiến bộ vững vàng', true ),
	'intro'         => tcc_cf( __( 'Đoạn giới thiệu', 'tcc' ), 'textarea', 'Học tiếng Trung hiệu quả không chỉ là ghi nhớ từ vựng hay ngữ pháp, mà còn cần phương pháp phù hợp, môi trường thực hành và sự đồng hành xuyên suốt của giáo viên.' ),
	'photo'         => tcc_cf( __( 'Ảnh lớn', 'tcc' ), 'media', 'img/p/g7.jpg' ),
	'photo_alt'     => tcc_cf( __( 'Ảnh lớn: mô tả (alt)', 'tcc' ), 'text', 'Coach hướng dẫn học viên trên lớp', true ),
	'photo_num'     => tcc_cf( __( 'Chú thích ảnh: chữ lớn', 'tcc' ), 'text', 'ThS · TS' ),
	'photo_caption' => tcc_cf( __( 'Chú thích ảnh: dòng phụ', 'tcc' ), 'text', 'Hán ngữ trực tiếp đứng lớp, theo sát từng học viên' ),
);
foreach ( $why_items as $n => $item ) {
	/* translators: %d: item number. */
	$why[ "item_{$n}_title" ] = tcc_cf( sprintf( __( 'Lý do %d: tiêu đề', 'tcc' ), $n ), 'text', $item[0] );
	/* translators: %d: item number. */
	$why[ "item_{$n}_text" ] = tcc_cf( sprintf( __( 'Lý do %d: mô tả', 'tcc' ), $n ), 'text', $item[1] );
}
$why['method_title'] = tcc_cf( __( 'Phương pháp: tiêu đề', 'tcc' ), 'text', 'Phương pháp đúng, kết quả bền vững', true );
foreach ( $why_steps as $n => $step ) {
	/* translators: %d: step number. */
	$why[ "step_{$n}_image" ] = tcc_cf( sprintf( __( 'Bước %d: ảnh', 'tcc' ), $n ), 'media', $step[0] );
	/* translators: %d: step number. */
	$why[ "step_{$n}_title" ] = tcc_cf( sprintf( __( 'Bước %d: tiêu đề', 'tcc' ), $n ), 'text', $step[1] );
	/* translators: %d: step number. */
	$why[ "step_{$n}_text" ] = tcc_cf( sprintf( __( 'Bước %d: mô tả', 'tcc' ), $n ), 'text', $step[2] );
}

return array(
	'title'       => __( 'Trang chủ: Vì sao chọn', 'tcc' ),
	'description' => __( 'Mục "Vì sao chọn The Chinese Coach" và "Phương pháp". Để trống tiêu đề của một lý do hoặc một bước để ẩn mục đó. Không chọn ảnh sẽ dùng ảnh mẫu.', 'tcc' ),
	'selector'    => '#vi-sao',
	'template'    => 'template-parts/home/why',
	'fields'      => $why,
);
