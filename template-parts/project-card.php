<?php
/**
 * Project card used by the project-grid block.
 *
 * Expects to run inside a loop. $args['index'] is the 1-based position.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

$northbridge_id     = get_the_ID();
$northbridge_sector = northbridge_primary_sector( $northbridge_id );
$northbridge_index  = absint( $args['index'] ?? 0 );
$northbridge_client = northbridge_meta( $northbridge_id, 'client' );
$northbridge_where  = northbridge_meta( $northbridge_id, 'location' );
$northbridge_mats   = northbridge_materials( $northbridge_id );
?>
<li class="nb-card" data-sectors="<?php echo esc_attr( northbridge_sector_slugs( $northbridge_id ) ); ?>" data-nb-reveal>
	<a class="nb-card__link" href="<?php the_permalink(); ?>">
		<figure class="nb-card__media">
			<?php echo northbridge_project_media( $northbridge_id, 'nb-card', 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			<?php if ( $northbridge_mats ) : ?>
				<figcaption class="nb-card__plate-label"><?php echo esc_html( $northbridge_mats[0] ); ?></figcaption>
			<?php endif; ?>
		</figure>
		<div class="nb-card__meta">
			<span class="nb-card__no"><?php echo esc_html( sprintf( 'No. %02d', $northbridge_index ) ); ?></span>
			<?php if ( $northbridge_sector ) : ?>
				<span><?php echo esc_html( $northbridge_sector->name ); ?></span>
			<?php endif; ?>
			<span><?php echo esc_html( northbridge_meta( $northbridge_id, 'year' ) ); ?></span>
		</div>
		<h3 class="nb-card__title"><?php the_title(); ?></h3>
		<p class="nb-card__client"><?php echo esc_html( implode( ' — ', array_filter( array( $northbridge_client, $northbridge_where ) ) ) ); ?></p>
	</a>
</li>
