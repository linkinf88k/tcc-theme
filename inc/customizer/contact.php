<?php
/**
 * Customizer section "contact": Contact details on every page (inc/contact.php, tcc_contact()).
 * Returned to tcc_customizer_sections() (inc/customizer.php); read with tcc_mod( 'contact', 'key' ).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$optional_url = array( 'required' => false, 'description' => __( 'Để trống để ẩn.', 'tcc' ) );

// One source for contact details: footer, floating buttons, register form and the Liên hệ page read these.
return array(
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
