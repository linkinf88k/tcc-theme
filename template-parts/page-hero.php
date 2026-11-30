<?php
/**
 * Inner page hero (Demo E .page-hero with the 田字格 word on the right).
 *
 * $args:
 *  - crumbs  [ [ label, url ], … ] links before the current page (Trang chủ is added automatically).
 *  - current Current page label in the breadcrumb.
 *  - tag     [ han, pinyin ] small Chinese tag above the H1 (fixed per template, AGENTS.md §3).
 *  - title   H1.
 *  - lead    Paragraph under the H1 ('' hides it).
 *  - word    [ han, pinyin, vi ] big word in 田字格 cells ('' han hides the block; last character is gold).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_a = wp_parse_args(
	$args ?? array(),
	array(
		'crumbs'  => array(),
		'current' => '',
		'tag'     => array( '', '' ),
		'title'   => '',
		'lead'    => '',
		'word'    => array( '', '', '' ),
	)
);
list( $tcc_han, $tcc_py, $tcc_vi ) = array_pad( (array) $tcc_a['word'], 3, '' );
$tcc_cells = $tcc_han ? mb_str_split( $tcc_han ) : array();
?>
<section class="page-hero"><div class="wrap ph-grid"><div class="ph-copy"><p class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a> / <?php foreach ( $tcc_a['crumbs'] as $tcc_crumb ) : ?><a href="<?php echo esc_url( $tcc_crumb[1] ); ?>"><?php echo esc_html( $tcc_crumb[0] ); ?></a> / <?php endforeach; ?><span aria-current="page"><?php echo esc_html( $tcc_a['current'] ); ?></span></p><?php if ( $tcc_a['tag'][0] ) : ?><p class="e-ph-tag"><span class="e-tag"><b lang="zh"><?php echo esc_html( $tcc_a['tag'][0] ); ?></b><?php echo esc_html( $tcc_a['tag'][1] ); ?></span></p><?php endif; ?><h1><?php echo esc_html( $tcc_a['title'] ); ?></h1><?php if ( $tcc_a['lead'] ) : ?><p><?php echo esc_html( $tcc_a['lead'] ); ?></p><?php endif; ?></div><?php if ( $tcc_cells ) : ?><div class="ph-word" aria-hidden="true"><div class="ph-cells"><?php foreach ( $tcc_cells as $tcc_i => $tcc_char ) : ?><div class="tzg<?php echo count( $tcc_cells ) - 1 === $tcc_i ? ' fill-gold' : ''; ?>"><span><?php echo esc_html( $tcc_char ); ?></span></div><?php endforeach; ?></div><span class="py"><?php echo esc_html( $tcc_py ); ?></span><?php if ( $tcc_vi ) : ?><span class="vi"><?php echo esc_html( $tcc_vi ); ?></span><?php endif; ?></div><?php endif; ?></div></section>
<?php
// BreadcrumbList schema from the same crumbs (inc/seo.php; skipped when an SEO plugin prints its own).
if ( tcc_schema_breadcrumbs_wanted() ) {
	tcc_schema_print( array( tcc_schema_breadcrumbs( $tcc_a['crumbs'], $tcc_a['current'] ) ) );
}
