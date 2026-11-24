<?php
/**
 * Generic layout for pages/posts with no ported Demo E template: page hero + editor content + register form.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="page-hero"><div class="wrap ph-grid"><div class="ph-copy">
  <p class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Trang chủ', 'tcc' ); ?></a> / <span aria-current="page"><?php echo esc_html( is_singular() ? get_the_title() : wp_strip_all_tags( get_the_archive_title() ) ); ?></span></p>
  <h1><?php echo esc_html( is_singular() ? get_the_title() : wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
  <?php if ( is_singular() && has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
</div></div></section>

<section class="band x-sec"><div class="wrap">
  <?php if ( is_singular() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
  <article class="x-article tcc-content"><?php the_content(); ?></article>
	<?php endwhile; ?>
  <?php elseif ( have_posts() ) : ?>
  <div class="x-cards">
	<?php while ( have_posts() ) : the_post(); ?>
	<a class="x-card" href="<?php the_permalink(); ?>"><div class="x-card-body"><h3><?php the_title(); ?></h3><p><?php echo esc_html( get_the_excerpt() ); ?></p></div></a>
	<?php endwhile; ?>
  </div>
	<?php the_posts_pagination(); ?>
  <?php else : ?>
  <p><?php esc_html_e( 'Chưa có nội dung.', 'tcc' ); ?></p>
  <?php endif; ?>
</div></section>
<?php
get_template_part( 'template-parts/register' );
