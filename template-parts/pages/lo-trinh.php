<?php
/**
 * Lộ trình page (template "TCC: Lộ trình"). Fields: "Đầu trang (trang TCC)" + "Trang Lộ trình" (route_*).
 * Stage buttons link to courses (post_object). Empty sections are hidden.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_page   = get_queried_object_id();
$tcc_f      = function ( $key ) use ( $tcc_page ) {
	return tcc_field( $key, $tcc_page );
};
$tcc_stages = tcc_rows( 'route_stages', $tcc_page );
$tcc_rows   = tcc_rows( 'route_rows', $tcc_page );
$tcc_check  = tcc_icon( 'check' );

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'current' => get_the_title( $tcc_page ),
		'tag'     => array( '路线', 'lùxiàn' ),
		'title'   => $tcc_f( 'hero_title' ) ? $tcc_f( 'hero_title' ) : get_the_title( $tcc_page ),
		'lead'    => $tcc_f( 'hero_lead' ),
		'word'    => array( $tcc_f( 'hero_han' ), $tcc_f( 'hero_pinyin' ), $tcc_f( 'hero_vi' ) ),
	)
);
?>

<?php if ( $tcc_stages ) : ?>
<section class="band x-sec"><div class="wrap">
  <?php if ( $tcc_f( 'route_title' ) ) : ?>
  <div class="sec-head"><?php if ( $tcc_f( 'route_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'route_eyebrow' ) ); ?></p><?php endif; ?><h2><?php echo esc_html( $tcc_f( 'route_title' ) ); ?></h2><?php if ( $tcc_f( 'route_intro' ) ) : ?><p><?php echo esc_html( $tcc_f( 'route_intro' ) ); ?></p><?php endif; ?></div>
  <?php endif; ?>
  <div>
    <?php
    foreach ( $tcc_stages as $tcc_stage ) :
      $tcc_links = array_filter( (array) ( $tcc_stage['links'] ?? array() ), fn( $l ) => ! empty( $l['text'] ) );
      ?>
    <article class="x-stage">
      <div class="lvl"><span><?php echo esc_html( $tcc_stage['label'] ); ?></span><b><?php echo esc_html( $tcc_stage['level'] ); ?></b><span><?php echo esc_html( $tcc_stage['name'] ); ?></span></div>
      <div><h3><?php echo esc_html( $tcc_stage['title'] ); ?></h3><?php if ( $tcc_stage['text'] ) : ?><p><?php echo esc_html( $tcc_stage['text'] ); ?></p><?php endif; ?>
        <?php if ( $tcc_links ) : ?><div class="links"><?php foreach ( $tcc_links as $tcc_link ) : ?><a class="btn btn-line btn-sm" href="<?php echo esc_url( ! empty( $tcc_link['course'] ) ? get_permalink( $tcc_link['course'] ) : tcc_url( 'khoa-hoc' ) ); ?>"><?php echo esc_html( $tcc_link['text'] ); ?></a><?php endforeach; ?></div><?php endif; ?></div>
      <?php if ( tcc_lines( $tcc_stage['checks'] ) ) : ?><ul class="x-checks"><?php foreach ( tcc_lines( $tcc_stage['checks'] ) as $tcc_line ) : ?><li><?php echo $tcc_check; // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $tcc_line ); ?></span></li><?php endforeach; ?></ul><?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php if ( $tcc_rows ) : ?>
<section class="band band-soft x-sec"><div class="wrap">
  <?php if ( $tcc_f( 'route_table_title' ) ) : ?>
  <div class="sec-head"><?php if ( $tcc_f( 'route_table_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'route_table_eyebrow' ) ); ?></p><?php endif; ?><h2><?php echo esc_html( $tcc_f( 'route_table_title' ) ); ?></h2><?php if ( $tcc_f( 'route_table_intro' ) ) : ?><p><?php echo esc_html( $tcc_f( 'route_table_intro' ) ); ?></p><?php endif; ?></div>
  <?php endif; ?>
  <div class="x-table-wrap">
    <table class="x-table">
      <thead><tr><th scope="col"><?php esc_html_e( 'Cấp độ', 'tcc' ); ?></th><th scope="col"><?php esc_html_e( 'Bạn làm được gì', 'tcc' ); ?></th><th scope="col"><?php esc_html_e( 'Kỹ năng trọng tâm', 'tcc' ); ?></th><th scope="col"><?php esc_html_e( 'Thời gian tham khảo', 'tcc' ); ?></th></tr></thead>
      <tbody>
        <?php foreach ( $tcc_rows as $tcc_row ) : ?>
          <?php if ( $tcc_row['stage'] && ! $tcc_row['level'] ) : ?>
        <tr class="stage-row"><td colspan="4"><?php echo esc_html( $tcc_row['stage'] ); ?></td></tr>
          <?php else : ?>
        <tr><td><?php echo esc_html( $tcc_row['level'] ); ?></td><td><?php echo esc_html( $tcc_row['can_do'] ); ?></td><td><?php echo esc_html( $tcc_row['skills'] ); ?></td><td><?php echo esc_html( $tcc_row['time'] ); ?></td></tr>
          <?php endif; ?>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php tcc_sample_note( 'Phần này chi tiết cần đợi chốt chương trình học thuật.' ); ?>
</div></section>
<?php endif; ?>

<?php if ( $tcc_f( 'route_cta_title' ) ) : ?>
<section class="band band-deep x-sec"><div class="wrap">
  <div class="sec-head"><?php if ( $tcc_f( 'route_cta_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'route_cta_eyebrow' ) ); ?></p><?php endif; ?><h2><?php echo esc_html( $tcc_f( 'route_cta_title' ) ); ?></h2><?php if ( $tcc_f( 'route_cta_text' ) ) : ?><p><?php echo esc_html( $tcc_f( 'route_cta_text' ) ); ?></p><?php endif; ?></div>
  <div class="btn-row"><a class="btn btn-gold" href="#dang-ky"><?php esc_html_e( 'Đăng ký học thử miễn phí', 'tcc' ); ?></a></div>
</div></section>
<?php endif; ?>

<?php get_template_part( 'template-parts/register' ); ?>
