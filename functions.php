<?php
/**
 * Northbridge Millwork — theme bootstrap.
 *
 * Keeps functions.php as a thin loader; every concern lives in its own
 * module under inc/ so it can be read, tested, or removed in isolation.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

define( 'NORTHBRIDGE_VERSION', '1.0.0' );
define( 'NORTHBRIDGE_DIR', get_template_directory() );
define( 'NORTHBRIDGE_URI', get_template_directory_uri() );

$northbridge_modules = array(
	'setup',         // Theme supports, menus, image sizes, excerpt, meta description.
	'assets',        // Cache-busted, deferred, dependency-free enqueues.
	'cpt-projects',  // nb_project post type, nb_sector taxonomy, native meta box.
	'hardening',     // Head cleanup, XML-RPC off, security headers.
	'blocks',        // northbridge/project-grid dynamic block + pattern.
	'template-tags', // Small render helpers shared by templates.
);

foreach ( $northbridge_modules as $northbridge_module ) {
	require_once NORTHBRIDGE_DIR . '/inc/' . $northbridge_module . '.php';
}

unset( $northbridge_modules, $northbridge_module );
