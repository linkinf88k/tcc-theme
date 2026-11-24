<?php
/**
 * Home: Schedule: next 3 classes per level from post type lop_hoc.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="band band-soft" id="lich-khai-giang" aria-labelledby="sched-title">
  <div class="wrap" data-schedule>
    <div class="sec-head split e-head">
      <div><p class="eyebrow"><span class="e-tag"><b lang="zh">开班</b>kāibān</span>Lịch khai giảng</p><h2 id="sched-title">Lịch khai giảng các khóa tiếng Trung</h2></div>
      <p>Cập nhật lịch học mới nhất ở mọi trình độ. Chọn khóa học, hình thức và khung giờ phù hợp với thời gian biểu của bạn.</p>
    </div>
    <?php get_template_part( 'template-parts/schedule-board', null, array( 'limit' => 3 ) ); ?>

    <div class="btn-row e-sched-foot"><a class="btn btn-gold" href="#dang-ky">Đăng ký học thử miễn phí</a><a class="btn btn-line" href="<?php echo esc_url( tcc_url( 'lich-khai-giang' ) ); ?>">Xem toàn bộ lịch khai giảng</a></div>
  </div>
</section>
