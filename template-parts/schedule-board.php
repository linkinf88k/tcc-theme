<?php
/**
 * Schedule tabs + filters + class cards. Markup and ids are what script.js expects:
 * tabs t-{level}/p-{level}, [data-filter="campus|mode"], [data-row][data-campus][data-mode], [data-empty].
 * Level = "trinh_do" term slug (12 | 34 | 56 | gt), campus = "co_so" term slug.
 *
 * Args: limit (int) classes per tab, -1 for all.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

$tcc_limit  = isset( $args['limit'] ) ? (int) $args['limit'] : -1;
// Tabs: the 4 trinh_do terms (slugs fixed, tab ids t-12…). Label = term name, short mobile label = term description.
$tcc_levels = array(
	'12' => array( 'HSK 1–2', '' ),
	'34' => array( 'HSK 3–4', '' ),
	'56' => array( 'HSK 5–6', '' ),
	'gt' => array( 'Giao tiếp – HSKK', 'Giao tiếp' ), // Fallback [long label, short label on mobile].
);
foreach ( array_keys( $tcc_levels ) as $tcc_slug ) {
	$tcc_term = get_term_by( 'slug', (string) $tcc_slug, 'trinh_do' );
	if ( $tcc_term ) {
		$tcc_levels[ $tcc_slug ] = array( $tcc_term->name, wp_strip_all_tags( $tcc_term->description ) );
	}
}
$tcc_campuses = get_terms(
	array(
		'taxonomy'   => 'co_so',
		'hide_empty' => false,
		'orderby'    => 'slug',
	)
);
$tcc_first = true;
?>
<div class="tabs" role="tablist" aria-label="<?php esc_attr_e( 'Trình độ', 'tcc' ); ?>" data-tabs>
  <?php foreach ( $tcc_levels as $tcc_slug => list( $tcc_long, $tcc_short ) ) : ?>
  <button type="button" role="tab" id="t-<?php echo esc_attr( $tcc_slug ); ?>" aria-controls="p-<?php echo esc_attr( $tcc_slug ); ?>" aria-selected="<?php echo $tcc_first ? 'true' : 'false'; ?>"><?php if ( $tcc_short ) : ?><span class="e-long"><?php echo esc_html( $tcc_long ); ?></span><span class="e-short" aria-hidden="true"><?php echo esc_html( $tcc_short ); ?></span><?php else : ?><?php echo esc_html( $tcc_long ); ?><?php endif; ?></button>
	<?php $tcc_first = false; ?>
  <?php endforeach; ?>
</div>
<div class="filters">
  <label for="f-campus"><?php esc_html_e( 'Cơ sở', 'tcc' ); ?> <select id="f-campus" data-filter="campus"><option value=""><?php esc_html_e( 'Tất cả', 'tcc' ); ?></option>
	<?php foreach ( is_array( $tcc_campuses ) ? $tcc_campuses : array() as $tcc_term ) : ?>
	<option value="<?php echo esc_attr( $tcc_term->slug ); ?>"><?php echo esc_html( $tcc_term->name ); ?></option>
	<?php endforeach; ?>
  </select></label>
  <label for="f-mode"><?php esc_html_e( 'Hình thức', 'tcc' ); ?> <select id="f-mode" data-filter="mode"><option value=""><?php esc_html_e( 'Tất cả', 'tcc' ); ?></option><option value="offline">Offline</option><option value="online">Online</option></select></label>
</div>
<?php
$tcc_first = true;
foreach ( $tcc_levels as $tcc_slug => $tcc_label ) :
	$tcc_classes = new WP_Query(
		array(
			'post_type'      => 'lop_hoc',
			'posts_per_page' => $tcc_limit,
			'no_found_rows'  => true,
			'meta_key'       => 'class_start_date', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => 'class_start_date',
					'value'   => wp_date( 'Ymd' ),
					'compare' => '>=',
				),
			),
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'taxonomy' => 'trinh_do',
					'field'    => 'slug',
					'terms'    => (string) $tcc_slug,
				),
			),
		)
	);
	?>
<div class="e-classes" id="p-<?php echo esc_attr( $tcc_slug ); ?>" role="tabpanel" aria-labelledby="t-<?php echo esc_attr( $tcc_slug ); ?>"<?php echo $tcc_first ? '' : ' hidden'; ?>>
	<?php
	while ( $tcc_classes->have_posts() ) :
		$tcc_classes->the_post();
		get_template_part( 'template-parts/cards/class' );
	endwhile;
	wp_reset_postdata();
	?>
  <p class="e-empty" data-empty<?php echo $tcc_classes->post_count ? ' hidden' : ''; ?>><?php esc_html_e( 'Chưa có lớp phù hợp bộ lọc. Để lại thông tin để Coach báo lịch sớm nhất.', 'tcc' ); ?></p>
</div>
	<?php
	$tcc_first = false;
endforeach;
