<?php
/**
 * Home: why (+ method)
 * Content comes from the Customizer (Appearance > Customize > "Trang chủ: Vì sao chọn"), see inc/customizer.php.
 * Chinese tags and the item icons stay fixed (icon follows the item position).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_w = function ( $key ) {
	return tcc_mod( 'why', $key );
};

// Icon per reason position (tcc_icon() names).
$tcc_icon_names = array( 1 => 'coach', 2 => 'book', 3 => 'audio', 4 => 'chat', 5 => 'chart', 6 => 'target' );
?>
<section class="band" id="vi-sao" aria-labelledby="why-title">
  <div class="wrap">
    <div class="sec-head split e-head">
      <div><p class="eyebrow"><span class="e-tag"><b lang="zh">选择</b>xuǎnzé</span><?php echo esc_html( $tcc_w( 'eyebrow' ) ); ?></p><h2 id="why-title"><?php echo esc_html( $tcc_w( 'title' ) ); ?></h2></div>
      <?php if ( $tcc_w( 'intro' ) ) : ?>
      <p><?php echo esc_html( $tcc_w( 'intro' ) ); ?></p>
      <?php endif; ?>
    </div>
    <div class="e-why-wrap">
      <figure class="e-why-photo">
        <?php echo tcc_mod_img( 'why', 'photo', array( 'alt' => $tcc_w( 'photo_alt' ), 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tcc_mod_img(). ?>
        <?php if ( $tcc_w( 'photo_num' ) || $tcc_w( 'photo_caption' ) ) : ?>
        <figcaption><?php if ( $tcc_w( 'photo_num' ) ) : ?><span class="e-why-num"><?php echo esc_html( $tcc_w( 'photo_num' ) ); ?></span><?php endif; ?><?php if ( $tcc_w( 'photo_caption' ) ) : ?><span><?php echo esc_html( $tcc_w( 'photo_caption' ) ); ?></span><?php endif; ?></figcaption>
        <?php endif; ?>
      </figure>
      <div class="e-why">
        <?php foreach ( $tcc_icon_names as $tcc_n => $tcc_icon_name ) : ?>
          <?php
          if ( ! $tcc_w( "item_{$tcc_n}_title" ) ) {
            continue;
          }
          ?>
        <article data-reveal><span class="e-ico"><?php echo tcc_icon( $tcc_icon_name ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></span><div><h3><?php echo esc_html( $tcc_w( "item_{$tcc_n}_title" ) ); ?></h3><?php if ( $tcc_w( "item_{$tcc_n}_text" ) ) : ?><p><?php echo esc_html( $tcc_w( "item_{$tcc_n}_text" ) ); ?></p><?php endif; ?></div></article>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="e-method" id="phuong-phap">
      <p class="e-method-title"><span class="e-tag"><b lang="zh">方法</b>fāngfǎ</span><b><?php echo esc_html( $tcc_w( 'method_title' ) ); ?></b></p>
      <ol class="e-steps">
        <?php for ( $tcc_n = 1; $tcc_n <= 4; $tcc_n++ ) : ?>
          <?php
          if ( ! $tcc_w( "step_{$tcc_n}_title" ) ) {
            continue;
          }
          ?>
        <li><figure><?php echo tcc_mod_img( 'why', "step_{$tcc_n}_image", array( 'alt' => '', 'loading' => 'lazy' ), 'tcc-card' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tcc_mod_img(). ?></figure><h3><?php echo esc_html( $tcc_w( "step_{$tcc_n}_title" ) ); ?></h3><?php if ( $tcc_w( "step_{$tcc_n}_text" ) ) : ?><p><?php echo esc_html( $tcc_w( "step_{$tcc_n}_text" ) ); ?></p><?php endif; ?></li>
        <?php endfor; ?>
      </ol>
    </div>
  </div>
</section>
