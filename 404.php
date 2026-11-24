<?php
/**
 * 404.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="page-hero"><div class="wrap ph-grid"><div class="ph-copy">
  <p class="e-ph-tag"><span class="e-tag"><b lang="zh">迷路</b>mílù</span></p>
  <h1><?php esc_html_e( 'Không tìm thấy trang', 'tcc' ); ?></h1>
  <p><?php esc_html_e( 'Trang bạn tìm có thể đã đổi địa chỉ.', 'tcc' ); ?></p>
  <div class="btn-row"><a class="btn btn-gold" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Về trang chủ', 'tcc' ); ?></a><a class="btn btn-line" href="<?php echo esc_url( tcc_url( 'lien-he' ) ); ?>"><?php esc_html_e( 'Nhận tư vấn', 'tcc' ); ?></a></div>
</div></div></section>
<?php
get_footer();
