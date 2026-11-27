<?php
/**
 * Site footer.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

$northbridge_email = get_theme_mod( 'northbridge_email', 'bids@northbridge.example' );
$northbridge_phone = get_theme_mod( 'northbridge_phone', '(978) 555-0142' );
?>
<footer class="nb-footer">
	<div class="nb-wrap">
		<div class="nb-footer__grid">
			<div class="nb-footer__col">
				<p class="nb-label"><?php esc_html_e( 'Shop & studio', 'northbridge' ); ?></p>
				<address>
					<?php esc_html_e( '1 Northbridge Yard', 'northbridge' ); ?><br>
					<?php esc_html_e( 'Lowell, MA 01852', 'northbridge' ); ?>
				</address>
			</div>
			<div class="nb-footer__col">
				<p class="nb-label"><?php esc_html_e( 'Estimating', 'northbridge' ); ?></p>
				<p>
					<a href="<?php echo esc_url( 'mailto:' . antispambot( $northbridge_email ) ); ?>"><?php echo esc_html( antispambot( $northbridge_email ) ); ?></a><br>
					<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $northbridge_phone ) ); ?>"><?php echo esc_html( $northbridge_phone ); ?></a>
				</p>
			</div>
			<div class="nb-footer__col">
				<p class="nb-label"><?php esc_html_e( 'Shop hours', 'northbridge' ); ?></p>
				<p><?php esc_html_e( 'Mon–Fri, 6:30 am – 3:30 pm', 'northbridge' ); ?><br><?php esc_html_e( 'Site visits by appointment', 'northbridge' ); ?></p>
			</div>
			<nav class="nb-footer__col" aria-label="<?php esc_attr_e( 'Footer', 'northbridge' ); ?>">
				<p class="nb-label"><?php esc_html_e( 'Index', 'northbridge' ); ?></p>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'nb-footer__menu',
						'depth'          => 1,
						'fallback_cb'    => 'northbridge_fallback_menu',
					)
				);
				?>
			</nav>
		</div>

		<p class="nb-footer__wordmark" aria-hidden="true"><?php bloginfo( 'name' ); ?></p>

		<div class="nb-footer__base">
			<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> <?php esc_html_e( 'Architectural Millwork', 'northbridge' ); ?></span>
			<span><?php esc_html_e( 'AWI Premium Grade casework · Fully insured · MA & NY', 'northbridge' ); ?></span>
			<a href="#main" class="nb-footer__top"><?php esc_html_e( 'Back to top ↑', 'northbridge' ); ?></a>
		</div>
	</div>
</footer>
