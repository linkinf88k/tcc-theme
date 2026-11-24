<?php
/**
 * Home: roadmap
 * Static port of design/demo-e/index.html. Replace hard-coded content with
 * fields/loops section by section (skill: tcc-port-section).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="band band-deep e-grid-bg" id="lo-trinh" aria-labelledby="road-title">
  <div class="wrap">
    <div class="sec-head split e-head">
      <div><p class="eyebrow"><span class="e-tag"><b lang="zh">路线</b>lùxiàn</span>Lộ trình chinh phục tiếng Trung</p><h2 id="road-title">Từ con số 0 đến làm chủ tiếng Trung</h2></div>
      <p>Dù mới bắt đầu hay hướng đến trình độ nâng cao, bạn có thể lựa chọn hướng học phù hợp với năng lực đầu vào và mục tiêu cá nhân.</p>
    </div>
    <div class="e-track" data-draw>
      <div class="e-track-line" aria-hidden="true"><span>HSK 1</span><span>HSK 2</span><span>HSK 3</span><span>HSK 4</span><span>HSK 5</span><span>HSK 6</span></div>
      <div class="e-stages">
        <article><span class="e-lv">Giai đoạn 1 · HSK 1–2</span><h3>Khởi đầu</h3><p>Làm quen Pinyin, phát âm, thanh điệu, từ vựng và ngữ pháp cơ bản; giao tiếp trong tình huống quen thuộc.</p></article>
        <article><span class="e-lv">Giai đoạn 2 · HSK 3–4</span><h3>Phát triển</h3><p>Mở rộng từ vựng và cấu trúc ngữ pháp; nâng cao giao tiếp, đọc hiểu và diễn đạt ý tưởng.</p></article>
        <article><span class="e-lv">Giai đoạn 3 · HSK 5–6</span><h3>Nâng cao</h3><p>Phát triển năng lực ngôn ngữ chuyên sâu, sử dụng tiếng Trung trong học thuật và công việc.</p></article>
      </div>
    </div>
    <div class="e-cta-bar">
      <p>Mỗi học viên có điểm xuất phát khác nhau. Buổi học thử miễn phí có bài kiểm tra trình độ để chọn hướng học phù hợp.</p>
      <div class="btn-row"><a class="btn btn-gold" href="#dang-ky">Đăng ký học thử miễn phí</a><a class="btn btn-line" href="<?php echo esc_url( tcc_url( 'lien-he' ) ); ?>">Nhận tư vấn</a></div>
    </div>
  </div>
</section>
