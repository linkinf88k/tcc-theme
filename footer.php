<?php
/**
 * Community strip, footer (3 menu locations), floating contact buttons.
 * Copy, social links, campuses and contact buttons come from the Customizer
 * (Appearance > Customize > "Chân trang (mọi trang)"), see inc/customizer.php.
 * Footer links are menus (Appearance > Menus). Icons stay fixed per position.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_f = function ( $key ) {
	return tcc_mod( 'footer', $key );
};
$tcc_svg        = '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">';
$tcc_icons      = array(
	'facebook'  => $tcc_svg . '<path d="M14 21v-7.5h2.6l.4-3H14V8.7c0-.9.3-1.5 1.6-1.5H17V4.5c-.3 0-1.2-.1-2.3-.1-2.3 0-3.7 1.4-3.7 3.9v2.2H8.5v3H11V21"/></svg>',
	'tiktok'    => $tcc_svg . '<path d="M14 3.5v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3.5c.5 2.6 2.4 4.3 5 4.5"/></svg>',
	'zalo'      => $tcc_svg . '<rect x="3" y="4" width="18" height="16" rx="5"/><path d="M8 9.5h5l-5 5h5M15.5 9.5v5"/></svg>',
	'messenger' => $tcc_svg . '<path d="M12 3.5c-4.8 0-8.5 3.5-8.5 8 0 2.5 1.2 4.7 3 6.2V21l3-1.6c.8.2 1.6.3 2.5.3 4.8 0 8.5-3.5 8.5-8s-3.7-8.2-8.5-8.2z"/><path d="M7.5 13.5l3-3 2.5 2 3.5-3"/></svg>',
	'folder'    => $tcc_svg . '<path d="M3 6.5h6l2 2.5h10v10H3z"/></svg>',
);
$tcc_comm_icons = array( 1 => $tcc_icons['facebook'], 2 => $tcc_icons['zalo'], 3 => $tcc_icons['folder'] );
$tcc_socials    = array_filter(
	array(
		'facebook'  => 'Facebook',
		'tiktok'    => 'TikTok',
		'zalo'      => 'Zalo',
		'messenger' => 'Messenger',
	),
	function ( $slug ) use ( $tcc_f ) {
		return (bool) $tcc_f( "social_{$slug}" );
	},
	ARRAY_FILTER_USE_KEY
);
$tcc_comm      = array_filter(
	array( 1, 2, 3 ),
	function ( $n ) use ( $tcc_f ) {
		return (bool) $tcc_f( "comm_link_{$n}_text" );
	}
);
$tcc_campuses  = array_filter(
	array( 1, 2, 3 ),
	function ( $n ) use ( $tcc_f ) {
		return (bool) $tcc_f( "campus_{$n}_name" );
	}
);
$tcc_phone     = $tcc_f( 'float_phone' );
$tcc_has_float = $tcc_phone || $tcc_f( 'float_zalo' ) || $tcc_f( 'float_messenger' );
?>
</main>
<section class="e-comm" aria-label="Cộng đồng The Chinese Coach">
  <div class="wrap">
    <div class="e-comm-copy">
      <figure class="e-comm-photo"><?php echo tcc_mod_img( 'footer', 'comm_image', array( 'alt' => '', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tcc_mod_img(). ?></figure>
      <div><b><?php echo esc_html( $tcc_f( 'comm_title' ) ); ?></b><?php if ( $tcc_f( 'comm_text' ) ) : ?><span><?php echo esc_html( $tcc_f( 'comm_text' ) ); ?></span><?php endif; ?></div>
    </div>
    <?php if ( $tcc_comm ) : ?>
    <div class="e-comm-links">
      <?php foreach ( $tcc_comm as $tcc_n ) : ?>
      <a href="<?php echo esc_url( $tcc_f( "comm_link_{$tcc_n}_url" ) ); ?>"><?php echo $tcc_comm_icons[ $tcc_n ]; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?><?php echo esc_html( $tcc_f( "comm_link_{$tcc_n}_text" ) ); ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<footer class="site-footer">
  <div class="wrap">
    <div class="foot-top">
      <div class="foot-brand">
        <a class="wordmark on-violet" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span>The Chinese</span><span class="wm-coach">Coach</span></a>
        <?php if ( $tcc_f( 'about' ) ) : ?>
        <p><?php echo esc_html( $tcc_f( 'about' ) ); ?></p>
        <?php endif; ?>
        <?php if ( $tcc_socials ) : ?>
        <div class="socials">
          <?php foreach ( $tcc_socials as $tcc_slug => $tcc_social ) : ?>
          <a href="<?php echo esc_url( $tcc_f( "social_{$tcc_slug}" ) ); ?>" aria-label="<?php echo esc_attr( $tcc_social ); ?>"><?php echo $tcc_icons[ $tcc_slug ]; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
      <div>
        <h4><?php echo esc_html( $tcc_f( 'col_1_title' ) ); ?></h4>
        <?php tcc_footer_menu( 'footer_about', array( 'Giới thiệu' => 'gioi-thieu', 'Giáo viên' => 'giao-vien', 'Thành tích' => 'hoc-vien', 'Cảm nhận học viên' => 'hoc-vien#cam-nhan' ) ); ?>
      </div>
      <div>
        <h4><?php echo esc_html( $tcc_f( 'col_2_title' ) ); ?></h4>
        <?php tcc_footer_menu( 'footer_courses', array( 'Tiếng Trung trẻ em' => 'khoa-hoc', 'HSK & HSKK' => 'khoa-hoc', 'Giao tiếp' => 'khoa-hoc', 'Công sở' => 'khoa-hoc', 'Doanh nghiệp' => 'khoa-hoc', 'CLB tiếng Trung' => 'khoa-hoc' ) ); ?>
      </div>
      <div>
        <h4><?php echo esc_html( $tcc_f( 'col_3_title' ) ); ?></h4>
        <?php tcc_footer_menu( 'footer_support', array( 'Lịch khai giảng' => 'lich-khai-giang', 'Kiểm tra trình độ' => 'lo-trinh', 'Tài liệu' => 'tai-lieu', 'Chính sách' => 'lien-he#chinh-sach', 'Liên hệ' => 'lien-he' ) ); ?>
      </div>
    </div>
    <?php if ( $tcc_campuses ) : ?>
    <div class="campuses">
      <?php foreach ( $tcc_campuses as $tcc_n ) : ?>
      <div class="campus"><b><?php echo esc_html( $tcc_f( "campus_{$tcc_n}_name" ) ); ?></b><?php if ( $tcc_f( "campus_{$tcc_n}_line_1" ) ) : ?><span><?php echo esc_html( $tcc_f( "campus_{$tcc_n}_line_1" ) ); ?></span><?php endif; ?><?php if ( $tcc_f( "campus_{$tcc_n}_line_2" ) ) : ?><span><?php echo esc_html( $tcc_f( "campus_{$tcc_n}_line_2" ) ); ?></span><?php endif; ?><?php if ( $tcc_f( "campus_{$tcc_n}_link_text" ) ) : ?><a class="map" href="<?php echo esc_url( $tcc_f( "campus_{$tcc_n}_link_url" ) ); ?>"><?php echo esc_html( $tcc_f( "campus_{$tcc_n}_link_text" ) ); ?></a><?php endif; ?></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="foot-bottom">
      <span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $tcc_f( 'copyright' ) ); ?></span>
    </div>
  </div>
</footer>
<?php if ( $tcc_has_float ) : ?>
<div class="float-contact" aria-label="Liên hệ nhanh">
  <?php if ( $tcc_phone ) : ?>
  <a class="call" href="<?php echo esc_url( 'tel:' . preg_replace( '~[^0-9+]~', '', $tcc_phone ) ); ?>" aria-label="<?php echo esc_attr( 'Gọi hotline ' . $tcc_phone ); ?>"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 3.5h3l1.5 4.5-2 1.5a11 11 0 0 0 5.5 5.5l1.5-2 4.5 1.5v3a2 2 0 0 1-2 2A16 16 0 0 1 4.5 5.5a2 2 0 0 1 2-2z"/></svg></a>
  <?php endif; ?>
  <?php if ( $tcc_f( 'float_zalo' ) ) : ?>
  <a href="<?php echo esc_url( $tcc_f( 'float_zalo' ) ); ?>" aria-label="Chat Zalo"><?php echo $tcc_icons['zalo']; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></a>
  <?php endif; ?>
  <?php if ( $tcc_f( 'float_messenger' ) ) : ?>
  <a href="<?php echo esc_url( $tcc_f( 'float_messenger' ) ); ?>" aria-label="Chat Messenger"><?php echo $tcc_icons['messenger']; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></a>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
