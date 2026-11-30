<?php
/**
 * Tài liệu page (template "TCC: Tài liệu"): featured article (latest sticky post), article list
 * (template-parts/posts-board.php, 9 per page), free downloads (SCF group "Trang Tài liệu").
 * "Nhận tài liệu" buttons pass the document name to the register form ([data-doc], theme.js).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_page   = get_queried_object_id();
$tcc_f      = function ( $key ) use ( $tcc_page ) {
	return tcc_field( $key, $tcc_page );
};
$tcc_paged  = max( 1, (int) get_query_var( 'paged' ) );
$tcc_sticky = array_filter( array_map( 'intval', (array) get_option( 'sticky_posts' ) ), fn( $pid ) => 'publish' === get_post_status( $pid ) );
$tcc_feat   = ( 1 === $tcc_paged && $tcc_sticky ) ? max( $tcc_sticky ) : 0;
$tcc_query  = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 9,
		'paged'               => $tcc_paged,
		'post__not_in'        => $tcc_feat ? array( $tcc_feat ) : array(),
		'ignore_sticky_posts' => true,
	)
);
$tcc_files  = tcc_rows( 'docs_files', $tcc_page );
$tcc_icons  = array(
	'book'  => tcc_icon( 'book' ),
	'medal' => tcc_icon( 'medal' ),
	'audio' => tcc_icon( 'audio' ),
	'chat'  => tcc_icon( 'chat' ),
);

get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'current' => get_the_title( $tcc_page ),
		'tag'     => array( '资料', 'zīliào' ),
		'title'   => $tcc_f( 'hero_title' ) ? $tcc_f( 'hero_title' ) : get_the_title( $tcc_page ),
		'lead'    => $tcc_f( 'hero_lead' ),
		'word'    => array( $tcc_f( 'hero_han' ), $tcc_f( 'hero_pinyin' ), $tcc_f( 'hero_vi' ) ),
	)
);
?>

<section class="band x-sec"><div class="wrap">
  <?php
  if ( $tcc_feat ) :
    $tcc_cat     = get_the_category( $tcc_feat );
    $tcc_photo   = tcc_post_image( $tcc_feat, 'large' );
    $tcc_caption = tcc_field( 'image_caption', $tcc_feat );
    ?>
  <a class="x-feature" href="<?php echo esc_url( get_permalink( $tcc_feat ) ); ?>">
    <?php if ( $tcc_photo ) : ?><figure class="x-img"><?php echo $tcc_photo; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php if ( $tcc_caption ) : ?><figcaption><?php echo esc_html( $tcc_caption ); ?></figcaption><?php endif; ?></figure><?php endif; ?>
    <div class="x-card-body"><span class="x-tag gold"><?php esc_html_e( 'Bài nổi bật', 'tcc' ); ?></span><h3><?php echo esc_html( get_the_title( $tcc_feat ) ); ?></h3><?php if ( has_excerpt( $tcc_feat ) ) : ?><p><?php echo esc_html( get_the_excerpt( $tcc_feat ) ); ?></p><?php endif; ?><span class="x-meta"><?php echo esc_html( ( $tcc_cat ? $tcc_cat[0]->name . ' · ' : '' ) . sprintf( /* translators: %d: minutes. */ __( '%d phút đọc', 'tcc' ), tcc_read_time( $tcc_feat ) ) ); ?></span><span class="link-arrow"><?php esc_html_e( 'Đọc bài viết', 'tcc' ); ?> <?php echo tcc_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></div>
  </a>
  <?php endif; ?>
  <?php get_template_part( 'template-parts/posts-board', null, array( 'query' => $tcc_query ) ); ?>
</div></section>

<?php if ( $tcc_files ) : ?>
<section class="band band-soft x-sec" id="tai-ve"><div class="wrap">
  <?php if ( $tcc_f( 'docs_title' ) ) : ?>
  <div class="sec-head"><?php if ( $tcc_f( 'docs_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( $tcc_f( 'docs_eyebrow' ) ); ?></p><?php endif; ?><h2><?php echo esc_html( $tcc_f( 'docs_title' ) ); ?></h2><?php if ( $tcc_f( 'docs_intro' ) ) : ?><p><?php echo esc_html( $tcc_f( 'docs_intro' ) ); ?></p><?php endif; ?></div>
  <?php endif; ?>
  <ul class="x-files">
    <?php foreach ( $tcc_files as $tcc_file ) : ?>
    <li><span class="ic"><?php echo $tcc_icons[ $tcc_file['icon'] ] ?? $tcc_icons['book']; // phpcs:ignore WordPress.Security.EscapeOutput ?></span><div><b><?php echo esc_html( $tcc_file['title'] ); ?></b><?php if ( $tcc_file['meta'] ) : ?><span><?php echo esc_html( $tcc_file['meta'] ); ?></span><?php endif; ?></div><a class="btn btn-line btn-sm" href="#dang-ky" data-doc="<?php echo esc_attr( $tcc_file['title'] ); ?>"><?php esc_html_e( 'Nhận tài liệu', 'tcc' ); ?></a></li>
    <?php endforeach; ?>
  </ul>
  <?php tcc_sample_note( 'Danh sách bài viết và tài liệu là nội dung mẫu.' ); ?>
</div></section>
<?php endif; ?>

<?php get_template_part( 'template-parts/register' ); ?>
