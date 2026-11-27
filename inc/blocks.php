<?php
/**
 * Blocks: the northbridge/project-grid dynamic block and a pattern using it.
 *
 * The block is server-rendered (render_callback), so the editor preview,
 * the front page template and any page built in the editor all share one
 * PHP renderer. No build step: the editor script uses core's wp.* globals.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'northbridge_register_blocks' );

/**
 * Register block type from block.json, plus a pattern and category.
 */
function northbridge_register_blocks(): void {
	register_block_type(
		NORTHBRIDGE_DIR . '/blocks/project-grid',
		array( 'render_callback' => 'northbridge_render_project_grid' )
	);

	register_block_pattern_category(
		'northbridge',
		array( 'label' => __( 'Northbridge', 'northbridge' ) )
	);

	register_block_pattern(
		'northbridge/selected-work',
		array(
			'title'       => __( 'Selected work with sector filter', 'northbridge' ),
			'categories'  => array( 'northbridge' ),
			'description' => __( 'Section heading plus a filterable grid of recent projects.', 'northbridge' ),
			'content'     => '<!-- wp:heading {"className":"nb-section-title"} --><h2 class="wp-block-heading nb-section-title">' . esc_html__( 'Recent commissions', 'northbridge' ) . '</h2><!-- /wp:heading -->'
				. '<!-- wp:northbridge/project-grid {"count":6,"showFilter":true} /-->',
		)
	);
}

/**
 * Render callback for northbridge/project-grid.
 *
 * Also called directly by front-page.php, which keeps the static front page
 * and editor-built pages pixel-identical.
 *
 * @param array  $attributes Block attributes.
 * @param string $content    Inner content (unused; dynamic block).
 */
function northbridge_render_project_grid( array $attributes = array(), string $content = '' ): string {
	$atts = wp_parse_args(
		$attributes,
		array(
			'count'      => 6,
			'sector'     => '',
			'showFilter' => true,
		)
	);

	$query_args = array(
		'post_type'           => 'nb_project',
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, min( 24, absint( $atts['count'] ) ) ),
		'orderby'             => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	);

	if ( $atts['sector'] ) {
		$query_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'nb_sector',
				'field'    => 'slug',
				'terms'    => sanitize_key( $atts['sector'] ),
			),
		);
	}

	$projects = new WP_Query( $query_args );
	if ( ! $projects->have_posts() ) {
		return '';
	}

	$show_filter = $atts['showFilter'] && ! $atts['sector'];
	if ( $show_filter ) {
		wp_enqueue_script( 'northbridge-project-filter' );
	}

	ob_start();
	?>
	<div class="nb-project-grid" data-nb-filter-root>
		<?php
		if ( $show_filter ) {
			northbridge_sector_filter( $projects->posts );
		}
		?>

		<ul class="nb-project-grid__list" role="list">
			<?php
			$index = 0;
			while ( $projects->have_posts() ) :
				$projects->the_post();
				get_template_part( 'template-parts/project-card', null, array( 'index' => ++$index ) );
			endwhile;
			?>
		</ul>
		<p class="nb-project-grid__status screen-reader-text" aria-live="polite" data-nb-filter-status></p>
	</div>
	<?php
	wp_reset_postdata();

	return (string) ob_get_clean();
}
