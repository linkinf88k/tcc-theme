<?php
/**
 * Article (every single post, single.php). Body = post content; the h2 headings get ids and feed
 * "Trong bài này". Byline: field post_teacher (or the WordPress author) + post_role.
 * Side box "Nhận tài liệu": fields docs_cta_* of the Tài liệu page. Related: same category.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_id      = get_queried_object_id();
$tcc_f       = function ( $key ) use ( $tcc_id ) {
	return tcc_field( $key, $tcc_id );
};
$tcc_cat     = get_the_category( $tcc_id );
$tcc_cat     = $tcc_cat ? $tcc_cat[0] : null;
$tcc_teacher = (int) $tcc_f( 'post_teacher' );
$tcc_author  = $tcc_teacher ? get_the_title( $tcc_teacher ) : get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $tcc_id ) );
list( $tcc_body, $tcc_toc ) = tcc_toc( apply_filters( 'the_content', get_post_field( 'post_content', $tcc_id ) ) );
$tcc_docs    = tcc_page_id( 'tai-lieu' );
$tcc_url     = get_permalink( $tcc_id );
$tcc_related = $tcc_cat ? get_posts(
	array(
		'posts_per_page'      => 3,
		'post__not_in'        => array( $tcc_id ),
		'cat'                 => $tcc_cat->term_id,
		'ignore_sticky_posts' => true,
	)
) : array();
$tcc_svg     = '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">';

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'crumbs'  => $tcc_docs ? array( array( get_the_title( $tcc_docs ), tcc_url( 'tai-lieu' ) ) ) : array(),
		'current' => $tcc_cat ? $tcc_cat->name : get_the_title( $tcc_id ),
		'tag'     => array( '文章', 'wénzhāng' ),
		'title'   => get_the_title( $tcc_id ),
		'lead'    => has_excerpt( $tcc_id ) ? get_the_excerpt( $tcc_id ) : '',
		'word'    => array( $tcc_f( 'word_han' ), $tcc_f( 'word_pinyin' ), $tcc_f( 'word_vi' ) ),
	)
);
?>

<section class="band x-sec"><div class="wrap">
  <div class="x-layout">
    <article class="x-article">
      <div class="x-article-meta"><span class="avatar-s"><?php echo esc_html( tcc_initials( $tcc_author ) ); ?></span><span><b><?php echo esc_html( $tcc_author ); ?></b><?php if ( $tcc_f( 'post_role' ) ) : ?> · <?php echo esc_html( $tcc_f( 'post_role' ) ); ?><?php endif; ?></span><span><?php echo esc_html( ( $tcc_cat ? $tcc_cat->name . ' · ' : '' ) . sprintf( __( '%d phút đọc', 'tcc' ), tcc_read_time( $tcc_id ) ) ); ?></span></div>
      <?php echo $tcc_body; // phpcs:ignore WordPress.Security.EscapeOutput -- post content. ?>
      <?php
      if ( get_post_meta( $tcc_id, '_tcc_demo_img', true ) ) {
        tcc_sample_note( 'Bài viết mẫu. Chữ Hán và pinyin cần bộ phận học thuật kiểm tra trước khi đăng.' );
      }
      ?>
    </article>
    <aside class="x-aside">
      <?php if ( count( $tcc_toc ) > 1 ) : ?>
      <div class="x-card-plain x-toc"><h3><?php esc_html_e( 'Trong bài này', 'tcc' ); ?></h3><ol><?php foreach ( $tcc_toc as $tcc_anchor => $tcc_heading ) : ?><li><a href="#<?php echo esc_attr( $tcc_anchor ); ?>"><?php echo esc_html( $tcc_heading ); ?></a></li><?php endforeach; ?></ol></div>
      <?php endif; ?>
      <?php if ( $tcc_docs && tcc_field( 'docs_cta_title', $tcc_docs ) ) : ?>
      <div class="x-card-cta"><h3><?php echo esc_html( tcc_field( 'docs_cta_title', $tcc_docs ) ); ?></h3><?php if ( tcc_field( 'docs_cta_text', $tcc_docs ) ) : ?><p><?php echo esc_html( tcc_field( 'docs_cta_text', $tcc_docs ) ); ?></p><?php endif; ?><a class="btn btn-gold" href="<?php echo esc_url( tcc_url( 'tai-lieu' ) . '#tai-ve' ); ?>"><?php esc_html_e( 'Nhận tài liệu', 'tcc' ); ?></a></div>
      <?php endif; ?>
      <div class="x-card-plain"><h3><?php esc_html_e( 'Chia sẻ', 'tcc' ); ?></h3><div class="x-share"><a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $tcc_url ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chia sẻ Facebook', 'tcc' ); ?>"><?php echo $tcc_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?><path d="M14 21v-7.5h2.6l.4-3H14V8.7c0-.9.3-1.5 1.6-1.5H17V4.5c-.3 0-1.2-.1-2.3-.1-2.3 0-3.7 1.4-3.7 3.9v2.2H8.5v3H11V21"/></svg></a><a href="<?php echo esc_url( $tcc_url ); ?>" data-share aria-label="<?php esc_attr_e( 'Chia sẻ Zalo', 'tcc' ); ?>"><?php echo $tcc_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?><rect x="3" y="4" width="18" height="16" rx="5"/><path d="M8 9.5h5l-5 5h5M15.5 9.5v5"/></svg></a><a href="<?php echo esc_url( $tcc_url ); ?>" data-share aria-label="<?php esc_attr_e( 'Chia sẻ Messenger', 'tcc' ); ?>"><?php echo $tcc_svg; // phpcs:ignore WordPress.Security.EscapeOutput ?><path d="M12 3.5c-4.8 0-8.5 3.5-8.5 8 0 2.5 1.2 4.7 3 6.2V21l3-1.6c.8.2 1.6.3 2.5.3 4.8 0 8.5-3.5 8.5-8s-3.7-8.2-8.5-8.2z"/><path d="M7.5 13.5l3-3 2.5 2 3.5-3"/></svg></a></div></div>
    </aside>
  </div>
</div></section>

<?php if ( $tcc_related ) : ?>
<section class="band band-soft x-sec"><div class="wrap">
  <div class="sec-head"><p class="eyebrow"><?php esc_html_e( 'Bài viết liên quan', 'tcc' ); ?></p><h2><?php esc_html_e( 'Đọc tiếp', 'tcc' ); ?></h2></div>
  <div class="x-cards">
    <?php foreach ( $tcc_related as $tcc_post ) : ?>
    <a class="x-card" href="<?php echo esc_url( get_permalink( $tcc_post ) ); ?>"><div class="x-card-body"><span class="x-tag"><?php echo esc_html( $tcc_cat->name ); ?></span><h3><?php echo esc_html( get_the_title( $tcc_post ) ); ?></h3><span class="x-meta"><?php echo esc_html( sprintf( __( '%d phút đọc', 'tcc' ), tcc_read_time( $tcc_post->ID ) ) ); ?></span></div></a>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php get_template_part( 'template-parts/register' ); ?>
