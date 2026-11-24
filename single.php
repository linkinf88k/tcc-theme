<?php
/**
 * Blog post. A post with the slug "bai-viet-mau" shows the Demo E sample article
 * (template-parts/pages/bai-viet.php); real posts use the generic layout until
 * the article template is ported.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

get_header();
if ( 'bai-viet-mau' !== get_post_field( 'post_name' ) || ! tcc_static_page( 'bai-viet' ) ) {
	get_template_part( 'template-parts/generic' );
}
get_footer();
