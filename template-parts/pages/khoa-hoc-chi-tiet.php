<?php
/**
 * Course detail (single khoa_hoc). Fields: SCF group "Khóa học: trang chi tiết & menu" (course_*).
 * Next classes: lop_hoc whose "Khóa học" (class_course) is this course. Empty blocks are hidden.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_id      = get_queried_object_id();
$tcc_f       = function ( $key ) use ( $tcc_id ) {
	return tcc_field( $key, $tcc_id );
};
$tcc_check   = tcc_icon( 'check' );
$tcc_arrow   = tcc_icon( 'arrow' );
$tcc_facts   = tcc_rows( 'course_facts', $tcc_id );
$tcc_modules = tcc_rows( 'course_modules', $tcc_id );
$tcc_faq     = tcc_rows( 'course_faq', $tcc_id );
$tcc_teacher = (int) $tcc_f( 'course_teacher' );
$tcc_classes = tcc_upcoming_classes( array( $tcc_id ), 3 );
$tcc_next    = $tcc_classes ? tcc_class_date( $tcc_classes[0]->ID ) : '';
$tcc_groups  = get_the_terms( $tcc_id, 'nhom_khoa_hoc' );
$tcc_groups  = is_array( $tcc_groups ) ? $tcc_groups : array();
$tcc_related = $tcc_groups ? get_posts(
	array(
		'post_type'      => 'khoa_hoc',
		'posts_per_page' => 3,
		'post__not_in'   => array( $tcc_id ),
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
		'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'nhom_khoa_hoc',
				'terms'    => wp_list_pluck( $tcc_groups, 'term_id' ),
			),
		),
	)
) : array();

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'crumbs'  => array( array( __( 'Khóa học', 'tcc' ), tcc_url( 'khoa-hoc' ) ) ),
		'current' => get_the_title( $tcc_id ),
		'tag'     => array( '课程', 'kèchéng' ),
		'title'   => get_the_title( $tcc_id ),
		'lead'    => $tcc_f( 'course_intro' ) ? $tcc_f( 'course_intro' ) : get_the_excerpt( $tcc_id ),
		'word'    => array( $tcc_f( 'course_han' ), $tcc_f( 'course_pinyin' ), $tcc_f( 'course_vi' ) ),
	)
);
?>

<section class="band x-sec"><div class="wrap">
  <div class="x-layout">
    <div class="x-main">
      <?php if ( $tcc_facts ) : ?>
      <dl class="x-facts">
        <?php foreach ( $tcc_facts as $tcc_row ) : ?>
        <div><dt><?php echo esc_html( $tcc_row['label'] ); ?></dt><dd><?php echo esc_html( $tcc_row['value'] ); ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <?php endif; ?>

      <?php if ( tcc_lines( $tcc_f( 'course_outcomes' ) ) ) : ?>
      <div class="x-block">
        <h2><?php esc_html_e( 'Bạn sẽ đạt được gì', 'tcc' ); ?></h2>
        <ul class="x-checks">
          <?php foreach ( tcc_lines( $tcc_f( 'course_outcomes' ) ) as $tcc_line ) : ?>
          <li><?php echo $tcc_check; // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $tcc_line ); ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <?php if ( $tcc_modules ) : ?>
      <div class="x-block">
        <h2><?php esc_html_e( 'Nội dung chương trình', 'tcc' ); ?></h2>
        <div class="x-acc">
          <?php foreach ( $tcc_modules as $tcc_i => $tcc_mod_row ) : ?>
          <details<?php echo 0 === $tcc_i ? ' open' : ''; ?>><summary><span class="n"><?php echo esc_html( sprintf( '%02d', $tcc_i + 1 ) ); ?></span><?php echo esc_html( $tcc_mod_row['title'] ); ?></summary><div class="body"><?php if ( $tcc_mod_row['meta'] ) : ?><p><?php echo esc_html( $tcc_mod_row['meta'] ); ?></p><?php endif; ?><?php if ( tcc_lines( $tcc_mod_row['items'] ) ) : ?><ul><?php foreach ( tcc_lines( $tcc_mod_row['items'] ) as $tcc_line ) : ?><li><?php echo esc_html( $tcc_line ); ?></li><?php endforeach; ?></ul><?php endif; ?></div></details>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if ( tcc_lines( $tcc_f( 'course_audience' ) ) ) : ?>
      <div class="x-block">
        <h2><?php esc_html_e( 'Khóa học này dành cho', 'tcc' ); ?></h2>
        <ul class="x-checks one">
          <?php foreach ( tcc_lines( $tcc_f( 'course_audience' ) ) as $tcc_line ) : ?>
          <li><?php echo $tcc_check; // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $tcc_line ); ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <?php if ( $tcc_teacher && 'publish' === get_post_status( $tcc_teacher ) ) : ?>
      <div class="x-block">
        <h2><?php esc_html_e( 'Giáo viên phụ trách', 'tcc' ); ?></h2>
        <a class="x-person" href="<?php echo esc_url( get_permalink( $tcc_teacher ) ); ?>" style="flex-direction:row;max-width:560px">
          <div class="x-portrait" style="width:140px;flex:none;aspect-ratio:auto"><?php echo tcc_post_image( $tcc_teacher, 'tcc-portrait', array( 'alt' => sprintf( __( 'Ảnh %s', 'tcc' ), get_the_title( $tcc_teacher ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
          <div class="x-card-body"><h3><?php echo esc_html( get_the_title( $tcc_teacher ) ); ?></h3><span class="x-role"><?php echo esc_html( tcc_field( 'teacher_title', $tcc_teacher ) ); ?></span><?php if ( has_excerpt( $tcc_teacher ) ) : ?><p><?php echo esc_html( get_the_excerpt( $tcc_teacher ) ); ?></p><?php endif; ?><span class="link-arrow"><?php esc_html_e( 'Xem hồ sơ', 'tcc' ); ?> <?php echo $tcc_arrow; // phpcs:ignore WordPress.Security.EscapeOutput ?></span></div>
        </a>
      </div>
      <?php endif; ?>

      <?php if ( $tcc_faq ) : ?>
      <div class="x-block">
        <h2><?php esc_html_e( 'Câu hỏi thường gặp', 'tcc' ); ?></h2>
        <div class="x-acc faq">
          <?php foreach ( $tcc_faq as $tcc_row ) : ?>
          <details><summary><?php echo esc_html( $tcc_row['question'] ); ?></summary><div class="body"><p><?php echo esc_html( $tcc_row['answer'] ); ?></p></div></details>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php
      if ( ! $tcc_facts && ! $tcc_modules && ! tcc_lines( $tcc_f( 'course_outcomes' ) ) ) {
        tcc_empty_note( __( 'nội dung chi tiết (sửa khóa học › Khóa học: trang chi tiết)', 'tcc' ) );
      }
      ?>
    </div>

    <aside class="x-aside">
      <div class="x-card-cta">
        <?php if ( $tcc_next ) : ?>
        <span class="x-tag gold"><?php echo esc_html( sprintf( __( 'Khai giảng %s', 'tcc' ), $tcc_next ) ); ?></span>
        <?php endif; ?>
        <h3><?php echo esc_html( get_the_title( $tcc_id ) ); ?></h3>
        <?php if ( $tcc_f( 'course_price' ) ) : ?>
        <p class="price"><?php echo esc_html( $tcc_f( 'course_price' ) ); ?><?php if ( $tcc_f( 'course_price_note' ) ) : ?><small><?php echo esc_html( $tcc_f( 'course_price_note' ) ); ?></small><?php endif; ?></p>
        <?php endif; ?>
        <?php if ( tcc_lines( $tcc_f( 'course_ticks' ) ) ) : ?>
        <ul>
          <?php foreach ( tcc_lines( $tcc_f( 'course_ticks' ) ) as $tcc_line ) : ?>
          <li><?php echo $tcc_check; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $tcc_line ); ?></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <a class="btn btn-gold" href="#dang-ky"><?php esc_html_e( 'Đăng ký học thử miễn phí', 'tcc' ); ?></a>
      </div>
      <div class="x-card-plain">
        <h3><?php esc_html_e( 'Lớp sắp khai giảng', 'tcc' ); ?></h3>
        <?php if ( $tcc_classes ) : ?>
        <ul>
          <?php
          foreach ( $tcc_classes as $tcc_class ) :
            $tcc_campus = get_the_terms( $tcc_class->ID, 'co_so' );
            ?>
          <li><b><?php echo esc_html( tcc_class_date( $tcc_class->ID ) ); ?></b> · <?php echo esc_html( get_the_title( $tcc_class ) ); ?><?php echo is_array( $tcc_campus ) ? ' · ' . esc_html( $tcc_campus[0]->name ) : ''; ?></li>
          <?php endforeach; ?>
        </ul>
        <?php else : ?>
        <p><?php esc_html_e( 'Lớp mới sẽ được cập nhật sớm. Để lại thông tin để Coach báo lịch.', 'tcc' ); ?></p>
        <?php endif; ?>
        <a class="link-arrow" href="<?php echo esc_url( tcc_url( 'lich-khai-giang' ) ); ?>"><?php esc_html_e( 'Xem toàn bộ lịch', 'tcc' ); ?> <?php echo $tcc_arrow; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
      </div>
    </aside>
  </div>
  <?php
  if ( get_post_meta( $tcc_id, '_tcc_demo_img', true ) ) {
    tcc_sample_note( 'Thông tin khóa học là nội dung mẫu, chờ chốt chương trình học thuật.' );
  }
  ?>
</div></section>

<?php if ( $tcc_related ) : ?>
<section class="band band-soft x-sec"><div class="wrap">
  <div class="sec-head"><p class="eyebrow"><?php esc_html_e( 'Khóa học liên quan', 'tcc' ); ?></p><h2><?php esc_html_e( 'Có thể bạn quan tâm', 'tcc' ); ?></h2></div>
  <div class="x-cards">
    <?php
    foreach ( $tcc_related as $tcc_course ) :
      $tcc_level = tcc_field( 'course_level', $tcc_course->ID );
      if ( ! $tcc_level ) {
        $tcc_terms = get_the_terms( $tcc_course->ID, 'nhom_khoa_hoc' );
        $tcc_level = is_array( $tcc_terms ) ? $tcc_terms[0]->name : '';
      }
      ?>
    <a class="x-card" href="<?php echo esc_url( get_permalink( $tcc_course ) ); ?>"><div class="x-card-body"><?php if ( $tcc_level ) : ?><span class="x-tag"><?php echo esc_html( $tcc_level ); ?></span><?php endif; ?><h3><?php echo esc_html( get_the_title( $tcc_course ) ); ?></h3><p><?php echo esc_html( get_the_excerpt( $tcc_course ) ); ?></p></div></a>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php get_template_part( 'template-parts/register' ); ?>
