<?php
/**
 * Home page: 8 sections in the fixed Demo E order (see AGENTS.md §3).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

get_header();

foreach ( array( 'hero', 'why', 'teachers', 'roadmap', 'courses', 'results', 'schedule' ) as $tcc_section ) {
	get_template_part( 'template-parts/home/' . $tcc_section );
}
get_template_part( 'template-parts/register' );

get_footer();
