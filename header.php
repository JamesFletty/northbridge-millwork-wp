<?php
/**
 * Document head and site header.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#F4F1EA">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="nb-skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'northbridge' ); ?></a>
<?php get_template_part( 'template-parts/site-header' ); ?>
<main id="main" class="nb-main" tabindex="-1">
