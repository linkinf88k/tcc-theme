<?php
/**
 * Home: roadmap
 * Content comes from the Customizer (Appearance > Customize > "Trang chủ: Lộ trình"), see inc/customizer.php.
 * The Chinese tag stays fixed.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_r     = function ( $key ) {
	return tcc_mod( 'roadmap', $key );
};
$tcc_track = array_filter( array_map( 'trim', explode( ',', (string) $tcc_r( 'track' ) ) ), 'strlen' );
$tcc_has_btns = $tcc_r( 'btn_1_text' ) || $tcc_r( 'btn_2_text' );
?>
<section class="band band-deep e-grid-bg" id="lo-trinh" aria-labelledby="road-title">
  <div class="wrap">
    <div class="sec-head split e-head">
      <div><p class="eyebrow"><span class="e-tag"><b lang="zh">路线</b>lùxiàn</span><?php echo esc_html( $tcc_r( 'eyebrow' ) ); ?></p><h2 id="road-title"><?php echo esc_html( $tcc_r( 'title' ) ); ?></h2></div>
      <?php if ( $tcc_r( 'intro' ) ) : ?>
      <p><?php echo esc_html( $tcc_r( 'intro' ) ); ?></p>
      <?php endif; ?>
    </div>
    <div class="e-track" data-draw>
      <?php if ( $tcc_track ) : ?>
      <div class="e-track-line" aria-hidden="true"><?php foreach ( $tcc_track as $tcc_mark ) : ?><span><?php echo esc_html( $tcc_mark ); ?></span><?php endforeach; ?></div>
      <?php endif; ?>
      <div class="e-stages">
        <?php for ( $tcc_n = 1; $tcc_n <= 3; $tcc_n++ ) : ?>
          <?php
          if ( ! $tcc_r( "stage_{$tcc_n}_title" ) ) {
            continue;
          }
          ?>
        <article><?php if ( $tcc_r( "stage_{$tcc_n}_level" ) ) : ?><span class="e-lv"><?php echo esc_html( $tcc_r( "stage_{$tcc_n}_level" ) ); ?></span><?php endif; ?><h3><?php echo esc_html( $tcc_r( "stage_{$tcc_n}_title" ) ); ?></h3><?php if ( $tcc_r( "stage_{$tcc_n}_text" ) ) : ?><p><?php echo esc_html( $tcc_r( "stage_{$tcc_n}_text" ) ); ?></p><?php endif; ?></article>
        <?php endfor; ?>
      </div>
    </div>
    <?php if ( $tcc_r( 'cta_text' ) || $tcc_has_btns ) : ?>
    <div class="e-cta-bar">
      <?php if ( $tcc_r( 'cta_text' ) ) : ?>
      <p><?php echo esc_html( $tcc_r( 'cta_text' ) ); ?></p>
      <?php endif; ?>
      <?php if ( $tcc_has_btns ) : ?>
      <div class="btn-row"><?php if ( $tcc_r( 'btn_1_text' ) ) : ?><a class="btn btn-gold" href="<?php echo esc_url( $tcc_r( 'btn_1_url' ) ); ?>"><?php echo esc_html( $tcc_r( 'btn_1_text' ) ); ?></a><?php endif; ?><?php if ( $tcc_r( 'btn_2_text' ) ) : ?><a class="btn btn-line" href="<?php echo esc_url( $tcc_r( 'btn_2_url' ) ); ?>"><?php echo esc_html( $tcc_r( 'btn_2_text' ) ); ?></a><?php endif; ?></div>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
