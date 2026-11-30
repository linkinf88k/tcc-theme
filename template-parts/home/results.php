<?php
/**
 * Home: Results: wins + testimonials slider (post type cau_chuyen) + video card.
 * Section copy, wins, video, count and buttons come from the Customizer
 * (Appearance > Customize > "Trang chủ: Thành tích"), see inc/customizer.php.
 * The Chinese tag stays fixed.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_res = function ( $key ) {
	return tcc_mod( 'results', $key );
};
$tcc_wins = array_filter(
	array( 1, 2, 3 ),
	function ( $n ) use ( $tcc_res ) {
		return (bool) $tcc_res( "win_{$n}_big" );
	}
);
$tcc_has_btns = $tcc_res( 'btn_1_text' ) || $tcc_res( 'btn_2_text' );
?>
<section class="band" id="thanh-tich" aria-labelledby="win-title">
  <div class="wrap">
    <div class="sec-head split e-head">
      <div><p class="eyebrow"><span class="e-tag"><b lang="zh">成果</b>chéngguǒ</span><?php echo esc_html( $tcc_res( 'eyebrow' ) ); ?></p><h2 id="win-title"><?php echo esc_html( $tcc_res( 'title' ) ); ?></h2></div>
      <?php if ( $tcc_res( 'intro' ) ) : ?>
      <p><?php echo esc_html( $tcc_res( 'intro' ) ); ?></p>
      <?php endif; ?>
    </div>
    <?php if ( $tcc_wins ) : ?>
    <div class="c-wins e-wins">
      <?php foreach ( $tcc_wins as $tcc_n ) : ?>
      <article class="c-win"><?php echo tcc_mod_img( 'results', "win_{$tcc_n}_image", array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tcc_mod_img(). ?><div><?php if ( $tcc_res( "win_{$tcc_n}_kicker" ) ) : ?><span class="win-kicker"><?php echo esc_html( $tcc_res( "win_{$tcc_n}_kicker" ) ); ?></span><?php endif; ?><span class="win-big"><?php echo esc_html( $tcc_res( "win_{$tcc_n}_big" ) ); ?><?php if ( $tcc_res( "win_{$tcc_n}_small" ) ) : ?> <small><?php echo esc_html( $tcc_res( "win_{$tcc_n}_small" ) ); ?></small><?php endif; ?></span><?php if ( $tcc_res( "win_{$tcc_n}_text" ) ) : ?><p><?php echo esc_html( $tcc_res( "win_{$tcc_n}_text" ) ); ?></p><?php endif; ?></div></article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ( $tcc_res( 'reviews_title' ) ) : ?>
    <h3 id="cam-nhan" class="c-sub-title"><?php echo esc_html( $tcc_res( 'reviews_title' ) ); ?></h3>
    <?php endif; ?>
    <div class="c-reviews<?php echo $tcc_res( 'video_title' ) ? '' : ' e-no-video'; ?>">
      <div class="c-slider" data-slider aria-roledescription="carousel" aria-label="Cảm nhận học viên">
        <div class="c-track" data-track>
          <?php
          $tcc_stories = new WP_Query(
            array(
              'post_type'      => 'cau_chuyen',
              'posts_per_page' => $tcc_res( 'count' ),
              'orderby'        => 'menu_order date',
              'order'          => 'ASC',
              'no_found_rows'  => true,
            )
          );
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
      <?php if ( $tcc_res( 'video_title' ) ) : ?>
      <a class="c-video" href="<?php echo esc_url( $tcc_res( 'video_url' ) ); ?>">
        <?php echo tcc_mod_img( 'results', 'video_image', array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tcc_mod_img(). ?>
        <span class="c-play"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M10 8.5l5.5 3.5-5.5 3.5z"/></svg></span>
        <span class="c-video-cap"><b><?php echo esc_html( $tcc_res( 'video_title' ) ); ?></b><?php if ( $tcc_res( 'video_meta' ) ) : ?><small><?php echo esc_html( $tcc_res( 'video_meta' ) ); ?></small><?php endif; ?></span>
      </a>
      <?php endif; ?>
    </div>
    <?php if ( $tcc_has_btns ) : ?>
    <div class="btn-row e-center"><?php if ( $tcc_res( 'btn_1_text' ) ) : ?><a class="btn btn-violet" href="<?php echo esc_url( $tcc_res( 'btn_1_url' ) ); ?>"><?php echo esc_html( $tcc_res( 'btn_1_text' ) ); ?></a><?php endif; ?><?php if ( $tcc_res( 'btn_2_text' ) ) : ?><a class="btn btn-line" href="<?php echo esc_url( $tcc_res( 'btn_2_url' ) ); ?>"><?php echo esc_html( $tcc_res( 'btn_2_text' ) ); ?></a><?php endif; ?></div>
    <?php endif; ?>
  </div>
</section>
