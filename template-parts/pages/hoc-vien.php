<?php
/**
 * hoc-vien
 * Static port of design/demo-e/hoc-vien.html. Replace hard-coded content with
 * fields/loops section by section (skill: tcc-port-section).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="page-hero"><div class="wrap ph-grid"><div class="ph-copy"><p class="crumbs"><a href="<?php echo esc_url( tcc_url( 'index' ) ); ?>">Trang chủ</a> / <span aria-current="page">Học viên</span></p><p class="e-ph-tag"><span class="e-tag"><b lang="zh">成果</b>chéngguǒ</span></p><h1>Thành quả học viên, minh chứng cho chất lượng</h1><p>Mỗi chứng chỉ, lần giao tiếp tự tin và bước tiến trong học tập đều là thành quả đáng tự hào.</p></div><div class="ph-word" aria-hidden="true"><div class="ph-cells"><div class="tzg"><span>成</span></div><div class="tzg fill-gold"><span>果</span></div></div><span class="py">chéngguǒ</span><span class="vi">Thành quả</span></div></div></section>

<section class="band x-sec"><div class="wrap">
  <div class="x-stats">
    <div><b>HSK 1–6</b><span>Kết quả có thể xác minh</span></div>
    <div><b>HSKK</b><span>Sơ, trung, cao cấp</span></div>
    <div><b>Học bổng</b><span>Du học Trung Quốc</span></div>
    <div><b>100%</b><span>Hoàn học phí nếu không đạt</span></div>
  </div>
  <div class="sec-head"><p class="eyebrow">Câu chuyện học viên</p><h2>Họ đã bắt đầu như bạn</h2></div>
  <div class="x-chips" data-chips="stories" role="group" aria-label="Lọc câu chuyện">
    <button type="button" data-chip="all" aria-pressed="true">Tất cả</button>
    <button type="button" data-chip="hsk" aria-pressed="false">Chứng chỉ HSK – HSKK</button>
    <button type="button" data-chip="study" aria-pressed="false">Du học &amp; học bổng</button>
    <button type="button" data-chip="work" aria-pressed="false">Công việc</button>
  </div>
  <div class="x-cards" id="stories">
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'cau-chuyen-hoc-vien' ) ); ?>" data-cat="study hsk"><figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/p/abroad.jpg' ) ); ?>" alt=""><figcaption>Ảnh học viên nhận học bổng</figcaption></figure><div class="x-card-body"><span class="x-tag gold">Học bổng</span><h3>Từ con số 0 đến học bổng du học sau 18 tháng</h3><p>Khánh Vy, lớp 12, đạt HSK 5 và nhận học bổng thạc sĩ tại Bắc Kinh.</p><span class="x-meta">HSK 5 · 268/300</span></div></a>
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'cau-chuyen-hoc-vien' ) ); ?>" data-cat="hsk"><figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/p/exam.jpg' ) ); ?>" alt=""><figcaption>Ảnh chứng chỉ HSK 4</figcaption></figure><div class="x-card-body"><span class="x-tag">HSK 4</span><h3>Đề luyện bám sát, vào phòng thi không bất ngờ</h3><p>Minh Quân học luyện thi HSK 3–4 trong 6 tháng để xét tuyển đại học.</p><span class="x-meta">HSK 4 · 251/300</span></div></a>
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'cau-chuyen-hoc-vien' ) ); ?>" data-cat="work"><figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/p/office.jpg' ) ); ?>" alt=""><figcaption>Ảnh học viên tại nơi làm việc</figcaption></figure><div class="x-card-body"><span class="x-tag">Công việc</span><h3>Tự nhắn WeChat với đối tác, không cần phiên dịch</h3><p>Thu Hằng, kế toán, học khóa công sở để làm việc với nhà cung cấp.</p><span class="x-meta">Tiếng Trung công sở</span></div></a>
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'cau-chuyen-hoc-vien' ) ); ?>" data-cat="hsk"><figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/p/talk.jpg' ) ); ?>" alt=""><figcaption>Video phỏng vấn học viên</figcaption></figure><div class="x-card-body"><span class="x-tag">HSKK</span><h3>Hết sợ thanh điệu sau 3 tháng</h3><p>Ngọc Linh, sinh viên, đạt HSKK sơ cấp nhờ luyện phát âm từng âm với Coach.</p><span class="x-meta">HSKK sơ cấp</span></div></a>
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'cau-chuyen-hoc-vien' ) ); ?>" data-cat="work"><figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/p/office.jpg' ) ); ?>" alt=""><figcaption>Ảnh học viên đi làm</figcaption></figure><div class="x-card-body"><span class="x-tag">Công việc</span><h3>Chuyển sang vị trí phiên dịch tại doanh nghiệp FDI</h3><p>Đức Anh học HSK 5 buổi tối sau giờ làm trong 1 năm.</p><span class="x-meta">HSK 5 · Phiên dịch</span></div></a>
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'cau-chuyen-hoc-vien' ) ); ?>" data-cat="study"><figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/p/talk.jpg' ) ); ?>" alt=""><figcaption>Ảnh trao đổi sinh viên</figcaption></figure><div class="x-card-body"><span class="x-tag">Du học</span><h3>Trao đổi sinh viên một học kỳ tại Thượng Hải</h3><p>Phương Thảo chuẩn bị HSK 4 và phỏng vấn trong 8 tháng.</p><span class="x-meta">HSK 4 · Trao đổi</span></div></a>
  </div>
  <nav class="x-pager" aria-label="Phân trang"><span aria-current="page">1</span><a href="<?php echo esc_url( tcc_url( 'hoc-vien' ) ); ?>">2</a><a href="<?php echo esc_url( tcc_url( 'hoc-vien' ) ); ?>">3</a><a href="<?php echo esc_url( tcc_url( 'hoc-vien' ) ); ?>" aria-label="Trang sau"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></nav>
  <?php tcc_sample_note( 'Câu chuyện và kết quả là nội dung mẫu, sẽ thay bằng dữ liệu thật được học viên đồng ý chia sẻ.' ); ?>
</div></section>

<section class="band band-soft x-sec" id="cam-nhan"><div class="wrap">
  <div class="sec-head"><p class="eyebrow">Cảm nhận</p><h2>Học viên nói gì về chúng tôi?</h2></div>
  <div class="c-reviews">
      <div class="c-slider" data-slider aria-roledescription="carousel" aria-label="Cảm nhận học viên">
        <div class="c-track" data-track>
          <figure class="c-slide" role="group" aria-roledescription="slide" aria-label="1 / 4">
            <blockquote>“Mình từng sợ thanh điệu nhất. Sau 3 tháng, Coach sửa từng âm nên giờ nói không còn ngại nữa.”</blockquote>
            <figcaption><img class="c-ava" src="<?php echo esc_url( tcc_asset( 'img/p/a1.jpg' ) ); ?>" alt=""><span><b>Ngọc Linh</b><small>Giao tiếp · Sinh viên</small></span><span class="score">HSKK sơ cấp</span></figcaption>
          </figure>
          <figure class="c-slide" role="group" aria-roledescription="slide" aria-label="2 / 4">
            <blockquote>“Lớp ít người nên lúc nào cũng được nói. Đề luyện bám sát format mới, vào phòng thi không bất ngờ.”</blockquote>
            <figcaption><img class="c-ava" src="<?php echo esc_url( tcc_asset( 'img/p/a4.jpg' ) ); ?>" alt=""><span><b>Minh Quân</b><small>Luyện thi HSK 4 · Lớp 12</small></span><span class="score">HSK 4 · 251</span></figcaption>
          </figure>
          <figure class="c-slide" role="group" aria-roledescription="slide" aria-label="3 / 4">
            <blockquote>“Học xong khoá công sở, mình tự viết email và nhắn WeChat với đối tác mà không cần nhờ phiên dịch.”</blockquote>
            <figcaption><img class="c-ava" src="<?php echo esc_url( tcc_asset( 'img/p/a3.jpg' ) ); ?>" alt=""><span><b>Thu Hằng</b><small>Tiếng Trung công sở · Kế toán</small></span><span class="score">Công việc</span></figcaption>
          </figure>
          <figure class="c-slide" role="group" aria-roledescription="slide" aria-label="4 / 4">
            <blockquote>“Coach lên lộ trình HSK 5 rất rõ, tuần nào cũng có bài kiểm tra nhỏ. Mình đạt học bổng sau 14 tháng.”</blockquote>
            <figcaption><img class="c-ava" src="<?php echo esc_url( tcc_asset( 'img/p/a2.jpg' ) ); ?>" alt=""><span><b>Bảo Trâm</b><small>Lộ trình HSK 5 · Du học</small></span><span class="score">Học bổng CSC</span></figcaption>
          </figure>
        </div>
        <div class="c-slider-nav">
          <button type="button" class="c-arrow" data-prev aria-label="Cảm nhận trước"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
          <div class="c-dots" data-dots></div>
          <button type="button" class="c-arrow" data-next aria-label="Cảm nhận tiếp theo"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
        </div>
      </div>
      <a class="c-video" href="<?php echo esc_url( tcc_url( 'hoc-vien' ) . '#cam-nhan' ); ?>">
        <img src="<?php echo esc_url( tcc_asset( 'img/p/video.jpg' ) ); ?>" alt="">
        <span class="c-play"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M10 8.5l5.5 3.5-5.5 3.5z"/></svg></span>
        <span class="c-video-cap"><b>Video: Một buổi học giao tiếp tại Coach</b><small>2:14 · Video mẫu</small></span>
      </a>
    </div>

</div></section>

<?php get_template_part( 'template-parts/register' ); ?>

