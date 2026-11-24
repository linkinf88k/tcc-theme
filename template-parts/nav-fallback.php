<?php
/**
 * Menu used until a "Menu chính" is assigned in Appearance > Menus.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<ul>
        <li><a href="<?php echo esc_url( tcc_url( 'index' ) ); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>>Trang chủ</a></li>
        <li class="has-sub"><a href="<?php echo esc_url( tcc_url( 'gioi-thieu' ) ); ?>">Giới thiệu</a>
          <ul class="sub">
            <li><a href="<?php echo esc_url( tcc_url( 'gioi-thieu' ) ); ?>">Về The Chinese Coach</a></li>
            <li><a href="<?php echo esc_url( tcc_url( 'giao-vien' ) ); ?>">Đội ngũ giáo viên</a></li>
          </ul>
        </li>
        <li class="has-sub has-mega"><a href="<?php echo esc_url( tcc_url( 'khoa-hoc' ) ); ?>">Khóa học</a>
<?php get_template_part( 'template-parts/nav-mega' ); ?>
        </li>
        <li><a href="<?php echo esc_url( tcc_url( 'lo-trinh' ) ); ?>">Lộ trình</a></li>
        <li><a href="<?php echo esc_url( tcc_url( 'lich-khai-giang' ) ); ?>">Lịch khai giảng</a></li>
        <li><a href="<?php echo esc_url( tcc_url( 'hoc-vien' ) ); ?>">Học viên</a></li>
        <li><a href="<?php echo esc_url( tcc_url( 'tai-lieu' ) ); ?>">Tài liệu</a></li>
        <li><a href="<?php echo esc_url( tcc_url( 'lien-he' ) ); ?>">Liên hệ</a></li>
      </ul>
