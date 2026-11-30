<?php
/**
 * Community strip, footer (3 menu locations), floating contact buttons.
 * Copy: Customizer "Chân trang (mọi trang)". Hotline, email, social and chat links:
 * Customizer "Thông tin liên hệ" (tcc_contact()). Campuses: co_so terms (tcc_campuses(), inc/contact.php).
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
	function ( $slug ) {
		return '' !== tcc_contact( "{$slug}_url" );
	},
	ARRAY_FILTER_USE_KEY
);
$tcc_comm      = array_filter(
	array( 1, 2, 3 ),
	function ( $n ) use ( $tcc_f ) {
		return (bool) $tcc_f( "comm_link_{$n}_text" );
	}
);
$tcc_campuses  = tcc_campuses();
$tcc_phone     = tcc_contact( 'hotline' );
$tcc_has_float = $tcc_phone || tcc_contact( 'zalo_url' ) || tcc_contact( 'messenger_url' );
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
          <a href="<?php echo esc_url( tcc_contact( "{$tcc_slug}_url" ) ); ?>" aria-label="<?php echo esc_attr( $tcc_social ); ?>"><?php echo $tcc_icons[ $tcc_slug ]; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></a>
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
      <?php
      foreach ( $tcc_campuses as $tcc_c ) :
        // Offline: hotline + map link. Online: email + "Nhận tư vấn" link.
        $tcc_line = $tcc_c['phone'] ? 'Hotline: ' . $tcc_c['phone'] : ( $tcc_c['email'] ? 'Email: ' . $tcc_c['email'] : '' );
        $tcc_link = $tcc_c['online'] ? array( $tcc_f( 'campus_online_url' ), $tcc_f( 'campus_online_text' ) ) : array( $tcc_c['map'], $tcc_c['map'] ? $tcc_f( 'campus_map_text' ) : '' );
        ?>
      <div class="campus"><b><?php echo esc_html( $tcc_c['name'] ); ?></b><?php if ( $tcc_c['address'] ) : ?><span><?php echo esc_html( $tcc_c['address'] ); ?></span><?php endif; ?><?php if ( $tcc_line ) : ?><span><?php echo esc_html( $tcc_line ); ?></span><?php endif; ?><?php if ( $tcc_link[1] ) : ?><a class="map" href="<?php echo esc_url( $tcc_link[0] ); ?>"><?php echo esc_html( $tcc_link[1] ); ?></a><?php endif; ?></div>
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
  <a class="call" href="<?php echo esc_url( tcc_tel( $tcc_phone ) ); ?>" aria-label="<?php echo esc_attr( 'Gọi hotline ' . $tcc_phone ); ?>"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 3.5h3l1.5 4.5-2 1.5a11 11 0 0 0 5.5 5.5l1.5-2 4.5 1.5v3a2 2 0 0 1-2 2A16 16 0 0 1 4.5 5.5a2 2 0 0 1 2-2z"/></svg></a>
  <?php endif; ?>
  <?php if ( tcc_contact( 'zalo_url' ) ) : ?>
  <a href="<?php echo esc_url( tcc_contact( 'zalo_url' ) ); ?>" aria-label="Chat Zalo"><?php echo $tcc_icons['zalo']; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></a>
  <?php endif; ?>
  <?php if ( tcc_contact( 'messenger_url' ) ) : ?>
  <a href="<?php echo esc_url( tcc_contact( 'messenger_url' ) ); ?>" aria-label="Chat Messenger"><?php echo $tcc_icons['messenger']; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></a>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
