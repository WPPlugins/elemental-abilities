( function ( blocks, blockEditor, components, element, i18n ) {
	const { registerBlockType } = blocks;
	const { useBlockProps, RichText, InspectorControls } = blockEditor;
	const { PanelBody, SelectControl, Button } = components;
	const { createElement: el, Fragment } = element;
	const { __ } = i18n;

	const ACCENTS = [
		{ label: __( 'Amber', 'elemental-mcp' ), value: 'amber' },
		{ label: __( 'Indigo', 'elemental-mcp' ), value: 'indigo' },
		{ label: __( 'Mint', 'elemental-mcp' ), value: 'mint' },
	];

	const DEFAULT_ITEMS = [
		{
			quote: 'Activated the theme and had a full agency homepage in minutes. The marquee alone is worth it.',
			name: 'Andy',
			role: 'Community lead',
			accent: 'amber',
		},
		{
			quote: 'Presets swap the whole vibe. Customizer manifest beats plugin soup every time.',
			name: 'Damo',
			role: 'FutureVision Labs',
			accent: 'indigo',
		},
		{
			quote: 'Finally a starter theme that respects wide AND boxed layouts. Chief approved.',
			name: 'Kersey',
			role: 'Co-organiser',
			accent: 'mint',
		},
	];

	function normalizeItems( items ) {
		if ( ! Array.isArray( items ) || ! items.length ) {
			return DEFAULT_ITEMS.slice();
		}

		return items.map( function ( item, index ) {
			const fallback = DEFAULT_ITEMS[ index ] || DEFAULT_ITEMS[ 0 ];

			return {
				quote: item && item.quote ? item.quote : fallback.quote,
				name: item && item.name ? item.name : fallback.name,
				role: item && item.role ? item.role : fallback.role,
				accent: item && item.accent ? item.accent : fallback.accent,
			};
		} );
	}

	registerBlockType( 'elemental-mcp/testimonials', {
		edit: function ( props ) {
			const { attributes, setAttributes } = props;
			const heading = attributes.heading || '';
			const items = normalizeItems( attributes.items );
			const blockProps = useBlockProps( {
				className: 'elemental-testimonials elemental-section',
				style: { paddingTop: '4rem', paddingBottom: '4rem' },
			} );

			function updateItem( index, field, value ) {
				const next = items.slice();
				next[ index ] = Object.assign( {}, next[ index ], { [ field ]: value } );
				setAttributes( { items: next } );
			}

			function addItem() {
				const next = items.slice();
				next.push( {
					quote: '',
					name: '',
					role: '',
					accent: 'amber',
				} );
				setAttributes( { items: next } );
			}

			function removeItem( index ) {
				const next = items.slice();
				next.splice( index, 1 );
				setAttributes( { items: next } );
			}

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					items.map( function ( item, index ) {
						return el(
							PanelBody,
							{
								key: 'testimonial-' + index,
								title: __( 'Testimonial', 'elemental-mcp' ) + ' ' + ( index + 1 ),
								initialOpen: 0 === index,
							},
							el( SelectControl, {
								label: __( 'Accent color', 'elemental-mcp' ),
								value: item.accent,
								options: ACCENTS,
								onChange: function ( value ) {
									updateItem( index, 'accent', value );
								},
							} ),
							items.length > 1
								? el(
										Button,
										{
											isDestructive: true,
											variant: 'secondary',
											onClick: function () {
												removeItem( index );
											},
										},
										__( 'Remove testimonial', 'elemental-mcp' )
								  )
								: null
						);
					} ),
					el(
						PanelBody,
						{ title: __( 'Testimonials', 'elemental-mcp' ), initialOpen: false },
						el(
							Button,
							{
								variant: 'secondary',
								onClick: addItem,
							},
							__( 'Add testimonial', 'elemental-mcp' )
						)
					)
				),
				el(
					'section',
					blockProps,
					el( RichText, {
						tagName: 'h2',
						className: 'elemental-testimonials__heading wp-block-heading has-text-align-center',
						value: heading,
						allowedFormats: [],
						placeholder: __( 'Section heading…', 'elemental-mcp' ),
						onChange: function ( value ) {
							setAttributes( { heading: value } );
						},
					} ),
					el(
						'div',
						{ className: 'elemental-testimonials__grid' },
						items.map( function ( item, index ) {
							return el(
								'article',
								{
									key: 'card-' + index,
									className:
										'elemental-quote-card elemental-testimonial-card elemental-testimonial-card--' +
										item.accent,
								},
								el( RichText, {
									tagName: 'p',
									className: 'elemental-testimonial-card__quote',
									value: item.quote,
									allowedFormats: [ 'core/italic' ],
									placeholder: __( 'Quote…', 'elemental-mcp' ),
									onChange: function ( value ) {
										updateItem( index, 'quote', value );
									},
								} ),
								el(
									'p',
									{ className: 'elemental-quote-author' },
									el( RichText, {
										tagName: 'strong',
										value: item.name,
										allowedFormats: [],
										placeholder: __( 'Name', 'elemental-mcp' ),
										onChange: function ( value ) {
											updateItem( index, 'name', value );
										},
									} ),
									item.name && item.role ? el( 'span', { 'aria-hidden': true }, ' · ' ) : null,
									el( RichText, {
										tagName: 'span',
										value: item.role,
										allowedFormats: [],
										placeholder: __( 'Title / org', 'elemental-mcp' ),
										onChange: function ( value ) {
											updateItem( index, 'role', value );
										},
									} )
								)
							);
						} )
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n );
