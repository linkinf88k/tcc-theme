<?php
/**
 * Liên hệ page (template "TCC: Liên hệ"). Channels: Customizer "Thông tin liên hệ"; campuses: co_so terms;
 * hero, section titles and FAQ: SCF groups "Đầu trang (trang TCC)" + "Trang Liên hệ".
 * Static port of design/demo-e/lien-he.html. Replace hard-coded content with
 * fields/loops section by section (skill: tcc-port-section).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
$tcc_page = get_queried_object_id();
$tcc_f    = function ( $key ) use ( $tcc_page ) {
	return tcc_field( $key, $tcc_page );
};
$tcc_faq  = tcc_rows( 'contact_faq', $tcc_page );
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'current' => get_the_title( $tcc_page ),
		'tag'     => array( '联系', 'liánxì' ),
		'title'   => $tcc_f( 'hero_title' ) ? $tcc_f( 'hero_title' ) : get_the_title( $tcc_page ),
		'lead'    => $tcc_f( 'hero_lead' ),
		'word'    => array( $tcc_f( 'hero_han' ), $tcc_f( 'hero_pinyin' ), $tcc_f( 'hero_vi' ) ),
	)
);
?>

<section class="band x-sec"><div class="wrap">
  <div class="x-channels">
    <?php if ( tcc_contact( 'hotline' ) ) : ?>
    <a href="<?php echo esc_url( tcc_tel( tcc_contact( 'hotline' ) ) ); ?>"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 3.5h3l1.5 4.5-2 1.5a11 11 0 0 0 5.5 5.5l1.5-2 4.5 1.5v3a2 2 0 0 1-2 2A16 16 0 0 1 4.5 5.5a2 2 0 0 1 2-2z"/></svg><b>Hotline</b><span><?php echo esc_html( tcc_contact( 'hotline' ) ); ?></span></a>
    <?php endif; ?>
    <?php if ( tcc_contact( 'zalo_url' ) ) : ?>
    <a href="<?php echo esc_url( tcc_contact( 'zalo_url' ) ); ?>"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="5"/><path d="M8 9.5h5l-5 5h5M15.5 9.5v5"/></svg><b>Zalo</b><span>Chat với tư vấn viên</span></a>
    <?php endif; ?>
    <?php if ( tcc_contact( 'messenger_url' ) ) : ?>
    <a href="<?php echo esc_url( tcc_contact( 'messenger_url' ) ); ?>"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.5c-4.8 0-8.5 3.5-8.5 8 0 2.5 1.2 4.7 3 6.2V21l3-1.6c.8.2 1.6.3 2.5.3 4.8 0 8.5-3.5 8.5-8s-3.7-8.2-8.5-8.2z"/><path d="M7.5 13.5l3-3 2.5 2 3.5-3"/></svg><b>Messenger</b><span>Fanpage The Chinese Coach</span></a>
    <?php endif; ?>
    <?php if ( tcc_contact( 'email' ) ) : ?>
    <a href="<?php echo esc_url( 'mailto:' . tcc_contact( 'email' ) ); ?>"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3.5 6l8.5 7 8.5-7"/></svg><b>Email</b><span><?php echo esc_html( tcc_contact( 'email' ) ); ?></span></a>
    <?php endif; ?>
  </div>
</div></section>

<section class="band band-soft x-sec"><div class="wrap">
  <?php if ( $tcc_f( 'contact_campus_title' ) ) : ?>
  <div class="sec-head"><?php if ( $tcc_f( 'contact_campus_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'contact_campus_eyebrow' ) ); ?></p><?php endif; ?><h2><?php echo esc_html( $tcc_f( 'contact_campus_title' ) ); ?></h2></div>
  <?php endif; ?>
  <div class="x-campuses">
    <?php
    // Campuses: co_so terms (Lịch khai giảng › Cơ sở), see inc/contact.php. Layout fixed per type (offline / online).
    $tcc_svg = '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">';
    $tcc_ico = array(
      'pin'   => $tcc_svg . '<path d="M12 21s-6.5-6-6.5-11a6.5 6.5 0 0 1 13 0c0 5-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/></svg>',
      'play'  => $tcc_svg . '<circle cx="12" cy="12" r="9"/><path d="M10 8.5l5.5 3.5-5.5 3.5z"/></svg>',
      'phone' => $tcc_svg . '<path d="M6.5 3.5h3l1.5 4.5-2 1.5a11 11 0 0 0 5.5 5.5l1.5-2 4.5 1.5v3a2 2 0 0 1-2 2A16 16 0 0 1 4.5 5.5a2 2 0 0 1 2-2z"/></svg>',
      'mail'  => $tcc_svg . '<rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3.5 6l8.5 7 8.5-7"/></svg>',
      'clock' => $tcc_svg . '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></svg>',
    );
    foreach ( tcc_campuses() as $tcc_c ) :
      $tcc_contact_line = $tcc_c['phone'] ? array( 'phone', $tcc_c['phone'] ) : array( 'mail', $tcc_c['email'] );
      $tcc_link         = $tcc_c['online'] ? array( tcc_url( 'lich-khai-giang' ), 'Xem lịch lớp online' ) : array( $tcc_c['map'], $tcc_c['map'] ? 'Chỉ đường' : '' );
      $tcc_img          = $tcc_c['image'] ? wp_get_attachment_image( $tcc_c['image'], 'tcc-card', false, array( 'alt' => '' ) ) : '<img src="' . esc_url( tcc_asset( $tcc_c['online'] ? 'img/p/class.jpg' : 'img/map.svg' ) ) . '" alt="">';
      ?>
    <article class="x-campus"><figure class="x-img"><?php echo $tcc_img; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?><figcaption><?php echo esc_html( $tcc_c['online'] ? 'Lớp học trực tuyến' : 'Bản đồ Google Maps' ); ?></figcaption></figure><div class="x-card-body"><h3><?php echo esc_html( $tcc_c['name'] ); ?></h3><?php if ( $tcc_c['address'] ) : ?><p class="row"><?php echo $tcc_ico[ $tcc_c['online'] ? 'play' : 'pin' ]; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?><span><?php echo esc_html( $tcc_c['address'] ); ?></span></p><?php endif; ?><?php if ( $tcc_contact_line[1] ) : ?><p class="row"><?php echo $tcc_ico[ $tcc_contact_line[0] ]; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?><span><?php echo esc_html( $tcc_contact_line[1] ); ?></span></p><?php endif; ?><?php if ( $tcc_c['hours'] ) : ?><p class="row"><?php echo $tcc_ico['clock']; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?><span><?php echo esc_html( $tcc_c['hours'] ); ?></span></p><?php endif; ?><?php if ( $tcc_link[1] ) : ?><a class="link-arrow" href="<?php echo esc_url( $tcc_link[0] ); ?>"><?php echo esc_html( $tcc_link[1] ); ?> <svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a><?php endif; ?></div></article>
    <?php endforeach; ?>
  </div>
  <?php tcc_sample_note( 'Địa chỉ, hotline và giờ làm việc là thông tin mẫu.' ); ?>
</div></section>

<?php get_template_part( 'template-parts/register' ); ?>


<?php if ( $tcc_faq ) : ?>
<section class="band x-sec" id="chinh-sach"><div class="wrap">
  <?php if ( $tcc_f( 'contact_faq_title' ) ) : ?>
  <div class="sec-head"><?php if ( $tcc_f( 'contact_faq_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'contact_faq_eyebrow' ) ); ?></p><?php endif; ?><h2><?php echo esc_html( $tcc_f( 'contact_faq_title' ) ); ?></h2></div>
  <?php endif; ?>
  <div class="x-acc faq">
    <?php foreach ( $tcc_faq as $tcc_row ) : ?>
    <details><summary><?php echo esc_html( $tcc_row['question'] ); ?></summary><div class="body"><p><?php echo esc_html( $tcc_row['answer'] ); ?></p></div></details>
    <?php endforeach; ?>
  </div>
  <?php tcc_sample_note( 'Điều kiện hoàn học phí đang chờ chốt bằng văn bản theo brand guideline.' ); ?>
</div></section>
<?php endif; ?>
