<?php
/**
 * Teacher profile (single giao_vien). Fields: groups "Giáo viên" + "Giáo viên: thẻ danh sách & hồ sơ".
 * "Giới thiệu" = the post content. Courses = teacher_courses + courses whose teacher is this teacher;
 * next classes = classes of those courses. Empty blocks are hidden.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_id       = get_queried_object_id();
$tcc_f        = function ( $key ) use ( $tcc_id ) {
	return tcc_field( $key, $tcc_id );
};
$tcc_check    = tcc_icon( 'check' );
$tcc_name     = tcc_teacher_name( $tcc_id );
$tcc_facts    = tcc_rows( 'teacher_facts', $tcc_id );
$tcc_timeline = tcc_rows( 'teacher_timeline', $tcc_id );
$tcc_stories  = array_filter(
	(array) $tcc_f( 'teacher_stories' ),
	function ( $sid ) {
		return 'publish' === get_post_status( $sid ) && tcc_field( 'story_quote', $sid );
	}
);
$tcc_courses  = array_unique(
	array_merge(
		array_map( 'intval', (array) $tcc_f( 'teacher_courses' ) ),
		get_posts(
			array(
				'post_type'      => 'khoa_hoc',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => 'course_teacher', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => $tcc_id, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		)
	)
);
$tcc_courses  = array_values( array_filter( $tcc_courses, fn( $cid ) => $cid && 'publish' === get_post_status( $cid ) ) );
$tcc_classes  = $tcc_courses ? tcc_upcoming_classes( $tcc_courses, 3 ) : array();
$tcc_content  = trim( (string) get_post_field( 'post_content', $tcc_id ) );

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'crumbs'  => array_merge(
			tcc_page_id( 'gioi-thieu' ) ? array( array( get_the_title( tcc_page_id( 'gioi-thieu' ) ), tcc_url( 'gioi-thieu' ) ) ) : array(),
			array( array( __( 'Giáo viên', 'tcc' ), tcc_url( 'giao-vien' ) ) )
		),
		'current' => get_the_title( $tcc_id ),
		'tag'     => array( '老师', 'lǎoshī' ),
		'title'   => get_the_title( $tcc_id ),
		'lead'    => $tcc_f( 'teacher_intro' ) ? $tcc_f( 'teacher_intro' ) : get_the_excerpt( $tcc_id ),
		'word'    => array( '老师', 'lǎoshī', __( 'Giáo viên', 'tcc' ) ),
	)
);
?>

<section class="band x-sec"><div class="wrap">
  <div class="x-profile">
    <div class="x-portrait"><?php if ( $tcc_f( 'teacher_tag' ) ) : ?><span class="x-tag gold"><?php echo esc_html( $tcc_f( 'teacher_tag' ) ); ?></span><?php endif; ?><?php echo tcc_post_image( $tcc_id, 'tcc-portrait', array( 'alt' => sprintf( /* translators: %s: person name. */ __( 'Ảnh %s', 'tcc' ), get_the_title( $tcc_id ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
    <div class="x-profile-body">
      <span class="x-role"><?php echo esc_html( $tcc_f( 'teacher_role' ) ? $tcc_f( 'teacher_role' ) : $tcc_f( 'teacher_title' ) ); ?></span>
      <h2><?php echo esc_html( $tcc_name ); ?></h2>
      <?php if ( $tcc_f( 'teacher_quote' ) ) : ?>
      <p class="x-quote"><?php echo esc_html( $tcc_f( 'teacher_quote' ) ); ?></p>
      <?php endif; ?>
      <?php if ( tcc_lines( $tcc_f( 'teacher_pills' ) ) ) : ?>
      <div class="x-pills"><?php foreach ( tcc_lines( $tcc_f( 'teacher_pills' ) ) as $tcc_pill ) : ?><span><?php echo esc_html( $tcc_pill ); ?></span><?php endforeach; ?></div>
      <?php endif; ?>
      <?php if ( $tcc_facts ) : ?>
      <dl class="x-facts">
        <?php foreach ( $tcc_facts as $tcc_row ) : ?>
        <div><dt><?php echo esc_html( $tcc_row['label'] ); ?></dt><dd><?php echo esc_html( $tcc_row['value'] ); ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <?php endif; ?>
    </div>
  </div>
</div></section>

<section class="band band-soft x-sec"><div class="wrap">
  <div class="x-layout">
    <div class="x-main">
      <?php if ( $tcc_content ) : ?>
      <div class="x-block">
        <h2><?php esc_html_e( 'Giới thiệu', 'tcc' ); ?></h2>
        <?php echo apply_filters( 'the_content', $tcc_content ); // phpcs:ignore WordPress.Security.EscapeOutput -- post content. ?>
      </div>
      <?php endif; ?>
      <?php if ( $tcc_timeline ) : ?>
      <div class="x-block">
        <h2><?php esc_html_e( 'Học vấn & kinh nghiệm', 'tcc' ); ?></h2>
        <ol class="x-timeline">
          <?php foreach ( $tcc_timeline as $tcc_row ) : ?>
          <li><time><?php echo esc_html( $tcc_row['time'] ); ?></time><b><?php echo esc_html( $tcc_row['title'] ); ?></b><span><?php echo esc_html( $tcc_row['place'] ); ?></span></li>
          <?php endforeach; ?>
        </ol>
      </div>
      <?php endif; ?>
      <?php if ( $tcc_stories ) : ?>
      <div class="x-block">
        <h2><?php echo esc_html( sprintf( /* translators: %s: teacher name. */ __( 'Học viên nói về %s', 'tcc' ), $tcc_name ) ); ?></h2>
        <div class="x-cards two">
          <?php foreach ( $tcc_stories as $tcc_sid ) : ?>
          <div class="x-card"><div class="x-card-body"><p>“<?php echo esc_html( tcc_field( 'story_quote', $tcc_sid ) ); ?>”</p><span class="x-meta"><b><?php echo esc_html( get_the_title( $tcc_sid ) ); ?></b><?php if ( tcc_field( 'story_score', $tcc_sid ) ) : ?> · <?php echo esc_html( tcc_field( 'story_score', $tcc_sid ) ); ?><?php endif; ?></span></div></div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
      <?php
      if ( get_post_meta( $tcc_id, '_tcc_demo_img', true ) ) {
        tcc_sample_note( 'Hồ sơ mẫu, sẽ thay bằng thông tin giáo viên đã xác nhận.' );
      }
      ?>
    </div>
    <aside class="x-aside">
      <div class="x-card-cta">
        <h3><?php echo esc_html( $tcc_f( 'teacher_cta' ) ? $tcc_f( 'teacher_cta' ) : sprintf( /* translators: %s: teacher name. */ __( 'Học cùng %s', 'tcc' ), $tcc_name ) ); ?></h3>
        <?php if ( $tcc_classes ) : ?>
        <ul>
          <?php foreach ( $tcc_classes as $tcc_class ) : ?>
          <li><?php echo $tcc_check; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( get_the_title( $tcc_class ) . ' · ' . sprintf( /* translators: %s: start date d/m. */ __( 'khai giảng %s', 'tcc' ), tcc_class_date( $tcc_class->ID ) ) ); ?></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <a class="btn btn-gold" href="#dang-ky"><?php esc_html_e( 'Đăng ký học thử miễn phí', 'tcc' ); ?></a>
      </div>
      <?php if ( $tcc_courses ) : ?>
      <div class="x-card-plain"><h3><?php esc_html_e( 'Khóa học phụ trách', 'tcc' ); ?></h3><ul><?php foreach ( $tcc_courses as $tcc_cid ) : ?><li><a href="<?php echo esc_url( get_permalink( $tcc_cid ) ); ?>"><?php echo esc_html( get_the_title( $tcc_cid ) ); ?></a></li><?php endforeach; ?></ul></div>
      <?php endif; ?>
    </aside>
  </div>
</div></section>

<?php get_template_part( 'template-parts/register' ); ?>
