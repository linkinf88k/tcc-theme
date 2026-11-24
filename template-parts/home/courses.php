<?php
/**
 * Home: Courses: cards from post type khoa_hoc; chips filter by nhom_khoa_hoc slugs.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="band band-soft e-home-courses" id="khoa-hoc" aria-labelledby="course-title">
  <div class="wrap">
    <div class="sec-head split e-head">
      <div><p class="eyebrow"><span class="e-tag"><b lang="zh">课程</b>kèchéng</span>Các khóa học nổi bật</p><h2 id="course-title">Khóa học phù hợp, chinh phục đúng mục tiêu</h2></div>
      <p>Tiếng Trung là công cụ giúp bạn kết nối, khám phá tri thức và mở rộng cơ hội trong học tập, công việc và cuộc sống. Hãy chọn chương trình tương ứng với nhu cầu của bạn.</p>
    </div>
    <ul class="e-opps" aria-label="Cơ hội rộng mở cùng tiếng Trung">
      <li><b lang="zh">考试</b><span><strong>Chinh phục HSK – HSKK</strong>Tự tin tham gia kỳ thi</span></li>
      <li><b lang="zh">留学</b><span><strong>Du học và học bổng</strong>Cơ hội học tập tại Trung Quốc</span></li>
      <li><b lang="zh">工作</b><span><strong>Phát triển sự nghiệp</strong>Lợi thế khi ứng tuyển</span></li>
      <li><b lang="zh">交流</b><span><strong>Tự tin giao tiếp</strong>Du lịch, giao lưu văn hóa</span></li>
    </ul>
    <div class="e-filter" data-chips="course-list" role="group" aria-label="Lọc khóa học">
        <button type="button" data-chip="all" aria-pressed="true">Tất cả</button>
        <button type="button" data-chip="cert" aria-pressed="false">Nền tảng &amp; chứng chỉ</button>
        <button type="button" data-chip="work" aria-pressed="false">Giao tiếp &amp; công việc</button>
        <button type="button" data-chip="org" aria-pressed="false"><span class="e-long">Trẻ em, doanh nghiệp, trường học</span><span class="e-short" aria-hidden="true">Trẻ em &amp; tổ chức</span></button>
      </div>
      <div class="e-courses" id="course-list">
        <?php
        $tcc_courses = new WP_Query(
          array(
            'post_type'      => 'khoa_hoc',
            'posts_per_page' => 8,
            'orderby'        => 'menu_order date',
            'order'          => 'ASC',
            'no_found_rows'  => true,
          )
        );
        if ( ! $tcc_courses->have_posts() ) {
          tcc_empty_note( __( 'khóa học', 'tcc' ) );
        }
        while ( $tcc_courses->have_posts() ) :
          $tcc_courses->the_post();
          get_template_part( 'template-parts/cards/course' );
        endwhile;
        wp_reset_postdata();
        ?>
      </div>

    <div class="btn-row e-center"><a class="btn btn-violet" href="<?php echo esc_url( tcc_url( 'khoa-hoc' ) ); ?>">Tìm hiểu khóa học</a><a class="btn btn-line" href="<?php echo esc_url( tcc_url( 'lien-he' ) ); ?>">Nhận tư vấn</a></div>
  </div>
</section>
