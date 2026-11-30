<?php
/**
 * Testimonials slider + video card (homepage results section and the Học viên page).
 * Slides: cau_chuyen posts that have a "Cảm nhận ngắn" (story_quote). Video: Customizer "Trang chủ: Thành tích".
 *
 * $args: count (max slides).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_count   = isset( $args['count'] ) ? (int) $args['count'] : 6;
$tcc_video   = tcc_mod( 'results', 'video_title' );
$tcc_stories = new WP_Query(
	array(
		'post_type'      => 'cau_chuyen',
		'posts_per_page' => $tcc_count,
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
		'no_found_rows'  => true,
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'     => 'story_quote',
				'value'   => '',
				'compare' => '!=',
			),
		),
	)
);
if ( ! $tcc_stories->have_posts() && ! $tcc_video ) {
	tcc_empty_note( __( 'câu chuyện học viên', 'tcc' ) );
	return;
}
?>
<div class="c-reviews<?php echo $tcc_video && $tcc_stories->have_posts() ? '' : ' e-no-video'; ?>">
      <?php if ( $tcc_stories->have_posts() ) : ?>
      <div class="c-slider" data-slider aria-roledescription="carousel" aria-label="Cảm nhận học viên">
        <div class="c-track" data-track>
          <?php
          $tcc_i = 0;
          while ( $tcc_stories->have_posts() ) :
            $tcc_stories->the_post();
            ++$tcc_i;
            ?>
          <figure class="c-slide" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( $tcc_i . ' / ' . $tcc_stories->post_count ); ?>">
            <blockquote>“<?php echo esc_html( tcc_field( 'story_quote' ) ); ?>”</blockquote>
            <figcaption><?php echo tcc_post_image( get_the_ID(), 'thumbnail', array( 'class' => 'c-ava' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><b><?php the_title(); ?></b><small><?php echo esc_html( tcc_field( 'story_meta' ) ); ?></small></span><span class="score"><?php echo esc_html( tcc_field( 'story_score' ) ); ?></span></figcaption>
          </figure>
            <?php
          endwhile;
          wp_reset_postdata();
          ?>
        </div>
        <div class="c-slider-nav">
          <button type="button" class="c-arrow" data-prev aria-label="Cảm nhận trước"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
          <div class="c-dots" data-dots></div>
          <button type="button" class="c-arrow" data-next aria-label="Cảm nhận tiếp theo"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
        </div>
      </div>
      <?php endif; ?>
      <?php if ( $tcc_video ) : ?>
      <a class="c-video" href="<?php echo esc_url( tcc_mod( 'results', 'video_url' ) ); ?>">
        <?php echo tcc_mod_img( 'results', 'video_image', array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tcc_mod_img(). ?>
        <span class="c-play"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M10 8.5l5.5 3.5-5.5 3.5z"/></svg></span>
        <span class="c-video-cap"><b><?php echo esc_html( $tcc_video ); ?></b><?php if ( tcc_mod( 'results', 'video_meta' ) ) : ?><small><?php echo esc_html( tcc_mod( 'results', 'video_meta' ) ); ?></small><?php endif; ?></span>
      </a>
      <?php endif; ?>
    </div>
