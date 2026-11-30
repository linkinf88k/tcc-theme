<?php
/**
 * Customizer sections for home page parts (Appearance > Customize).
 *
 * Each section in tcc_customizer_sections() becomes a Customizer section whose
 * settings are theme mods "tcc_<section>_<key>". Templates read them with
 * tcc_mod( '<section>', '<key>' ) and images with tcc_mod_img(). Changes preview
 * live: the whole template part is re-rendered (selective refresh).
 *
 * To make another section editable: add it to tcc_customizer_sections() and
 * replace the hard-coded copy in its template part with tcc_mod() calls.
 * Chinese tags (<b lang="zh">) stay hard-coded (AGENTS.md: ask before changing).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definition.
 *
 * @param string     $label    Control label.
 * @param string     $type     text | textarea | html (text allowing <mark>) | url | email | media | number | select.
 * @param string|int $fallback Demo E default. url: full URL, "#anchor" or a Demo page name for tcc_url().
 *                             media: bundled asset path used when no image is chosen.
 * @param bool       $required true = an emptied value falls back to the default; false = empty hides the element.
 * @param array      $extra    select: 'choices' => callable returning [ value => label ] (called only in the Customizer).
 *                             number: 'input_attrs' => [ min, max ]. Any: 'description'.
 */
function tcc_cf( $label, $type, $fallback, $required = false, $extra = array() ) {
	return array_merge(
		array(
			'label'    => $label,
			'type'     => $type,
			'default'  => $fallback,
			'required' => $required || in_array( $type, array( 'url', 'media', 'number', 'select' ), true ),
		),
		$extra
	);
}

/**
 * Choices for the "lead teacher" dropdown.
 */
