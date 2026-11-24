<?php
/**
 * Site header: top bar, logo, primary menu (mega menu on "Khóa học"), CTA, mobile toggle.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sr-only" href="#main"><?php esc_html_e( 'Bỏ qua menu', 'tcc' ); ?></a>
<div class="topbar">
  <div class="wrap">
    <span><strong>Ưu đãi khai giảng tháng 12</strong><span class="e-topbar-more"> · Giảm học phí cho học viên đăng ký sớm, tặng bộ giáo trình HSK 3.0</span></span>
    <a href="<?php echo esc_url( tcc_url( 'lich-khai-giang' ) ); ?>">Xem ưu đãi</a>
  </div>
</div>
<header class="site-header">
  <div class="wrap header-in">
    <a class="wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'The Chinese Coach – Trang chủ', 'tcc' ); ?>"><span>The Chinese</span><span class="wm-coach">Coach</span></a>
    <nav class="main-nav" id="main-nav" aria-label="<?php esc_attr_e( 'Menu chính', 'tcc' ); ?>">
      <?php tcc_primary_menu(); ?>
    </nav>
    <a class="btn btn-gold btn-sm header-cta" href="#dang-ky"><?php esc_html_e( 'Đăng ký học thử miễn phí', 'tcc' ); ?></a>
    <button class="nav-toggle" type="button" aria-controls="main-nav" aria-expanded="false" aria-label="Mở menu">
      <span class="ico-open"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></span><span class="ico-close"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6l12 12M18 6L6 18"/></svg></span>
    </button>
  </div>
</header>
<main id="main">
