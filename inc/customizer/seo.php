<?php
/**
 * Customizer section "seo": Google description of the homepage and the default share image (inc/seo.php).
 * Returned to tcc_customizer_sections() (inc/customizer.php); read with tcc_mod( 'seo', 'key' ).
 * When an SEO plugin (Rank Math, Yoast…) is active, the plugin's own settings are used instead.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

return array(
	'title'       => __( 'SEO & chia sẻ (mọi trang)', 'tcc' ),
	'description' => __( 'Mô tả hiện trên Google và ảnh hiện khi chia sẻ link lên Facebook / Zalo. Trang con dùng đoạn mô tả của chính trang đó (đoạn dưới tiêu đề, tóm tắt bài viết) và ảnh đại diện nếu có. Nếu cài plugin SEO (Rank Math, Yoast), các mục này do plugin quản lý.', 'tcc' ),
	'refresh'     => true,
	'everywhere'  => true,
	'fields'      => array(
		'home_description' => tcc_cf( __( 'Mô tả trang chủ trên Google', 'tcc' ), 'textarea', '', false, array( 'description' => __( 'Khoảng 150 ký tự. Để trống sẽ dùng mô tả ngắn của Hero.', 'tcc' ) ) ),
		'share_image'      => tcc_cf( __( 'Ảnh chia sẻ mặc định (1200×630)', 'tcc' ), 'media', 'img/p/hero-coach.jpg', false, array( 'description' => __( 'Dùng khi trang không có ảnh đại diện.', 'tcc' ) ) ),
	),
);
