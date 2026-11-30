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
    <a href="<?php echo esc_url( tcc_tel( tcc_contact( 'hotline' ) ) ); ?>"><?php echo tcc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b>Hotline</b><span><?php echo esc_html( tcc_contact( 'hotline' ) ); ?></span></a>
    <?php endif; ?>
    <?php if ( tcc_contact( 'zalo_url' ) ) : ?>
    <a href="<?php echo esc_url( tcc_contact( 'zalo_url' ) ); ?>"><?php echo tcc_icon( 'zalo' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b>Zalo</b><span>Chat với tư vấn viên</span></a>
    <?php endif; ?>
    <?php if ( tcc_contact( 'messenger_url' ) ) : ?>
    <a href="<?php echo esc_url( tcc_contact( 'messenger_url' ) ); ?>"><?php echo tcc_icon( 'messenger' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b>Messenger</b><span>Fanpage The Chinese Coach</span></a>
    <?php endif; ?>
    <?php if ( tcc_contact( 'email' ) ) : ?>
    <a href="<?php echo esc_url( 'mailto:' . tcc_contact( 'email' ) ); ?>"><?php echo tcc_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><b>Email</b><span><?php echo esc_html( tcc_contact( 'email' ) ); ?></span></a>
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
    // Icons: tcc_icon().
    foreach ( tcc_campuses() as $tcc_c ) :
      $tcc_contact_line = $tcc_c['phone'] ? array( 'phone', $tcc_c['phone'] ) : array( 'mail', $tcc_c['email'] );
      $tcc_link         = $tcc_c['online'] ? array( tcc_url( 'lich-khai-giang' ), 'Xem lịch lớp online' ) : array( $tcc_c['map'], $tcc_c['map'] ? 'Chỉ đường' : '' );
      $tcc_img          = tcc_image( $tcc_c['image'], $tcc_c['online'] ? 'img/p/class.jpg' : 'img/map.svg', array( 'alt' => '' ), 'tcc-card' );
      ?>
    <article class="x-campus"><figure class="x-img"><?php echo $tcc_img; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?><figcaption><?php echo esc_html( $tcc_c['online'] ? 'Lớp học trực tuyến' : 'Bản đồ Google Maps' ); ?></figcaption></figure><div class="x-card-body"><h3><?php echo esc_html( $tcc_c['name'] ); ?></h3><?php if ( $tcc_c['address'] ) : ?><p class="row"><?php echo tcc_icon( $tcc_c['online'] ? 'play' : 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?><span><?php echo esc_html( $tcc_c['address'] ); ?></span></p><?php endif; ?><?php if ( $tcc_contact_line[1] ) : ?><p class="row"><?php echo tcc_icon( $tcc_contact_line[0] ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?><span><?php echo esc_html( $tcc_contact_line[1] ); ?></span></p><?php endif; ?><?php if ( $tcc_c['hours'] ) : ?><p class="row"><?php echo tcc_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?><span><?php echo esc_html( $tcc_c['hours'] ); ?></span></p><?php endif; ?><?php if ( $tcc_link[1] ) : ?><a class="link-arrow" href="<?php echo esc_url( $tcc_link[0] ); ?>"><?php echo esc_html( $tcc_link[1] ); ?> <?php echo tcc_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a><?php endif; ?></div></article>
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
