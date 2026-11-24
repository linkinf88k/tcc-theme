<?php
/**
 * Course detail (/khoa-hoc/{name}/).
 * Still the static Demo E port: template-parts/pages/khoa-hoc-chi-tiet.php.
 * Next step: replace its hard-coded cards with a loop (skill: tcc-port-section).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

get_header();
tcc_static_page( 'khoa-hoc-chi-tiet' );
get_footer();
