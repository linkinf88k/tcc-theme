<?php
/**
 * Register / free-trial form. Shared on every page.
 * Copy, contact lines, select options and messages come from the Customizer
 * (Appearance > Customize > "Form đăng ký học thử (mọi trang)"), see inc/customizer.php.
 * Name/phone fields stay fixed (theme.js validates them). The Chinese tag and ghost character stay fixed.
 * Submissions: assets/js/theme.js (fetch) or plain POST without JS, handled in inc/leads.php.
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
// Result of a no-JS submission (inc/leads.php redirects back with ?tcc_lead=ok|error).
$tcc_result  = isset( $_GET['tcc_lead'] ) ? sanitize_key( $_GET['tcc_lead'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$tcc_done    = 'ok' === $tcc_result;
$tcc_privacy = get_privacy_policy_url();
$tcc_ticks   = array_filter(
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
        <li><?php echo tcc_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $tcc_tick ); ?></span></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <?php if ( tcc_contact( 'hotline' ) || tcc_contact( 'email' ) ) : ?>
      <div class="reg-contact">
        <?php if ( tcc_contact( 'hotline' ) ) : ?>
        <div><?php echo tcc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span>Hotline <b><?php echo esc_html( tcc_contact( 'hotline' ) ); ?></b></span></div>
        <?php endif; ?>
        <?php if ( tcc_contact( 'email' ) ) : ?>
        <div><?php echo tcc_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><b><?php echo esc_html( tcc_contact( 'email' ) ); ?></b></span></div>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
    <form class="reg-form form-light" data-lead data-endpoint="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
      <input type="hidden" name="action" value="tcc_lead">
      <input type="hidden" name="tcc_t" value="<?php echo esc_attr( tcc_lead_stamp() ); ?>">
      <input type="hidden" name="tcc_source" value="<?php echo esc_url( home_url( empty( $GLOBALS['wp']->request ) ? '/' : '/' . $GLOBALS['wp']->request . '/' ) ); ?>">
      <input type="hidden" name="tcc_doc" value="" data-lead-doc>
      <div class="tcc-hp" aria-hidden="true"><label for="r-website">Website</label><input id="r-website" name="website" tabindex="-1" autocomplete="off"></div>
      <h3 data-hide-on-success<?php echo $tcc_done ? ' hidden' : ''; ?>><?php echo esc_html( $tcc_r( 'form_title' ) ); ?></h3>
      <div class="form-grid">
        <?php if ( ! $tcc_done ) : ?>
        <div class="field"><label for="r-name">Họ và tên <i>*</i></label><input id="r-name" name="name" autocomplete="name" maxlength="100" aria-describedby="r-error" required></div>
        <div class="field"><label for="r-phone">Số điện thoại <i>*</i></label><input id="r-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" aria-describedby="r-error" required></div>
        <div class="two-col">
          <div class="field"><label for="r-goal"><?php echo esc_html( $tcc_r( 'goal_label' ) ); ?></label><select id="r-goal" name="goal"><?php echo $tcc_opts( 'goal_options' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in $tcc_opts. ?></select></div>
          <div class="field"><label for="r-level"><?php echo esc_html( $tcc_r( 'level_label' ) ); ?></label><select id="r-level" name="level"><?php echo $tcc_opts( 'level_options' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in $tcc_opts. ?></select></div>
        </div>
        <div class="field"><label for="r-campus"><?php echo esc_html( $tcc_r( 'campus_label' ) ); ?></label><select id="r-campus" name="campus"><?php echo $tcc_opts( 'campus_options' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in $tcc_opts. ?></select></div>
        <p class="form-error" id="r-error" role="alert" data-error data-msg-invalid="<?php echo esc_attr( $tcc_r( 'error' ) ); ?>" data-msg-server="<?php echo esc_attr( $tcc_r( 'server_error' ) ); ?>"<?php echo 'error' === $tcc_result ? '' : ' hidden'; ?>><?php echo esc_html( 'error' === $tcc_result ? $tcc_r( 'server_error' ) : $tcc_r( 'error' ) ); ?></p>
        <div class="form-actions"><button class="btn btn-gold" type="submit"><?php echo esc_html( $tcc_r( 'btn_text' ) ); ?> <?php echo tcc_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button></div>
        <?php if ( $tcc_r( 'note' ) || ( $tcc_privacy && $tcc_r( 'privacy_text' ) ) ) : ?>
        <p class="form-note" data-hide-on-success><?php echo esc_html( $tcc_r( 'note' ) ); ?><?php if ( $tcc_privacy && $tcc_r( 'privacy_text' ) ) : ?> <a href="<?php echo esc_url( $tcc_privacy ); ?>"><?php echo esc_html( $tcc_r( 'privacy_text' ) ); ?></a><?php endif; ?></p>
        <?php endif; ?>
        <?php endif; ?>
        <div class="form-success" data-success tabindex="-1"<?php echo $tcc_done ? '' : ' hidden'; ?>>
          <h3><?php echo esc_html( $tcc_r( 'success_title' ) ); ?></h3>
          <?php if ( $tcc_r( 'success_text' ) ) : ?>
          <p><?php echo esc_html( $tcc_r( 'success_text' ) ); ?></p>
          <?php endif; ?>
        </div>
      </div>
    </form>
  </div>
</section>