function tcc_teacher_choices() {
	$choices = array(
		'auto' => __( 'Tự động (giáo viên có đánh dấu "Giáo viên nổi bật")', 'tcc' ),
		'none' => __( 'Không hiển thị khối nổi bật', 'tcc' ),
	);
	foreach ( get_posts( array( 'post_type' => 'giao_vien', 'posts_per_page' => 100, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) as $tcc_t ) {
		$choices[ (string) $tcc_t->ID ] = get_the_title( $tcc_t );
	}
	return $choices;
}

/**
 * All editable sections.
 */
function tcc_customizer_sections() {
	static $sections = null;
	if ( null !== $sections ) {
		return $sections;
	}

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

	$sections = array(
		'hero' => array(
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
		),
		'why'      => array(
			'title'       => __( 'Trang chủ: Vì sao chọn', 'tcc' ),
			'description' => __( 'Mục "Vì sao chọn The Chinese Coach" và "Phương pháp". Để trống tiêu đề của một lý do hoặc một bước để ẩn mục đó. Không chọn ảnh sẽ dùng ảnh mẫu.', 'tcc' ),
			'selector'    => '#vi-sao',
			'template'    => 'template-parts/home/why',
			'fields'      => $why,
		),
		'roadmap'  => array(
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
		),
		// The chip filter JS binds once on load, so this section previews with a full reload.
		'courses'  => array(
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
		),
		// The testimonial slider JS binds once on load, so this section previews with a full reload.
		'results'  => array(
			'title'       => __( 'Trang chủ: Thành tích', 'tcc' ),
			'description' => __( 'Mục "Thành tích & cảm nhận học viên". Cảm nhận trong thanh trượt lấy từ menu Câu chuyện học viên. Để trống "Kết quả nổi bật" của một thành tích, tiêu đề video, tiêu đề phụ hoặc chữ trên nút để ẩn. Không chọn ảnh sẽ dùng ảnh mẫu.', 'tcc' ),
			'refresh'     => true,
			'fields'      => $results,
		),
		// The tabs/filters JS binds once on load, so this section previews with a full reload.
		'schedule' => array(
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
		),
		// The rail slider JS binds once on load, so this section previews with a full reload.
		'teachers' => array(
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
		),
		// Shared by every page (not only the homepage). The form JS binds once on load, so it previews with a full reload.
		'register' => array(
			'title'       => __( 'Form đăng ký học thử (mọi trang)', 'tcc' ),
			'description' => __( 'Khối đăng ký ở cuối mọi trang. Để trống một ý chính để ẩn. Hotline và email lấy từ mục "Thông tin liên hệ". Các lựa chọn trong ô chọn: mỗi dòng một lựa chọn.', 'tcc' ),
			'refresh'     => true,
			'everywhere'  => true,
			'fields'      => array(
				'eyebrow'        => tcc_cf( __( 'Dòng nhỏ trên tiêu đề', 'tcc' ), 'text', 'Đăng ký học thử', true ),
				'title'          => tcc_cf( __( 'Tiêu đề', 'tcc' ), 'text', 'Bắt đầu hành trình tiếng Trung ngay hôm nay', true ),
				'lead'           => tcc_cf( __( 'Đoạn giới thiệu', 'tcc' ), 'textarea', 'Bạn chưa biết bắt đầu từ đâu? Đội ngũ tư vấn sẽ hỗ trợ xác định trình độ, lựa chọn khóa học và định hướng học tập phù hợp.' ),
				'tick_1'         => tcc_cf( __( 'Ý chính 1', 'tcc' ), 'text', 'Tư vấn chương trình học phù hợp' ),
				'tick_2'         => tcc_cf( __( 'Ý chính 2', 'tcc' ), 'text', 'Hướng dẫn xác định trình độ hiện tại' ),
				'tick_3'         => tcc_cf( __( 'Ý chính 3', 'tcc' ), 'text', 'Nhận lịch khai giảng mới nhất' ),
				'tick_4'         => tcc_cf( __( 'Ý chính 4', 'tcc' ), 'text', 'Nhận thông tin ưu đãi thực tế đang áp dụng' ),
				'form_title'     => tcc_cf( __( 'Form: tiêu đề', 'tcc' ), 'text', 'Đăng ký học thử miễn phí', true ),
				'goal_label'     => tcc_cf( __( 'Ô chọn mục tiêu: nhãn', 'tcc' ), 'text', 'Mục tiêu', true ),
				'goal_options'   => tcc_cf( __( 'Ô chọn mục tiêu: lựa chọn', 'tcc' ), 'textarea', "HSK\nHSKK\nGiao tiếp\nCông việc\nDu học", true ),
				'level_label'    => tcc_cf( __( 'Ô chọn trình độ: nhãn', 'tcc' ), 'text', 'Trình độ hiện tại', true ),
				'level_options'  => tcc_cf( __( 'Ô chọn trình độ: lựa chọn', 'tcc' ), 'textarea', "Chưa học\nHSK 1–2\nHSK 3–4\nHSK 5+\nChưa rõ", true ),
				'campus_label'   => tcc_cf( __( 'Ô chọn cơ sở: nhãn', 'tcc' ), 'text', 'Cơ sở mong muốn', true ),
				'campus_options' => tcc_cf( __( 'Ô chọn cơ sở: lựa chọn', 'tcc' ), 'textarea', "Cơ sở 1\nCơ sở 2\nHọc online", true ),
				'btn_text'       => tcc_cf( __( 'Nút gửi (vàng): chữ', 'tcc' ), 'text', 'Đăng ký học thử miễn phí', true ),
				'note'           => tcc_cf( __( 'Ghi chú dưới nút', 'tcc' ), 'text', 'Thông tin của bạn chỉ dùng để tư vấn khóa học.' ),
				'privacy_text'   => tcc_cf( __( 'Chữ liên kết chính sách bảo mật (sau ghi chú)', 'tcc' ), 'text', 'Xem chính sách bảo mật.', false, array( 'description' => __( 'Chỉ hiện khi đã chọn trang chính sách ở Cài đặt › Quyền riêng tư. Để trống để ẩn.', 'tcc' ) ) ),
				'error'          => tcc_cf( __( 'Thông báo lỗi', 'tcc' ), 'text', 'Vui lòng nhập họ tên và số điện thoại hợp lệ.', true ),
				'server_error'   => tcc_cf( __( 'Thông báo khi gửi không thành công', 'tcc' ), 'text', 'Chưa gửi được thông tin. Vui lòng thử lại hoặc gọi hotline.', true ),
				'success_title'  => tcc_cf( __( 'Sau khi gửi: tiêu đề', 'tcc' ), 'text', 'Cảm ơn bạn đã đăng ký!', true ),
				'success_text'   => tcc_cf( __( 'Sau khi gửi: nội dung', 'tcc' ), 'textarea', 'Thông tin đã được ghi nhận. Đội ngũ tư vấn sẽ liên hệ để hỗ trợ lựa chọn chương trình học phù hợp.' ),
				'notify_email'   => tcc_cf( __( 'Email nhận thông báo đăng ký mới', 'tcc' ), 'email', '', false, array( 'description' => __( 'Một địa chỉ (muốn nhiều người nhận, dùng email nhóm). Để trống sẽ gửi tới email quản trị (Cài đặt › Tổng quan). Danh sách đăng ký: menu "Đăng ký học thử".', 'tcc' ) ) ),
			),
		),
	);

	$optional_url =array( 'required' => false, 'description' => __( 'Để trống để ẩn.', 'tcc' ) );
	$footer       = array(
		'comm_image'  => tcc_cf( __( 'Dải cộng đồng: ảnh nhỏ', 'tcc' ), 'media', 'img/p/talk.jpg' ),
		'comm_title'  => tcc_cf( __( 'Dải cộng đồng: tiêu đề', 'tcc' ), 'text', 'Cộng đồng học tiếng Trung cùng Coach', true ),
		'comm_text'   => tcc_cf( __( 'Dải cộng đồng: dòng phụ', 'tcc' ), 'text', 'Mẹo học mỗi ngày, lịch sự kiện và tài liệu miễn phí.' ),
	);
	$comm_links   = array(
		1 => array( 'Facebook', '#' ),
		2 => array( 'Nhóm Zalo', '#' ),
		3 => array( 'Kho tài liệu', 'tai-lieu' ),
	);
	foreach ( $comm_links as $n => $link ) {
		/* translators: %d: link number. */
		$footer[ "comm_link_{$n}_text" ] = tcc_cf( sprintf( __( 'Dải cộng đồng: liên kết %d, chữ', 'tcc' ), $n ), 'text', $link[0] );
		/* translators: %d: link number. */
		$footer[ "comm_link_{$n}_url" ] = tcc_cf( sprintf( __( 'Dải cộng đồng: liên kết %d, địa chỉ', 'tcc' ), $n ), 'url', $link[1] );
	}
	$footer += array(
		'about'              => tcc_cf( __( 'Chân trang: đoạn giới thiệu dưới logo', 'tcc' ), 'textarea', 'Đồng hành cùng bạn trên hành trình chinh phục tiếng Trung, từ những bước đầu tiên đến mục tiêu học tập và nghề nghiệp.' ),
		'col_1_title'        => tcc_cf( __( 'Cột menu 1: tiêu đề', 'tcc' ), 'text', 'Về chúng tôi', true, array( 'description' => __( 'Các liên kết trong cột sửa ở Giao diện › Menu (vị trí "Chân trang").', 'tcc' ) ) ),
		'col_2_title'        => tcc_cf( __( 'Cột menu 2: tiêu đề', 'tcc' ), 'text', 'Khóa học', true ),
		'col_3_title'        => tcc_cf( __( 'Cột menu 3: tiêu đề', 'tcc' ), 'text', 'Hỗ trợ', true ),
		'campus_map_text'    => tcc_cf( __( 'Cơ sở: chữ liên kết bản đồ', 'tcc' ), 'text', 'Chỉ đường Google Maps', true, array( 'description' => __( 'Địa chỉ, điện thoại, giờ mở cửa và link bản đồ của từng cơ sở: Lịch khai giảng › Cơ sở.', 'tcc' ) ) ),
		'campus_online_text' => tcc_cf( __( 'Học online: chữ liên kết', 'tcc' ), 'text', 'Nhận tư vấn', true ),
		'campus_online_url'  => tcc_cf( __( 'Học online: liên kết', 'tcc' ), 'url', 'lien-he', false, array( 'description' => __( 'Để trống sẽ dẫn tới trang Liên hệ.', 'tcc' ) ) ),
		'copyright'          => tcc_cf( __( 'Dòng bản quyền (sau "© năm")', 'tcc' ), 'text', 'The Chinese Coach. Thành viên hệ sinh thái The English Coach.', true ),
	);
	$sections['footer'] = array(
		'title'       => __( 'Chân trang (mọi trang)', 'tcc' ),
		'description' => __( 'Dải cộng đồng và chân trang. Hotline, email, mạng xã hội và nút liên hệ nổi: mục "Thông tin liên hệ". Cơ sở: Lịch khai giảng › Cơ sở. Để trống chữ một liên kết hoặc dòng phụ để ẩn.', 'tcc' ),
		'refresh'     => true,
		'everywhere'  => true,
		'fields'      => $footer,
	);

	// One source for contact details: footer, floating buttons, register form and the Liên hệ page read these.
	$sections['contact'] = array(
		'title'       => __( 'Thông tin liên hệ (mọi trang)', 'tcc' ),
		'description' => __( 'Dùng ở chân trang, nút liên hệ nổi, form đăng ký và trang Liên hệ. Để trống một mục để ẩn ở mọi nơi. Địa chỉ từng cơ sở: Lịch khai giảng › Cơ sở.', 'tcc' ),
		'refresh'     => true,
		'everywhere'  => true,
		'fields'      => array(
			'hotline'       => tcc_cf( __( 'Hotline', 'tcc' ), 'text', '0900 000 001', false, array( 'description' => __( 'Hiển thị đúng như nhập; nút gọi tự bỏ dấu cách, dấu chấm.', 'tcc' ) ) ),
			'email'         => tcc_cf( __( 'Email', 'tcc' ), 'email', 'hello@thechinesecoach.vn' ),
			'zalo_url'      => tcc_cf( __( 'Zalo (link chat, ví dụ https://zalo.me/…)', 'tcc' ), 'url', '#', false, $optional_url ),
			'messenger_url' => tcc_cf( __( 'Messenger (ví dụ https://m.me/…)', 'tcc' ), 'url', '#', false, $optional_url ),
			'facebook_url'  => tcc_cf( __( 'Facebook', 'tcc' ), 'url', '#', false, $optional_url ),
			'tiktok_url'    => tcc_cf( __( 'TikTok', 'tcc' ), 'url', '#', false, $optional_url ),
		),
	);

	// Menu links are edited in Appearance > Menus. The mobile menu JS binds once on load, so it previews with a full reload.
	$sections['header'] = array(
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

	// Site-wide sections first, then the home sections in page order.
	$order    = array( 'contact', 'header', 'hero', 'why', 'teachers', 'roadmap', 'courses', 'results', 'schedule', 'register', 'footer' );
	$sections = array_merge( array_intersect_key( array_flip( $order ), $sections ), $sections );
	return $sections;
}

/**
 * Read a value. Customizer > (hero title/lead only: old SCF field on the homepage) > Demo E default.
 * Optional fields return '' when emptied so the template can hide them.
 * url: resolved to a full URL. media: attachment ID or 0 (use tcc_mod_img() to print).
 *
 * @param string $section Section id.
 * @param string $key     Field key.
 */
function tcc_mod( $section, $key ) {
	$field = tcc_customizer_sections()[ $section ]['fields'][ $key ];
	$value = get_theme_mod( "tcc_{$section}_{$key}", null );

	if ( 'media' === $field['type'] ) {
		return (int) $value;
	}
	if ( 'number' === $field['type'] ) {
		return $value ? max( 1, (int) $value ) : (int) $field['default'];
	}
	if ( null === $value && 'hero' === $section && in_array( $key, array( 'title', 'lead' ), true ) ) {
		$value = tcc_field( "hero_{$key}", (int) get_option( 'page_on_front' ), null );
	}
	if ( null === $value || ( '' === $value && $field['required'] ) ) {
		$value = $field['default'];
		if ( 'url' === $field['type'] && ! preg_match( '~^(#|https?://|/)~', $value ) ) {
			$parts = explode( '#', $value, 2 ); // "hoc-vien#cam-nhan" = page + anchor.
			$value = tcc_url( $parts[0] ) . ( isset( $parts[1] ) ? '#' . $parts[1] : '' );
		}
	}
	return $value;
}

/**
 * Hero shortcut (kept for template-parts/home/hero.php).
 *
 * @param string $key Field key.
 */
function tcc_hero( $key ) {
	return tcc_mod( 'hero', $key );
}

/**
 * Print a Customizer image: chosen attachment (with srcset) or the bundled default.
 *
 * @param string $section Section id.
 * @param string $key     Media field key.
 * @param array  $attr    Attributes (alt, loading, fetchpriority...).
 */
function tcc_mod_img( $section, $key, $attr = array() ) {
	$id = tcc_mod( $section, $key );
	if ( $id && wp_attachment_is_image( $id ) ) {
		return wp_get_attachment_image( $id, 'large', false, $attr );
	}
	$attr = array_merge( array( 'src' => tcc_asset( tcc_customizer_sections()[ $section ]['fields'][ $key ]['default'] ) ), $attr );
	$html = '<img';
	foreach ( $attr as $name => $val ) {
		$html .= ' ' . esc_attr( $name ) . '="' . ( 'src' === $name ? esc_url( $val ) : esc_attr( $val ) ) . '"';
	}
	return $html . '>';
}

/**
 * Allow only <mark class="…">.
 *
 * @param string $value Raw value.
 */
function tcc_sanitize_mark( $value ) {
	return wp_kses( $value, array( 'mark' => array( 'class' => true ) ) );
}

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp_customize ) {
		$sanitizers = array(
			'html'     => 'tcc_sanitize_mark',
			'textarea' => 'sanitize_textarea_field',
			'url'      => 'esc_url_raw',
			'media'    => 'absint',
			'number'   => 'absint',
			'text'     => 'sanitize_text_field',
			'email'    => 'sanitize_email',
		);
		$priority   = 30;

		foreach ( tcc_customizer_sections() as $section => $conf ) {
			$wp_customize->add_section(
				"tcc_{$section}",
				array(
					'title'           => $conf['title'],
					'description'     => $conf['description'],
					'priority'        => $priority++,
					'active_callback' => empty( $conf['everywhere'] ) ? 'is_front_page' : '__return_true',
				)
			);

			$ids = array();
			foreach ( $conf['fields'] as $key => $field ) {
				$id    = "tcc_{$section}_{$key}";
				$ids[] = $id;

				if ( 'media' === $field['type'] ) {
					$default = 0;
				} elseif ( 'hero' === $section && in_array( $key, array( 'title', 'lead' ), true ) ) {
					$default = tcc_mod( $section, $key ); // Shows old SCF content if any.
				} else {
					$default = $field['default'];
				}

				$choices = 'select' === $field['type'] ? call_user_func( $field['choices'] ) : array();
				if ( 'select' === $field['type'] ) {
					$sanitize = function ( $value, $setting ) use ( $choices ) {
						return isset( $choices[ (string) $value ] ) ? (string) $value : $setting->default;
					};
				} else {
					$sanitize = $sanitizers[ $field['type'] ];
				}

				$wp_customize->add_setting(
					$id,
					array(
						'default'           => $default,
						'sanitize_callback' => $sanitize,
						'transport'         => empty( $conf['refresh'] ) ? 'postMessage' : 'refresh',
					)
				);

				if ( 'media' === $field['type'] ) {
					$wp_customize->add_control(
						new WP_Customize_Media_Control(
							$wp_customize,
							$id,
							array(
								'label'       => $field['label'],
								'description' => __( 'Để trống sẽ dùng ảnh mẫu Demo E.', 'tcc' ),
								'section'     => "tcc_{$section}",
								'mime_type'   => 'image',
							)
						)
					);
				} else {
					$wp_customize->add_control(
						$id,
						array(
							'label'       => $field['label'],
							'description' => isset( $field['description'] ) ? $field['description'] : '',
							'section'     => "tcc_{$section}",
							'type'        => 'html' === $field['type'] ? 'text' : $field['type'],
							'choices'     => $choices,
							'input_attrs' => isset( $field['input_attrs'] ) ? $field['input_attrs'] : array(),
						)
					);
				}
			}

			if ( ! empty( $conf['refresh'] ) ) {
				continue;
			}

			// Live preview: re-render the whole template part when any of its settings changes.
			$template = $conf['template'];
			$wp_customize->selective_refresh->add_partial(
				"tcc_{$section}",
				array(
					'selector'            => $conf['selector'],
					'container_inclusive' => true,
					'settings'            => $ids,
					'render_callback'     => function () use ( $template ) {
						get_template_part( $template );
					},
				)
			);
		}
	}
);

// Re-rendered parts miss the scroll fade-in / timeline draw-in (script.js runs once), so show them right away.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_customize_preview() ) {
			return;
		}
		wp_add_inline_script(
			'customize-selective-refresh',
			'wp.customize.selectiveRefresh.bind("partial-content-rendered",function(p){if(p.container){p.container.find("[data-reveal],[data-draw]").addBack("[data-reveal],[data-draw]").addClass("is-in");}});'
		);
	},
	20
);
