<?php
/**
 * Pages. If template-parts/pages/{slug}.php exists (a Demo E port) it is used,
 * otherwise the editor content is shown in the generic layout.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

get_header();
$tcc_slug = get_post_field( 'post_name', get_queried_object_id() );
if ( ! tcc_static_page( $tcc_slug ) ) {
	get_template_part( 'template-parts/generic' );
}
get_footer();
