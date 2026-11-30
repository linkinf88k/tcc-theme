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
      <article class="c-win"><?php echo tcc_mod_img( 'results', "win_{$tcc_n}_image", array( 'alt' => '' ), 'tcc-card' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in tcc_mod_img(). ?><div><?php if ( $tcc_res( "win_{$tcc_n}_kicker" ) ) : ?><span class="win-kicker"><?php echo esc_html( $tcc_res( "win_{$tcc_n}_kicker" ) ); ?></span><?php endif; ?><span class="win-big"><?php echo esc_html( $tcc_res( "win_{$tcc_n}_big" ) ); ?><?php if ( $tcc_res( "win_{$tcc_n}_small" ) ) : ?> <small><?php echo esc_html( $tcc_res( "win_{$tcc_n}_small" ) ); ?></small><?php endif; ?></span><?php if ( $tcc_res( "win_{$tcc_n}_text" ) ) : ?><p><?php echo esc_html( $tcc_res( "win_{$tcc_n}_text" ) ); ?></p><?php endif; ?></div></article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ( $tcc_res( 'reviews_title' ) ) : ?>
    <h3 id="cam-nhan" class="c-sub-title"><?php echo esc_html( $tcc_res( 'reviews_title' ) ); ?></h3>
    <?php endif; ?>
    <?php get_template_part( 'template-parts/reviews', null, array( 'count' => $tcc_res( 'count' ) ) ); ?>
    <?php if ( $tcc_has_btns ) : ?>
    <div class="btn-row e-center"><?php if ( $tcc_res( 'btn_1_text' ) ) : ?><a class="btn btn-violet" href="<?php echo esc_url( $tcc_res( 'btn_1_url' ) ); ?>"><?php echo esc_html( $tcc_res( 'btn_1_text' ) ); ?></a><?php endif; ?><?php if ( $tcc_res( 'btn_2_text' ) ) : ?><a class="btn btn-line" href="<?php echo esc_url( $tcc_res( 'btn_2_url' ) ); ?>"><?php echo esc_html( $tcc_res( 'btn_2_text' ) ); ?></a><?php endif; ?></div>
    <?php endif; ?>
  </div>
</section>
