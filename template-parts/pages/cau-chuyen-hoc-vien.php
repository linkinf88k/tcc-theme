<?php
/**
 * Student story (single cau_chuyen). Article = post content; fields: groups "Câu chuyện học viên"
 * + "Câu chuyện: thẻ & trang chi tiết". Empty blocks are hidden.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_id    = get_queried_object_id();
$tcc_f     = function ( $key ) use ( $tcc_id ) {
	return tcc_field( $key, $tcc_id );
};
$tcc_facts = tcc_rows( 'story_facts', $tcc_id );
$tcc_photo = tcc_story_photo( $tcc_id, array( 'alt' => '' ) );
$tcc_more  = get_posts(
	array(
		'post_type'      => 'cau_chuyen',
		'posts_per_page' => 3,
		'post__not_in'   => array( $tcc_id ),
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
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
		'crumbs'  => tcc_page_id( 'hoc-vien' ) ? array( array( get_the_title( tcc_page_id( 'hoc-vien' ) ), tcc_url( 'hoc-vien' ) ) ) : array(),
		'current' => __( 'Câu chuyện học viên', 'tcc' ),
		'tag'     => array( '故事', 'gùshi' ),
		'title'   => $tcc_f( 'story_headline' ) ? $tcc_f( 'story_headline' ) : get_the_title( $tcc_id ),
		'lead'    => has_excerpt( $tcc_id ) ? get_the_excerpt( $tcc_id ) : '',
		'word'    => array( $tcc_f( 'story_han' ), $tcc_f( 'story_pinyin' ), $tcc_f( 'story_vi' ) ),
	)
);
?>

<section class="band x-sec"><div class="wrap">
  <div class="x-layout">
    <article class="x-article">
      <div class="x-article-meta"><span class="avatar-s"><?php echo esc_html( tcc_initials( get_the_title( $tcc_id ) ) ); ?></span><span><b><?php echo esc_html( get_the_title( $tcc_id ) ); ?></b><?php if ( $tcc_f( 'story_role' ) ) : ?> · <?php echo esc_html( $tcc_f( 'story_role' ) ); ?><?php endif; ?></span><?php if ( $tcc_f( 'story_path' ) ) : ?><span><?php echo esc_html( $tcc_f( 'story_path' ) ); ?></span><?php endif; ?></div>
      <?php if ( $tcc_f( 'story_lead' ) ) : ?>
      <p class="lead"><?php echo esc_html( $tcc_f( 'story_lead' ) ); ?></p>
      <?php endif; ?>
      <?php if ( $tcc_photo ) : ?>
      <figure class="x-img"><?php echo $tcc_photo; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php if ( $tcc_f( 'story_image_caption' ) ) : ?><figcaption><?php echo esc_html( $tcc_f( 'story_image_caption' ) ); ?></figcaption><?php endif; ?></figure>
      <?php endif; ?>
      <?php echo apply_filters( 'the_content', get_post_field( 'post_content', $tcc_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- post content. ?>
      <?php
      if ( get_post_meta( $tcc_id, '_tcc_demo_img', true ) ) {
        tcc_sample_note( 'Câu chuyện mẫu để minh hoạ bố cục trang.' );
      }
      ?>
    </article>
    <aside class="x-aside">
      <?php if ( $tcc_facts ) : ?>
      <div class="x-card-plain">
        <h3><?php esc_html_e( 'Kết quả', 'tcc' ); ?></h3>
        <dl class="x-facts" style="grid-template-columns:1fr 1fr">
          <?php
          // 2×2 grid: drop the inner borders like Demo E (only for exactly 4 facts).
          $tcc_borders = 4 === count( $tcc_facts ) ? array( '', 'border-right:0', 'border-bottom:0', 'border:0' ) : array();
          foreach ( $tcc_facts as $tcc_i => $tcc_row ) :
            ?>
          <div<?php echo ! empty( $tcc_borders[ $tcc_i ] ) ? ' style="' . esc_attr( $tcc_borders[ $tcc_i ] ) . '"' : ''; ?>><dt><?php echo esc_html( $tcc_row['label'] ); ?></dt><dd><?php echo esc_html( $tcc_row['value'] ); ?></dd></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <?php endif; ?>
      <div class="x-card-cta">
        <h3><?php echo esc_html( $tcc_f( 'story_cta' ) ? $tcc_f( 'story_cta' ) : __( 'Bạn muốn có kết quả như vậy?', 'tcc' ) ); ?></h3>
        <p><?php esc_html_e( 'Bắt đầu bằng bài test đầu vào 15 phút, miễn phí.', 'tcc' ); ?></p>
        <a class="btn btn-gold" href="#dang-ky"><?php esc_html_e( 'Kiểm tra trình độ', 'tcc' ); ?></a>
      </div>
    </aside>
  </div>
</div></section>

<?php if ( $tcc_more ) : ?>
<section class="band band-soft x-sec"><div class="wrap">
  <div class="sec-head"><p class="eyebrow"><?php esc_html_e( 'Câu chuyện khác', 'tcc' ); ?></p><h2><?php esc_html_e( 'Thêm hành trình học viên', 'tcc' ); ?></h2></div>
  <div class="x-cards">
    <?php foreach ( $tcc_more as $tcc_story ) : ?>
    <a class="x-card" href="<?php echo esc_url( get_permalink( $tcc_story ) ); ?>"><div class="x-card-body"><?php if ( tcc_field( 'story_tag', $tcc_story->ID ) ) : ?><span class="x-tag"><?php echo esc_html( tcc_field( 'story_tag', $tcc_story->ID ) ); ?></span><?php endif; ?><h3><?php echo esc_html( tcc_field( 'story_headline', $tcc_story->ID ) ); ?></h3><p><?php echo esc_html( get_the_title( $tcc_story ) . ( tcc_field( 'story_meta', $tcc_story->ID ) ? ' · ' . tcc_field( 'story_meta', $tcc_story->ID ) : '' ) ); ?></p></div></a>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php get_template_part( 'template-parts/register' ); ?>
