<?php
/**
 * giao-vien
 * Static port of design/demo-e/giao-vien.html. Replace hard-coded content with
 * fields/loops section by section (skill: tcc-port-section).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="page-hero"><div class="wrap ph-grid"><div class="ph-copy"><p class="crumbs"><a href="<?php echo esc_url( tcc_url( 'index' ) ); ?>">Trang chủ</a> / <a href="<?php echo esc_url( tcc_url( 'gioi-thieu' ) ); ?>">Giới thiệu</a> / <span aria-current="page">Đội ngũ giáo viên</span></p><p class="e-ph-tag"><span class="e-tag"><b lang="zh">老师</b>lǎoshī</span></p><h1>Truyền cảm hứng, dẫn lối thành công</h1><p>Đằng sau hành trình tiến bộ của học viên là đội ngũ bảo trợ học thuật và giáo viên giàu chuyên môn, tận tâm và không ngừng đổi mới phương pháp giảng dạy.</p></div><div class="ph-word" aria-hidden="true"><div class="ph-cells"><div class="tzg"><span>老</span></div><div class="tzg fill-gold"><span>师</span></div></div><span class="py">lǎoshī</span><span class="vi">Giáo viên</span></div></div></section>

<section class="band x-sec"><div class="wrap">
  <div class="sec-head"><p class="eyebrow">Bảo trợ học thuật &amp; giáo viên 5 sao</p><h2>Thạc sĩ, Tiến sĩ Hán ngữ trực tiếp đứng lớp</h2><p>Giỏi tiếng Trung là nền tảng. Biết cách truyền đạt mới tạo nên người thầy giỏi.</p></div>
  <div class="x-chips" data-chips="people" role="group" aria-label="Lọc giáo viên">
    <button type="button" data-chip="all" aria-pressed="true">Tất cả</button>
    <button type="button" data-chip="base" aria-pressed="false">Nền tảng</button>
    <button type="button" data-chip="exam" aria-pressed="false">Luyện thi HSK – HSKK</button>
    <button type="button" data-chip="talk" aria-pressed="false">Giao tiếp</button>
    <button type="button" data-chip="work" aria-pressed="false">Công sở &amp; doanh nghiệp</button>
    <button type="button" data-chip="kids" aria-pressed="false">Trẻ em</button>
  </div>
  <div class="x-people" id="people">
      <a class="x-person" href="<?php echo esc_url( tcc_url( 'giao-vien-chi-tiet' ) ); ?>" data-cat="exam"><div class="x-portrait"><span class="x-tag gold">Giám đốc học thuật</span><img src="<?php echo esc_url( tcc_asset( 'img/p/t1.jpg' ) ); ?>" alt="Ảnh minh hoạ giáo viên"></div><div class="x-card-body"><h3>TS. Nguyễn Minh Thư</h3><span class="x-role">Giám đốc học thuật · Tiến sĩ Hán ngữ</span><p>Xây dựng giáo trình chuẩn HSK 3.0, phụ trách lớp HSK 5–6.</p><div class="x-pills"><span>HSK 5–6</span><span>Học thuật</span></div></div></a>
      <a class="x-person" href="<?php echo esc_url( tcc_url( 'giao-vien-chi-tiet' ) ); ?>" data-cat="base"><div class="x-portrait"><img src="<?php echo esc_url( tcc_asset( 'img/p/t2.jpg' ) ); ?>" alt="Ảnh minh hoạ giáo viên"></div><div class="x-card-body"><h3>ThS. Trần Hoài An</h3><span class="x-role">Thạc sĩ Hán ngữ · HSK 6</span><p>Phát âm, thanh điệu và lớp nền tảng cho người mới.</p><div class="x-pills"><span>Pinyin</span><span>HSK 1–3</span></div></div></a>
      <a class="x-person" href="<?php echo esc_url( tcc_url( 'giao-vien-chi-tiet' ) ); ?>" data-cat="exam"><div class="x-portrait"><img src="<?php echo esc_url( tcc_asset( 'img/p/t3.jpg' ) ); ?>" alt="Ảnh minh hoạ giáo viên"></div><div class="x-card-body"><h3>ThS. Lê Gia Hân</h3><span class="x-role">Thạc sĩ Giáo dục Hán ngữ</span><p>Luyện thi HSK 4–5 và HSKK trung cấp.</p><div class="x-pills"><span>HSK 4–5</span><span>HSKK</span></div></div></a>
      <a class="x-person" href="<?php echo esc_url( tcc_url( 'giao-vien-chi-tiet' ) ); ?>" data-cat="work"><div class="x-portrait"><img src="<?php echo esc_url( tcc_asset( 'img/p/t4.jpg' ) ); ?>" alt="Ảnh minh hoạ giáo viên"></div><div class="x-card-body"><h3>ThS. Phạm Đức Long</h3><span class="x-role">Thạc sĩ Ngôn ngữ Trung Quốc</span><p>Tiếng Trung thương mại, giao tiếp công sở và đàm phán.</p><div class="x-pills"><span>Công sở</span><span>Thương mại</span></div></div></a>
      <a class="x-person" href="<?php echo esc_url( tcc_url( 'giao-vien-chi-tiet' ) ); ?>" data-cat="kids"><div class="x-portrait"><img src="<?php echo esc_url( tcc_asset( 'img/p/t5.jpg' ) ); ?>" alt="Ảnh minh hoạ giáo viên"></div><div class="x-card-body"><h3>ThS. Vũ Thanh Mai</h3><span class="x-role">Thạc sĩ Hán ngữ quốc tế</span><p>Lớp trẻ em và CLB tiếng Trung trong trường học.</p><div class="x-pills"><span>Trẻ em</span><span>CLB</span></div></div></a>
      <a class="x-person" href="<?php echo esc_url( tcc_url( 'giao-vien-chi-tiet' ) ); ?>" data-cat="work"><div class="x-portrait"><img src="<?php echo esc_url( tcc_asset( 'img/p/t6.jpg' ) ); ?>" alt="Ảnh minh hoạ giáo viên"></div><div class="x-card-body"><h3>ThS. Đỗ Quang Huy</h3><span class="x-role">Thạc sĩ Biên – phiên dịch</span><p>Phiên dịch, tiếng Trung doanh nghiệp theo ngành.</p><div class="x-pills"><span>Doanh nghiệp</span><span>Biên dịch</span></div></div></a>
      <a class="x-person" href="<?php echo esc_url( tcc_url( 'giao-vien-chi-tiet' ) ); ?>" data-cat="talk"><div class="x-portrait"><img src="<?php echo esc_url( tcc_asset( 'img/p/t7.jpg' ) ); ?>" alt="Ảnh minh hoạ giáo viên"></div><div class="x-card-body"><h3>ThS. Hoàng Ngọc Ánh</h3><span class="x-role">Thạc sĩ Hán ngữ · HSKK cao cấp</span><p>Giao tiếp phản xạ và luyện thi HSKK.</p><div class="x-pills"><span>Giao tiếp</span><span>HSKK</span></div></div></a>
      <a class="x-person" href="<?php echo esc_url( tcc_url( 'giao-vien-chi-tiet' ) ); ?>" data-cat="exam"><div class="x-portrait"><img src="<?php echo esc_url( tcc_asset( 'img/p/t8.jpg' ) ); ?>" alt="Ảnh minh hoạ giáo viên"></div><div class="x-card-body"><h3>ThS. Bùi Khánh Linh</h3><span class="x-role">Thạc sĩ Văn học Trung Quốc</span><p>Đọc hiểu, viết luận cho HSK 5–6.</p><div class="x-pills"><span>HSK 5–6</span><span>Viết</span></div></div></a>
  </div>
  <?php tcc_sample_note( 'Hồ sơ giáo viên là thông tin mẫu để minh hoạ bố cục.' ); ?>
</div></section>

<section class="band band-soft x-sec"><div class="wrap">
  <div class="sec-head"><p class="eyebrow">Tiêu chuẩn tuyển chọn</p><h2>Mỗi Coach đều qua 3 vòng</h2></div>
  <div class="x-info" style="margin-top:0">
    <div><b>Chuyên môn</b><span>Thạc sĩ Hán ngữ trở lên, chữ Hán và phát âm chuẩn.</span></div>
    <div><b>Sư phạm</b><span>Dạy thử trước hội đồng học thuật, giải thích dễ hiểu cho người Việt.</span></div>
    <div><b>Đồng hành</b><span>Theo sát tiến độ từng học viên, phản hồi sau mỗi bài kiểm tra.</span></div>
  </div>
</div></section>

<?php get_template_part( 'template-parts/register' ); ?>

