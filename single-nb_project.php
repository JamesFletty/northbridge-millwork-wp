<?php
/**
 * Single project.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$northbridge_id     = get_the_ID();
	$northbridge_sector = northbridge_primary_sector( $northbridge_id );
	$northbridge_sqft   = (int) northbridge_meta( $northbridge_id, 'sqft' );
	$northbridge_next   = get_next_post();
	$northbridge_specs  = array_filter(
		array(
			__( 'Client', 'northbridge' )   => northbridge_meta( $northbridge_id, 'client' ),
			__( 'Location', 'northbridge' ) => northbridge_meta( $northbridge_id, 'location' ),
			__( 'Sector', 'northbridge' )   => $northbridge_sector ? $northbridge_sector->name : '',
			__( 'Completed', 'northbridge' ) => northbridge_meta( $northbridge_id, 'year' ),
			__( 'Area', 'northbridge' )     => $northbridge_sqft ? number_format_i18n( $northbridge_sqft ) . ' sq ft' : '',
		)
	);
	?>
	<article <?php post_class( 'nb-project' ); ?>>
		<header class="nb-wrap nb-project__head">
			<nav class="nb-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'northbridge' ); ?>">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'nb_project' ) ); ?>"><?php esc_html_e( 'Work', 'northbridge' ); ?></a>
				<?php if ( $northbridge_sector ) : ?>
					<span aria-hidden="true">/</span><span><?php echo esc_html( $northbridge_sector->name ); ?></span>
				<?php endif; ?>
			</nav>
			<div class="nb-grid">
				<h1 class="nb-project__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="nb-project__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<figure class="nb-wrap nb-project__media">
			<?php echo northbridge_project_media( $northbridge_id, 'nb-hero', 'hero' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</figure>

		<div class="nb-wrap nb-grid nb-project__body">
			<aside class="nb-project__aside">
				<dl class="nb-specs">
					<?php foreach ( $northbridge_specs as $northbridge_label => $northbridge_value ) : ?>
						<div><dt><?php echo esc_html( $northbridge_label ); ?></dt><dd><?php echo esc_html( $northbridge_value ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
				<?php $northbridge_mats = northbridge_materials( $northbridge_id ); ?>
				<?php if ( $northbridge_mats ) : ?>
					<p class="nb-label"><?php esc_html_e( 'Materials', 'northbridge' ); ?></p>
					<ul class="nb-materials">
						<?php foreach ( $northbridge_mats as $northbridge_mat ) : ?>
							<li><?php echo esc_html( $northbridge_mat ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</aside>
			<div class="nb-prose nb-project__content">
				<?php the_content(); ?>
			</div>
		</div>

		<?php if ( $northbridge_next ) : ?>
			<nav class="nb-wrap nb-project__next" aria-label="<?php esc_attr_e( 'Next project', 'northbridge' ); ?>">
				<a href="<?php echo esc_url( get_permalink( $northbridge_next ) ); ?>">
					<span class="nb-index"><?php esc_html_e( 'Next project', 'northbridge' ); ?></span>
					<span class="nb-project__next-title"><?php echo esc_html( get_the_title( $northbridge_next ) ); ?></span>
				</a>
			</nav>
		<?php endif; ?>
	</article>
	<?php
endwhile;

get_footer();
