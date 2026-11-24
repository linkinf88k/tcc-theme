<?php
/**
 * Home: hero
 * Title and lead come from ACF (hero_title, hero_lead); the rest is still static.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

// Fields live on the page set as "Homepage" (Settings > Reading). Defaults = Demo E copy.
$tcc_front = (int) get_option( 'page_on_front' );
?>
<section class="c-hero e-hero" aria-labelledby="hero-title">
  <div class="wrap c-hero-in">
    <div class="c-hero-copy">
      <p class="eyebrow e-hero-eyebrow"><span class="e-tag"><b lang="zh">中文教练</b>zhōngwén jiàoliàn</span>The Chinese Coach</p>
      <h1 id="hero-title"><?php echo wp_kses( tcc_field( 'hero_title', $tcc_front, 'Không đạt mục tiêu, hoàn <mark class="e-hl">100% học phí</mark>' ), array( 'mark' => array( 'class' => true ) ) ); ?></h1>
      <p class="hero-lead"><?php echo esc_html( tcc_field( 'hero_lead', $tcc_front, 'Học tiếng Trung chuẩn HSK 3.0 cùng các Thạc sĩ, Tiến sĩ Hán ngữ.' ) ); ?></p>
      <div class="btn-row">
        <a class="btn btn-gold" href="#dang-ky">Đăng ký học thử miễn phí <svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a class="btn btn-line" href="<?php echo esc_url( tcc_url( 'lien-he' ) ); ?>">Nhận tư vấn</a>
      </div>
      <ul class="ticks c-ticks">
        <li><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Lộ trình học phù hợp với trình độ và mục tiêu cá nhân hoá</span></li>
        <li><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Phát triển toàn diện 4 kỹ năng Nghe – Nói – Đọc – Viết</span></li>
        <li><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Luyện thi HSK – HSKK và ứng dụng tiếng Trung thực tế</span></li>
      </ul>
    </div>
    <div class="c-hero-art">
      <div class="e-grid-deco" aria-hidden="true"><span>中</span><span>文</span><span></span><span></span></div>
      <div class="c-frame">
        <img src="<?php echo esc_url( tcc_asset( 'img/p/hero-coach.jpg' ) ); ?>" alt="Coach của The Chinese Coach đang mỉm cười">
        <span class="c-frame-grid" aria-hidden="true"></span>
      </div>
      <div class="c-badge c-badge-1"><span class="c-badge-ico"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="5.5"/><path d="M8.5 13.5L7 21l5-2.5 5 2.5-1.5-7.5"/></svg></span><span><b>Chuẩn HSK 3.0</b><small>Giáo trình mới nhất</small></span></div>
      <div class="c-badge c-badge-3"><span class="c-badge-ico"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="3.5"/><path d="M4.5 20c.8-4 3.8-6 7.5-6s6.7 2 7.5 6"/><path d="M17 4.5l3-1.5v4"/></svg></span><span><b>ThS, TS Hán ngữ</b><small>trực tiếp đứng lớp</small></span></div>
    </div>
  </div>
</section>
