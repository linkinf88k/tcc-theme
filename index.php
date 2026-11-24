<?php
/**
 * Fallback for anything without a more specific template (blog index, search, taxonomy...).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/generic' );
get_footer();
