<?php
/**
 * Home: Teachers: lead (teacher_is_lead) + rail, from post type giao_vien.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="band band-soft" id="giao-vien" aria-labelledby="teacher-title">
  <div class="wrap">
    <div class="sec-head split e-head">
      <div><p class="eyebrow"><span class="e-tag"><b lang="zh">老师</b>lǎoshī</span>Bảo trợ học thuật &amp; giáo viên 5 sao</p><h2 id="teacher-title">Truyền cảm hứng, dẫn lối thành công</h2></div>
      <p>Đằng sau hành trình tiến bộ của học viên là đội ngũ bảo trợ học thuật và giáo viên giàu chuyên môn, tận tâm và không ngừng đổi mới phương pháp giảng dạy.</p>
    </div>
    <?php
    $tcc_teachers = new WP_Query(
    array(
      'post_type'      => 'giao_vien',
      'posts_per_page' => 12,
      'orderby'        => 'menu_order date',
      'order'          => 'ASC',
      'no_found_rows'  => true,
    )
    );
    $tcc_lead_id = 0;
    $tcc_cards   = array();
    foreach ( $tcc_teachers->posts as $tcc_t ) {
    if ( ! $tcc_lead_id && tcc_field( 'teacher_is_lead', $tcc_t->ID ) ) {
      $tcc_lead_id = $tcc_t->ID;
    } else {
      $tcc_cards[] = $tcc_t->ID;
    }
    }
    if ( ! $tcc_teachers->have_posts() ) {
    tcc_empty_note( __( 'giáo viên', 'tcc' ) );
    }
    ?>
    <div class="e-team">
      <?php if ( $tcc_lead_id ) : ?>
      <article class="e-lead">
        <?php echo tcc_post_image( $tcc_lead_id, 'tcc-portrait', array( 'alt' => sprintf( __( 'Ảnh %s', 'tcc' ), get_the_title( $tcc_lead_id ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        <div>
          <span class="e-deg gold"><?php echo esc_html( tcc_field( 'teacher_degree', $tcc_lead_id ) ); ?></span>
          <h3><?php echo esc_html( get_the_title( $tcc_lead_id ) ); ?></h3>
          <p class="e-role"><?php echo esc_html( tcc_field( 'teacher_role', $tcc_lead_id ) ); ?></p>
          <?php if ( tcc_field( 'teacher_quote', $tcc_lead_id ) ) : ?>
          <blockquote>“<?php echo esc_html( tcc_field( 'teacher_quote', $tcc_lead_id ) ); ?>”</blockquote>
          <?php endif; ?>
          <p class="e-spec"><?php esc_html_e( 'Chuyên môn:', 'tcc' ); ?> <?php echo esc_html( tcc_field( 'teacher_spec', $tcc_lead_id ) ); ?></p>
        </div>
      </article>
      <?php endif; ?>
      <div class="e-rail-wrap">
        <ul class="e-rail" tabindex="0" aria-label="<?php esc_attr_e( 'Giáo viên, cuộn ngang để xem thêm', 'tcc' ); ?>">
          <?php foreach ( $tcc_cards as $tcc_id ) : ?>
          <li><a class="e-tcard" href="<?php echo esc_url( get_permalink( $tcc_id ) ); ?>"><?php echo tcc_post_image( $tcc_id, 'tcc-portrait', array( 'alt' => sprintf( __( 'Ảnh %s', 'tcc' ), get_the_title( $tcc_id ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="e-deg"><?php echo esc_html( tcc_field( 'teacher_degree', $tcc_id ) ); ?></span><b><?php echo esc_html( get_the_title( $tcc_id ) ); ?></b><span><?php echo esc_html( tcc_field( 'teacher_title', $tcc_id ) ); ?></span><small><?php echo esc_html( tcc_field( 'teacher_spec', $tcc_id ) ); ?></small></a></li>
          <?php endforeach; ?>
        </ul>
        <div class="e-rail-nav" data-rail-nav>
          <button type="button" data-rail-prev aria-label="<?php esc_attr_e( 'Giáo viên trước', 'tcc' ); ?>"><span aria-hidden="true">‹</span></button>
          <span class="e-rail-count" aria-live="polite"><b data-rail-now>1</b> / <span data-rail-total><?php echo esc_html( count( $tcc_cards ) ); ?></span></span>
          <button type="button" data-rail-next aria-label="<?php esc_attr_e( 'Giáo viên tiếp theo', 'tcc' ); ?>"><span aria-hidden="true">›</span></button>
        </div>
        <a class="btn btn-violet" href="<?php echo esc_url( get_post_type_archive_link( 'giao_vien' ) ); ?>"><?php esc_html_e( 'Xem thông tin giáo viên', 'tcc' ); ?> <?php echo tcc_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
      </div>
    </div>
  </div>
</section>
