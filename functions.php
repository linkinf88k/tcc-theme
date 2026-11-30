<?php
/**
 * The Chinese Coach theme bootstrap.
 * Rules for humans and AI agents: see AGENTS.md.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

define( 'TCC_VERSION', '0.1.0' );
define( 'TCC_DIR', get_template_directory() );

foreach ( array( 'helpers', 'setup', 'enqueue', 'cpt', 'acf', 'customizer', 'contact', 'content', 'leads', 'launch', 'admin', 'seo', 'nav', 'demo-content' ) as $tcc_file ) {
	require TCC_DIR . "/inc/{$tcc_file}.php";
}
