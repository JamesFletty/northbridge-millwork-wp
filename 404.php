<?php
/**
 * 404.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="nb-wrap nb-404" aria-labelledby="nb-404-title">
	<p class="nb-index"><span>(404)</span> <?php esc_html_e( 'Sheet not found', 'northbridge' ); ?></p>
	<h1 id="nb-404-title" class="nb-404__title"><?php esc_html_e( 'This drawing isn’t in the set.', 'northbridge' ); ?></h1>
	<p class="nb-section__intro"><?php esc_html_e( 'The page may have been renamed or superseded by a later revision.', 'northbridge' ); ?></p>
	<p class="nb-404__links">
		<a class="nb-button nb-button--solid" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the studio', 'northbridge' ); ?></a>
		<a class="nb-button nb-button--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'nb_project' ) ); ?>"><?php esc_html_e( 'Browse the work index', 'northbridge' ); ?></a>
	</p>
</section>
<?php
get_footer();
