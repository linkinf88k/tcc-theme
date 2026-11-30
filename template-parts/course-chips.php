<?php
/**
 * Course filter chips (homepage + course list). Labels: Customizer "Trang chủ: Khóa học";
 * slugs cert / work / org must match the nhom_khoa_hoc terms. Filters #course-list (script.js).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_chips = array();
foreach ( array( 1 => 'cert', 2 => 'work', 3 => 'org' ) as $tcc_n => $tcc_slug ) {
	if ( tcc_mod( 'courses', "chip_{$tcc_n}" ) ) {
		$tcc_chips[ $tcc_slug ] = array( tcc_mod( 'courses', "chip_{$tcc_n}" ), tcc_mod( 'courses', "chip_{$tcc_n}_short" ) );
	}
}
if ( ! $tcc_chips ) {
	return;
}
?>
<div class="e-filter" data-chips="course-list" role="group" aria-label="Lọc khóa học">
        <button type="button" data-chip="all" aria-pressed="true"><?php echo esc_html( tcc_mod( 'courses', 'chip_all' ) ); ?></button>
        <?php foreach ( $tcc_chips as $tcc_slug => $tcc_chip ) : ?>
        <button type="button" data-chip="<?php echo esc_attr( $tcc_slug ); ?>" aria-pressed="false"><?php if ( $tcc_chip[1] ) : ?><span class="e-long"><?php echo esc_html( $tcc_chip[0] ); ?></span><span class="e-short" aria-hidden="true"><?php echo esc_html( $tcc_chip[1] ); ?></span><?php else : ?><?php echo esc_html( $tcc_chip[0] ); ?><?php endif; ?></button>
        <?php endforeach; ?>
      </div>
