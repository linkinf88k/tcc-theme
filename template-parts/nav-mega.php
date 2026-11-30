<?php
/**
 * Mega menu panel for the "Khóa học" item (menu item CSS class: has-mega).
 * Items: courses with "Hiện trong menu" ticked (course_in_menu, max 6, course order); if none is ticked,
 * the first 6 courses. Side box text: Customizer "Đầu trang (mọi trang)".
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_base  = array(
	'post_type'      => 'khoa_hoc',
	'posts_per_page' => 6,
	'orderby'        => 'menu_order date',
	'order'          => 'ASC',
);
$tcc_items = get_posts(
	array_merge(
		$tcc_base,
		array(
			'meta_key'   => 'course_in_menu', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	)
);
if ( ! $tcc_items ) {
	$tcc_items = get_posts( $tcc_base );
}
?>
<div class="sub mega">
            <ul class="mega-grid">
              <?php
              foreach ( $tcc_items as $tcc_course ) :
                $tcc_title = tcc_field( 'course_menu_title', $tcc_course->ID );
                ?>
              <li><a class="mega-item" href="<?php echo esc_url( get_permalink( $tcc_course ) ); ?>"><?php echo tcc_post_image( $tcc_course->ID, 'tcc-card', array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><b><?php echo esc_html( $tcc_title ? $tcc_title : get_the_title( $tcc_course ) ); ?></b><?php if ( tcc_field( 'course_menu_line', $tcc_course->ID ) ) : ?><small><?php echo esc_html( tcc_field( 'course_menu_line', $tcc_course->ID ) ); ?></small><?php endif; ?></span></a></li>
              <?php endforeach; ?>
            </ul>
            <div class="mega-cta">
              <p class="han" aria-hidden="true">学</p>
              <?php if ( tcc_mod( 'header', 'mega_title' ) ) : ?><b><?php echo esc_html( tcc_mod( 'header', 'mega_title' ) ); ?></b><?php endif; ?>
              <?php if ( tcc_mod( 'header', 'mega_text' ) ) : ?><span><?php echo esc_html( tcc_mod( 'header', 'mega_text' ) ); ?></span><?php endif; ?>
              <a class="btn btn-gold btn-sm" href="#dang-ky"><?php esc_html_e( 'Đăng ký học thử miễn phí', 'tcc' ); ?></a>
              <a class="mega-all" href="<?php echo esc_url( tcc_url( 'khoa-hoc' ) ); ?>"><?php echo esc_html( tcc_mod( 'header', 'mega_all' ) ); ?> <?php echo tcc_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
            </div>
          </div>
