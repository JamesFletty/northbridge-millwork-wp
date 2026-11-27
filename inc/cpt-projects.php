<?php
/**
 * Projects: nb_project post type, nb_sector taxonomy, and native meta fields.
 *
 * No ACF. Fields are declared once in northbridge_project_fields() and that
 * single schema drives registration (REST + sanitizing), the meta box UI,
 * and saving.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'northbridge_register_projects' );

/**
 * Register the post type and taxonomy.
 */
function northbridge_register_projects(): void {
	register_post_type(
		'nb_project',
		array(
			'labels'        => array(
				'name'               => _x( 'Projects', 'post type general name', 'northbridge' ),
				'singular_name'      => _x( 'Project', 'post type singular name', 'northbridge' ),
				'add_new_item'       => __( 'Add new project', 'northbridge' ),
				'edit_item'          => __( 'Edit project', 'northbridge' ),
				'view_item'          => __( 'View project', 'northbridge' ),
				'all_items'          => __( 'All projects', 'northbridge' ),
				'search_items'       => __( 'Search projects', 'northbridge' ),
				'not_found'          => __( 'No projects found.', 'northbridge' ),
				'not_found_in_trash' => __( 'No projects found in Trash.', 'northbridge' ),
				'featured_image'     => __( 'Project photograph', 'northbridge' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'work',
			'rewrite'       => array(
				'slug'       => 'work',
				'with_front' => false,
			),
			'menu_position' => 20,
			'menu_icon'     => 'dashicons-hammer',
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes', 'custom-fields' ),
			'template'      => array(
				array( 'core/paragraph', array( 'placeholder' => __( 'The brief, the constraint, and how the shop solved it…', 'northbridge' ) ) ),
			),
		)
	);

	register_taxonomy(
		'nb_sector',
		array( 'nb_project' ),
		array(
			'labels'            => array(
				'name'          => _x( 'Sectors', 'taxonomy general name', 'northbridge' ),
				'singular_name' => _x( 'Sector', 'taxonomy singular name', 'northbridge' ),
				'all_items'     => __( 'All sectors', 'northbridge' ),
				'edit_item'     => __( 'Edit sector', 'northbridge' ),
				'add_new_item'  => __( 'Add new sector', 'northbridge' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => 'work/sector',
				'with_front' => false,
			),
		)
	);

	foreach ( northbridge_project_fields() as $key => $field ) {
		register_post_meta(
			'nb_project',
			$key,
			array(
				'type'              => 'integer' === $field['type'] ? 'integer' : 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => $field['sanitize'],
				'auth_callback'     => static fn(): bool => current_user_can( 'edit_posts' ),
			)
		);
	}
}

/**
 * Single source of truth for project meta.
 *
 * @return array<string, array{label: string, type: string, sanitize: callable, help?: string}>
 */
function northbridge_project_fields(): array {
	return array(
		'_nb_client'    => array(
			'label'    => __( 'Client', 'northbridge' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'_nb_location'  => array(
			'label'    => __( 'Location', 'northbridge' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'_nb_year'      => array(
			'label'    => __( 'Year completed', 'northbridge' ),
			'type'     => 'integer',
			'sanitize' => 'northbridge_sanitize_year',
		),
		'_nb_sqft'      => array(
			'label'    => __( 'Area (sq ft)', 'northbridge' ),
			'type'     => 'integer',
			'sanitize' => 'absint',
		),
		'_nb_materials' => array(
			'label'    => __( 'Materials', 'northbridge' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
			'help'     => __( 'One material per line, e.g. "Rift-sawn white oak".', 'northbridge' ),
		),
	);
}

/**
 * Clamp a year to a sane range; empty string clears the field.
 *
 * @param mixed $value Raw input.
 * @return int|string
 */
function northbridge_sanitize_year( $value ) {
	$year = absint( $value );
	$max  = (int) wp_date( 'Y' ) + 3;
	return ( $year >= 1900 && $year <= $max ) ? $year : '';
}

add_action( 'add_meta_boxes_nb_project', 'northbridge_add_project_meta_box' );

/**
 * Register the native meta box.
 */
function northbridge_add_project_meta_box(): void {
	add_meta_box(
		'northbridge-project-details',
		__( 'Project details', 'northbridge' ),
		'northbridge_render_project_meta_box',
		'nb_project',
		'side',
		'high'
	);
}

/**
 * Meta box markup.
 *
 * @param WP_Post $post Current post.
 */
function northbridge_render_project_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'northbridge_save_project', 'northbridge_project_nonce' );

	foreach ( northbridge_project_fields() as $key => $field ) {
		$id    = 'northbridge' . $key;
		$value = get_post_meta( $post->ID, $key, true );

		printf( '<p><label for="%1$s"><strong>%2$s</strong></label><br>', esc_attr( $id ), esc_html( $field['label'] ) );

		if ( 'textarea' === $field['type'] ) {
			printf( '<textarea class="widefat" rows="4" id="%1$s" name="%1$s">%2$s</textarea>', esc_attr( $id ), esc_textarea( (string) $value ) );
		} else {
			printf(
				'<input class="widefat" type="%1$s" id="%2$s" name="%2$s" value="%3$s"%4$s>',
				'integer' === $field['type'] ? 'number' : 'text',
				esc_attr( $id ),
				esc_attr( (string) $value ),
				'integer' === $field['type'] ? ' min="0" step="1" inputmode="numeric"' : ''
			);
		}

		if ( ! empty( $field['help'] ) ) {
			printf( '<span class="description">%s</span>', esc_html( $field['help'] ) );
		}
		echo '</p>';
	}
}

add_action( 'save_post_nb_project', 'northbridge_save_project_meta', 10, 2 );

/**
 * Persist meta box fields: nonce, autosave, revision and capability checks,
 * then sanitize every value through the field schema.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 */
function northbridge_save_project_meta( int $post_id, WP_Post $post ): void {
	$nonce = isset( $_POST['northbridge_project_nonce'] )
		? sanitize_text_field( wp_unslash( $_POST['northbridge_project_nonce'] ) )
		: '';

	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'northbridge_save_project' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( northbridge_project_fields() as $key => $field ) {
		$name = 'northbridge' . $key;
		if ( ! isset( $_POST[ $name ] ) ) {
			continue;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized by the field callback.
		$value = call_user_func( $field['sanitize'], wp_unslash( $_POST[ $name ] ) );

		if ( '' === $value || 0 === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}

add_action( 'pre_get_posts', 'northbridge_project_archive_query' );

/**
 * The work index lists everything in curated (menu_order) order.
 *
 * @param WP_Query $query Main query.
 */
function northbridge_project_archive_query( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'nb_project' ) || $query->is_tax( 'nb_sector' ) ) {
		$query->set( 'posts_per_page', 48 );
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
}

add_filter( 'manage_nb_project_posts_columns', 'northbridge_project_columns' );
add_action( 'manage_nb_project_posts_custom_column', 'northbridge_project_column_content', 10, 2 );

/**
 * Add Client and Year columns to the Projects list table.
 *
 * @param string[] $columns Columns.
 * @return string[]
 */
function northbridge_project_columns( array $columns ): array {
	$date = $columns['date'] ?? null;
	unset( $columns['date'] );
	$columns['nb_client'] = __( 'Client', 'northbridge' );
	$columns['nb_year']   = __( 'Year', 'northbridge' );
	if ( $date ) {
		$columns['date'] = $date;
	}
	return $columns;
}

/**
 * Render the custom list-table columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function northbridge_project_column_content( string $column, int $post_id ): void {
	if ( 'nb_client' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_nb_client', true ) );
	} elseif ( 'nb_year' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_nb_year', true ) );
	}
}
