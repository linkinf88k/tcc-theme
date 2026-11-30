<?php
/**
 * Register / free-trial form. Shared on every page.
 * Copy, contact lines, select options and messages come from the Customizer
 * (Appearance > Customize > "Form đăng ký học thử (mọi trang)"), see inc/customizer.php.
 * Name/phone fields stay fixed (script.js validates them). The Chinese tag and ghost character stay fixed.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_r = function ( $key ) {
	return tcc_mod( 'register', $key );
};
// One option per line.
$tcc_opts = function ( $key ) use ( $tcc_r ) {
	$out = '';
	foreach ( array_filter( array_map( 'trim', explode( "\n", (string) $tcc_r( $key ) ) ), 'strlen' ) as $opt ) {
		$out .= '<option>' . esc_html( $opt ) . '</option>';
	}
	return $out;
};
$tcc_ticks = array_filter(
	array( $tcc_r( 'tick_1' ), $tcc_r( 'tick_2' ), $tcc_r( 'tick_3' ), $tcc_r( 'tick_4' ) ),
	'strlen'
);
?>
<section class="band band-deep e-grid-bg" id="dang-ky" aria-labelledby="reg-title">
  <span class="ghost-han" aria-hidden="true">始</span>
  <div class="wrap reg">
    <div class="reg-copy">
      <p class="eyebrow"><span class="e-tag"><b lang="zh">报名</b>bàomíng</span><?php echo esc_html( $tcc_r( 'eyebrow' ) ); ?></p>
      <h2 id="reg-title"><?php echo esc_html( $tcc_r( 'title' ) ); ?></h2>
      <?php if ( $tcc_r( 'lead' ) ) : ?>
      <p class="lead"><?php echo esc_html( $tcc_r( 'lead' ) ); ?></p>
      <?php endif; ?>
      <?php if ( $tcc_ticks ) : ?>
      <ul class="ticks">
        <?php foreach ( $tcc_ticks as $tcc_tick ) : ?>
        <li><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span><?php echo esc_html( $tcc_tick ); ?></span></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <?php if ( $tcc_r( 'phone' ) || $tcc_r( 'email' ) ) : ?>
      <div class="reg-contact">
        <?php if ( $tcc_r( 'phone' ) ) : ?>
        <div><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 3.5h3l1.5 4.5-2 1.5a11 11 0 0 0 5.5 5.5l1.5-2 4.5 1.5v3a2 2 0 0 1-2 2A16 16 0 0 1 4.5 5.5a2 2 0 0 1 2-2z"/></svg><span>Hotline <b><?php echo esc_html( $tcc_r( 'phone' ) ); ?></b></span></div>
        <?php endif; ?>
        <?php if ( $tcc_r( 'email' ) ) : ?>
        <div><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3.5 6l8.5 7 8.5-7"/></svg><span><b><?php echo esc_html( $tcc_r( 'email' ) ); ?></b></span></div>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
    <form class="reg-form form-light" data-lead novalidate>
      <h3 data-hide-on-success><?php echo esc_html( $tcc_r( 'form_title' ) ); ?></h3>
      <div class="form-grid">
        <div class="field"><label for="r-name">Họ và tên <i>*</i></label><input id="r-name" name="name" autocomplete="name" required></div>
        <div class="field"><label for="r-phone">Số điện thoại <i>*</i></label><input id="r-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required></div>
        <div class="two-col">
          <div class="field"><label for="r-goal"><?php echo esc_html( $tcc_r( 'goal_label' ) ); ?></label><select id="r-goal" name="goal"><?php echo $tcc_opts( 'goal_options' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in $tcc_opts. ?></select></div>
          <div class="field"><label for="r-level"><?php echo esc_html( $tcc_r( 'level_label' ) ); ?></label><select id="r-level" name="level"><?php echo $tcc_opts( 'level_options' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in $tcc_opts. ?></select></div>
        </div>
        <div class="field"><label for="r-campus"><?php echo esc_html( $tcc_r( 'campus_label' ) ); ?></label><select id="r-campus" name="campus"><?php echo $tcc_opts( 'campus_options' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in $tcc_opts. ?></select></div>
        <p class="form-error" data-error hidden><?php echo esc_html( $tcc_r( 'error' ) ); ?></p>
        <div class="form-actions"><button class="btn btn-gold" type="submit"><?php echo esc_html( $tcc_r( 'btn_text' ) ); ?> <svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button></div>
        <?php if ( $tcc_r( 'note' ) ) : ?>
        <p class="form-note" data-hide-on-success><?php echo esc_html( $tcc_r( 'note' ) ); ?></p>
        <?php endif; ?>
        <div class="form-success" data-success tabindex="-1" hidden>
          <h3><?php echo esc_html( $tcc_r( 'success_title' ) ); ?></h3>
          <?php if ( $tcc_r( 'success_text' ) ) : ?>
          <p><?php echo esc_html( $tcc_r( 'success_text' ) ); ?></p>
          <?php endif; ?>
        </div>
      </div>
    </form>
  </div>
</section>
