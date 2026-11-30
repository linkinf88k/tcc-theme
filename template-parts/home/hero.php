<?php
/**
 * Home: hero
 * Content comes from the Customizer (Appearance > Customize > "Trang chủ: Hero"), see inc/customizer.php.
 * The Chinese eyebrow stays fixed.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_check = '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
$tcc_ticks = array_filter( array( tcc_hero( 'tick_1' ), tcc_hero( 'tick_2' ), tcc_hero( 'tick_3' ) ), 'strlen' );
?>
<section class="c-hero e-hero" aria-labelledby="hero-title">
  <div class="wrap c-hero-in">
    <div class="c-hero-copy">
      <p class="eyebrow e-hero-eyebrow"><span class="e-tag"><b lang="zh">中文教练</b>zhōngwén jiàoliàn</span>The Chinese Coach</p>
      <h1 id="hero-title"><?php echo wp_kses( tcc_hero( 'title' ), array( 'mark' => array( 'class' => true ) ) ); ?></h1>
      <p class="hero-lead"><?php echo esc_html( tcc_hero( 'lead' ) ); ?></p>
      <?php if ( tcc_hero( 'btn_1_text' ) || tcc_hero( 'btn_2_text' ) ) : ?>
      <div class="btn-row">
        <?php if ( tcc_hero( 'btn_1_text' ) ) : ?>
        <a class="btn btn-gold" href="<?php echo esc_url( tcc_hero( 'btn_1_url' ) ); ?>"><?php echo esc_html( tcc_hero( 'btn_1_text' ) ); ?> <svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <?php endif; ?>
        <?php if ( tcc_hero( 'btn_2_text' ) ) : ?>
        <a class="btn btn-line" href="<?php echo esc_url( tcc_hero( 'btn_2_url' ) ); ?>"><?php echo esc_html( tcc_hero( 'btn_2_text' ) ); ?></a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
      <?php if ( $tcc_ticks ) : ?>
      <ul class="ticks c-ticks">
        <?php foreach ( $tcc_ticks as $tcc_tick ) : ?>
        <li><?php echo $tcc_check; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?><span><?php echo esc_html( $tcc_tick ); ?></span></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </div>
    <div class="c-hero-art">
      <div class="e-grid-deco" aria-hidden="true"><span>中</span><span>文</span><span></span><span></span></div>
      <div class="c-frame">
        <?php echo tcc_mod_img( 'hero', 'image', array( 'alt' => tcc_hero( 'image_alt' ), 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tcc_mod_img(). ?>
        <span class="c-frame-grid" aria-hidden="true"></span>
      </div>
      <?php if ( tcc_hero( 'badge_1_title' ) ) : ?>
      <div class="c-badge c-badge-1"><span class="c-badge-ico"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="5.5"/><path d="M8.5 13.5L7 21l5-2.5 5 2.5-1.5-7.5"/></svg></span><span><b><?php echo esc_html( tcc_hero( 'badge_1_title' ) ); ?></b><?php if ( tcc_hero( 'badge_1_text' ) ) : ?><small><?php echo esc_html( tcc_hero( 'badge_1_text' ) ); ?></small><?php endif; ?></span></div>
      <?php endif; ?>
      <?php if ( tcc_hero( 'badge_2_title' ) ) : ?>
      <div class="c-badge c-badge-3"><span class="c-badge-ico"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="3.5"/><path d="M4.5 20c.8-4 3.8-6 7.5-6s6.7 2 7.5 6"/><path d="M17 4.5l3-1.5v4"/></svg></span><span><b><?php echo esc_html( tcc_hero( 'badge_2_title' ) ); ?></b><?php if ( tcc_hero( 'badge_2_text' ) ) : ?><small><?php echo esc_html( tcc_hero( 'badge_2_text' ) ); ?></small><?php endif; ?></span></div>
      <?php endif; ?>
    </div>
  </div>
</section>
