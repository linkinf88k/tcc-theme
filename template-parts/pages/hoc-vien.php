<?php
/**
 * Học viên page (template "TCC: Học viên"). Stats + titles: SCF group "Trang Học viên".
 * Story cards: cau_chuyen with a story_headline (all of them; chips = nhom_cau_chuyen, filtered by script.js).
 * Testimonials: template-parts/reviews.php.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_page  = get_queried_object_id();
$tcc_f     = function ( $key ) use ( $tcc_page ) {
	return tcc_field( $key, $tcc_page );
};
$tcc_stats = tcc_rows( 'students_stats', $tcc_page );
$tcc_chips = get_terms(
	array(
		'taxonomy'   => 'nhom_cau_chuyen',
		'hide_empty' => true,
		'orderby'    => 'term_id',
	)
);
$tcc_chips = is_array( $tcc_chips ) ? $tcc_chips : array();
$tcc_list  = new WP_Query(
	array(
		'post_type'      => 'cau_chuyen',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
		'no_found_rows'  => true,
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'     => 'story_headline',
				'value'   => '',
				'compare' => '!=',
			),
		),
	)
);

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'current' => get_the_title( $tcc_page ),
		'tag'     => array( '成果', 'chéngguǒ' ),
		'title'   => $tcc_f( 'hero_title' ) ? $tcc_f( 'hero_title' ) : get_the_title( $tcc_page ),
		'lead'    => $tcc_f( 'hero_lead' ),
		'word'    => array( $tcc_f( 'hero_han' ), $tcc_f( 'hero_pinyin' ), $tcc_f( 'hero_vi' ) ),
	)
);
?>

<section class="band x-sec"><div class="wrap">
  <?php if ( $tcc_stats ) : ?>
  <div class="x-stats">
    <?php foreach ( $tcc_stats as $tcc_row ) : ?>
    <div><b><?php echo esc_html( $tcc_row['big'] ); ?></b><span><?php echo esc_html( $tcc_row['small'] ); ?></span></div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?php if ( $tcc_f( 'students_title' ) ) : ?>
  <div class="sec-head"><?php if ( $tcc_f( 'students_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'students_eyebrow' ) ); ?></p><?php endif; ?><h2><?php echo esc_html( $tcc_f( 'students_title' ) ); ?></h2></div>
  <?php endif; ?>
  <?php if ( count( $tcc_chips ) > 1 ) : ?>
  <div class="x-chips" data-chips="stories" role="group" aria-label="<?php esc_attr_e( 'Lọc câu chuyện', 'tcc' ); ?>">
    <button type="button" data-chip="all" aria-pressed="true"><?php esc_html_e( 'Tất cả', 'tcc' ); ?></button>
    <?php foreach ( $tcc_chips as $tcc_term ) : ?>
    <button type="button" data-chip="<?php echo esc_attr( $tcc_term->slug ); ?>" aria-pressed="false"><?php echo esc_html( $tcc_term->name ); ?></button>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <div class="x-cards" id="stories">
    <?php
    if ( ! $tcc_list->have_posts() ) {
      tcc_empty_note( __( 'câu chuyện học viên (cần "Tiêu đề câu chuyện")', 'tcc' ) );
    }
    while ( $tcc_list->have_posts() ) :
      $tcc_list->the_post();
      get_template_part( 'template-parts/cards/story' );
    endwhile;
    wp_reset_postdata();
    ?>
  </div>
  <?php tcc_sample_note( 'Câu chuyện và kết quả là nội dung mẫu, sẽ thay bằng dữ liệu thật được học viên đồng ý chia sẻ.' ); ?>
</div></section>

<section class="band band-soft x-sec" id="cam-nhan"><div class="wrap">
  <?php if ( $tcc_f( 'students_reviews_title' ) ) : ?>
  <div class="sec-head"><?php if ( $tcc_f( 'students_reviews_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'students_reviews_eyebrow' ) ); ?></p><?php endif; ?><h2><?php echo esc_html( $tcc_f( 'students_reviews_title' ) ); ?></h2></div>
  <?php endif; ?>
  <?php get_template_part( 'template-parts/reviews', null, array( 'count' => 12 ) ); ?>
</div></section>

<?php get_template_part( 'template-parts/register' ); ?>
