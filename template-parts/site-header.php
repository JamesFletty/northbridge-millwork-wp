<?php
/**
 * Site header: utility bar, wordmark, primary navigation, mobile drawer.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

$northbridge_menu_args = array(
	'theme_location' => 'primary',
	'container'      => false,
	'menu_class'     => 'nb-menu',
	'depth'          => 1,
	'fallback_cb'    => 'northbridge_fallback_menu',
);
?>
<header class="nb-header" data-nb-header>
	<div class="nb-header__bar">
		<div class="nb-wrap nb-header__bar-inner">
			<span><?php echo esc_html( get_theme_mod( 'northbridge_tagline', __( 'Architectural millwork & commercial interiors', 'northbridge' ) ) ); ?></span>
			<span class="nb-header__bar-mid"><?php esc_html_e( 'Shop drawings · Engineering · Fabrication · Installation', 'northbridge' ); ?></span>
			<span><?php echo esc_html( get_theme_mod( 'northbridge_city', __( 'Lowell, Massachusetts', 'northbridge' ) ) ); ?></span>
		</div>
	</div>

	<div class="nb-wrap nb-header__main">
		<a class="nb-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<span class="nb-brand__name"><?php bloginfo( 'name' ); ?></span>
			<span class="nb-brand__sub"><?php esc_html_e( 'Architectural Millwork', 'northbridge' ); ?></span>
		</a>

		<nav class="nb-nav" aria-label="<?php esc_attr_e( 'Primary', 'northbridge' ); ?>">
			<?php wp_nav_menu( $northbridge_menu_args ); ?>
		</nav>

		<a class="nb-button nb-button--ghost nb-header__cta" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
			<?php esc_html_e( 'Request a bid', 'northbridge' ); ?>
		</a>

		<button class="nb-nav-toggle" type="button" aria-expanded="false" aria-controls="nb-drawer" data-nb-nav-toggle>
			<span class="nb-nav-toggle__label"><?php esc_html_e( 'Menu', 'northbridge' ); ?></span>
			<span class="nb-nav-toggle__icon" aria-hidden="true"></span>
		</button>
	</div>

	<div class="nb-drawer" id="nb-drawer" data-nb-drawer hidden>
		<nav class="nb-drawer__nav" aria-label="<?php esc_attr_e( 'Mobile', 'northbridge' ); ?>">
			<?php wp_nav_menu( array_merge( $northbridge_menu_args, array( 'menu_class' => 'nb-drawer__menu' ) ) ); ?>
		</nav>
		<a class="nb-button nb-button--solid" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Request a bid', 'northbridge' ); ?></a>
	</div>
</header>
