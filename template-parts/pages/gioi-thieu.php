<?php
/**
 * gioi-thieu
 * Static port of design/demo-e/gioi-thieu.html. Replace hard-coded content with
 * fields/loops section by section (skill: tcc-port-section).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="page-hero" aria-labelledby="about-title">
  <div class="wrap">
    <p class="crumbs"><a href="<?php echo esc_url( tcc_url( 'index' ) ); ?>">Trang chủ</a> / Giới thiệu</p>
    <p class="e-ph-tag"><span class="e-tag"><b lang="zh">关于</b>guānyú</span></p><h1 id="about-title">Trung tâm đào tạo tiếng Trung bài bản, chất lượng</h1>
    <p>Học tiếng Trung bài bản: vững kiến thức, giỏi giao tiếp, tự tin chinh phục HSK. Tại The Chinese Coach, chúng tôi tin rằng bất kỳ ai cũng có thể học tốt tiếng Trung khi được hướng dẫn bằng phương pháp phù hợp và có lộ trình rõ ràng.</p>
    <div class="btn-row"><a class="btn btn-gold" href="#dang-ky">Đăng ký học thử miễn phí</a><a class="btn btn-ghost" href="<?php echo esc_url( tcc_url( 'lo-trinh' ) ); ?>">Xem lộ trình</a></div>
  </div>
</section>

<!-- S1 · GIỚI THIỆU -->
<section class="band" aria-labelledby="s1-title">
  <div class="wrap split">
    <div class="prose">
      <p class="eyebrow">Về The Chinese Coach</p>
      <h2 id="s1-title">Đồng hành cùng người Việt trên hành trình chinh phục tiếng Trung</h2>
      <p>The Chinese Coach là trung tâm đào tạo tiếng Trung được xây dựng với mong muốn mang đến môi trường học tập chất lượng, hiện đại và hiệu quả cho người Việt.</p>
      <p>Chúng tôi hiểu rằng tiếng Trung là một ngôn ngữ thú vị nhưng cũng có không ít thử thách, đặc biệt ở hệ thống chữ Hán, thanh điệu, phát âm và khả năng phản xạ giao tiếp.</p>
      <p>Vì vậy, The Chinese Coach chú trọng xây dựng chương trình đào tạo có hệ thống, kết hợp giữa kiến thức nền tảng, luyện tập thường xuyên và ứng dụng thực tế, giúp học viên từng bước làm chủ ngôn ngữ.</p>
      <p>Dù bạn bắt đầu từ con số 0, mong muốn đạt chứng chỉ HSK, chuẩn bị du học hay cần sử dụng tiếng Trung trong công việc, The Chinese Coach luôn hướng tới lộ trình học phù hợp với mục tiêu và năng lực của từng học viên.</p>
    </div>
    <div class="photo-slot"><img src="<?php echo esc_url( tcc_asset( 'img/p/class.jpg' ) ); ?>" alt=""><span class="cap">Ảnh lớp học thật tại The Chinese Coach</span></div>
  </div>
</section>

<!-- S2 · ĐỘI NGŨ GIẢNG VIÊN -->
<section class="band band-soft" aria-labelledby="s2-title">
  <div class="wrap split rev">
    <div class="prose">
      <p class="eyebrow">Đội ngũ giảng viên</p>
      <h2 id="s2-title">Đội ngũ giảng viên tiếng Trung tận tâm, giàu chuyên môn</h2>
      <p class="quote-line">Giỏi tiếng Trung là nền tảng. Biết cách truyền đạt mới tạo nên người thầy giỏi.</p>
      <p>The Chinese Coach đề cao năng lực chuyên môn, phương pháp sư phạm và tinh thần trách nhiệm trong việc xây dựng đội ngũ giảng viên.</p>
      <p>Một người giáo viên giỏi không chỉ giúp học viên hiểu kiến thức mà còn truyền cảm hứng, tạo động lực và hướng dẫn học viên áp dụng ngôn ngữ một cách tự nhiên.</p>
      <p>Trong mỗi buổi học, giảng viên giải thích kiến thức dễ hiểu, sửa lỗi phát âm, hướng dẫn sử dụng từ vựng, ngữ pháp và tạo cơ hội để học viên thực hành. Việc theo dõi tiến độ giúp giảng viên có hướng hỗ trợ phù hợp, để mỗi học viên đều phát huy tối đa khả năng.</p>
      <div><a class="btn btn-violet" href="<?php echo esc_url( tcc_url( 'giao-vien' ) ); ?>">Gặp đội ngũ giáo viên <svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
    </div>
    <div class="photo-slot"><img src="<?php echo esc_url( tcc_asset( 'img/p/t2.jpg' ) ); ?>" alt=""><span class="cap">Ảnh coach đứng lớp</span></div>
  </div>
</section>

<!-- S3 · PHƯƠNG PHÁP GIẢNG DẠY -->
<section class="band" aria-labelledby="s3-title">
  <div class="wrap">
    <div class="sec-head">
      <p class="eyebrow">Phương pháp giảng dạy</p>
      <h2 id="s3-title">Phương pháp học hiệu quả, chú trọng thực hành và ứng dụng</h2>
      <p>Học dễ hiểu hơn, thực hành nhiều hơn, tự tin hơn mỗi ngày. Mỗi học viên có xuất phát điểm, khả năng tiếp thu và mục tiêu khác nhau, vì vậy phương pháp được xây dựng theo hướng dễ tiếp cận và khuyến khích học viên chủ động.</p>
    </div>
    <div class="split" style="align-items:start">
      <div class="prose">
        <h3>Học tiếng Trung thông qua tình huống thực tế</h3>
        <p>Thay vì chỉ ghi chép và ghi nhớ kiến thức, học viên được luyện tập thông qua các tình huống giao tiếp, bài tập ứng dụng và hoạt động tương tác trong lớp.</p>
      </div>
      <div class="prose">
        <h3>Khắc phục những khó khăn thường gặp</h3>
        <p>Những khó khăn phổ biến của người Việt như phân biệt thanh điệu, ghi nhớ chữ Hán, dùng cấu trúc ngữ pháp hay phản xạ nghe nói đều được chú trọng. Lớp học là nơi học viên không ngại mắc lỗi, sẵn sàng đặt câu hỏi và từng bước tự tin hơn.</p>
      </div>
    </div>
    <div class="pain band-soft" style="padding:1rem;border-radius:4px">
      <div><span class="han">声调</span><b>Thanh điệu</b><span>Luyện 4 thanh và biến điệu từ buổi đầu</span></div>
      <div><span class="han">汉字</span><b>Chữ Hán</b><span>Học bộ thủ, chiết tự để nhớ lâu</span></div>
      <div><span class="han">语法</span><b>Ngữ pháp</b><span>Cấu trúc đi kèm ví dụ thực tế</span></div>
      <div><span class="han">听说</span><b>Nghe nói</b><span>Phản xạ qua hội thoại tình huống</span></div>
    </div>
  </div>
</section>

<!-- S4 · SỨ MỆNH -->
<section class="band band-night" aria-labelledby="s4-title">
  <span class="ghost-han" aria-hidden="true">紫</span>
  <div class="wrap mission">
    <p class="eyebrow">Sứ mệnh</p>
    <h2 id="s4-title" class="sr-only">Sứ mệnh của The Chinese Coach</h2>
    <p class="big">Giúp người Việt tiếp cận tiếng Trung dễ dàng hơn, hiệu quả hơn và thực tế hơn.</p>
    <p>Sứ mệnh của The Chinese Coach là mang đến cơ hội học tiếng Trung chất lượng thông qua chương trình đào tạo bài bản, phương pháp giảng dạy phù hợp và sự đồng hành tận tâm. Từ những bài học đầu tiên đến các cột mốc như chinh phục HSK, chuẩn bị du học, tìm việc hay phát triển sự nghiệp, chúng tôi muốn trở thành người đồng hành đáng tin cậy của mỗi học viên.</p>
    <p>Bởi với chúng tôi, giá trị của việc học ngoại ngữ không chỉ nằm ở một tấm chứng chỉ, mà còn ở những cơ hội và tương lai rộng mở phía trước.</p>
    <div class="pillars">
      <div><b>Chuyên gia</b>Thạc sĩ, Tiến sĩ Hán ngữ đứng lớp. Kiến thức chuẩn, chữ Hán và phát âm không sai.</div>
      <div><b>Chuẩn mực</b>Dạy theo chuẩn HSK 3.0. Giáo trình mới, đúng khung năng lực.</div>
      <div><b>Cam kết</b>Sĩ số nhỏ, đi cùng người học đến khi đạt mục tiêu. Không đạt, hoàn 100% học phí.</div>
    </div>
  </div>
</section>

<!-- S5 · THÀNH TÍCH (lấy từ trang chủ) -->
<section class="band" aria-labelledby="s5-title">
  <div class="wrap">
    <div class="sec-head">
      <p class="eyebrow">Thành tích học viên</p>
      <h2 id="s5-title">Thành quả học viên, minh chứng cho chất lượng</h2>
    </div>
    <div class="wins" style="margin-bottom:0">
      <article class="win"><span class="win-kicker">Kết quả HSK – HSKK</span><span class="win-big">HSK 5 <small>· 268/300</small></span><p>Bảng điểm có thể xác minh của học viên lớp luyện thi.</p><span class="ghost" aria-hidden="true">考</span></article>
      <article class="win"><span class="win-kicker">Học bổng &amp; du học</span><span class="win-big">CSC <small>· Bắc Kinh</small></span><p>Học viên nhận học bổng sau lộ trình HSK 4–5.</p><span class="ghost" aria-hidden="true">学</span></article>
      <article class="win"><span class="win-kicker">Ứng dụng trong công việc</span><span class="win-big">+1 <small>vị trí mới</small></span><p>Chuyển sang vị trí phiên dịch tại doanh nghiệp FDI.</p><span class="ghost" aria-hidden="true">业</span></article>
    </div>
    <?php tcc_sample_note( 'Nội dung mẫu.', 'demo-flag', 'margin-top:1rem' ); ?>
  </div>
</section>

<?php get_template_part( 'template-parts/register' ); ?>

