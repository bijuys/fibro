<?php
/**
 * Fibrodreamz theme bootstrap.
 *
 * @package Fibrodreamz
 */

defined( 'ABSPATH' ) || exit;

define( 'FD_VERSION', '1.0.0' );
define( 'FD_DIR', get_template_directory() );
define( 'FD_URI', get_template_directory_uri() );

$fd_includes = array(
	'helpers',      // Options, formatting, icons, small template helpers.
	'setup',        // Theme supports, menus, assets.
	'post-types',   // Products, categories, testimonials, locations, slides, enquiries.
	'meta-boxes',   // Admin fields for the custom content types.
	'settings',     // "Fibrodreamz → Settings" admin page.
	'product-query',// Product filters, sorting and search.
	'forms',        // Contact / wholesale / testimonial forms, captcha, chat.
	'integrations', // Google Analytics, WhatsApp, chat window, schema.
	'demo-content', // One-click setup of pages, menus and sample content.
);

foreach ( $fd_includes as $fd_file ) {
	require_once FD_DIR . '/inc/' . $fd_file . '.php';
}
unset( $fd_includes, $fd_file );
