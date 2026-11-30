<?php
/**
 * Customizer section "register": Register form on every page (template-parts/register.php, inc/leads.php).
 * Returned to tcc_customizer_sections() (inc/customizer.php); read with tcc_mod( 'register', 'key' ).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

// Shared by every page (not only the homepage). The form JS binds once on load, so it previews with a full reload.
return array(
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
);
