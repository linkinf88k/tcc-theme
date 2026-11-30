<?php
/**
 * Course card (.e-course). Used on the home page and can be reused on the course archive.
 * data-cat = slugs of "nhom_khoa_hoc" terms (cert | work | org), read by the chip filter JS.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_cats  = get_the_terms( get_the_ID(), 'nhom_khoa_hoc' ); // Uses the term cache primed by the query.
$tcc_cats  = is_array( $tcc_cats ) ? wp_list_pluck( $tcc_cats, 'slug' ) : array();
$tcc_han   = (string) tcc_field( 'course_han' );
$tcc_badge = tcc_field( 'course_badge' );
?>
<a class="e-course" href="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( implode( ' ', is_array( $tcc_cats ) ? $tcc_cats : array() ) ); ?>"><div class="e-thumb"><?php echo tcc_post_image( get_the_ID(), 'tcc-card', array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><div class="e-face"><div class="e-cells"><?php foreach ( mb_str_split( $tcc_han ) as $tcc_char ) : ?><div class="e-tzg"><span><?php echo esc_html( $tcc_char ); ?></span></div><?php endforeach; ?></div><span class="py"><?php echo esc_html( tcc_field( 'course_pinyin' ) ); ?></span></div></div><div><h3><?php the_title(); ?><?php if ( $tcc_badge ) : ?><span class="e-pill"><?php echo esc_html( $tcc_badge ); ?></span><?php endif; ?></h3><p><?php echo esc_html( get_the_excerpt() ); ?></p></div><span class="e-go"><?php echo tcc_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></a>
