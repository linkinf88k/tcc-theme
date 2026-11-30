<?php
/**
 * cau-chuyen-hoc-vien
 * Static port of design/demo-e/cau-chuyen-hoc-vien.html. Replace hard-coded content with
 * fields/loops section by section (skill: tcc-port-section).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="page-hero"><div class="wrap ph-grid"><div class="ph-copy"><p class="crumbs"><a href="<?php echo esc_url( tcc_url( 'index' ) ); ?>">Trang chủ</a> / <a href="<?php echo esc_url( tcc_url( 'hoc-vien' ) ); ?>">Học viên</a> / <span aria-current="page">Câu chuyện học viên</span></p><p class="e-ph-tag"><span class="e-tag"><b lang="zh">故事</b>gùshi</span></p><h1>Từ con số 0 đến học bổng du học sau 18 tháng</h1><p>Khánh Vy bắt đầu học tiếng Trung năm lớp 11, không biết một chữ Hán nào. 18 tháng sau, bạn đạt HSK 5 và nhận học bổng du học.</p></div><div class="ph-word" aria-hidden="true"><div class="ph-cells"><div class="tzg"><span>留</span></div><div class="tzg fill-gold"><span>学</span></div></div><span class="py">liúxué</span><span class="vi">Du học</span></div></div></section>

<section class="band x-sec"><div class="wrap">
  <div class="x-layout">
    <article class="x-article">
      <div class="x-article-meta"><span class="avatar-s">KV</span><span><b>Khánh Vy</b> · Học sinh lớp 12</span><span>Lộ trình HSK 1 → 5</span></div>
      <p class="lead">“Mình chọn tiếng Trung vì muốn đi du học, nhưng tháng đầu tiên mình suýt bỏ vì không phân biệt nổi thanh 2 và thanh 3.”</p>
      <figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/p/abroad.jpg' ) ); ?>" alt=""><figcaption>Ảnh Khánh Vy nhận thư học bổng</figcaption></figure>
      <h2>Điểm xuất phát</h2>
      <p>Vy bắt đầu ở lớp người mới, học 2 buổi mỗi tuần. Bài kiểm tra đầu vào cho thấy Vy nghe tốt nhưng phát âm thanh điệu còn lẫn lộn, đặc biệt là biến điệu của thanh 3.</p>
      <h2>Cách Coach đồng hành</h2>
      <ul>
        <li>Mỗi buổi có 10 phút luyện thanh điệu riêng, Coach ghi âm và chữa từng âm.</li>
        <li>Sau mỗi cấp độ là một bài thi thử có bảng điểm, chỉ rõ kỹ năng cần cải thiện.</li>
        <li>Ở giai đoạn HSK 4–5, Vy được chữa bài viết hằng tuần và luyện phỏng vấn học bổng.</li>
      </ul>
      <blockquote>“Coach không bao giờ để mình học vẹt. Chữ nào khó nhớ thì cô tách ra từng bộ, kể câu chuyện của chữ. Đến giờ mình vẫn nhớ chữ 学 là đứa trẻ dưới mái nhà học bài.”</blockquote>
      <h2>Kết quả</h2>
      <p>Sau 18 tháng, Vy đạt HSK 5 với 268/300 điểm và HSKK trung cấp, đủ điều kiện nộp hồ sơ học bổng. Vy đang chuẩn bị nhập học tại Bắc Kinh.</p>
      <?php tcc_sample_note( 'Câu chuyện mẫu để minh hoạ bố cục trang.' ); ?>
    </article>
    <aside class="x-aside">
      <div class="x-card-plain">
        <h3>Kết quả</h3>
        <dl class="x-facts" style="grid-template-columns:1fr 1fr">
          <div><dt>HSK</dt><dd>HSK 5 · 268</dd></div>
          <div style="border-right:0"><dt>HSKK</dt><dd>Trung cấp</dd></div>
          <div style="border-bottom:0"><dt>Thời gian</dt><dd>18 tháng</dd></div>
          <div style="border:0"><dt>Mục tiêu</dt><dd>Du học</dd></div>
        </dl>
      </div>
      <div class="x-card-cta">
        <h3>Bạn muốn đi con đường giống Vy?</h3>
        <p>Bắt đầu bằng bài test đầu vào 15 phút, miễn phí.</p>
        <a class="btn btn-gold" href="#dang-ky">Kiểm tra trình độ</a>
      </div>
    </aside>
  </div>
</div></section>

<section class="band band-soft x-sec"><div class="wrap">
  <div class="sec-head"><p class="eyebrow">Câu chuyện khác</p><h2>Thêm hành trình học viên</h2></div>
  <div class="x-cards">
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'cau-chuyen-hoc-vien' ) ); ?>"><div class="x-card-body"><span class="x-tag">HSK 4</span><h3>Đề luyện bám sát, vào phòng thi không bất ngờ</h3><p>Minh Quân · Luyện thi HSK 3–4</p></div></a>
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'cau-chuyen-hoc-vien' ) ); ?>"><div class="x-card-body"><span class="x-tag">Công việc</span><h3>Tự nhắn WeChat với đối tác, không cần phiên dịch</h3><p>Thu Hằng · Tiếng Trung công sở</p></div></a>
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'cau-chuyen-hoc-vien' ) ); ?>"><div class="x-card-body"><span class="x-tag">HSKK</span><h3>Hết sợ thanh điệu sau 3 tháng</h3><p>Ngọc Linh · Giao tiếp</p></div></a>
  </div>
</div></section>

<?php get_template_part( 'template-parts/register' ); ?>

