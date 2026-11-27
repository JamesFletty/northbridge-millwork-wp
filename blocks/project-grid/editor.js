/**
 * Editor UI for northbridge/project-grid. Written against core's wp.* globals
 * so the theme ships without a build step. Output is rendered by PHP via
 * ServerSideRender, so what editors see is exactly what visitors get.
 */
( function ( wp ) {
	const { registerBlockType } = wp.blocks;
	const { createElement: el, Fragment } = wp.element;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, RangeControl, TextControl, ToggleControl } = wp.components;
	const { __ } = wp.i18n;
	const ServerSideRender = wp.serverSideRender;

	registerBlockType( 'northbridge/project-grid', {
		edit( { attributes, setAttributes } ) {
			const blockProps = useBlockProps();
			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Grid settings', 'northbridge' ) },
						el( RangeControl, {
							label: __( 'Number of projects', 'northbridge' ),
							min: 1,
							max: 24,
							value: attributes.count,
							onChange: ( count ) => setAttributes( { count } ),
						} ),
						el( TextControl, {
							label: __( 'Limit to sector (slug)', 'northbridge' ),
							help: __( 'Leave empty to show every sector.', 'northbridge' ),
							value: attributes.sector,
							onChange: ( sector ) => setAttributes( { sector } ),
						} ),
						el( ToggleControl, {
							label: __( 'Show sector filter', 'northbridge' ),
							checked: attributes.showFilter,
							onChange: ( showFilter ) => setAttributes( { showFilter } ),
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, { block: 'northbridge/project-grid', attributes } )
				)
			);
		},
		save: () => null,
	} );
} )( window.wp );
