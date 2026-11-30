<?php
/**
 * lich-khai-giang
 * Lịch khai giảng (archive of lop_hoc). Class board: lop_hoc (schedule-board.php).
 * Hero + info boxes: Lịch khai giảng › Trang lịch khai giảng (SCF options, lk_* fields).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'current' => __( 'Lịch khai giảng', 'tcc' ),
		'tag'     => array( '开班', 'kāibān' ),
		'title'   => tcc_opt( 'lk_hero_title', __( 'Lịch khai giảng', 'tcc' ) ),
		'lead'    => tcc_opt( 'lk_hero_lead' ),
		'word'    => array( tcc_opt( 'lk_hero_han' ), tcc_opt( 'lk_hero_pinyin' ), tcc_opt( 'lk_hero_vi' ) ),
	)
);
?>

<section class="band x-sec"><div class="wrap">
  <div data-schedule>
    <?php get_template_part( 'template-parts/schedule-board', null, array( 'limit' => -1 ) ); ?>

  </div>
  <?php if ( tcc_rows( 'lk_info', 'option' ) ) : ?>
  <div class="x-info">
    <?php foreach ( tcc_rows( 'lk_info', 'option' ) as $tcc_row ) : ?>
    <div><b><?php echo esc_html( $tcc_row['title'] ); ?></b><span><?php echo esc_html( $tcc_row['text'] ); ?></span></div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div></section>

<?php get_template_part( 'template-parts/register' ); ?>

