<?php
/**
 * tai-lieu
 * Static port of design/demo-e/tai-lieu.html. Replace hard-coded content with
 * fields/loops section by section (skill: tcc-port-section).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="page-hero"><div class="wrap ph-grid"><div class="ph-copy"><p class="crumbs"><a href="<?php echo esc_url( tcc_url( 'index' ) ); ?>">Trang chủ</a> / <span aria-current="page">Tài liệu</span></p><p class="e-ph-tag"><span class="e-tag"><b lang="zh">资料</b>zīliào</span></p><h1>Kho tài liệu và mẹo học tiếng Trung</h1><p>Khám phá bài viết, tài liệu luyện tập và nội dung hỗ trợ tự học, do đội ngũ Coach biên soạn.</p></div><div class="ph-word" aria-hidden="true"><div class="ph-cells"><div class="tzg"><span>资</span></div><div class="tzg fill-gold"><span>料</span></div></div><span class="py">zīliào</span><span class="vi">Tài liệu</span></div></div></section>

<section class="band x-sec"><div class="wrap">
  <a class="x-feature" href="<?php echo esc_url( tcc_url( 'bai-viet' ) ); ?>">
    <figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/tones.svg' ) ); ?>" alt=""><figcaption>Ảnh minh hoạ bài viết</figcaption></figure>
    <div class="x-card-body"><span class="x-tag gold">Bài nổi bật</span><h3>3 lỗi thanh điệu người Việt hay mắc và cách sửa</h3><p>Thanh 3 đọc như thanh hỏi, thanh 4 không dứt khoát, quên biến điệu của 不 và 一. Coach chỉ cách sửa từng lỗi trong 5 phút mỗi ngày.</p><span class="x-meta">Phát âm · 6 phút đọc</span><span class="link-arrow">Đọc bài viết <svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></div>
  </a>
  <div class="x-chips" data-chips="posts" role="group" aria-label="Lọc bài viết">
    <button type="button" data-chip="all" aria-pressed="true">Tất cả</button>
    <button type="button" data-chip="pron" aria-pressed="false">Phát âm</button>
    <button type="button" data-chip="hanzi" aria-pressed="false">Chữ Hán</button>
    <button type="button" data-chip="hsk" aria-pressed="false">Luyện thi HSK</button>
    <button type="button" data-chip="news" aria-pressed="false">Tin tức &amp; sự kiện</button>
  </div>
  <div class="x-cards" id="posts">
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'bai-viet' ) ); ?>" data-cat="hsk"><figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/p/exam.jpg' ) ); ?>" alt=""><figcaption>HSK 3.0</figcaption></figure><div class="x-card-body"><span class="x-tag">Luyện thi HSK</span><h3>HSK 3.0 khác gì HSK cũ? Điều bạn cần biết trước khi ôn</h3><span class="x-meta">8 phút đọc</span></div></a>
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'bai-viet' ) ); ?>" data-cat="hanzi"><figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/p/write.jpg' ) ); ?>" alt=""><figcaption>Chiết tự</figcaption></figure><div class="x-card-body"><span class="x-tag">Chữ Hán</span><h3>Chiết tự 好: vì sao “con gái” cạnh “con trai” lại là tốt?</h3><span class="x-meta">4 phút đọc</span></div></a>
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'bai-viet' ) ); ?>" data-cat="pron"><figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/tones.svg' ) ); ?>" alt=""><figcaption>Pinyin</figcaption></figure><div class="x-card-body"><span class="x-tag">Phát âm</span><h3>Bảng Pinyin đầy đủ cho người mới, kèm cách đọc dễ nhầm</h3><span class="x-meta">10 phút đọc</span></div></a>
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'bai-viet' ) ); ?>" data-cat="hsk"><figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/p/write.jpg' ) ); ?>" alt=""><figcaption>Kỹ năng viết</figcaption></figure><div class="x-card-body"><span class="x-tag">Luyện thi HSK</span><h3>Viết đoạn văn HSK 4: khung 3 câu không bao giờ lạc đề</h3><span class="x-meta">7 phút đọc</span></div></a>
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'bai-viet' ) ); ?>" data-cat="news"><figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/p/class.jpg' ) ); ?>" alt=""><figcaption>Sự kiện</figcaption></figure><div class="x-card-body"><span class="x-tag">Sự kiện</span><h3>Lịch thi HSK, HSKK năm 2027 và hạn đăng ký</h3><span class="x-meta">3 phút đọc</span></div></a>
    <a class="x-card" href="<?php echo esc_url( tcc_url( 'bai-viet' ) ); ?>" data-cat="hanzi"><figure class="x-img"><img src="<?php echo esc_url( tcc_asset( 'img/p/books.jpg' ) ); ?>" alt=""><figcaption>Bộ thủ</figcaption></figure><div class="x-card-body"><span class="x-tag">Chữ Hán</span><h3>20 bộ thủ giúp bạn đoán nghĩa chữ Hán lạ</h3><span class="x-meta">9 phút đọc</span></div></a>
  </div>
  <nav class="x-pager" aria-label="Phân trang"><span aria-current="page">1</span><a href="<?php echo esc_url( tcc_url( 'tai-lieu' ) ); ?>">2</a><a href="<?php echo esc_url( tcc_url( 'tai-lieu' ) ); ?>">3</a><a href="<?php echo esc_url( tcc_url( 'tai-lieu' ) ); ?>" aria-label="Trang sau"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></nav>
</div></section>

<section class="band band-soft x-sec" id="tai-ve"><div class="wrap">
  <div class="sec-head"><p class="eyebrow">Tài liệu miễn phí</p><h2>Tải về và tự luyện tại nhà</h2><p>Để lại số điện thoại, Coach gửi tài liệu qua Zalo cho bạn.</p></div>
  <ul class="x-files">
    <li><span class="ic"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 0 6.5 23H20v-5"/><path d="M9 8h7M9 11.5h5"/></svg></span><div><b>Bộ từ vựng HSK 1–3 theo chủ đề</b><span>PDF · có Pinyin và nghĩa tiếng Việt</span></div><a class="btn btn-line btn-sm" href="#dang-ky" data-doc="Bộ từ vựng HSK 1–3 theo chủ đề">Nhận tài liệu</a></li>
    <li><span class="ic"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="5.5"/><path d="M8.5 13.5L7 21l5-2.5 5 2.5-1.5-7.5"/></svg></span><div><b>Đề thi thử HSK 4 kèm đáp án</b><span>PDF + file nghe</span></div><a class="btn btn-line btn-sm" href="#dang-ky" data-doc="Đề thi thử HSK 4 kèm đáp án">Nhận tài liệu</a></li>
    <li><span class="ic"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10v4h3l5 4V6L7 10z"/><path d="M16 9a4 4 0 0 1 0 6M18.5 6.5a7.5 7.5 0 0 1 0 11"/></svg></span><div><b>Bài luyện thanh điệu 15 ngày</b><span>Audio + bảng theo dõi</span></div><a class="btn btn-line btn-sm" href="#dang-ky" data-doc="Bài luyện thanh điệu 15 ngày">Nhận tài liệu</a></li>
    <li><span class="ic"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v11H9l-5 4z"/><path d="M8 9.5h8M8 12.5h5"/></svg></span><div><b>100 câu HSKK sơ cấp thường gặp</b><span>PDF · có câu trả lời mẫu</span></div><a class="btn btn-line btn-sm" href="#dang-ky" data-doc="100 câu HSKK sơ cấp thường gặp">Nhận tài liệu</a></li>
  </ul>
  <?php tcc_sample_note( 'Danh sách bài viết và tài liệu là nội dung mẫu.' ); ?>
</div></section>

<?php get_template_part( 'template-parts/register' ); ?>

