<?php
/**
 * Customizer section "footer": Footer on every page (footer.php).
 * Returned to tcc_customizer_sections() (inc/customizer.php); read with tcc_mod( 'footer', 'key' ).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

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
foreach ( $comm_links as $n => $comm_link ) {
	/* translators: %d: link number. */
	$footer[ "comm_link_{$n}_text" ] = tcc_cf( sprintf( __( 'Dải cộng đồng: liên kết %d, chữ', 'tcc' ), $n ), 'text', $comm_link[0] );
	/* translators: %d: link number. */
	$footer[ "comm_link_{$n}_url" ] = tcc_cf( sprintf( __( 'Dải cộng đồng: liên kết %d, địa chỉ', 'tcc' ), $n ), 'url', $comm_link[1] );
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

return array(
	'title'       => __( 'Chân trang (mọi trang)', 'tcc' ),
	'description' => __( 'Dải cộng đồng và chân trang. Hotline, email, mạng xã hội và nút liên hệ nổi: mục "Thông tin liên hệ". Cơ sở: Lịch khai giảng › Cơ sở. Để trống chữ một liên kết hoặc dòng phụ để ẩn.', 'tcc' ),
	'refresh'     => true,
	'everywhere'  => true,
	'fields'      => $footer,
);
