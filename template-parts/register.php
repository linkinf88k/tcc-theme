<?php
/**
 * Register / free-trial form
 * Shared on every page. Port of design/demo-e/index.html. Replace hard-coded content with
 * fields/loops section by section (skill: tcc-port-section).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="band band-deep e-grid-bg" id="dang-ky" aria-labelledby="reg-title">
  <span class="ghost-han" aria-hidden="true">始</span>
  <div class="wrap reg">
    <div class="reg-copy">
      <p class="eyebrow"><span class="e-tag"><b lang="zh">报名</b>bàomíng</span>Đăng ký học thử</p>
      <h2 id="reg-title">Bắt đầu hành trình tiếng Trung ngay hôm nay</h2>
      <p class="lead">Bạn chưa biết bắt đầu từ đâu? Đội ngũ tư vấn sẽ hỗ trợ xác định trình độ, lựa chọn khóa học và định hướng học tập phù hợp.</p>
      <ul class="ticks">
        <li><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Tư vấn chương trình học phù hợp</span></li>
        <li><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Hướng dẫn xác định trình độ hiện tại</span></li>
        <li><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Nhận lịch khai giảng mới nhất</span></li>
        <li><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span>Nhận thông tin ưu đãi thực tế đang áp dụng</span></li>
      </ul>
      <div class="reg-contact">
        <div><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 3.5h3l1.5 4.5-2 1.5a11 11 0 0 0 5.5 5.5l1.5-2 4.5 1.5v3a2 2 0 0 1-2 2A16 16 0 0 1 4.5 5.5a2 2 0 0 1 2-2z"/></svg><span>Hotline <b>0900 000 001</b></span></div>
        <div><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3.5 6l8.5 7 8.5-7"/></svg><span><b>hello@thechinesecoach.vn</b></span></div>
      </div>
    </div>
    <form class="reg-form form-light" data-lead novalidate>
      <h3 data-hide-on-success>Đăng ký học thử miễn phí</h3>
      <div class="form-grid">
        <div class="field"><label for="r-name">Họ và tên <i>*</i></label><input id="r-name" name="name" autocomplete="name" required></div>
        <div class="field"><label for="r-phone">Số điện thoại <i>*</i></label><input id="r-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required></div>
        <div class="two-col">
          <div class="field"><label for="r-goal">Mục tiêu</label><select id="r-goal" name="goal"><option>HSK</option><option>HSKK</option><option>Giao tiếp</option><option>Công việc</option><option>Du học</option></select></div>
          <div class="field"><label for="r-level">Trình độ hiện tại</label><select id="r-level" name="level"><option>Chưa học</option><option>HSK 1–2</option><option>HSK 3–4</option><option>HSK 5+</option><option>Chưa rõ</option></select></div>
        </div>
        <div class="field"><label for="r-campus">Cơ sở mong muốn</label><select id="r-campus" name="campus"><option>Cơ sở 1</option><option>Cơ sở 2</option><option>Học online</option></select></div>
        <p class="form-error" data-error hidden>Vui lòng nhập họ tên và số điện thoại hợp lệ.</p>
        <div class="form-actions"><button class="btn btn-gold" type="submit">Đăng ký học thử miễn phí <svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button></div>
        <p class="form-note" data-hide-on-success>Thông tin của bạn chỉ dùng để tư vấn khóa học.</p>
        <div class="form-success" data-success tabindex="-1" hidden>
          <h3>Cảm ơn bạn đã đăng ký!</h3>
          <p>Thông tin đã được ghi nhận. Đội ngũ tư vấn sẽ liên hệ để hỗ trợ lựa chọn chương trình học phù hợp.</p>
        </div>
      </div>
    </form>
  </div>
</section>
