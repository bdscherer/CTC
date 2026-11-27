( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var be = wp.blockEditor;
	var c = wp.components;

	wp.blocks.registerBlockType( 'cornerstone/upcoming-events', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return el(
				'div',
				be.useBlockProps(),
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: __( 'Settings', 'cornerstone' ) },
						el( c.SelectControl, {
							label: __( 'Display', 'cornerstone' ),
							value: a.layout,
							options: [
								{ label: __( 'Rows (date · title · time)', 'cornerstone' ), value: 'list' },
								{ label: __( 'Facts (title · date)', 'cornerstone' ), value: 'facts' }
							],
							onChange: function ( v ) { set( { layout: v } ); }
						} ),
						el( c.RangeControl, {
							label: __( 'Number of events', 'cornerstone' ),
							value: a.count, min: 1, max: 50,
							onChange: function ( v ) { set( { count: v } ); }
						} ),
						el( c.ToggleControl, {
							label: __( 'Show past events instead', 'cornerstone' ),
							checked: a.past,
							onChange: function ( v ) { set( { past: v } ); }
						} ),
						el( c.TextControl, {
							label: __( 'Date format', 'cornerstone' ),
							help: __( 'PHP date format, e.g. D, M j or F j, Y', 'cornerstone' ),
							value: a.dateFormat,
							onChange: function ( v ) { set( { dateFormat: v } ); }
						} ),
						el( c.ToggleControl, {
							label: __( 'Show location', 'cornerstone' ),
							checked: a.showLocation,
							onChange: function ( v ) { set( { showLocation: v } ); }
						} ),
						el( c.ToggleControl, {
							label: __( 'Show time', 'cornerstone' ),
							checked: a.showTime,
							onChange: function ( v ) { set( { showTime: v } ); }
						} ),
						el( c.TextControl, {
							label: __( 'Message when there are no events', 'cornerstone' ),
							help: __( 'Leave empty to show nothing.', 'cornerstone' ),
							value: a.emptyText,
							onChange: function ( v ) { set( { emptyText: v } ); }
						} )
					)
				),
				el( wp.serverSideRender, {
					block: 'cornerstone/upcoming-events',
					attributes: a,
					EmptyResponsePlaceholder: function () {
						return el( c.Placeholder, {
							icon: 'calendar-alt',
							label: __( 'Upcoming Events', 'cornerstone' ),
							instructions: __( 'No events to show yet. Add events under Events in the admin menu.', 'cornerstone' )
						} );
					}
				} )
			);
		},
		save: function () { return null; }
	} );
}( window.wp ) );
