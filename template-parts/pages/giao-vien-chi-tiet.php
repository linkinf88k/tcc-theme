<?php
/**
 * giao-vien-chi-tiet
 * Static port of design/demo-e/giao-vien-chi-tiet.html. Replace hard-coded content with
 * fields/loops section by section (skill: tcc-port-section).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="page-hero"><div class="wrap ph-grid"><div class="ph-copy"><p class="crumbs"><a href="<?php echo esc_url( tcc_url( 'index' ) ); ?>">Trang chủ</a> / <a href="<?php echo esc_url( tcc_url( 'gioi-thieu' ) ); ?>">Giới thiệu</a> / <a href="<?php echo esc_url( tcc_url( 'giao-vien' ) ); ?>">Giáo viên</a> / <span aria-current="page">ThS. Lê Gia Hân</span></p><p class="e-ph-tag"><span class="e-tag"><b lang="zh">老师</b>lǎoshī</span></p><h1>ThS. Lê Gia Hân</h1><p>Thạc sĩ Giáo dục Hán ngữ, chuyên luyện thi HSK 4–5 và HSKK trung cấp.</p></div><div class="ph-word" aria-hidden="true"><div class="ph-cells"><div class="tzg"><span>老</span></div><div class="tzg fill-gold"><span>师</span></div></div><span class="py">lǎoshī</span><span class="vi">Giáo viên</span></div></div></section>

<section class="band x-sec"><div class="wrap">
  <div class="x-profile">
    <div class="x-portrait"><span class="x-tag gold">Coach HSK 4–5</span><img src="<?php echo esc_url( tcc_asset( 'img/p/t3.jpg' ) ); ?>" alt="Ảnh minh hoạ giáo viên"></div>
    <div class="x-profile-body">
      <span class="x-role">Thạc sĩ Giáo dục Hán ngữ · HSK 6 · HSKK cao cấp</span>
      <h2>Lê Gia Hân</h2>
      <p class="x-quote">Thi HSK không khó nếu bạn hiểu đề muốn gì. Tôi dạy bạn cách đọc đề trước, rồi mới đến mẹo làm bài.</p>
      <div class="x-pills"><span>Luyện thi HSK 4–5</span><span>HSKK trung cấp</span><span>Đọc hiểu</span><span>Viết đoạn văn</span></div>
      <dl class="x-facts">
        <div><dt>Kinh nghiệm</dt><dd>8 năm giảng dạy</dd></div>
        <div><dt>Học viên</dt><dd>Lớp HSK 3–5</dd></div>
        <div><dt>Hình thức</dt><dd>Offline &amp; Online</dd></div>
      </dl>
    </div>
  </div>
</div></section>

<section class="band band-soft x-sec"><div class="wrap">
  <div class="x-layout">
    <div class="x-main">
      <div class="x-block">
        <h2>Giới thiệu</h2>
        <p>Cô Gia Hân tốt nghiệp Thạc sĩ Giáo dục Hán ngữ, có 8 năm giảng dạy các lớp luyện thi. Thế mạnh của cô là giúp học viên hệ thống lại ngữ pháp và luyện kỹ năng viết, phần mà người Việt thường mất điểm nhất.</p>
        <p>Trong lớp, mỗi học viên đều được chữa bài viết riêng và nhận bảng theo dõi tiến độ sau mỗi bài thi thử.</p>
      </div>
      <div class="x-block">
        <h2>Học vấn &amp; kinh nghiệm</h2>
        <ol class="x-timeline">
          <li><time>Hiện tại</time><b>Coach luyện thi HSK – HSKK</b><span>The Chinese Coach</span></li>
          <li><time>5 năm</time><b>Giảng viên tiếng Trung</b><span>Trung tâm ngoại ngữ và trường đại học</span></li>
          <li><time>Thạc sĩ</time><b>Giáo dục Hán ngữ quốc tế</b><span>Đại học tại Trung Quốc</span></li>
          <li><time>Cử nhân</time><b>Ngôn ngữ Trung Quốc</b><span>Đại học tại Việt Nam</span></li>
        </ol>
      </div>
      <div class="x-block">
        <h2>Học viên nói về cô</h2>
        <div class="x-cards two">
          <div class="x-card"><div class="x-card-body"><p>“Cô chữa từng câu trong bài viết, chỉ rõ sai ở đâu. Lần thi thật mình được điểm viết cao nhất.”</p><span class="x-meta"><b>Minh Quân</b> · HSK 4</span></div></div>
          <div class="x-card"><div class="x-card-body"><p>“Phần nói HSKK mình hay bí ý. Cô cho khung trả lời 3 bước, giờ nói trôi hơn hẳn.”</p><span class="x-meta"><b>Hải Yến</b> · HSKK trung cấp</span></div></div>
        </div>
      </div>
      <?php tcc_sample_note( 'Hồ sơ mẫu, sẽ thay bằng thông tin giáo viên đã xác nhận.' ); ?>
    </div>
    <aside class="x-aside">
      <div class="x-card-cta">
        <h3>Học cùng cô Gia Hân</h3>
        <ul><li><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Luyện thi HSK 3–4 · khai giảng 07/12</li><li><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>HSKK trung cấp · khai giảng 10/12</li></ul>
        <a class="btn btn-gold" href="#dang-ky">Đăng ký học thử miễn phí</a>
      </div>
      <div class="x-card-plain"><h3>Khóa học phụ trách</h3><ul><li><a href="<?php echo esc_url( tcc_url( 'khoa-hoc-chi-tiet' ) ); ?>">Luyện thi HSK 3–4</a></li><li><a href="<?php echo esc_url( tcc_url( 'khoa-hoc-chi-tiet' ) ); ?>">Luyện thi HSKK trung cấp</a></li></ul></div>
    </aside>
  </div>
</div></section>

<?php get_template_part( 'template-parts/register' ); ?>

