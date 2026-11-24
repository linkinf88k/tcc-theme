<?php
/**
 * Community strip, footer (3 menu locations), floating contact buttons.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
</main>
<section class="e-comm" aria-label="Cộng đồng The Chinese Coach">
  <div class="wrap">
    <div class="e-comm-copy">
      <figure class="e-comm-photo"><img src="<?php echo esc_url( tcc_asset( 'img/p/talk.jpg' ) ); ?>" alt="" loading="lazy"></figure>
      <div><b>Cộng đồng học tiếng Trung cùng Coach</b><span>Mẹo học mỗi ngày, lịch sự kiện và tài liệu miễn phí.</span></div>
    </div>
    <div class="e-comm-links">
      <a href="#"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 21v-7.5h2.6l.4-3H14V8.7c0-.9.3-1.5 1.6-1.5H17V4.5c-.3 0-1.2-.1-2.3-.1-2.3 0-3.7 1.4-3.7 3.9v2.2H8.5v3H11V21"/></svg>Facebook</a>
      <a href="#"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="5"/><path d="M8 9.5h5l-5 5h5M15.5 9.5v5"/></svg>Nhóm Zalo</a>
      <a href="<?php echo esc_url( tcc_url( 'tai-lieu' ) ); ?>"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6.5h6l2 2.5h10v10H3z"/></svg>Kho tài liệu</a>
    </div>
  </div>
</section>
<footer class="site-footer">
  <div class="wrap">
    <div class="foot-top">
      <div class="foot-brand">
        <a class="wordmark on-violet" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span>The Chinese</span><span class="wm-coach">Coach</span></a>
        <p>Đồng hành cùng bạn trên hành trình chinh phục tiếng Trung, từ những bước đầu tiên đến mục tiêu học tập và nghề nghiệp.</p>
        <div class="socials">
          <a href="#" aria-label="Facebook"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 21v-7.5h2.6l.4-3H14V8.7c0-.9.3-1.5 1.6-1.5H17V4.5c-.3 0-1.2-.1-2.3-.1-2.3 0-3.7 1.4-3.7 3.9v2.2H8.5v3H11V21"/></svg></a>
          <a href="#" aria-label="TikTok"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3.5v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3.5c.5 2.6 2.4 4.3 5 4.5"/></svg></a>
          <a href="#" aria-label="Zalo"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="5"/><path d="M8 9.5h5l-5 5h5M15.5 9.5v5"/></svg></a>
          <a href="#" aria-label="Messenger"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.5c-4.8 0-8.5 3.5-8.5 8 0 2.5 1.2 4.7 3 6.2V21l3-1.6c.8.2 1.6.3 2.5.3 4.8 0 8.5-3.5 8.5-8s-3.7-8.2-8.5-8.2z"/><path d="M7.5 13.5l3-3 2.5 2 3.5-3"/></svg></a>
        </div>
      </div>
      <div>
        <h4>Về chúng tôi</h4>
        <?php tcc_footer_menu( 'footer_about', array( 'Giới thiệu' => 'gioi-thieu', 'Giáo viên' => 'giao-vien', 'Thành tích' => 'hoc-vien', 'Cảm nhận học viên' => 'hoc-vien#cam-nhan' ) ); ?>
      </div>
      <div>
        <h4>Khóa học</h4>
        <?php tcc_footer_menu( 'footer_courses', array( 'Tiếng Trung trẻ em' => 'khoa-hoc', 'HSK & HSKK' => 'khoa-hoc', 'Giao tiếp' => 'khoa-hoc', 'Công sở' => 'khoa-hoc', 'Doanh nghiệp' => 'khoa-hoc', 'CLB tiếng Trung' => 'khoa-hoc' ) ); ?>
      </div>
      <div>
        <h4>Hỗ trợ</h4>
        <?php tcc_footer_menu( 'footer_support', array( 'Lịch khai giảng' => 'lich-khai-giang', 'Kiểm tra trình độ' => 'lo-trinh', 'Tài liệu' => 'tai-lieu', 'Chính sách' => 'lien-he#chinh-sach', 'Liên hệ' => 'lien-he' ) ); ?>
      </div>
    </div>
    <div class="campuses">
      <div class="campus"><b>Cơ sở 1</b><span>Địa chỉ cơ sở (cập nhật sau)</span><span>Hotline: 0900 000 001</span><a class="map" href="#">Chỉ đường Google Maps</a></div>
      <div class="campus"><b>Cơ sở 2</b><span>Địa chỉ cơ sở (cập nhật sau)</span><span>Hotline: 0900 000 002</span><a class="map" href="#">Chỉ đường Google Maps</a></div>
      <div class="campus"><b>Học online</b><span>Lớp trực tuyến qua Zoom / Google Meet</span><span>Email: hello@thechinesecoach.vn</span><a class="map" href="<?php echo esc_url( tcc_url( 'lien-he' ) ); ?>">Nhận tư vấn</a></div>
    </div>
    <div class="foot-bottom">
      <span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> The Chinese Coach. Thành viên hệ sinh thái The English Coach.</span>
    </div>
  </div>
</footer>
<div class="float-contact" aria-label="Liên hệ nhanh">
  <a class="call" href="tel:0900000001" aria-label="Gọi hotline 0900 000 001"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 3.5h3l1.5 4.5-2 1.5a11 11 0 0 0 5.5 5.5l1.5-2 4.5 1.5v3a2 2 0 0 1-2 2A16 16 0 0 1 4.5 5.5a2 2 0 0 1 2-2z"/></svg></a>
  <a href="#" aria-label="Chat Zalo"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="5"/><path d="M8 9.5h5l-5 5h5M15.5 9.5v5"/></svg></a>
  <a href="#" aria-label="Chat Messenger"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.5c-4.8 0-8.5 3.5-8.5 8 0 2.5 1.2 4.7 3 6.2V21l3-1.6c.8.2 1.6.3 2.5.3 4.8 0 8.5-3.5 8.5-8s-3.7-8.2-8.5-8.2z"/><path d="M7.5 13.5l3-3 2.5 2 3.5-3"/></svg></a>
</div>
<?php wp_footer(); ?>
</body>
</html>
