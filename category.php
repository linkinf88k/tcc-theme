<?php
/**
 * Category archive (/category/<slug>/): Tài liệu layout for one category.
 * Hero: category name + description. List: template-parts/posts-board.php (9 per page, see inc/content.php).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

get_header();
$tcc_term = get_queried_object();
$tcc_docs = tcc_page_id( 'tai-lieu' );
get_template_part(
	'template-parts/page-hero',
	null,
	array(
		'crumbs'  => $tcc_docs ? array( array( get_the_title( $tcc_docs ), tcc_url( 'tai-lieu' ) ) ) : array(),
		'current' => $tcc_term->name,
		'tag'     => array( '资料', 'zīliào' ),
		'title'   => $tcc_term->name,
		'lead'    => wp_strip_all_tags( term_description( $tcc_term ) ),
	)
);
?>
<section class="band x-sec"><div class="wrap">
  <?php get_template_part( 'template-parts/posts-board', null, array( 'current' => $tcc_term->term_id ) ); ?>
</div></section>
<?php
get_template_part( 'template-parts/register' );
get_footer();
