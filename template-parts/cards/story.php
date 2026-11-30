<?php
/**
 * Story card (Học viên page). Inside the loop of cau_chuyen posts that have a story_headline.
 * data-cat = nhom_cau_chuyen term slugs (chips filter, script.js).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_cats    = get_the_terms( get_the_ID(), 'nhom_cau_chuyen' );
$tcc_caption = tcc_field( 'story_image_caption' );
$tcc_photo   = tcc_story_photo( get_the_ID(), array( 'alt' => '', 'loading' => 'lazy' ) );
?>
<a class="x-card" href="<?php the_permalink(); ?>" data-cat="<?php echo esc_attr( is_array( $tcc_cats ) ? implode( ' ', wp_list_pluck( $tcc_cats, 'slug' ) ) : '' ); ?>"><?php if ( $tcc_photo ) : ?><figure class="x-img"><?php echo $tcc_photo; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php if ( $tcc_caption ) : ?><figcaption><?php echo esc_html( $tcc_caption ); ?></figcaption><?php endif; ?></figure><?php endif; ?><div class="x-card-body"><?php if ( tcc_field( 'story_tag' ) ) : ?><span class="x-tag<?php echo tcc_field( 'story_featured' ) ? ' gold' : ''; ?>"><?php echo esc_html( tcc_field( 'story_tag' ) ); ?></span><?php endif; ?><h3><?php echo esc_html( tcc_field( 'story_headline' ) ); ?></h3><?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?><?php if ( tcc_field( 'story_score' ) ) : ?><span class="x-meta"><?php echo esc_html( tcc_field( 'story_score' ) ); ?></span><?php endif; ?></div></a>
