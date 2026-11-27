<?php
/**
 * Theme setup: supports, menus, image sizes, excerpts, meta description.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'northbridge_setup' );

/**
 * Register theme features.
 */
function northbridge_setup(): void {
	load_theme_textdomain( 'northbridge', NORTHBRIDGE_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	// The studio's own patterns replace core's generic ones.
	remove_theme_support( 'core-block-patterns' );

	add_editor_style( array( 'assets/css/base.css' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'northbridge' ),
			'footer'  => __( 'Footer navigation', 'northbridge' ),
		)
	);

	// Hard-cropped 4:3 for the grid, 16:9 for project heroes.
	add_image_size( 'nb-card', 960, 720, true );
	add_image_size( 'nb-hero', 2400, 1350, true );
	add_image_size( 'nb-detail', 1200, 1500, true );
}

add_filter( 'excerpt_length', 'northbridge_excerpt_length', 20 );
add_filter( 'excerpt_more', 'northbridge_excerpt_more' );

/**
 * Editorial excerpts are short: one sentence of context, never a wall.
 */
function northbridge_excerpt_length(): int {
	return 26;
}

/**
 * Replace the "[...]" excerpt suffix with a typographic ellipsis.
 */
function northbridge_excerpt_more(): string {
	return '&hellip;';
}

add_filter( 'body_class', 'northbridge_body_class' );

/**
 * Add a stable, template-scoped body class for CSS hooks.
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
function northbridge_body_class( array $classes ): array {
	$classes[] = 'nb';
	if ( is_singular( 'nb_project' ) ) {
		$classes[] = 'nb-template-project';
	}
	return array_unique( $classes );
}

add_action( 'wp_head', 'northbridge_meta_description', 2 );

/**
 * Lightweight meta description so the theme is not dependent on an SEO plugin.
 * Steps aside automatically when Yoast or Rank Math is active.
 */
function northbridge_meta_description(): void {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}

	$description = is_singular() && has_excerpt()
		? get_the_excerpt()
		: get_bloginfo( 'description' );

	if ( $description ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( wp_strip_all_tags( $description ) ) );
	}
}
