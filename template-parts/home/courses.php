<?php
/**
 * Home: Courses: cards from post type khoa_hoc; chips filter by nhom_khoa_hoc slugs.
 * Section copy, opportunities, chip labels, count and buttons come from the Customizer
 * (Appearance > Customize > "Trang chủ: Khóa học"), see inc/customizer.php.
 * Chip slugs (cert, work, org) and the Chinese words stay fixed.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_c = function ( $key ) {
	return tcc_mod( 'courses', $key );
};

$tcc_opp_han = array( 1 => '考试', 2 => '留学', 3 => '工作', 4 => '交流' );
$tcc_chips   = array();
foreach ( array( 1 => 'cert', 2 => 'work', 3 => 'org' ) as $tcc_n => $tcc_slug ) {
	if ( $tcc_c( "chip_{$tcc_n}" ) ) {
		$tcc_chips[ $tcc_slug ] = array( $tcc_c( "chip_{$tcc_n}" ), $tcc_c( "chip_{$tcc_n}_short" ) );
	}
}
$tcc_opps = array_filter(
	array_keys( $tcc_opp_han ),
	function ( $n ) use ( $tcc_c ) {
		return (bool) $tcc_c( "opp_{$n}_title" );
	}
);
$tcc_has_btns = $tcc_c( 'btn_1_text' ) || $tcc_c( 'btn_2_text' );
?>
<section class="band band-soft e-home-courses" id="khoa-hoc" aria-labelledby="course-title">
  <div class="wrap">
    <div class="sec-head split e-head">
      <div><p class="eyebrow"><span class="e-tag"><b lang="zh">课程</b>kèchéng</span><?php echo esc_html( $tcc_c( 'eyebrow' ) ); ?></p><h2 id="course-title"><?php echo esc_html( $tcc_c( 'title' ) ); ?></h2></div>
      <?php if ( $tcc_c( 'intro' ) ) : ?>
      <p><?php echo esc_html( $tcc_c( 'intro' ) ); ?></p>
      <?php endif; ?>
    </div>
    <?php if ( $tcc_opps ) : ?>
    <ul class="e-opps" aria-label="Cơ hội rộng mở cùng tiếng Trung">
      <?php foreach ( $tcc_opps as $tcc_n ) : ?>
      <li><b lang="zh"><?php echo esc_html( $tcc_opp_han[ $tcc_n ] ); ?></b><span><strong><?php echo esc_html( $tcc_c( "opp_{$tcc_n}_title" ) ); ?></strong><?php echo esc_html( $tcc_c( "opp_{$tcc_n}_text" ) ); ?></span></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <?php if ( $tcc_chips ) : ?>
    <div class="e-filter" data-chips="course-list" role="group" aria-label="Lọc khóa học">
        <button type="button" data-chip="all" aria-pressed="true"><?php echo esc_html( $tcc_c( 'chip_all' ) ); ?></button>
        <?php foreach ( $tcc_chips as $tcc_slug => $tcc_chip ) : ?>
        <button type="button" data-chip="<?php echo esc_attr( $tcc_slug ); ?>" aria-pressed="false"><?php if ( $tcc_chip[1] ) : ?><span class="e-long"><?php echo esc_html( $tcc_chip[0] ); ?></span><span class="e-short" aria-hidden="true"><?php echo esc_html( $tcc_chip[1] ); ?></span><?php else : ?><?php echo esc_html( $tcc_chip[0] ); ?><?php endif; ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
      <div class="e-courses" id="course-list">
        <?php
        $tcc_courses = new WP_Query(
          array(
            'post_type'      => 'khoa_hoc',
            'posts_per_page' => $tcc_c( 'count' ),
            'orderby'        => 'menu_order date',
            'order'          => 'ASC',
            'no_found_rows'  => true,
          )
        );
        if ( ! $tcc_courses->have_posts() ) {
          tcc_empty_note( __( 'khóa học', 'tcc' ) );
        }
        while ( $tcc_courses->have_posts() ) :
          $tcc_courses->the_post();
          get_template_part( 'template-parts/cards/course' );
        endwhile;
        wp_reset_postdata();
        ?>
      </div>

    <?php if ( $tcc_has_btns ) : ?>
    <div class="btn-row e-center"><?php if ( $tcc_c( 'btn_1_text' ) ) : ?><a class="btn btn-violet" href="<?php echo esc_url( $tcc_c( 'btn_1_url' ) ); ?>"><?php echo esc_html( $tcc_c( 'btn_1_text' ) ); ?></a><?php endif; ?><?php if ( $tcc_c( 'btn_2_text' ) ) : ?><a class="btn btn-line" href="<?php echo esc_url( $tcc_c( 'btn_2_url' ) ); ?>"><?php echo esc_html( $tcc_c( 'btn_2_text' ) ); ?></a><?php endif; ?></div>
    <?php endif; ?>
  </div>
</section>
