<?php
/**
 * Demo E copy for the phase-2 fields (pages, options pages, course / teacher / story details, articles).
 * Used by tcc_demo_fill() in inc/demo-content.php, which only fills empty fields.
 * All of it is sample content (AGENTS.md §1): replace with confirmed content before launch.
 *
 * Keys of "fields" arrays are SCF field names (keys field_tcc_<name>). Course / teacher / story / class
 * references are given by title and resolved by the importer.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_check_hsk = 'Nắm vững từ vựng và ngữ pháp trọng tâm HSK 3–4 theo khung HSK 3.0';

return array(
	'terms'      => array(
		'chuyen_mon'      => array( 'base' => 'Nền tảng', 'exam' => 'Luyện thi HSK – HSKK', 'talk' => 'Giao tiếp', 'work' => 'Công sở & doanh nghiệp', 'kids' => 'Trẻ em' ),
		'nhom_cau_chuyen' => array( 'hsk' => 'Chứng chỉ HSK – HSKK', 'study' => 'Du học & học bổng', 'work' => 'Công việc' ),
		'category'        => array( 'pron' => 'Phát âm', 'hanzi' => 'Chữ Hán', 'hsk' => 'Luyện thi HSK', 'news' => 'Tin tức & sự kiện' ),
	),

	// Course title => fields.
	'courses'    => array(
		'Tiếng Trung trẻ em'                           => array( 'course_in_menu' => 1, 'course_menu_title' => 'Trẻ em', 'course_menu_line' => 'Học qua trò chơi, bài hát' ),
		'Tiếng Trung cho người mới bắt đầu (0 – HSK 6)' => array( 'course_level' => 'HSK 1–2', 'course_in_menu' => 1, 'course_menu_title' => 'Người mới bắt đầu', 'course_menu_line' => 'Từ số 0 đến HSK 6' ),
		'Luyện thi HSK / HSKK / D4'                    => array(
			'course_vi'         => 'Kỳ thi',
			'course_level'      => 'HSK 3–4',
			'course_intro'      => 'Hệ thống kiến thức theo cấp độ, rèn phát âm, phản xạ, nghe hiểu và diễn đạt theo yêu cầu bài thi. Dành cho bạn đã có nền tảng HSK 2 và cần chứng chỉ để du học, xét tuyển hoặc đi làm.',
			'course_facts'      => array(
				array( 'label' => 'Đầu vào', 'value' => 'HSK 2 hoặc tương đương' ),
				array( 'label' => 'Đầu ra cam kết', 'value' => 'HSK 4 · từ 210 điểm' ),
				array( 'label' => 'Thời lượng', 'value' => '6 tháng · 48 buổi' ),
				array( 'label' => 'Mỗi buổi', 'value' => '2 giờ' ),
				array( 'label' => 'Sĩ số', 'value' => '6 – 10 học viên' ),
				array( 'label' => 'Hình thức', 'value' => 'Offline & Online' ),
			),
			'course_outcomes'   => implode( "\n", array( $tcc_check_hsk, 'Đọc hiểu đoạn văn, thông báo, email ngắn bằng tiếng Trung', 'Nghe hiểu hội thoại tốc độ thường, bắt ý chính và chi tiết', 'Viết câu, đoạn văn đúng cấu trúc theo yêu cầu đề thi', 'Chiến lược làm bài và quản lý thời gian cho từng phần thi', 'Thi thử định kỳ, nhận bảng điểm và nhận xét chi tiết' ) ),
			'course_modules'    => array(
				array( 'title' => 'Củng cố nền tảng HSK 2', 'meta' => '8 buổi · Rà soát phát âm, thanh điệu và cấu trúc câu cơ bản.', 'items' => "Kiểm tra đầu vào, xác định lỗ hổng kiến thức\nBiến điệu thanh 3, 不 và 一\nTrật tự câu, trợ từ 了, 过, 着" ),
				array( 'title' => 'Từ vựng và ngữ pháp HSK 3', 'meta' => '12 buổi · Chủ đề đời sống, học tập, công việc.', 'items' => "Câu so sánh, bổ ngữ kết quả, bổ ngữ xu hướng\nCâu chữ 把 và câu bị động 被\nThi thử HSK 3 giữa khóa" ),
				array( 'title' => 'Mở rộng lên HSK 4', 'meta' => '16 buổi · Đọc hiểu đoạn văn dài, diễn đạt ý kiến.', 'items' => "Liên từ và câu phức\nLuyện nghe hội thoại dài, ghi chú ý chính\nViết đoạn văn theo tranh và từ gợi ý" ),
				array( 'title' => 'Luyện đề và chiến lược thi', 'meta' => '12 buổi · Đề thi thử theo định dạng mới nhất.', 'items' => "3 bài thi thử có chấm điểm\nChữa đề theo từng kỹ năng\nTư vấn đăng ký thi và hồ sơ" ),
			),
			'course_audience'   => "Học sinh THPT cần HSK để xét tuyển đại học hoặc du học\nSinh viên chuẩn bị hồ sơ học bổng du học Trung Quốc\nNgười đi làm cần chứng chỉ để ứng tuyển, thăng tiến",
			'course_teacher'    => array( 'giao_vien', 'ThS. Lê Gia Hân' ),
			'course_faq'        => array(
				array( 'question' => 'Tôi chưa biết mình đang ở trình độ nào?', 'answer' => 'Bạn làm bài kiểm tra đầu vào 15 phút miễn phí. Coach sẽ đọc kết quả và gợi ý lớp phù hợp.' ),
				array( 'question' => 'Nếu không đạt mục tiêu thì sao?', 'answer' => 'Không đạt mục tiêu, hoàn 100% học phí.' ),
				array( 'question' => 'Nghỉ một buổi có được học bù không?', 'answer' => 'Có. Bạn học bù ở lớp cùng trình độ hoặc xem lại bài giảng và làm bài tập với trợ giảng.' ),
				array( 'question' => 'Học online có khác học tại lớp không?', 'answer' => 'Cùng giáo trình, cùng sĩ số nhỏ, cùng cam kết. Lớp online học qua Zoom, có tài liệu và bài tập trên hệ thống.' ),
			),
			'course_price'      => 'Liên hệ',
			'course_price_note' => 'Ưu đãi học phí khi đăng ký trước 01/12',
			'course_ticks'      => "Kiểm tra trình độ miễn phí\nTài liệu và đề thi thử\nHoàn 100% học phí nếu không đạt",
			'course_in_menu'    => 1,
			'course_menu_title' => 'Luyện thi HSK – HSKK – D4',
			'course_menu_line'  => 'Đề sát format HSK 3.0',
		),
		'Tiếng Trung giao tiếp'                        => array( 'course_in_menu' => 1, 'course_menu_line' => 'Phản xạ qua tình huống thật' ),
		'Tiếng Trung công sở'                          => array( 'course_in_menu' => 1, 'course_menu_line' => 'Email, WeChat, họp với đối tác' ),
		'Tiếng Trung theo nhu cầu'                     => array( 'course_in_menu' => 1, 'course_menu_title' => 'Học online 1-1', 'course_menu_line' => 'Lịch linh hoạt theo bạn' ),
	),

	// Class title => course title.
	'classes'    => array(
		'HSK 1 · Lớp K12A'         => 'Tiếng Trung cho người mới bắt đầu (0 – HSK 6)',
		'HSK 1 · Lớp OL12'         => 'Tiếng Trung cho người mới bắt đầu (0 – HSK 6)',
		'HSK 2 · Lớp K12B'         => 'Tiếng Trung cho người mới bắt đầu (0 – HSK 6)',
		'HSK 3 · Lớp K12C'         => 'Luyện thi HSK / HSKK / D4',
		'HSK 4 · Lớp OL34'         => 'Luyện thi HSK / HSKK / D4',
		'HSK 5 · Lớp K12D'         => 'Luyện thi HSK / HSKK / D4',
		'HSK 6 · Lớp OL56'         => 'Luyện thi HSK / HSKK / D4',
		'HSKK trung cấp · KK02'    => 'Luyện thi HSK / HSKK / D4',
		'Giao tiếp phản xạ · GT01' => 'Tiếng Trung giao tiếp',
	),

	// Teacher title => [ excerpt, chuyen_mon slugs, fields, content ].
	'teachers'   => array(
		'TS. Nguyễn Minh Thư' => array( 'Xây dựng giáo trình chuẩn HSK 3.0, phụ trách lớp HSK 5–6.', array( 'exam' ), array( 'teacher_tag' => 'Giám đốc học thuật', 'teacher_pills' => "HSK 5–6\nHọc thuật" ) ),
		'ThS. Trần Hoài An'   => array( 'Phát âm, thanh điệu và lớp nền tảng cho người mới.', array( 'base' ), array( 'teacher_pills' => "Pinyin\nHSK 1–3" ) ),
		'ThS. Lê Gia Hân'     => array(
			'Luyện thi HSK 4–5 và HSKK trung cấp.',
			array( 'exam' ),
			array(
				'teacher_tag'      => 'Coach HSK 4–5',
				'teacher_pills'    => "Luyện thi HSK 4–5\nHSKK trung cấp\nĐọc hiểu\nViết đoạn văn",
				'teacher_intro'    => 'Thạc sĩ Giáo dục Hán ngữ, chuyên luyện thi HSK 4–5 và HSKK trung cấp.',
				'teacher_facts'    => array(
					array( 'label' => 'Kinh nghiệm', 'value' => '8 năm giảng dạy' ),
					array( 'label' => 'Học viên', 'value' => 'Lớp HSK 3–5' ),
					array( 'label' => 'Hình thức', 'value' => 'Offline & Online' ),
				),
				'teacher_timeline' => array(
					array( 'time' => 'Hiện tại', 'title' => 'Coach luyện thi HSK – HSKK', 'place' => 'The Chinese Coach' ),
					array( 'time' => '5 năm', 'title' => 'Giảng viên tiếng Trung', 'place' => 'Trung tâm ngoại ngữ và trường đại học' ),
					array( 'time' => 'Thạc sĩ', 'title' => 'Giáo dục Hán ngữ quốc tế', 'place' => 'Đại học tại Trung Quốc' ),
					array( 'time' => 'Cử nhân', 'title' => 'Ngôn ngữ Trung Quốc', 'place' => 'Đại học tại Việt Nam' ),
				),
				'teacher_stories'  => array( 'cau_chuyen', array( 'Minh Quân', 'Ngọc Linh' ) ),
				'teacher_courses'  => array( 'khoa_hoc', array( 'Luyện thi HSK / HSKK / D4' ) ),
				'teacher_cta'      => 'Học cùng cô Gia Hân',
			),
			"<p>Cô Gia Hân tốt nghiệp Thạc sĩ Giáo dục Hán ngữ, có 8 năm giảng dạy các lớp luyện thi. Thế mạnh của cô là giúp học viên hệ thống lại ngữ pháp và luyện kỹ năng viết, phần mà người Việt thường mất điểm nhất.</p>\n<p>Trong lớp, mỗi học viên đều được chữa bài viết riêng và nhận bảng theo dõi tiến độ sau mỗi bài thi thử.</p>",
		),
		'ThS. Phạm Đức Long'  => array( 'Tiếng Trung thương mại, giao tiếp công sở và đàm phán.', array( 'work' ), array( 'teacher_pills' => "Công sở\nThương mại" ) ),
		'ThS. Vũ Thanh Mai'   => array( 'Lớp trẻ em và CLB tiếng Trung trong trường học.', array( 'kids' ), array( 'teacher_pills' => "Trẻ em\nCLB" ) ),
		'ThS. Đỗ Quang Huy'   => array( 'Phiên dịch, tiếng Trung doanh nghiệp theo ngành.', array( 'work' ), array( 'teacher_pills' => "Doanh nghiệp\nBiên dịch" ) ),
		'ThS. Hoàng Ngọc Ánh' => array( 'Giao tiếp phản xạ và luyện thi HSKK.', array( 'talk' ), array( 'teacher_pills' => "Giao tiếp\nHSKK" ) ),
		'ThS. Bùi Khánh Linh' => array( 'Đọc hiểu, viết luận cho HSK 5–6.', array( 'exam' ), array( 'teacher_pills' => "HSK 5–6\nViết" ) ),
	),

	// Story title => [ excerpt, nhom_cau_chuyen slugs, demo photo, fields, extra (new stories only: order, meta, score, content) ].
	'stories'    => array(
		'Khánh Vy'    => array(
			'Khánh Vy, lớp 12, đạt HSK 5 và nhận học bổng thạc sĩ tại Bắc Kinh.',
			array( 'study', 'hsk' ),
			'p/abroad.jpg',
			array(
				'story_headline'      => 'Từ con số 0 đến học bổng du học sau 18 tháng',
				'story_tag'           => 'Học bổng',
				'story_featured'      => 1,
				'story_image_caption' => 'Ảnh học viên nhận học bổng',
				'story_han'           => '留学',
				'story_pinyin'        => 'liúxué',
				'story_vi'            => 'Du học',
				'story_role'          => 'Học sinh lớp 12',
				'story_path'          => 'Lộ trình HSK 1 → 5',
				'story_lead'          => '“Mình chọn tiếng Trung vì muốn đi du học, nhưng tháng đầu tiên mình suýt bỏ vì không phân biệt nổi thanh 2 và thanh 3.”',
				'story_facts'         => array(
					array( 'label' => 'HSK', 'value' => 'HSK 5 · 268' ),
					array( 'label' => 'HSKK', 'value' => 'Trung cấp' ),
					array( 'label' => 'Thời gian', 'value' => '18 tháng' ),
					array( 'label' => 'Mục tiêu', 'value' => 'Du học' ),
				),
				'story_cta'           => 'Bạn muốn đi con đường giống Vy?',
			),
			array(
				'order'   => -1,
				'meta'    => 'Lộ trình HSK 1 → 5',
				'score'   => 'HSK 5 · 268/300',
				'content' => "<h2>Điểm xuất phát</h2>\n<p>Vy bắt đầu ở lớp người mới, học 2 buổi mỗi tuần. Bài kiểm tra đầu vào cho thấy Vy nghe tốt nhưng phát âm thanh điệu còn lẫn lộn, đặc biệt là biến điệu của thanh 3.</p>\n<h2>Cách Coach đồng hành</h2>\n<ul>\n<li>Mỗi buổi có 10 phút luyện thanh điệu riêng, Coach ghi âm và chữa từng âm.</li>\n<li>Sau mỗi cấp độ là một bài thi thử có bảng điểm, chỉ rõ kỹ năng cần cải thiện.</li>\n<li>Ở giai đoạn HSK 4–5, Vy được chữa bài viết hằng tuần và luyện phỏng vấn học bổng.</li>\n</ul>\n<blockquote>“Coach không bao giờ để mình học vẹt. Chữ nào khó nhớ thì cô tách ra từng bộ, kể câu chuyện của chữ. Đến giờ mình vẫn nhớ chữ 学 là đứa trẻ dưới mái nhà học bài.”</blockquote>\n<h2>Kết quả</h2>\n<p>Sau 18 tháng, Vy đạt HSK 5 với 268/300 điểm và HSKK trung cấp, đủ điều kiện nộp hồ sơ học bổng. Vy đang chuẩn bị nhập học tại Bắc Kinh.</p>",
			),
		),
		'Minh Quân'   => array( 'Minh Quân học luyện thi HSK 3–4 trong 6 tháng để xét tuyển đại học.', array( 'hsk' ), 'p/exam.jpg', array( 'story_headline' => 'Đề luyện bám sát, vào phòng thi không bất ngờ', 'story_tag' => 'HSK 4', 'story_image_caption' => 'Ảnh chứng chỉ HSK 4' ) ),
		'Thu Hằng'    => array( 'Thu Hằng, kế toán, học khóa công sở để làm việc với nhà cung cấp.', array( 'work' ), 'p/office.jpg', array( 'story_headline' => 'Tự nhắn WeChat với đối tác, không cần phiên dịch', 'story_tag' => 'Công việc', 'story_image_caption' => 'Ảnh học viên tại nơi làm việc' ) ),
		'Ngọc Linh'   => array( 'Ngọc Linh, sinh viên, đạt HSKK sơ cấp nhờ luyện phát âm từng âm với Coach.', array( 'hsk' ), 'p/talk.jpg', array( 'story_headline' => 'Hết sợ thanh điệu sau 3 tháng', 'story_tag' => 'HSKK', 'story_image_caption' => 'Video phỏng vấn học viên' ) ),
		'Đức Anh'     => array( 'Đức Anh học HSK 5 buổi tối sau giờ làm trong 1 năm.', array( 'work' ), 'p/office.jpg', array( 'story_headline' => 'Chuyển sang vị trí phiên dịch tại doanh nghiệp FDI', 'story_tag' => 'Công việc', 'story_image_caption' => 'Ảnh học viên đi làm' ), array( 'order' => 4, 'meta' => 'HSK 5 · Nhân viên văn phòng', 'score' => 'HSK 5 · Phiên dịch' ) ),
		'Phương Thảo' => array( 'Phương Thảo chuẩn bị HSK 4 và phỏng vấn trong 8 tháng.', array( 'study' ), 'p/talk.jpg', array( 'story_headline' => 'Trao đổi sinh viên một học kỳ tại Thượng Hải', 'story_tag' => 'Du học', 'story_image_caption' => 'Ảnh trao đổi sinh viên' ), array( 'order' => 5, 'meta' => 'HSK 4 · Sinh viên', 'score' => 'HSK 4 · Trao đổi' ) ),
	),

	// Articles: slug => [ title, category, demo image, caption, minutes, excerpt, content, extra fields, sticky ].
	'posts'      => array(
		'bai-viet-mau'          => array(
			'3 lỗi thanh điệu người Việt hay mắc và cách sửa',
			'pron',
			'tones.svg',
			'Ảnh minh hoạ bài viết',
			6,
			'Tiếng Việt có 6 thanh, tiếng Trung chỉ có 4. Nghe thì dễ, nhưng chính sự giống nhau đó làm người Việt mắc lỗi mà không nhận ra.',
			"<p class=\"lead\">Thanh điệu sai thì nghĩa sai. Cùng là “ma”, đọc khác thanh là bốn chữ hoàn toàn khác nhau.</p>\n<div class=\"x-vocab\"><div><span class=\"zh\">妈</span><span class=\"pyn\">mā</span><span class=\"vn\">mẹ</span></div><div><span class=\"zh\">麻</span><span class=\"pyn\">má</span><span class=\"vn\">tê, gai</span></div><div><span class=\"zh\">马</span><span class=\"pyn\">mǎ</span><span class=\"vn\">con ngựa</span></div><div><span class=\"zh\">骂</span><span class=\"pyn\">mà</span><span class=\"vn\">mắng</span></div></div>\n<h2 id=\"loi-1\">1. Đọc thanh 3 như thanh hỏi</h2>\n<p>Thanh 3 đi xuống thấp rồi mới lên. Người Việt hay đọc như dấu hỏi, nghe gấp và thiếu độ trầm. Khi đứng trước một thanh 3 khác, thanh 3 đầu tiên đọc thành thanh 2.</p>\n<div class=\"x-vocab\"><div><span class=\"zh\">你好</span><span class=\"pyn\">nǐ hǎo</span><span class=\"vn\">đọc: ní hǎo</span></div><div><span class=\"zh\">很好</span><span class=\"pyn\">hěn hǎo</span><span class=\"vn\">đọc: hén hǎo</span></div></div>\n<div class=\"x-tip\"><b>Coach mẹo</b><span>Đặt tay dưới cằm khi đọc thanh 3. Cằm phải hạ xuống, nếu không là bạn đang đọc dấu hỏi.</span></div>\n<h2 id=\"loi-2\">2. Thanh 4 không dứt khoát</h2>\n<p>Thanh 4 đi từ cao xuống thấp thật nhanh, giống như khi bạn ra lệnh “Đi!”. Đọc chậm hoặc kéo dài sẽ nghe như thanh huyền của tiếng Việt.</p>\n<div class=\"x-vocab\"><div><span class=\"zh\">是</span><span class=\"pyn\">shì</span><span class=\"vn\">là</span></div><div><span class=\"zh\">去</span><span class=\"pyn\">qù</span><span class=\"vn\">đi</span></div><div><span class=\"zh\">谢谢</span><span class=\"pyn\">xièxie</span><span class=\"vn\">cảm ơn</span></div></div>\n<h2 id=\"loi-3\">3. Quên biến điệu của 不 và 一</h2>\n<p>不 (bù) đổi thành thanh 2 khi đứng trước thanh 4. 一 (yī) đổi thành thanh 2 trước thanh 4, và thành thanh 4 trước các thanh còn lại.</p>\n<div class=\"x-vocab\"><div><span class=\"zh\">不是</span><span class=\"pyn\">bú shì</span><span class=\"vn\">không phải</span></div><div><span class=\"zh\">一个</span><span class=\"pyn\">yí gè</span><span class=\"vn\">một cái</span></div><div><span class=\"zh\">一天</span><span class=\"pyn\">yì tiān</span><span class=\"vn\">một ngày</span></div></div>\n<blockquote>Luyện 5 phút mỗi ngày với 10 cặp từ trên, ghi âm và nghe lại. Sau 2 tuần bạn sẽ tự nghe ra lỗi của mình.</blockquote>\n<h2 id=\"chua-phat-am\">Muốn Coach chữa phát âm cho bạn?</h2>\n<p>Buổi học thử miễn phí có phần kiểm tra thanh điệu. Coach ghi âm, chỉ ra lỗi và gợi ý bài luyện riêng.</p>\n<p><a class=\"btn btn-violet\" href=\"#dang-ky\">Đăng ký học thử miễn phí</a></p>",
			array( 'word_han' => '声调', 'word_pinyin' => 'shēngdiào', 'word_vi' => 'Thanh điệu', 'post_teacher' => array( 'giao_vien', 'ThS. Trần Hoài An' ), 'post_role' => 'Coach phát âm' ),
			true,
		),
		'hsk-3-0-khac-gi'       => array( 'HSK 3.0 khác gì HSK cũ? Điều bạn cần biết trước khi ôn', 'hsk', 'p/exam.jpg', 'HSK 3.0', 8 ),
		'chiet-tu-hao'          => array( 'Chiết tự 好: vì sao “con gái” cạnh “con trai” lại là tốt?', 'hanzi', 'p/write.jpg', 'Chiết tự', 4 ),
		'bang-pinyin-day-du'    => array( 'Bảng Pinyin đầy đủ cho người mới, kèm cách đọc dễ nhầm', 'pron', 'tones.svg', 'Pinyin', 10 ),
		'viet-doan-van-hsk-4'   => array( 'Viết đoạn văn HSK 4: khung 3 câu không bao giờ lạc đề', 'hsk', 'p/write.jpg', 'Kỹ năng viết', 7 ),
		'lich-thi-hsk-hskk-2027' => array( 'Lịch thi HSK, HSKK năm 2027 và hạn đăng ký', 'news', 'p/class.jpg', 'Sự kiện', 3 ),
		'20-bo-thu'             => array( '20 bộ thủ giúp bạn đoán nghĩa chữ Hán lạ', 'hanzi', 'p/books.jpg', 'Bộ thủ', 9 ),
	),

	// Page slug => fields (template set by the importer).
	'pages'      => array(
		'gioi-thieu' => array(
			'hero_title'       => 'Trung tâm đào tạo tiếng Trung bài bản, chất lượng',
			'hero_lead'        => 'Học tiếng Trung bài bản: vững kiến thức, giỏi giao tiếp, tự tin chinh phục HSK. Tại The Chinese Coach, chúng tôi tin rằng bất kỳ ai cũng có thể học tốt tiếng Trung khi được hướng dẫn bằng phương pháp phù hợp và có lộ trình rõ ràng.',
			'about_s1_eyebrow' => 'Về The Chinese Coach',
			'about_s1_title'   => 'Đồng hành cùng người Việt trên hành trình chinh phục tiếng Trung',
			'about_s1_text'    => "The Chinese Coach là trung tâm đào tạo tiếng Trung được xây dựng với mong muốn mang đến môi trường học tập chất lượng, hiện đại và hiệu quả cho người Việt.\n\nChúng tôi hiểu rằng tiếng Trung là một ngôn ngữ thú vị nhưng cũng có không ít thử thách, đặc biệt ở hệ thống chữ Hán, thanh điệu, phát âm và khả năng phản xạ giao tiếp.\n\nVì vậy, The Chinese Coach chú trọng xây dựng chương trình đào tạo có hệ thống, kết hợp giữa kiến thức nền tảng, luyện tập thường xuyên và ứng dụng thực tế, giúp học viên từng bước làm chủ ngôn ngữ.\n\nDù bạn bắt đầu từ con số 0, mong muốn đạt chứng chỉ HSK, chuẩn bị du học hay cần sử dụng tiếng Trung trong công việc, The Chinese Coach luôn hướng tới lộ trình học phù hợp với mục tiêu và năng lực của từng học viên.",
			'about_s1_caption' => 'Ảnh lớp học thật tại The Chinese Coach',
			'about_s2_eyebrow' => 'Đội ngũ giảng viên',
			'about_s2_title'   => 'Đội ngũ giảng viên tiếng Trung tận tâm, giàu chuyên môn',
			'about_s2_quote'   => 'Giỏi tiếng Trung là nền tảng. Biết cách truyền đạt mới tạo nên người thầy giỏi.',
			'about_s2_text'    => "The Chinese Coach đề cao năng lực chuyên môn, phương pháp sư phạm và tinh thần trách nhiệm trong việc xây dựng đội ngũ giảng viên.\n\nMột người giáo viên giỏi không chỉ giúp học viên hiểu kiến thức mà còn truyền cảm hứng, tạo động lực và hướng dẫn học viên áp dụng ngôn ngữ một cách tự nhiên.\n\nTrong mỗi buổi học, giảng viên giải thích kiến thức dễ hiểu, sửa lỗi phát âm, hướng dẫn sử dụng từ vựng, ngữ pháp và tạo cơ hội để học viên thực hành. Việc theo dõi tiến độ giúp giảng viên có hướng hỗ trợ phù hợp, để mỗi học viên đều phát huy tối đa khả năng.",
			'about_s2_caption' => 'Ảnh coach đứng lớp',
			'about_s3_eyebrow' => 'Phương pháp giảng dạy',
			'about_s3_title'   => 'Phương pháp học hiệu quả, chú trọng thực hành và ứng dụng',
			'about_s3_intro'   => 'Học dễ hiểu hơn, thực hành nhiều hơn, tự tin hơn mỗi ngày. Mỗi học viên có xuất phát điểm, khả năng tiếp thu và mục tiêu khác nhau, vì vậy phương pháp được xây dựng theo hướng dễ tiếp cận và khuyến khích học viên chủ động.',
			'about_s3_cols'    => array(
				array( 'title' => 'Học tiếng Trung thông qua tình huống thực tế', 'text' => 'Thay vì chỉ ghi chép và ghi nhớ kiến thức, học viên được luyện tập thông qua các tình huống giao tiếp, bài tập ứng dụng và hoạt động tương tác trong lớp.' ),
				array( 'title' => 'Khắc phục những khó khăn thường gặp', 'text' => 'Những khó khăn phổ biến của người Việt như phân biệt thanh điệu, ghi nhớ chữ Hán, dùng cấu trúc ngữ pháp hay phản xạ nghe nói đều được chú trọng. Lớp học là nơi học viên không ngại mắc lỗi, sẵn sàng đặt câu hỏi và từng bước tự tin hơn.' ),
			),
			'about_s3_pains'   => array(
				array( 'han' => '声调', 'title' => 'Thanh điệu', 'text' => 'Luyện 4 thanh và biến điệu từ buổi đầu' ),
				array( 'han' => '汉字', 'title' => 'Chữ Hán', 'text' => 'Học bộ thủ, chiết tự để nhớ lâu' ),
				array( 'han' => '语法', 'title' => 'Ngữ pháp', 'text' => 'Cấu trúc đi kèm ví dụ thực tế' ),
				array( 'han' => '听说', 'title' => 'Nghe nói', 'text' => 'Phản xạ qua hội thoại tình huống' ),
			),
			'about_s4_eyebrow' => 'Sứ mệnh',
			'about_s4_big'     => 'Giúp người Việt tiếp cận tiếng Trung dễ dàng hơn, hiệu quả hơn và thực tế hơn.',
			'about_s4_text'    => "Sứ mệnh của The Chinese Coach là mang đến cơ hội học tiếng Trung chất lượng thông qua chương trình đào tạo bài bản, phương pháp giảng dạy phù hợp và sự đồng hành tận tâm. Từ những bài học đầu tiên đến các cột mốc như chinh phục HSK, chuẩn bị du học, tìm việc hay phát triển sự nghiệp, chúng tôi muốn trở thành người đồng hành đáng tin cậy của mỗi học viên.\n\nBởi với chúng tôi, giá trị của việc học ngoại ngữ không chỉ nằm ở một tấm chứng chỉ, mà còn ở những cơ hội và tương lai rộng mở phía trước.",
			'about_s4_pillars' => array(
				array( 'title' => 'Chuyên gia', 'text' => 'Thạc sĩ, Tiến sĩ Hán ngữ đứng lớp. Kiến thức chuẩn, chữ Hán và phát âm không sai.' ),
				array( 'title' => 'Chuẩn mực', 'text' => 'Dạy theo chuẩn HSK 3.0. Giáo trình mới, đúng khung năng lực.' ),
				array( 'title' => 'Cam kết', 'text' => 'Sĩ số nhỏ, đi cùng người học đến khi đạt mục tiêu. Không đạt, hoàn 100% học phí.' ),
			),
			'about_s5_eyebrow' => 'Thành tích học viên',
			'about_s5_title'   => 'Thành quả học viên, minh chứng cho chất lượng',
			'about_wins'       => array(
				array( 'kicker' => 'Kết quả HSK – HSKK', 'big' => 'HSK 5', 'small' => '· 268/300', 'text' => 'Bảng điểm có thể xác minh của học viên lớp luyện thi.', 'ghost' => '考' ),
				array( 'kicker' => 'Học bổng & du học', 'big' => 'CSC', 'small' => '· Bắc Kinh', 'text' => 'Học viên nhận học bổng sau lộ trình HSK 4–5.', 'ghost' => '学' ),
				array( 'kicker' => 'Ứng dụng trong công việc', 'big' => '+1', 'small' => 'vị trí mới', 'text' => 'Chuyển sang vị trí phiên dịch tại doanh nghiệp FDI.', 'ghost' => '业' ),
			),
		),
		'lo-trinh'   => array(
			'hero_title'          => 'Từ con số 0 đến làm chủ tiếng Trung',
			'hero_lead'           => 'Dù mới bắt đầu hay hướng đến trình độ nâng cao, bạn có thể lựa chọn hướng học phù hợp với năng lực đầu vào và mục tiêu cá nhân.',
			'hero_han'            => '路线',
			'hero_pinyin'         => 'lùxiàn',
			'hero_vi'             => 'Lộ trình',
			'route_eyebrow'       => '3 giai đoạn',
			'route_title'         => 'Mỗi giai đoạn một cột mốc rõ ràng',
			'route_intro'         => 'Mỗi học viên có điểm xuất phát khác nhau. Coach xác định trình độ của bạn trước, rồi xếp vào đúng giai đoạn để không phải học lại.',
			'route_stages'        => array(
				array( 'label' => 'Giai đoạn 1', 'level' => 'HSK 1–2', 'name' => 'Khởi đầu', 'title' => 'Nghe, nói được những câu đầu tiên', 'text' => 'Làm quen Pinyin, phát âm, thanh điệu, từ vựng và ngữ pháp cơ bản; giao tiếp trong tình huống quen thuộc.', 'links' => array( array( 'text' => 'Khóa người mới bắt đầu', 'course' => array( 'khoa_hoc', 'Tiếng Trung cho người mới bắt đầu (0 – HSK 6)' ) ) ), 'checks' => "Đọc đúng Pinyin và 4 thanh điệu\nChào hỏi, giới thiệu, mua sắm, hỏi đường\nViết chữ Hán cơ bản theo đúng thứ tự nét" ),
				array( 'label' => 'Giai đoạn 2', 'level' => 'HSK 3–4', 'name' => 'Phát triển', 'title' => 'Diễn đạt ý kiến, đọc hiểu đoạn văn', 'text' => 'Mở rộng từ vựng và cấu trúc ngữ pháp; nâng cao giao tiếp, đọc hiểu và diễn đạt ý tưởng.', 'links' => array( array( 'text' => 'Luyện thi HSK 3–4', 'course' => array( 'khoa_hoc', 'Luyện thi HSK / HSKK / D4' ) ), array( 'text' => 'Giao tiếp', 'course' => array( 'khoa_hoc', 'Tiếng Trung giao tiếp' ) ) ), 'checks' => "Trò chuyện về học tập, công việc, sở thích\nĐọc thông báo, email, bài viết ngắn\nĐạt chứng chỉ HSK 4 để xét tuyển, du học" ),
				array( 'label' => 'Giai đoạn 3', 'level' => 'HSK 5–6', 'name' => 'Nâng cao', 'title' => 'Dùng tiếng Trung trong học thuật và công việc', 'text' => 'Phát triển năng lực ngôn ngữ chuyên sâu, sử dụng tiếng Trung trong học thuật và công việc.', 'links' => array( array( 'text' => 'Luyện thi HSK 5–6', 'course' => array( 'khoa_hoc', 'Luyện thi HSK / HSKK / D4' ) ), array( 'text' => 'Công sở', 'course' => array( 'khoa_hoc', 'Tiếng Trung công sở' ) ) ), 'checks' => "Thuyết trình, họp, đàm phán bằng tiếng Trung\nĐọc tài liệu chuyên ngành, báo chí\nViết báo cáo, bài luận có lập luận" ),
			),
			'route_table_eyebrow' => 'Chi tiết từng cấp độ',
			'route_table_title'   => 'Bạn cần học bao lâu?',
			'route_table_intro'   => 'Thời gian tham khảo cho người học 2 buổi mỗi tuần. Con số chính xác phụ thuộc trình độ đầu vào và khung chương trình học thuật đang được chốt.',
			'route_rows'          => array(
				array( 'stage' => 'Giai đoạn 1 · Khởi đầu', 'level' => '', 'can_do' => '', 'skills' => '', 'time' => '' ),
				array( 'stage' => '', 'level' => 'HSK 1', 'can_do' => 'Hiểu và dùng câu rất đơn giản về bản thân', 'skills' => 'Pinyin, thanh điệu, chữ Hán cơ bản', 'time' => '2 – 3 tháng' ),
				array( 'stage' => '', 'level' => 'HSK 2', 'can_do' => 'Giao tiếp trong tình huống quen thuộc hằng ngày', 'skills' => 'Nghe – nói phản xạ, câu đơn', 'time' => '2 – 3 tháng' ),
				array( 'stage' => 'Giai đoạn 2 · Phát triển', 'level' => '', 'can_do' => '', 'skills' => '', 'time' => '' ),
				array( 'stage' => '', 'level' => 'HSK 3', 'can_do' => 'Trao đổi về học tập, công việc, du lịch', 'skills' => 'Bổ ngữ, câu so sánh, đọc đoạn ngắn', 'time' => '3 – 4 tháng' ),
				array( 'stage' => '', 'level' => 'HSK 4', 'can_do' => 'Thảo luận nhiều chủ đề, đọc hiểu văn bản dài hơn', 'skills' => 'Câu phức, viết đoạn, nghe hội thoại dài', 'time' => '4 – 6 tháng' ),
				array( 'stage' => 'Giai đoạn 3 · Nâng cao', 'level' => '', 'can_do' => '', 'skills' => '', 'time' => '' ),
				array( 'stage' => '', 'level' => 'HSK 5', 'can_do' => 'Đọc báo, xem phim, thuyết trình', 'skills' => 'Từ vựng học thuật, viết bài luận', 'time' => '6 tháng' ),
				array( 'stage' => '', 'level' => 'HSK 6', 'can_do' => 'Dùng tiếng Trung thành thạo trong công việc chuyên môn', 'skills' => 'Đọc hiểu chuyên sâu, diễn đạt tự nhiên', 'time' => '6 – 9 tháng' ),
			),
			'route_cta_eyebrow'   => 'Kiểm tra trình độ miễn phí',
			'route_cta_title'     => 'Bắt đầu đúng chỗ, không học lại từ đầu',
			'route_cta_text'      => 'Làm bài test đầu vào 15 phút. Coach đọc kết quả, chỉ ra điểm mạnh, điểm cần cải thiện và gợi ý lộ trình riêng cho bạn.',
		),
		'hoc-vien'   => array(
			'hero_title'               => 'Thành quả học viên, minh chứng cho chất lượng',
			'hero_lead'                => 'Mỗi chứng chỉ, lần giao tiếp tự tin và bước tiến trong học tập đều là thành quả đáng tự hào.',
			'hero_han'                 => '成果',
			'hero_pinyin'              => 'chéngguǒ',
			'hero_vi'                  => 'Thành quả',
			'students_stats'           => array(
				array( 'big' => 'HSK 1–6', 'small' => 'Kết quả có thể xác minh' ),
				array( 'big' => 'HSKK', 'small' => 'Sơ, trung, cao cấp' ),
				array( 'big' => 'Học bổng', 'small' => 'Du học Trung Quốc' ),
				array( 'big' => '100%', 'small' => 'Hoàn học phí nếu không đạt' ),
			),
			'students_eyebrow'         => 'Câu chuyện học viên',
			'students_title'           => 'Họ đã bắt đầu như bạn',
			'students_reviews_eyebrow' => 'Cảm nhận',
			'students_reviews_title'   => 'Học viên nói gì về chúng tôi?',
		),
		'tai-lieu'   => array(
			'hero_title'     => 'Kho tài liệu và mẹo học tiếng Trung',
			'hero_lead'      => 'Khám phá bài viết, tài liệu luyện tập và nội dung hỗ trợ tự học, do đội ngũ Coach biên soạn.',
			'hero_han'       => '资料',
			'hero_pinyin'    => 'zīliào',
			'hero_vi'        => 'Tài liệu',
			'docs_eyebrow'   => 'Tài liệu miễn phí',
			'docs_title'     => 'Tải về và tự luyện tại nhà',
			'docs_intro'     => 'Để lại số điện thoại, Coach gửi tài liệu qua Zalo cho bạn.',
			'docs_files'     => array(
				array( 'icon' => 'book', 'title' => 'Bộ từ vựng HSK 1–3 theo chủ đề', 'meta' => 'PDF · có Pinyin và nghĩa tiếng Việt' ),
				array( 'icon' => 'medal', 'title' => 'Đề thi thử HSK 4 kèm đáp án', 'meta' => 'PDF + file nghe' ),
				array( 'icon' => 'audio', 'title' => 'Bài luyện thanh điệu 15 ngày', 'meta' => 'Audio + bảng theo dõi' ),
				array( 'icon' => 'chat', 'title' => '100 câu HSKK sơ cấp thường gặp', 'meta' => 'PDF · có câu trả lời mẫu' ),
			),
			'docs_cta_title' => 'Bài luyện thanh điệu 15 ngày',
			'docs_cta_text'  => 'Audio và bảng theo dõi, miễn phí.',
		),
		'lien-he'    => array(
			'hero_title'             => 'Liên hệ The Chinese Coach',
			'hero_lead'              => 'Ghé cơ sở gần bạn, gọi hotline hoặc để lại thông tin. Đội ngũ tư vấn sẽ liên hệ để hỗ trợ xác định trình độ và chọn khóa học phù hợp.',
			'hero_han'               => '联系',
			'hero_pinyin'            => 'liánxì',
			'hero_vi'                => 'Liên hệ',
			'contact_campus_eyebrow' => 'Hệ thống cơ sở',
			'contact_campus_title'   => 'Học tại cơ sở hoặc học online',
			'contact_faq_eyebrow'    => 'Chính sách',
			'contact_faq_title'      => 'Câu hỏi thường gặp về học phí và cam kết',
			'contact_faq'            => array(
				array( 'question' => 'Cam kết hoàn học phí áp dụng như thế nào?', 'answer' => 'Không đạt mục tiêu, hoàn 100% học phí. Mục tiêu được ghi rõ khi bạn đăng ký khóa học.' ),
				array( 'question' => 'Tôi có được học thử trước khi đóng học phí?', 'answer' => 'Có. Bạn được kiểm tra trình độ và học thử một buổi miễn phí.' ),
				array( 'question' => 'Có thể chuyển lớp hoặc bảo lưu không?', 'answer' => 'Bạn có thể chuyển lớp cùng trình độ hoặc bảo lưu theo quy định của trung tâm. Tư vấn viên sẽ hướng dẫn chi tiết.' ),
				array( 'question' => 'Thông tin cá nhân của tôi được dùng vào việc gì?', 'answer' => 'Thông tin chỉ dùng để tư vấn và chăm sóc học tập, không chia sẻ cho bên thứ ba.' ),
			),
		),
	),

	// Options pages (archive page text).
	'options'    => array(
		'kh_hero_title'       => 'Khóa học phù hợp, chinh phục đúng mục tiêu',
		'kh_hero_lead'        => 'Từ xây dựng nền tảng đến luyện thi chứng chỉ và ứng dụng tiếng Trung trong thực tế, hãy lựa chọn chương trình tương ứng với nhu cầu của bạn.',
		'kh_hero_han'         => '课程',
		'kh_hero_pinyin'      => 'kèchéng',
		'kh_hero_vi'          => 'Khóa học',
		'kh_eyebrow'          => 'Tất cả khóa học',
		'kh_title'            => '{count} chương trình cho từng mục tiêu',
		'kh_intro'            => 'Mỗi khóa học có giáo trình theo chuẩn HSK 3.0, sĩ số nhỏ và cam kết đầu ra. Không đạt mục tiêu, hoàn 100% học phí.',
		'kh_goals_eyebrow'    => 'Chưa biết chọn khóa nào?',
		'kh_goals_heading'    => 'Chọn theo mục tiêu của bạn',
		'kh_goals'            => array(
			array( 'tag' => 'Mới bắt đầu', 'title' => 'Bạn chưa biết gì về tiếng Trung', 'text' => 'Bắt đầu với khóa người mới: Pinyin, thanh điệu và những câu giao tiếp quen thuộc ngay từ tháng đầu.', 'course' => array( 'khoa_hoc', 'Tiếng Trung cho người mới bắt đầu (0 – HSK 6)' ) ),
			array( 'tag' => 'Có mục tiêu chứng chỉ', 'title' => 'Bạn cần HSK để du học, xét tuyển, đi làm', 'text' => 'Học luyện thi theo đúng cấp độ, có thi thử định kỳ và chữa bài từng kỹ năng.', 'course' => array( 'khoa_hoc', 'Luyện thi HSK / HSKK / D4' ) ),
			array( 'tag' => 'Dùng trong công việc', 'title' => 'Bạn làm việc với đối tác Trung Quốc', 'text' => 'Học công sở: hội thoại họp, đàm phán, email, WeChat, theo đúng ngành nghề của bạn.', 'course' => array( 'khoa_hoc', 'Tiếng Trung công sở' ) ),
		),
		'kh_btn1_text'        => 'Đăng ký học thử miễn phí',
		'kh_btn1_url'         => array( 'url', 'lo-trinh' ),
		'kh_btn2_text'        => 'Xem lịch khai giảng',
		'kh_btn2_url'         => array( 'url', 'lich-khai-giang' ),
		'gv_hero_title'       => 'Truyền cảm hứng, dẫn lối thành công',
		'gv_hero_lead'        => 'Đằng sau hành trình tiến bộ của học viên là đội ngũ bảo trợ học thuật và giáo viên giàu chuyên môn, tận tâm và không ngừng đổi mới phương pháp giảng dạy.',
		'gv_hero_han'         => '老师',
		'gv_hero_pinyin'      => 'lǎoshī',
		'gv_hero_vi'          => 'Giáo viên',
		'gv_eyebrow'          => 'Bảo trợ học thuật & giáo viên 5 sao',
		'gv_title'            => 'Thạc sĩ, Tiến sĩ Hán ngữ trực tiếp đứng lớp',
		'gv_intro'            => 'Giỏi tiếng Trung là nền tảng. Biết cách truyền đạt mới tạo nên người thầy giỏi.',
		'gv_criteria_eyebrow' => 'Tiêu chuẩn tuyển chọn',
		'gv_criteria_heading' => 'Mỗi Coach đều qua 3 vòng',
		'gv_criteria'         => array(
			array( 'title' => 'Chuyên môn', 'text' => 'Thạc sĩ Hán ngữ trở lên, chữ Hán và phát âm chuẩn.' ),
			array( 'title' => 'Sư phạm', 'text' => 'Dạy thử trước hội đồng học thuật, giải thích dễ hiểu cho người Việt.' ),
			array( 'title' => 'Đồng hành', 'text' => 'Theo sát tiến độ từng học viên, phản hồi sau mỗi bài kiểm tra.' ),
		),
		'lk_hero_title'       => 'Lịch khai giảng các khóa tiếng Trung',
		'lk_hero_lead'        => 'Cập nhật lịch học mới nhất ở mọi trình độ. Chọn khóa học, hình thức và khung giờ phù hợp với thời gian biểu của bạn.',
		'lk_hero_han'         => '开班',
		'lk_hero_pinyin'      => 'kāibān',
		'lk_hero_vi'          => 'Khai giảng',
		'lk_info'             => array(
			array( 'title' => 'Chưa biết chọn lớp nào?', 'text' => 'Làm bài kiểm tra trình độ miễn phí, Coach sẽ xếp lớp đúng năng lực.' ),
			array( 'title' => 'Giữ chỗ trước', 'text' => 'Mỗi lớp chỉ 6 – 10 học viên. Đăng ký sớm để giữ khung giờ bạn muốn.' ),
			array( 'title' => 'Không thấy giờ phù hợp?', 'text' => 'Học 1-1 hoặc nhóm nhỏ theo lịch riêng với khóa Tiếng Trung theo nhu cầu.' ),
		),
	),
);
