<?php
/**
 * Home: Results: wins are static; testimonials slider from post type cau_chuyen.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="band" id="thanh-tich" aria-labelledby="win-title">
  <div class="wrap">
    <div class="sec-head split e-head">
      <div><p class="eyebrow"><span class="e-tag"><b lang="zh">成果</b>chéngguǒ</span>Thành tích &amp; cảm nhận học viên</p><h2 id="win-title">Thành quả học viên, minh chứng cho chất lượng</h2></div>
      <p>Mỗi chứng chỉ, lần giao tiếp tự tin và bước tiến trong học tập đều là thành quả đáng tự hào.</p>
    </div>
    <div class="c-wins e-wins">
      <article class="c-win"><img src="<?php echo esc_url( tcc_asset( 'img/p/exam.jpg' ) ); ?>" alt=""><div><span class="win-kicker">Kết quả HSK – HSKK</span><span class="win-big">HSK 5 <small>· 268/300</small></span><p>Bảng điểm HSK 4, 5, 6 và HSKK có thể xác minh.</p></div></article>
      <article class="c-win"><img src="<?php echo esc_url( tcc_asset( 'img/p/abroad.jpg' ) ); ?>" alt=""><div><span class="win-kicker">Học bổng &amp; du học</span><span class="win-big">CSC <small>· Bắc Kinh</small></span><p>Học viên nhận học bổng sau lộ trình HSK 4–5.</p></div></article>
      <article class="c-win"><img src="<?php echo esc_url( tcc_asset( 'img/p/office.jpg' ) ); ?>" alt=""><div><span class="win-kicker">Ứng dụng trong công việc</span><span class="win-big">FDI <small>· phiên dịch</small></span><p>Chuyển sang vị trí phiên dịch tại doanh nghiệp FDI.</p></div></article>
    </div>
    <h3 id="cam-nhan" class="c-sub-title">Học viên nói gì về chúng tôi?</h3>
    <div class="c-reviews">
      <div class="c-slider" data-slider aria-roledescription="carousel" aria-label="Cảm nhận học viên">
        <div class="c-track" data-track>
          <?php
          $tcc_stories = new WP_Query(
            array(
              'post_type'      => 'cau_chuyen',
              'posts_per_page' => 6,
              'orderby'        => 'menu_order date',
              'order'          => 'ASC',
              'no_found_rows'  => true,
            )
          );
          $tcc_i = 0;
          while ( $tcc_stories->have_posts() ) :
            $tcc_stories->the_post();
            ++$tcc_i;
            ?>
          <figure class="c-slide" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( $tcc_i . ' / ' . $tcc_stories->post_count ); ?>">
            <blockquote>“<?php echo esc_html( tcc_field( 'story_quote' ) ); ?>”</blockquote>
            <figcaption><?php echo tcc_post_image( get_the_ID(), 'thumbnail', array( 'class' => 'c-ava' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><b><?php the_title(); ?></b><small><?php echo esc_html( tcc_field( 'story_meta' ) ); ?></small></span><span class="score"><?php echo esc_html( tcc_field( 'story_score' ) ); ?></span></figcaption>
          </figure>
            <?php
          endwhile;
          wp_reset_postdata();
          ?>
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
    <div class="btn-row e-center"><a class="btn btn-violet" href="<?php echo esc_url( tcc_url( 'hoc-vien' ) ); ?>">Xem thêm thành tích</a><a class="btn btn-line" href="<?php echo esc_url( tcc_url( 'hoc-vien' ) . '#cam-nhan' ); ?>">Xem cảm nhận học viên</a></div>
  </div>
</section>
