<?php
/**
 * Work index: every project as a filterable, table-like list.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

get_header();
global $wp_query;
?>
<section class="nb-wrap nb-archive" aria-labelledby="nb-archive-title">
	<header class="nb-grid nb-archive__head">
		<p class="nb-index"><span>(<?php esc_html_e( 'Index', 'northbridge' ); ?>)</span> <?php esc_html_e( 'Work', 'northbridge' ); ?></p>
		<h1 id="nb-archive-title" class="nb-archive__title"><?php esc_html_e( 'Index of work', 'northbridge' ); ?></h1>
		<p class="nb-archive__count"><?php echo esc_html( sprintf( /* translators: %d: number of projects */ _n( '%d project', '%d projects', (int) $wp_query->found_posts, 'northbridge' ), (int) $wp_query->found_posts ) ); ?></p>
	</header>

	<?php if ( have_posts() ) : ?>
		<div data-nb-filter-root>
			<?php northbridge_sector_filter( $wp_query->posts ); ?>
			<div class="nb-rows__head" aria-hidden="true">
				<span><?php esc_html_e( 'No.', 'northbridge' ); ?></span><span></span><span><?php esc_html_e( 'Project', 'northbridge' ); ?></span><span><?php esc_html_e( 'Sector', 'northbridge' ); ?></span><span><?php esc_html_e( 'Client', 'northbridge' ); ?></span><span><?php esc_html_e( 'Area', 'northbridge' ); ?></span><span><?php esc_html_e( 'Year', 'northbridge' ); ?></span>
			</div>
			<ol class="nb-rows" role="list">
				<?php
				$northbridge_index = 0;
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/project-row', null, array( 'index' => ++$northbridge_index ) );
				endwhile;
				?>
			</ol>
			<p class="screen-reader-text" aria-live="polite" data-nb-filter-status></p>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Projects are being photographed. Check back shortly.', 'northbridge' ); ?></p>
	<?php endif; ?>
</section>
<?php
get_footer();
