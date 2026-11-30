<?php
/**
 * Article list: category links (Demo E chips look), cards, pagination.
 * Used by the Tài liệu page and category archives (category.php).
 *
 * $args:
 *  - query   WP_Query of posts (the main query on category pages).
 *  - current Current category term ID (0 = all).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_q       = $args['query'] ?? $GLOBALS['wp_query'];
$tcc_current = (int) ( $args['current'] ?? 0 );
$tcc_cats    = get_categories(
	array(
		'hide_empty' => true,
		'orderby'    => 'term_id', // Creation order (Demo E chip order from the importer).
		'exclude'    => array( (int) get_option( 'default_category' ) ), // "Chưa phân loại".
	)
);
?>
  <?php if ( $tcc_cats ) : ?>
  <nav class="x-chips" aria-label="<?php esc_attr_e( 'Chuyên mục bài viết', 'tcc' ); ?>">
    <a href="<?php echo esc_url( tcc_url( 'tai-lieu' ) ); ?>"<?php echo $tcc_current ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'Tất cả', 'tcc' ); ?></a>
    <?php foreach ( $tcc_cats as $tcc_cat ) : ?>
    <a href="<?php echo esc_url( get_category_link( $tcc_cat ) ); ?>"<?php echo $tcc_current === $tcc_cat->term_id ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $tcc_cat->name ); ?></a>
    <?php endforeach; ?>
  </nav>
  <?php endif; ?>
  <div class="x-cards" id="posts">
    <?php
    if ( ! $tcc_q->have_posts() ) {
      echo '<p>' . esc_html__( 'Chưa có bài viết.', 'tcc' ) . '</p>';
    }
    while ( $tcc_q->have_posts() ) :
      $tcc_q->the_post();
      $tcc_cat     = get_the_category();
      $tcc_photo   = tcc_post_image( get_the_ID(), 'tcc-card', array( 'loading' => 'lazy' ) );
      $tcc_caption = tcc_field( 'image_caption' );
      ?>
    <a class="x-card" href="<?php the_permalink(); ?>"><?php if ( $tcc_photo ) : ?><figure class="x-img"><?php echo $tcc_photo; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php if ( $tcc_caption ) : ?><figcaption><?php echo esc_html( $tcc_caption ); ?></figcaption><?php endif; ?></figure><?php endif; ?><div class="x-card-body"><?php if ( $tcc_cat ) : ?><span class="x-tag"><?php echo esc_html( $tcc_cat[0]->name ); ?></span><?php endif; ?><h3><?php the_title(); ?></h3><span class="x-meta"><?php echo esc_html( sprintf( /* translators: %d: minutes. */ __( '%d phút đọc', 'tcc' ), tcc_read_time( get_the_ID() ) ) ); ?></span></div></a>
      <?php
    endwhile;
    wp_reset_postdata();
    ?>
  </div>
  <?php
  $tcc_pages = paginate_links(
    array(
      'total'     => (int) $tcc_q->max_num_pages,
      'current'   => max( 1, (int) get_query_var( 'paged' ) ),
      'type'      => 'array',
      'prev_next' => false,
    )
  );
  if ( $tcc_pages ) :
    $tcc_next = get_query_var( 'paged' ) < $tcc_q->max_num_pages ? get_pagenum_link( max( 1, (int) get_query_var( 'paged' ) ) + 1 ) : '';
    ?>
  <nav class="x-pager" aria-label="<?php esc_attr_e( 'Phân trang', 'tcc' ); ?>">
    <?php
    foreach ( $tcc_pages as $tcc_link ) {
      // paginate_links(): <span aria-current="page" class="page-numbers current">1</span> / <a class="page-numbers" href="…">2</a>.
      echo wp_kses( preg_replace( '~\sclass="[^"]*"~', '', $tcc_link ), array( 'a' => array( 'href' => true ), 'span' => array( 'aria-current' => true ) ) );
    }
    ?>
    <?php if ( $tcc_next ) : ?><a href="<?php echo esc_url( $tcc_next ); ?>" aria-label="<?php esc_attr_e( 'Trang sau', 'tcc' ); ?>"><?php echo tcc_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a><?php endif; ?>
  </nav>
  <?php endif; ?>
