( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var be = wp.blockEditor;
	var c = wp.components;

	function text( a, set, key, label, help ) {
		return el( c.TextControl, {
			label: label,
			help: help,
			value: a[ key ],
			onChange: function ( v ) { var o = {}; o[ key ] = v; set( o ); }
		} );
	}

	wp.blocks.registerBlockType( 'cornerstone/contact-form', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			var blank = __( 'Leave empty for the default.', 'cornerstone' );
			return el(
				'div',
				be.useBlockProps(),
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Delivery', 'cornerstone' ) },
						text( a, set, 'recipient', __( 'Send messages to (email)', 'cornerstone' ), __( 'Leave empty to use the site admin email.', 'cornerstone' ) ),
						el( c.ToggleControl, {
							label: __( 'Include a phone field', 'cornerstone' ),
							checked: a.showPhone,
							onChange: function ( v ) { set( { showPhone: v } ); }
						} )
					),
					el(
						c.PanelBody,
						{ title: __( 'Labels & messages', 'cornerstone' ), initialOpen: false },
						text( a, set, 'nameLabel', __( 'Name label', 'cornerstone' ), blank ),
						text( a, set, 'emailLabel', __( 'Email label', 'cornerstone' ), blank ),
						text( a, set, 'phoneLabel', __( 'Phone label', 'cornerstone' ), blank ),
						text( a, set, 'messageLabel', __( 'Message label', 'cornerstone' ), blank ),
						text( a, set, 'buttonLabel', __( 'Button text', 'cornerstone' ), blank ),
						text( a, set, 'note', __( 'Small note under the button', 'cornerstone' ) ),
						text( a, set, 'successText', __( 'Message after sending', 'cornerstone' ), blank ),
						text( a, set, 'errorText', __( 'Message when fields are missing', 'cornerstone' ), blank )
					)
				),
				el( 'div', { style: { pointerEvents: 'none' } }, el( wp.serverSideRender, { block: 'cornerstone/contact-form', attributes: a } ) )
			);
		},
		save: function () { return null; }
	} );
}( window.wp ) );
