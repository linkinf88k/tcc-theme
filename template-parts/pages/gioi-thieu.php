<?php
/**
 * Giới thiệu page (template "TCC: Giới thiệu"). Fields: "Đầu trang (trang TCC)" + "Trang Giới thiệu" (about_*).
 * Hero buttons (CTA wording, AGENTS.md §4) and the Chinese tags stay fixed. Empty sections are hidden.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_page = get_queried_object_id();
$tcc_f    = function ( $key ) use ( $tcc_page ) {
	return tcc_field( $key, $tcc_page );
};
$tcc_rows = function ( $key ) use ( $tcc_page ) {
	return tcc_rows( $key, $tcc_page );
};
?>
<section class="page-hero" aria-labelledby="about-title">
  <div class="wrap">
    <p class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a> / <?php echo esc_html( get_the_title( $tcc_page ) ); ?></p>
    <p class="e-ph-tag"><span class="e-tag"><b lang="zh">关于</b>guānyú</span></p><h1 id="about-title"><?php echo esc_html( $tcc_f( 'hero_title' ) ? $tcc_f( 'hero_title' ) : get_the_title( $tcc_page ) ); ?></h1>
    <?php if ( $tcc_f( 'hero_lead' ) ) : ?>
    <p><?php echo esc_html( $tcc_f( 'hero_lead' ) ); ?></p>
    <?php endif; ?>
    <div class="btn-row"><a class="btn btn-gold" href="#dang-ky"><?php esc_html_e( 'Đăng ký học thử miễn phí', 'tcc' ); ?></a><a class="btn btn-ghost" href="<?php echo esc_url( tcc_url( 'lo-trinh' ) ); ?>"><?php esc_html_e( 'Xem lộ trình', 'tcc' ); ?></a></div>
  </div>
</section>
<?php
// Own hero layout (not page-hero.php), so print its BreadcrumbList here (inc/seo.php).
if ( tcc_schema_breadcrumbs_wanted() ) {
	tcc_schema_print( array( tcc_schema_breadcrumbs( array(), get_the_title( $tcc_page ) ) ) );
}
?>

<?php if ( $tcc_f( 'about_s1_title' ) ) : ?>
<!-- S1 · GIỚI THIỆU -->
<section class="band" aria-labelledby="s1-title">
  <div class="wrap split">
    <div class="prose">
      <?php if ( $tcc_f( 'about_s1_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'about_s1_eyebrow' ) ); ?></p><?php endif; ?>
      <h2 id="s1-title"><?php echo esc_html( $tcc_f( 'about_s1_title' ) ); ?></h2>
      <?php tcc_paras( $tcc_f( 'about_s1_text' ) ); ?>
    </div>
    <div class="photo-slot"><?php echo tcc_image( (int) $tcc_f( 'about_s1_image' ), 'img/p/class.jpg', array( 'alt' => '', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php if ( $tcc_f( 'about_s1_caption' ) ) : ?><span class="cap"><?php echo esc_html( $tcc_f( 'about_s1_caption' ) ); ?></span><?php endif; ?></div>
  </div>
</section>
<?php endif; ?>

<?php if ( $tcc_f( 'about_s2_title' ) ) : ?>
<!-- S2 · ĐỘI NGŨ GIẢNG VIÊN -->
<section class="band band-soft" aria-labelledby="s2-title">
  <div class="wrap split rev">
    <div class="prose">
      <?php if ( $tcc_f( 'about_s2_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'about_s2_eyebrow' ) ); ?></p><?php endif; ?>
      <h2 id="s2-title"><?php echo esc_html( $tcc_f( 'about_s2_title' ) ); ?></h2>
      <?php if ( $tcc_f( 'about_s2_quote' ) ) : ?><p class="quote-line"><?php echo esc_html( $tcc_f( 'about_s2_quote' ) ); ?></p><?php endif; ?>
      <?php tcc_paras( $tcc_f( 'about_s2_text' ) ); ?>
      <div><a class="btn btn-violet" href="<?php echo esc_url( tcc_url( 'giao-vien' ) ); ?>"><?php esc_html_e( 'Gặp đội ngũ giáo viên', 'tcc' ); ?> <?php echo tcc_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></div>
    </div>
    <div class="photo-slot"><?php echo tcc_image( (int) $tcc_f( 'about_s2_image' ), 'img/p/t2.jpg', array( 'alt' => '', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php if ( $tcc_f( 'about_s2_caption' ) ) : ?><span class="cap"><?php echo esc_html( $tcc_f( 'about_s2_caption' ) ); ?></span><?php endif; ?></div>
  </div>
</section>
<?php endif; ?>

<?php if ( $tcc_f( 'about_s3_title' ) ) : ?>
<!-- S3 · PHƯƠNG PHÁP GIẢNG DẠY -->
<section class="band" aria-labelledby="s3-title">
  <div class="wrap">
    <div class="sec-head">
      <?php if ( $tcc_f( 'about_s3_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'about_s3_eyebrow' ) ); ?></p><?php endif; ?>
      <h2 id="s3-title"><?php echo esc_html( $tcc_f( 'about_s3_title' ) ); ?></h2>
      <?php if ( $tcc_f( 'about_s3_intro' ) ) : ?><p><?php echo esc_html( $tcc_f( 'about_s3_intro' ) ); ?></p><?php endif; ?>
    </div>
    <?php if ( $tcc_rows( 'about_s3_cols' ) ) : ?>
    <div class="split is-top">
      <?php foreach ( $tcc_rows( 'about_s3_cols' ) as $tcc_row ) : ?>
      <div class="prose">
        <h3><?php echo esc_html( $tcc_row['title'] ); ?></h3>
        <p><?php echo esc_html( $tcc_row['text'] ); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ( $tcc_rows( 'about_s3_pains' ) ) : ?>
    <div class="pain band-soft is-boxed">
      <?php foreach ( $tcc_rows( 'about_s3_pains' ) as $tcc_row ) : ?>
      <div><span class="han"><?php echo esc_html( $tcc_row['han'] ); ?></span><b><?php echo esc_html( $tcc_row['title'] ); ?></b><span><?php echo esc_html( $tcc_row['text'] ); ?></span></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ( $tcc_f( 'about_s4_big' ) ) : ?>
<!-- S4 · SỨ MỆNH -->
<section class="band band-night" aria-labelledby="s4-title">
  <span class="ghost-han" aria-hidden="true">紫</span>
  <div class="wrap mission">
    <?php if ( $tcc_f( 'about_s4_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'about_s4_eyebrow' ) ); ?></p><?php endif; ?>
    <h2 id="s4-title" class="sr-only"><?php echo esc_html( $tcc_f( 'about_s4_eyebrow' ) ? $tcc_f( 'about_s4_eyebrow' ) : __( 'Sứ mệnh', 'tcc' ) ); ?></h2>
    <p class="big"><?php echo esc_html( $tcc_f( 'about_s4_big' ) ); ?></p>
    <?php tcc_paras( $tcc_f( 'about_s4_text' ) ); ?>
    <?php if ( $tcc_rows( 'about_s4_pillars' ) ) : ?>
    <div class="pillars">
      <?php foreach ( $tcc_rows( 'about_s4_pillars' ) as $tcc_row ) : ?>
      <div><b><?php echo esc_html( $tcc_row['title'] ); ?></b><?php echo esc_html( $tcc_row['text'] ); ?></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ( $tcc_rows( 'about_wins' ) ) : ?>
<!-- S5 · THÀNH TÍCH -->
<section class="band" aria-labelledby="s5-title">
  <div class="wrap">
    <div class="sec-head">
      <?php if ( $tcc_f( 'about_s5_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'about_s5_eyebrow' ) ); ?></p><?php endif; ?>
      <h2 id="s5-title"><?php echo esc_html( $tcc_f( 'about_s5_title' ) ); ?></h2>
    </div>
    <div class="wins is-flush">
      <?php foreach ( $tcc_rows( 'about_wins' ) as $tcc_row ) : ?>
      <article class="win"><?php if ( $tcc_row['kicker'] ) : ?><span class="win-kicker"><?php echo esc_html( $tcc_row['kicker'] ); ?></span><?php endif; ?><span class="win-big"><?php echo esc_html( $tcc_row['big'] ); ?><?php if ( $tcc_row['small'] ) : ?> <small><?php echo esc_html( $tcc_row['small'] ); ?></small><?php endif; ?></span><?php if ( $tcc_row['text'] ) : ?><p><?php echo esc_html( $tcc_row['text'] ); ?></p><?php endif; ?><?php if ( $tcc_row['ghost'] ) : ?><span class="ghost" aria-hidden="true"><?php echo esc_html( $tcc_row['ghost'] ); ?></span><?php endif; ?></article>
      <?php endforeach; ?>
    </div>
    <?php tcc_sample_note( 'Nội dung mẫu.', 'demo-flag', 'margin-top:1rem' ); ?>
  </div>
</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/register' ); ?>
