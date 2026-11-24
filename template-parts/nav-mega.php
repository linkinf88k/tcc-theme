<?php
/**
 * Mega menu panel for the "Khóa học" item (menu item CSS class: has-mega).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="sub mega">
            <ul class="mega-grid">
              <li><a class="mega-item" href="<?php echo esc_url( tcc_url( 'khoa-hoc-chi-tiet' ) ); ?>"><img src="<?php echo esc_url( tcc_asset( 'img/p/write.jpg' ) ); ?>" alt=""><span><b>Người mới bắt đầu</b><small>Từ số 0 đến HSK 6</small></span></a></li>
              <li><a class="mega-item" href="<?php echo esc_url( tcc_url( 'khoa-hoc-chi-tiet' ) ); ?>"><img src="<?php echo esc_url( tcc_asset( 'img/p/exam.jpg' ) ); ?>" alt=""><span><b>Luyện thi HSK – HSKK – D4</b><small>Đề sát format HSK 3.0</small></span></a></li>
              <li><a class="mega-item" href="<?php echo esc_url( tcc_url( 'khoa-hoc-chi-tiet' ) ); ?>"><img src="<?php echo esc_url( tcc_asset( 'img/p/talk.jpg' ) ); ?>" alt=""><span><b>Tiếng Trung giao tiếp</b><small>Phản xạ qua tình huống thật</small></span></a></li>
              <li><a class="mega-item" href="<?php echo esc_url( tcc_url( 'khoa-hoc-chi-tiet' ) ); ?>"><img src="<?php echo esc_url( tcc_asset( 'img/p/office.jpg' ) ); ?>" alt=""><span><b>Tiếng Trung công sở</b><small>Email, WeChat, họp với đối tác</small></span></a></li>
              <li><a class="mega-item" href="<?php echo esc_url( tcc_url( 'khoa-hoc' ) ); ?>"><img src="<?php echo esc_url( tcc_asset( 'img/p/kids.jpg' ) ); ?>" alt=""><span><b>Trẻ em</b><small>Học qua trò chơi, bài hát</small></span></a></li>
              <li><a class="mega-item" href="<?php echo esc_url( tcc_url( 'khoa-hoc' ) ); ?>"><img src="<?php echo esc_url( tcc_asset( 'img/p/online.jpg' ) ); ?>" alt=""><span><b>Học online 1-1</b><small>Lịch linh hoạt theo bạn</small></span></a></li>
            </ul>
            <div class="mega-cta">
              <p class="han" aria-hidden="true">学</p>
              <b>Chưa biết chọn khóa nào?</b>
              <span>Buổi học thử có bài kiểm tra trình độ 15 phút, Coach gợi ý lộ trình cho bạn.</span>
              <a class="btn btn-gold btn-sm" href="#dang-ky">Đăng ký học thử miễn phí</a>
              <a class="mega-all" href="<?php echo esc_url( tcc_url( 'khoa-hoc' ) ); ?>">Xem tất cả khóa học <svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
            </div>
          </div>
