<?php
/**
 * Site header: top bar, logo, primary menu (mega menu on "Khóa học"), CTA, mobile toggle.
 * Top bar and CTA come from the Customizer (Appearance > Customize > "Đầu trang (mọi trang)"),
 * see inc/customizer.php. Menu items: Appearance > Menus (location "primary").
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
<?php
$tcc_promo_title = tcc_mod( 'header', 'topbar_title' );
$tcc_promo_text  = tcc_mod( 'header', 'topbar_text' );
if ( $tcc_promo_title || $tcc_promo_text ) :
	?>
<div class="topbar">
  <div class="wrap">
    <span><?php if ( $tcc_promo_title ) : ?><strong><?php echo esc_html( $tcc_promo_title ); ?></strong><?php endif; ?><?php if ( $tcc_promo_text ) : ?><span class="e-topbar-more"><?php echo $tcc_promo_title ? ' · ' : ''; ?><?php echo esc_html( $tcc_promo_text ); ?></span><?php endif; ?></span>
    <?php if ( tcc_mod( 'header', 'topbar_link_text' ) ) : ?>
    <a href="<?php echo esc_url( tcc_mod( 'header', 'topbar_link_url' ) ); ?>"><?php echo esc_html( tcc_mod( 'header', 'topbar_link_text' ) ); ?></a>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>
<header class="site-header">
  <div class="wrap header-in">
    <a class="wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'The Chinese Coach – Trang chủ', 'tcc' ); ?>"><span>The Chinese</span><span class="wm-coach">Coach</span></a>
    <nav class="main-nav" id="main-nav" aria-label="<?php esc_attr_e( 'Menu chính', 'tcc' ); ?>">
      <?php tcc_primary_menu(); ?>
    </nav>
    <a class="btn btn-gold btn-sm header-cta" href="<?php echo esc_url( tcc_mod( 'header', 'cta_url' ) ); ?>"><?php echo esc_html( tcc_mod( 'header', 'cta_text' ) ); ?></a>
    <button class="nav-toggle" type="button" aria-controls="main-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Mở menu', 'tcc' ); ?>" data-label-close="<?php esc_attr_e( 'Đóng menu', 'tcc' ); ?>">
      <span class="ico-open"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></span><span class="ico-close"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6l12 12M18 6L6 18"/></svg></span>
    </button>
  </div>
</header>
<main id="main">
