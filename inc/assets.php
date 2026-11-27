<?php
/**
 * Front-end assets.
 *
 * - Versions come from filemtime(), so caches bust on every deploy without
 *   anyone remembering to bump a number.
 * - Scripts use the WP 6.3+ loading strategy API (defer) and live in the footer.
 * - Nothing depends on jQuery; core's jQuery is never requested by the theme.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cache-busting version string for a theme-relative file.
 *
 * @param string $relative Path relative to the theme root.
 */
function northbridge_asset_version( string $relative ): string {
	$path = NORTHBRIDGE_DIR . '/' . ltrim( $relative, '/' );
	return file_exists( $path ) ? (string) filemtime( $path ) : NORTHBRIDGE_VERSION;
}

add_action( 'wp_enqueue_scripts', 'northbridge_enqueue_assets' );

/**
 * Enqueue styles and scripts.
 */
function northbridge_enqueue_assets(): void {
	$styles = array(
		'base'       => array(),
		'layout'     => array( 'northbridge-base' ),
		'components' => array( 'northbridge-layout' ),
	);

	foreach ( $styles as $name => $deps ) {
		$relative = "assets/css/{$name}.css";
		wp_enqueue_style( "northbridge-{$name}", get_theme_file_uri( $relative ), $deps, northbridge_asset_version( $relative ) );
	}

	wp_enqueue_script(
		'northbridge-main',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		northbridge_asset_version( 'assets/js/main.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	// Registered only; the project-grid block and the archive enqueue it on demand.
	wp_register_script(
		'northbridge-project-filter',
		get_theme_file_uri( 'assets/js/project-filter.js' ),
		array(),
		northbridge_asset_version( 'assets/js/project-filter.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);

	if ( is_post_type_archive( 'nb_project' ) ) {
		wp_enqueue_script( 'northbridge-project-filter' );
	}

	// Classic-theme button shim CSS is unused here.
	wp_dequeue_style( 'classic-theme-styles' );
}

add_action( 'wp_head', 'northbridge_preload_fonts', 3 );

/**
 * Preload the two faces used above the fold. Fonts are self-hosted:
 * no third-party font CDN, no extra DNS lookup, no visitor IP leakage.
 */
function northbridge_preload_fonts(): void {
	$fonts = array( 'newsreader-opsz.woff2', 'hanken-grotesk-wght.woff2' );
	foreach ( $fonts as $font ) {
		printf(
			"<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n",
			esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) )
		);
	}
}
