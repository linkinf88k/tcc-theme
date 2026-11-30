<?php
/**
 * Home: Teachers: lead + rail, from post type giao_vien.
 * Section copy, lead choice, count and button come from the Customizer
 * (Appearance > Customize > "Trang chủ: Giáo viên"), see inc/customizer.php.
 * Teacher details are edited per teacher (post type giao_vien).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_lead_mode = tcc_mod( 'teachers', 'lead' ); // 'auto' | 'none' | teacher ID.
$tcc_count     = tcc_mod( 'teachers', 'count' );
$tcc_lead_id   = 0;

// A chosen teacher must still exist and be published, otherwise fall back to 'auto'.
if ( ctype_digit( (string) $tcc_lead_mode ) ) {
	$tcc_lead_id = (int) $tcc_lead_mode;
	if ( 'giao_vien' !== get_post_type( $tcc_lead_id ) || 'publish' !== get_post_status( $tcc_lead_id ) ) {
		$tcc_lead_id   = 0;
		$tcc_lead_mode = 'auto';
	}
}

$tcc_per   = $tcc_lead_id ? $tcc_count - 1 : $tcc_count;
$tcc_posts = $tcc_per < 1 ? array() : get_posts(
	array(
		'post_type'      => 'giao_vien',
		'posts_per_page' => $tcc_per,
		'post__not_in'   => $tcc_lead_id ? array( $tcc_lead_id ) : array(),
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	)
);
$tcc_cards = array();
foreach ( $tcc_posts as $tcc_t ) {
	if ( 'auto' === $tcc_lead_mode && ! $tcc_lead_id && tcc_field( 'teacher_is_lead', $tcc_t->ID ) ) {
		$tcc_lead_id = $tcc_t->ID;
	} else {
		$tcc_cards[] = $tcc_t->ID;
	}
}
?>
<section class="band band-soft" id="giao-vien" aria-labelledby="teacher-title">
  <div class="wrap">
    <div class="sec-head split e-head">
      <div><p class="eyebrow"><span class="e-tag"><b lang="zh">老师</b>lǎoshī</span><?php echo esc_html( tcc_mod( 'teachers', 'eyebrow' ) ); ?></p><h2 id="teacher-title"><?php echo esc_html( tcc_mod( 'teachers', 'title' ) ); ?></h2></div>
      <?php if ( tcc_mod( 'teachers', 'intro' ) ) : ?>
      <p><?php echo esc_html( tcc_mod( 'teachers', 'intro' ) ); ?></p>
      <?php endif; ?>
    </div>
    <?php
    if ( ! $tcc_lead_id && ! $tcc_cards ) {
      tcc_empty_note( __( 'giáo viên', 'tcc' ) );
    }
    ?>
    <div class="e-team">
      <?php if ( $tcc_lead_id ) : ?>
      <article class="e-lead">
        <?php echo tcc_post_image( $tcc_lead_id, 'tcc-portrait', array( 'alt' => sprintf( /* translators: %s: person name. */ __( 'Ảnh %s', 'tcc' ), get_the_title( $tcc_lead_id ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        <div>
          <span class="e-deg gold"><?php echo esc_html( tcc_field( 'teacher_degree', $tcc_lead_id ) ); ?></span>
          <h3><?php echo esc_html( get_the_title( $tcc_lead_id ) ); ?></h3>
          <p class="e-role"><?php echo esc_html( tcc_field( 'teacher_role', $tcc_lead_id ) ); ?></p>
          <?php if ( tcc_field( 'teacher_quote', $tcc_lead_id ) ) : ?>
          <blockquote>“<?php echo esc_html( tcc_field( 'teacher_quote', $tcc_lead_id ) ); ?>”</blockquote>
          <?php endif; ?>
          <?php if ( tcc_field( 'teacher_spec', $tcc_lead_id ) ) : ?>
          <p class="e-spec"><?php echo esc_html( trim( tcc_mod( 'teachers', 'spec' ) . ' ' . tcc_field( 'teacher_spec', $tcc_lead_id ) ) ); ?></p>
          <?php endif; ?>
        </div>
      </article>
      <?php endif; ?>
      <div class="e-rail-wrap">
        <ul class="e-rail" tabindex="0" aria-label="<?php esc_attr_e( 'Giáo viên, cuộn ngang để xem thêm', 'tcc' ); ?>">
          <?php foreach ( $tcc_cards as $tcc_id ) : ?>
          <li><a class="e-tcard" href="<?php echo esc_url( get_permalink( $tcc_id ) ); ?>"><?php echo tcc_post_image( $tcc_id, 'tcc-portrait', array( 'alt' => sprintf( /* translators: %s: person name. */ __( 'Ảnh %s', 'tcc' ), get_the_title( $tcc_id ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="e-deg"><?php echo esc_html( tcc_field( 'teacher_degree', $tcc_id ) ); ?></span><b><?php echo esc_html( get_the_title( $tcc_id ) ); ?></b><span><?php echo esc_html( tcc_field( 'teacher_title', $tcc_id ) ); ?></span><small><?php echo esc_html( tcc_field( 'teacher_spec', $tcc_id ) ); ?></small></a></li>
          <?php endforeach; ?>
        </ul>
        <div class="e-rail-nav" data-rail-nav>
          <button type="button" data-rail-prev aria-label="<?php esc_attr_e( 'Giáo viên trước', 'tcc' ); ?>"><span aria-hidden="true">‹</span></button>
          <span class="e-rail-count" aria-live="polite"><b data-rail-now>1</b> / <span data-rail-total><?php echo esc_html( count( $tcc_cards ) ); ?></span></span>
          <button type="button" data-rail-next aria-label="<?php esc_attr_e( 'Giáo viên tiếp theo', 'tcc' ); ?>"><span aria-hidden="true">›</span></button>
        </div>
        <?php if ( tcc_mod( 'teachers', 'btn_text' ) ) : ?>
        <a class="btn btn-violet" href="<?php echo esc_url( tcc_mod( 'teachers', 'btn_url' ) ); ?>"><?php echo esc_html( tcc_mod( 'teachers', 'btn_text' ) ); ?> <?php echo tcc_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
