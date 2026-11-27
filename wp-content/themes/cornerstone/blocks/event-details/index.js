( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var be = wp.blockEditor;
	var c = wp.components;

	function text( a, set, key, label ) {
		return el( c.TextControl, {
			label: label,
			value: a[ key ],
			onChange: function ( v ) { var o = {}; o[ key ] = v; set( o ); }
		} );
	}

	wp.blocks.registerBlockType( 'cornerstone/event-details', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			var ctx = props.context || {};
			return el(
				'div',
				be.useBlockProps(),
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Labels', 'cornerstone' ) },
						text( a, set, 'dateLabel', __( 'Date label', 'cornerstone' ) ),
						text( a, set, 'timeLabel', __( 'Time label', 'cornerstone' ) ),
						text( a, set, 'locationLabel', __( 'Location label', 'cornerstone' ) ),
						text( a, set, 'directionsLabel', __( 'Directions link text (empty = hidden)', 'cornerstone' ) ),
						text( a, set, 'dateFormat', __( 'Date format (PHP, empty = site setting)', 'cornerstone' ) )
					)
				),
				ctx.postId && ctx.postType === 'ctc_event'
					? el( wp.serverSideRender, { block: 'cornerstone/event-details', attributes: a, urlQueryArgs: { post_id: ctx.postId } } )
					: el( c.Placeholder, { icon: 'location', label: __( 'Event Details', 'cornerstone' ), instructions: __( 'Shows the date, time and location of the event being viewed.', 'cornerstone' ) } )
			);
		},
		save: function () { return null; }
	} );
}( window.wp ) );
