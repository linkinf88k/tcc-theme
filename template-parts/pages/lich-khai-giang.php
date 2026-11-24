<?php
/**
 * lich-khai-giang
 * Port of design/demo-e/lich-khai-giang.html. Class board is dynamic (lop_hoc);
 * hero and info boxes are still static.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="page-hero"><div class="wrap ph-grid"><div class="ph-copy"><p class="crumbs"><a href="<?php echo esc_url( tcc_url( 'index' ) ); ?>">Trang chủ</a> / <span aria-current="page">Lịch khai giảng</span></p><p class="e-ph-tag"><span class="e-tag"><b lang="zh">开班</b>kāibān</span></p><h1>Lịch khai giảng các khóa tiếng Trung</h1><p>Cập nhật lịch học mới nhất ở mọi trình độ. Chọn khóa học, hình thức và khung giờ phù hợp với thời gian biểu của bạn.</p></div><div class="ph-word" aria-hidden="true"><div class="ph-cells"><div class="tzg"><span>开</span></div><div class="tzg fill-gold"><span>班</span></div></div><span class="py">kāibān</span><span class="vi">Khai giảng</span></div></div></section>

<section class="band x-sec"><div class="wrap">
  <div data-schedule>
    <?php get_template_part( 'template-parts/schedule-board', null, array( 'limit' => -1 ) ); ?>

  </div>
  <div class="x-info">
    <div><b>Chưa biết chọn lớp nào?</b><span>Làm bài kiểm tra trình độ miễn phí, Coach sẽ xếp lớp đúng năng lực.</span></div>
    <div><b>Giữ chỗ trước</b><span>Mỗi lớp chỉ 6 – 10 học viên. Đăng ký sớm để giữ khung giờ bạn muốn.</span></div>
    <div><b>Không thấy giờ phù hợp?</b><span>Học 1-1 hoặc nhóm nhỏ theo lịch riêng với khóa Tiếng Trung theo nhu cầu.</span></div>
  </div>
</div></section>

<?php get_template_part( 'template-parts/register' ); ?>

