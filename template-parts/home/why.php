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

$tcc_icon_paths = array(
	1 => '<circle cx="12" cy="7" r="3.5"/><path d="M4.5 20c.8-4 3.8-6 7.5-6s6.7 2 7.5 6"/><path d="M17 4.5l3-1.5v4"/>',
	2 => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 0 6.5 23H20v-5"/><path d="M9 8h7M9 11.5h5"/>',
	3 => '<path d="M4 10v4h3l5 4V6L7 10z"/><path d="M16 9a4 4 0 0 1 0 6M18.5 6.5a7.5 7.5 0 0 1 0 11"/>',
	4 => '<path d="M4 5h16v11H9l-5 4z"/><path d="M8 9.5h8M8 12.5h5"/>',
	5 => '<path d="M4 20V4M4 20h16"/><path d="M8 16l4-5 3 3 5-7"/>',
	6 => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1"/>',
);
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
        <?php foreach ( $tcc_icon_paths as $tcc_n => $tcc_paths ) : ?>
          <?php
          if ( ! $tcc_w( "item_{$tcc_n}_title" ) ) {
            continue;
          }
          ?>
        <article data-reveal><span class="e-ico"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $tcc_paths; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></svg></span><div><h3><?php echo esc_html( $tcc_w( "item_{$tcc_n}_title" ) ); ?></h3><?php if ( $tcc_w( "item_{$tcc_n}_text" ) ) : ?><p><?php echo esc_html( $tcc_w( "item_{$tcc_n}_text" ) ); ?></p><?php endif; ?></div></article>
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
