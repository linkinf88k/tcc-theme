<?php
/**
 * Course list (archive of khoa_hoc, /khoa-hoc/).
 * Courses: post type khoa_hoc (cards/course.php). Page text: Khóa học › Trang danh sách (SCF options, kh_* fields).
 * Chips: same labels as the homepage (Customizer "Trang chủ: Khóa học").
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_count = (int) $GLOBALS['wp_query']->post_count;
$tcc_goals = tcc_rows( 'kh_goals', 'option' );

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'current' => __( 'Khóa học', 'tcc' ),
		'tag'     => array( '课程', 'kèchéng' ),
		'title'   => tcc_opt( 'kh_hero_title', __( 'Khóa học', 'tcc' ) ),
		'lead'    => tcc_opt( 'kh_hero_lead' ),
		'word'    => array( tcc_opt( 'kh_hero_han' ), tcc_opt( 'kh_hero_pinyin' ), tcc_opt( 'kh_hero_vi' ) ),
	)
);
?>

<section class="band x-sec"><div class="wrap">
  <div class="sec-head"><?php if ( tcc_opt( 'kh_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( tcc_opt( 'kh_eyebrow' ) ); ?></p><?php endif; ?><?php if ( tcc_opt( 'kh_title' ) ) : ?><h2><?php echo esc_html( str_replace( '{count}', (string) $tcc_count, tcc_opt( 'kh_title' ) ) ); ?></h2><?php endif; ?><?php if ( tcc_opt( 'kh_intro' ) ) : ?><p><?php echo esc_html( tcc_opt( 'kh_intro' ) ); ?></p><?php endif; ?></div>
  <?php get_template_part( 'template-parts/course-chips' ); ?>
      <div class="e-courses" id="course-list">
        <?php
        if ( ! have_posts() ) {
          tcc_empty_note( __( 'khóa học', 'tcc' ) );
        }
        while ( have_posts() ) :
          the_post();
          get_template_part( 'template-parts/cards/course' );
        endwhile;
        ?>
      </div>

</div></section>

<?php if ( $tcc_goals || tcc_opt( 'kh_btn1_text' ) || tcc_opt( 'kh_btn2_text' ) ) : ?>
<section class="band band-soft x-sec"><div class="wrap">
  <?php if ( tcc_opt( 'kh_goals_heading' ) ) : ?>
  <div class="sec-head"><?php if ( tcc_opt( 'kh_goals_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( tcc_opt( 'kh_goals_eyebrow' ) ); ?></p><?php endif; ?><h2><?php echo esc_html( tcc_opt( 'kh_goals_heading' ) ); ?></h2></div>
  <?php endif; ?>
  <?php if ( $tcc_goals ) : ?>
  <div class="x-cards">
    <?php foreach ( $tcc_goals as $tcc_goal ) : ?>
    <a class="x-card" href="<?php echo esc_url( ! empty( $tcc_goal['course'] ) ? get_permalink( $tcc_goal['course'] ) : tcc_url( 'khoa-hoc' ) ); ?>"><div class="x-card-body"><?php if ( $tcc_goal['tag'] ) : ?><span class="x-tag"><?php echo esc_html( $tcc_goal['tag'] ); ?></span><?php endif; ?><h3><?php echo esc_html( $tcc_goal['title'] ); ?></h3><p><?php echo esc_html( $tcc_goal['text'] ); ?></p><span class="link-arrow"><?php esc_html_e( 'Xem khóa học', 'tcc' ); ?> <?php echo tcc_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></div></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?php if ( tcc_opt( 'kh_btn1_text' ) || tcc_opt( 'kh_btn2_text' ) ) : ?>
  <div class="x-center"><?php if ( tcc_opt( 'kh_btn1_text' ) ) : ?><a class="btn btn-violet" href="<?php echo esc_url( tcc_opt( 'kh_btn1_url', tcc_url( 'lo-trinh' ) ) ); ?>"><?php echo esc_html( tcc_opt( 'kh_btn1_text' ) ); ?></a><?php endif; ?><?php if ( tcc_opt( 'kh_btn2_text' ) ) : ?><a class="btn btn-line" href="<?php echo esc_url( tcc_opt( 'kh_btn2_url', tcc_url( 'lich-khai-giang' ) ) ); ?>"><?php echo esc_html( tcc_opt( 'kh_btn2_text' ) ); ?></a><?php endif; ?></div>
  <?php endif; ?>
</div></section>
<?php endif; ?>

<?php get_template_part( 'template-parts/register' ); ?>
