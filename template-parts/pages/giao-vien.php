<?php
/**
 * Teacher list (archive of giao_vien, /giao-vien/).
 * Cards: post type giao_vien (title, teacher_title, excerpt, teacher_tag, teacher_pills, photo).
 * Chips: taxonomy chuyen_mon (term slug = data-cat). Page text: Giáo viên › Trang danh sách (gv_* options).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_chips    = get_terms(
	array(
		'taxonomy'   => 'chuyen_mon',
		'hide_empty' => true,
		'orderby'    => 'term_id', // Creation order (the importer creates them in Demo E order).
	)
);
$tcc_chips    = is_array( $tcc_chips ) ? $tcc_chips : array();
$tcc_criteria = tcc_rows( 'gv_criteria', 'option' );

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'crumbs'  => tcc_page_id( 'gioi-thieu' ) ? array( array( get_the_title( tcc_page_id( 'gioi-thieu' ) ), tcc_url( 'gioi-thieu' ) ) ) : array(),
		'current' => __( 'Đội ngũ giáo viên', 'tcc' ),
		'tag'     => array( '老师', 'lǎoshī' ),
		'title'   => tcc_opt( 'gv_hero_title', __( 'Đội ngũ giáo viên', 'tcc' ) ),
		'lead'    => tcc_opt( 'gv_hero_lead' ),
		'word'    => array( tcc_opt( 'gv_hero_han' ), tcc_opt( 'gv_hero_pinyin' ), tcc_opt( 'gv_hero_vi' ) ),
	)
);
?>

<section class="band x-sec"><div class="wrap">
  <div class="sec-head"><?php if ( tcc_opt( 'gv_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( tcc_opt( 'gv_eyebrow' ) ); ?></p><?php endif; ?><?php if ( tcc_opt( 'gv_title' ) ) : ?><h2><?php echo esc_html( tcc_opt( 'gv_title' ) ); ?></h2><?php endif; ?><?php if ( tcc_opt( 'gv_intro' ) ) : ?><p><?php echo esc_html( tcc_opt( 'gv_intro' ) ); ?></p><?php endif; ?></div>
  <?php if ( count( $tcc_chips ) > 1 ) : ?>
  <div class="x-chips" data-chips="people" role="group" aria-label="<?php esc_attr_e( 'Lọc giáo viên', 'tcc' ); ?>">
    <button type="button" data-chip="all" aria-pressed="true"><?php esc_html_e( 'Tất cả', 'tcc' ); ?></button>
    <?php foreach ( $tcc_chips as $tcc_term ) : ?>
    <button type="button" data-chip="<?php echo esc_attr( $tcc_term->slug ); ?>" aria-pressed="false"><?php echo esc_html( $tcc_term->name ); ?></button>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <div class="x-people" id="people">
    <?php
    if ( ! have_posts() ) {
      tcc_empty_note( __( 'giáo viên', 'tcc' ) );
    }
    while ( have_posts() ) :
      the_post();
      $tcc_cats  = get_the_terms( get_the_ID(), 'chuyen_mon' );
      $tcc_pills = array_slice( tcc_lines( tcc_field( 'teacher_pills' ) ), 0, 2 );
      ?>
      <a class="x-person" href="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( is_array( $tcc_cats ) ? implode( ' ', wp_list_pluck( $tcc_cats, 'slug' ) ) : '' ); ?>"><div class="x-portrait"><?php if ( tcc_field( 'teacher_tag' ) ) : ?><span class="x-tag gold"><?php echo esc_html( tcc_field( 'teacher_tag' ) ); ?></span><?php endif; ?><?php echo tcc_post_image( get_the_ID(), 'tcc-portrait', array( 'alt' => sprintf( /* translators: %s: person name. */ __( 'Ảnh %s', 'tcc' ), get_the_title() ), 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><div class="x-card-body"><h3><?php the_title(); ?></h3><?php if ( tcc_field( 'teacher_title' ) ) : ?><span class="x-role"><?php echo esc_html( tcc_field( 'teacher_title' ) ); ?></span><?php endif; ?><?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?><?php if ( $tcc_pills ) : ?><div class="x-pills"><?php foreach ( $tcc_pills as $tcc_pill ) : ?><span><?php echo esc_html( $tcc_pill ); ?></span><?php endforeach; ?></div><?php endif; ?></div></a>
    <?php endwhile; ?>
  </div>
  <?php tcc_sample_note( 'Hồ sơ giáo viên là thông tin mẫu để minh hoạ bố cục.' ); ?>
</div></section>

<?php if ( $tcc_criteria ) : ?>
<section class="band band-soft x-sec"><div class="wrap">
  <?php if ( tcc_opt( 'gv_criteria_heading' ) ) : ?>
  <div class="sec-head"><?php if ( tcc_opt( 'gv_criteria_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( tcc_opt( 'gv_criteria_eyebrow' ) ); ?></p><?php endif; ?><h2><?php echo esc_html( tcc_opt( 'gv_criteria_heading' ) ); ?></h2></div>
  <?php endif; ?>
  <div class="x-info is-flush">
    <?php foreach ( $tcc_criteria as $tcc_row ) : ?>
    <div><b><?php echo esc_html( $tcc_row['title'] ); ?></b><span><?php echo esc_html( $tcc_row['text'] ); ?></span></div>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php get_template_part( 'template-parts/register' ); ?>
