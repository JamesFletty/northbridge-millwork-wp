<?php
/**
 * Template helpers shared by templates and the project-grid block.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

/**
 * Typed accessor for project meta.
 *
 * @param int    $post_id Post ID.
 * @param string $field   Field key without the "_nb_" prefix.
 */
function northbridge_meta( int $post_id, string $field ): string {
	return trim( (string) get_post_meta( $post_id, '_nb_' . $field, true ) );
}

/**
 * Materials stored one-per-line, returned as a clean array.
 *
 * @param int $post_id Post ID.
 * @return string[]
 */
function northbridge_materials( int $post_id ): array {
	return array_values( array_filter( array_map( 'trim', explode( "\n", northbridge_meta( $post_id, 'materials' ) ) ) ) );
}

/**
 * First sector term for a project, or null.
 *
 * @param int $post_id Post ID.
 */
function northbridge_primary_sector( int $post_id ): ?object {
	$terms = get_the_terms( $post_id, 'nb_sector' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
}

/**
 * Space-separated sector slugs for data-sectors attributes.
 *
 * @param int $post_id Post ID.
 */
function northbridge_sector_slugs( int $post_id ): string {
	$terms = get_the_terms( $post_id, 'nb_sector' );
	return ( $terms && ! is_wp_error( $terms ) ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : '';
}

/**
 * Sector filter toolbar. Counts are computed from the posts actually shown,
 * so the numbers always match the grid.
 *
 * @param WP_Post[] $posts Posts in the grid.
 */
function northbridge_sector_filter( array $posts ): void {
	$sectors = array();
	foreach ( $posts as $post ) {
		$terms = get_the_terms( $post->ID, 'nb_sector' );
		foreach ( ( $terms && ! is_wp_error( $terms ) ) ? $terms : array() as $term ) {
			$sectors[ $term->slug ]['term']  = $term;
			$sectors[ $term->slug ]['count'] = ( $sectors[ $term->slug ]['count'] ?? 0 ) + 1;
		}
	}

	if ( count( $sectors ) < 2 ) {
		return;
	}
	?>
	<div class="nb-filter" role="group" aria-label="<?php esc_attr_e( 'Filter projects by sector', 'northbridge' ); ?>">
		<button type="button" class="nb-filter__btn" data-nb-filter="all" aria-pressed="true">
			<?php esc_html_e( 'All', 'northbridge' ); ?><span class="nb-filter__count"><?php echo esc_html( (string) count( $posts ) ); ?></span>
		</button>
		<?php foreach ( $sectors as $slug => $sector ) : ?>
			<button type="button" class="nb-filter__btn" data-nb-filter="<?php echo esc_attr( $slug ); ?>" aria-pressed="false">
				<?php echo esc_html( $sector['term']->name ); ?><span class="nb-filter__count"><?php echo esc_html( (string) $sector['count'] ); ?></span>
			</button>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Primary menu fallback, used until an editor assigns a menu to "primary".
 *
 * @param array $args wp_nav_menu() args.
 */
function northbridge_fallback_menu( array $args = array() ): string {
	$items = array(
		array( __( 'Work', 'northbridge' ), get_post_type_archive_link( 'nb_project' ), is_post_type_archive( 'nb_project' ) || is_singular( 'nb_project' ) ),
		array( __( 'Capabilities', 'northbridge' ), home_url( '/#capabilities' ), false ),
		array( __( 'Process', 'northbridge' ), home_url( '/#process' ), false ),
		array( __( 'Studio', 'northbridge' ), home_url( '/#studio' ), false ),
		array( __( 'Contact', 'northbridge' ), home_url( '/#contact' ), false ),
	);

	$html = sprintf( '<ul class="%s">', esc_attr( $args['menu_class'] ?? 'nb-menu' ) );
	foreach ( $items as [ $label, $url, $current ] ) {
		$html .= sprintf(
			'<li class="nb-menu__item"><a href="%1$s"%3$s>%2$s</a></li>',
			esc_url( $url ),
			esc_html( $label ),
			$current ? ' aria-current="page"' : ''
		);
	}
	$html .= '</ul>';

	if ( $args['echo'] ?? true ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
	return $html;
}

/**
 * Vector "material plate" used when a project has no photograph yet.
 * Six studies (fluted walnut, oak slats, ebonized panels, casework
 * elevation, coopered arc, terrazzo) matched to the project's lead material.
 *
 * @param int    $post_id Post ID.
 * @param string $context Unique context key so IDs never collide on a page.
 */
function northbridge_plate( int $post_id, string $context = 'card' ): string {
	$variant = northbridge_plate_variant( $post_id );
	$uid      = sprintf( 'nbp-%d-%s', $post_id, sanitize_key( $context ) );
	$seed     = $post_id % 97;

	$grain = static function ( string $id, string $rgb, float $strength, string $freq ) use ( $seed ): string {
		[ $r, $g, $b ] = array_map( 'floatval', explode( ' ', $rgb ) );
		return sprintf(
			'<filter id="%1$s" x="0" y="0" width="100%%" height="100%%"><feTurbulence type="fractalNoise" baseFrequency="%6$s" numOctaves="3" seed="%2$d"/><feColorMatrix type="matrix" values="0 0 0 0 %3$.3f 0 0 0 0 %4$.3f 0 0 0 0 %5$.3f 0 0 0 %7$.2f -0.55"/></filter>',
			$id,
			$seed,
			$r,
			$g,
			$b,
			$freq,
			$strength
		);
	};

	switch ( $variant ) {
		case 'fluted':
			$label = __( 'Fluted walnut with honed stone top', 'northbridge' );
			$body  = '<defs>' . $grain( "$uid-g", '0.12 0.07 0.03', 1.5, '0.32 0.008' )
				. '<pattern id="' . $uid . '-f" width="14" height="300" patternUnits="userSpaceOnUse"><rect width="3" height="300" fill="#fff" opacity=".12"/><rect x="10" width="4" height="300" fill="#000" opacity=".3"/></pattern></defs>'
				. '<rect width="400" height="300" fill="#6A4223"/><rect width="400" height="300" filter="url(#' . $uid . '-g)"/>'
				. '<rect width="400" height="300" fill="url(#' . $uid . '-f)"/>'
				. '<rect width="400" height="58" fill="#E7E1D5"/><path d="M0 22C70 12 150 40 240 24S350 14 400 30M0 44C90 38 170 50 260 40S360 36 400 46" stroke="#9A9286" stroke-width=".8" fill="none"/>'
				. '<rect y="58" width="400" height="7" fill="#000" opacity=".28"/>';
			break;

		case 'slat':
			$label = __( 'Rift white oak slat wall', 'northbridge' );
			$body  = '<defs>' . $grain( "$uid-g", '0.30 0.18 0.08', 1.4, '0.4 0.01' )
				. '<pattern id="' . $uid . '-s" width="26" height="300" patternUnits="userSpaceOnUse"><rect width="2" height="300" fill="#fff" opacity=".18"/><rect x="20" width="6" height="300" fill="#231B15"/></pattern></defs>'
				. '<rect width="400" height="300" fill="#C59D6C"/><rect width="400" height="300" filter="url(#' . $uid . '-g)"/>'
				. '<rect width="400" height="300" fill="url(#' . $uid . '-s)"/>'
				. '<rect y="252" width="400" height="48" fill="#1E1A17"/><rect y="252" width="400" height="1.5" fill="#B7864F"/>';
			break;

		case 'panel':
			$label = __( 'Ebonized ash panelling with bronze reveals', 'northbridge' );
			$cells = '';
			foreach ( array( 0, 1, 2 ) as $col ) {
				foreach ( array( 0, 1 ) as $row ) {
					$x      = 24 + $col * 122;
					$y      = 24 + $row * 130;
					$cells .= sprintf( '<rect x="%1$d" y="%2$d" width="108" height="118" fill="none" stroke="#9B6A3A" stroke-width="1.4"/><rect x="%3$d" y="%4$d" width="88" height="98" fill="#fff" fill-opacity=".03" stroke="#fff" stroke-opacity=".09"/>', $x, $y, $x + 10, $y + 10 );
				}
			}
			$body = '<defs>' . $grain( "$uid-g", '0.85 0.80 0.72', 0.9, '0.5 0.012' ) . '</defs>'
				. '<rect width="400" height="300" fill="#24201D"/><rect width="400" height="300" filter="url(#' . $uid . '-g)" opacity=".35"/>' . $cells;
			break;

		case 'casework':
			$label = __( 'Casework elevation with walnut open shelving', 'northbridge' );
			$doors = '';
			foreach ( array( 0, 1, 2, 3 ) as $i ) {
				$x      = 60 + $i * 70;
				$doors .= sprintf( '<rect x="%1$d" y="158" width="70" height="88" fill="none" stroke="#181715"/><line x1="%2$d" y1="170" x2="%2$d" y2="196" stroke="#181715" stroke-width="2"/>', $x, 0 === $i % 2 ? $x + 62 : $x + 8 );
			}
			$body = '<rect width="400" height="300" fill="#EAE4D8"/>'
				. '<rect x="60" y="40" width="280" height="90" fill="#8B5A2B"/><line x1="60" y1="70" x2="340" y2="70" stroke="#EAE4D8" stroke-width="3"/><line x1="60" y1="100" x2="340" y2="100" stroke="#EAE4D8" stroke-width="3"/>'
				. '<rect x="60" y="40" width="280" height="90" fill="none" stroke="#181715"/>'
				. '<rect x="54" y="148" width="292" height="10" fill="#181715"/>' . $doors
				. '<rect x="66" y="246" width="268" height="10" fill="#181715" opacity=".85"/><line x1="30" y1="256" x2="370" y2="256" stroke="#181715"/>'
				. '<g stroke="#181715" stroke-width=".8"><line x1="60" y1="276" x2="340" y2="276"/><line x1="56" y1="280" x2="64" y2="272"/><line x1="336" y1="280" x2="344" y2="272"/></g>'
				. '<text x="200" y="272" text-anchor="middle" font-family="IBM Plex Mono, monospace" font-size="9" fill="#181715">10\'-0"</text>';
			break;

		case 'terrazzo':
			$label = __( 'Terrazzo plinth with clear maple casework', 'northbridge' );
			mt_srand( $post_id );
			$chips  = '';
			$colors = array( '#181715', '#8B5A2B', '#9C958A', '#C79563', '#55514A' );
			for ( $i = 0; $i < 170; $i++ ) {
				$x      = mt_rand( 0, 400 );
				$y      = mt_rand( 150, 300 );
				$r      = mt_rand( 10, 42 ) / 10;
				$chips .= sprintf( '<ellipse cx="%1$d" cy="%2$d" rx="%3$.1f" ry="%4$.1f" transform="rotate(%5$d %1$d %2$d)" fill="%6$s"/>', $x, $y, $r, $r * 0.62, mt_rand( 0, 180 ), $colors[ $i % count( $colors ) ] );
			}
			mt_srand();
			$body = '<defs>' . $grain( "$uid-g", '0.35 0.25 0.12', 1.1, '0.3 0.01' ) . '</defs>'
				. '<rect width="400" height="300" fill="#E9E1D2"/>'
				. '<rect x="70" y="36" width="260" height="114" fill="#DDC193"/><rect x="70" y="36" width="260" height="114" filter="url(#' . $uid . '-g)"/>'
				. '<line x1="70" y1="93" x2="330" y2="93" stroke="#181715" stroke-opacity=".35"/><rect x="70" y="36" width="260" height="114" fill="none" stroke="#181715" stroke-opacity=".5"/>'
				. '<rect y="150" width="400" height="150" fill="#E2DACB"/>' . $chips
				. '<rect y="150" width="400" height="2" fill="#181715" opacity=".25"/>';
			break;

		default: // Arc.
			$label = __( 'Coopered white oak reception arc', 'northbridge' );
			$lines = '';
			for ( $i = 0; $i < 11; $i++ ) {
				$lines .= sprintf( '<path d="M-20 %1$d Q200 %2$d 420 %1$d" fill="none" stroke="#3C2410" stroke-opacity=".32"/>', 118 + $i * 12, 52 + $i * 12 );
			}
			$body = '<defs>' . $grain( "$uid-g", '0.25 0.15 0.06', 1.2, '0.006 0.3' ) . '</defs>'
				. '<rect width="400" height="300" fill="#D6B98C"/><rect width="400" height="300" filter="url(#' . $uid . '-g)"/>' . $lines
				. '<rect y="236" width="400" height="64" fill="#1C1917"/><path d="M-20 236 Q200 170 420 236" fill="none" stroke="#F4F1EA" stroke-width="1.5" stroke-opacity=".7"/>';
	}

	return sprintf(
		'<svg class="nb-plate nb-plate--%1$s" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice" role="img" aria-label="%2$s" focusable="false">%3$s</svg>',
		esc_attr( $variant ),
		esc_attr( $label ),
		$body
	);
}

/**
 * Pick a plate study from the project's lead material, falling back to a
 * stable per-ID choice so every project always gets an image.
 *
 * @param int $post_id Post ID.
 */
function northbridge_plate_variant( int $post_id ): string {
	$lead = strtolower( northbridge_materials( $post_id )[0] ?? '' );
	$map  = array(
		'terrazzo'    => 'terrazzo',
		'fluted'      => 'fluted',
		'walnut'      => 'fluted',
		'cooper'      => 'arc',
		'ebonized'    => 'panel',
		'slat'        => 'slat',
		'quartersawn' => 'casework',
		'maple'       => 'casework',
		'pine'        => 'slat',
		'oak'         => 'arc',
	);
	foreach ( $map as $needle => $variant ) {
		if ( str_contains( $lead, $needle ) ) {
			return $variant;
		}
	}
	$fallback = array( 'fluted', 'slat', 'panel', 'casework', 'arc', 'terrazzo' );
	return $fallback[ $post_id % count( $fallback ) ];
}

/**
 * Figure markup: real photograph if set, otherwise the vector plate.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Registered image size.
 * @param string $context Unique context key.
 */
function northbridge_project_media( int $post_id, string $size = 'nb-card', string $context = 'card' ): string {
	if ( has_post_thumbnail( $post_id ) ) {
		return (string) get_the_post_thumbnail(
			$post_id,
			$size,
			array(
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);
	}
	return northbridge_plate( $post_id, $context );
}

add_action( 'wp_head', 'northbridge_favicon', 4 );

/**
 * Inline SVG favicon until a Site Icon is set in the Customizer.
 */
function northbridge_favicon(): void {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><rect width="32" height="32" fill="#181715"/><path d="M9 24V8h2.4l9 11.6V8H23v16h-2.4l-9-11.6V24z" fill="#F4F1EA"/><rect y="28" width="32" height="4" fill="#8B5A2B"/></svg>';
	printf( "<link rel=\"icon\" href=\"data:image/svg+xml,%s\">\n", rawurlencode( $svg ) );
}
