<?php
/**
 * Index row for the work archive (table-like list).
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

$northbridge_id     = get_the_ID();
$northbridge_sector = northbridge_primary_sector( $northbridge_id );
$northbridge_sqft   = (int) northbridge_meta( $northbridge_id, 'sqft' );
?>
<li class="nb-row" data-sectors="<?php echo esc_attr( northbridge_sector_slugs( $northbridge_id ) ); ?>">
	<a class="nb-row__link" href="<?php the_permalink(); ?>">
		<span class="nb-row__no"><?php echo esc_html( sprintf( '%02d', absint( $args['index'] ?? 0 ) ) ); ?></span>
		<span class="nb-row__thumb" aria-hidden="true"><?php echo northbridge_project_media( $northbridge_id, 'thumbnail', 'row' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<span class="nb-row__title"><?php the_title(); ?></span>
		<span class="nb-row__sector"><?php echo esc_html( $northbridge_sector ? $northbridge_sector->name : '' ); ?></span>
		<span class="nb-row__client"><?php echo esc_html( northbridge_meta( $northbridge_id, 'client' ) ); ?></span>
		<span class="nb-row__area"><?php echo $northbridge_sqft ? esc_html( number_format_i18n( $northbridge_sqft ) . ' sf' ) : ''; ?></span>
		<span class="nb-row__year"><?php echo esc_html( northbridge_meta( $northbridge_id, 'year' ) ); ?></span>
	</a>
</li>
