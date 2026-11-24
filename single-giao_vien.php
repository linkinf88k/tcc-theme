<?php
/**
 * Teacher profile (/giao-vien/{name}/).
 * Still the static Demo E port: template-parts/pages/giao-vien-chi-tiet.php.
 * Next step: replace its hard-coded cards with a loop (skill: tcc-port-section).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

get_header();
tcc_static_page( 'giao-vien-chi-tiet' );
get_footer();
