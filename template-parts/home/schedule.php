<?php
/**
 * Home: Schedule: next classes per level from post type lop_hoc.
 * Section copy, classes per level and buttons come from the Customizer
 * (Appearance > Customize > "Trang chủ: Lịch khai giảng"), see inc/customizer.php.
 * The board itself (tabs, filters, cards) is shared: template-parts/schedule-board.php.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_s = function ( $key ) {
	return tcc_mod( 'schedule', $key );
};
?>
<section class="band band-soft" id="lich-khai-giang" aria-labelledby="sched-title">
  <div class="wrap" data-schedule>
    <div class="sec-head split e-head">
      <div><p class="eyebrow"><span class="e-tag"><b lang="zh">开班</b>kāibān</span><?php echo esc_html( $tcc_s( 'eyebrow' ) ); ?></p><h2 id="sched-title"><?php echo esc_html( $tcc_s( 'title' ) ); ?></h2></div>
      <?php if ( $tcc_s( 'intro' ) ) : ?>
      <p><?php echo esc_html( $tcc_s( 'intro' ) ); ?></p>
      <?php endif; ?>
    </div>
    <?php get_template_part( 'template-parts/schedule-board', null, array( 'limit' => $tcc_s( 'limit' ) ) ); ?>

    <?php if ( $tcc_s( 'btn_1_text' ) || $tcc_s( 'btn_2_text' ) ) : ?>
    <div class="btn-row e-sched-foot"><?php if ( $tcc_s( 'btn_1_text' ) ) : ?><a class="btn btn-gold" href="<?php echo esc_url( $tcc_s( 'btn_1_url' ) ); ?>"><?php echo esc_html( $tcc_s( 'btn_1_text' ) ); ?></a><?php endif; ?><?php if ( $tcc_s( 'btn_2_text' ) ) : ?><a class="btn btn-line" href="<?php echo esc_url( $tcc_s( 'btn_2_url' ) ); ?>"><?php echo esc_html( $tcc_s( 'btn_2_text' ) ); ?></a><?php endif; ?></div>
    <?php endif; ?>
  </div>
</section>
