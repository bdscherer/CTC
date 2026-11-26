/* global wp, jQuery, ctcCustomizer */
( function ( api, $ ) {
	'use strict';

	var i18n = window.ctcCustomizer || {};

	/**
	 * Repeater control: JSON array of rows.
	 */
	api.controlConstructor.ctc_repeater = api.Control.extend( {
		ready: function () {
			var control = this;
			control.$wrap = control.container.find( '.ctc-repeater' );
			control.$rows = control.$wrap.find( '.ctc-repeater__rows' );
			control.$add = control.$wrap.find( '.ctc-repeater__add' ).text( i18n.add );
			control.rows = control.parse( control.setting.get() );

			control.render();

			control.$add.on( 'click', function () {
				if ( control.params.max && control.rows.length >= control.params.max ) {
					return;
				}
				control.rows.push( {} );
				control.render( control.rows.length - 1 );
				control.save();
			} );
		},

		parse: function ( value ) {
			try {
				var rows = typeof value === 'string' ? JSON.parse( value || '[]' ) : value;
				return Array.isArray( rows ) ? rows : [];
			} catch ( e ) {
				return [];
			}
		},

		save: function () {
			this.setting.set( JSON.stringify( this.rows ) );
			this.$add.prop( 'disabled', !! ( this.params.max && this.rows.length >= this.params.max ) );
		},

		rowTitle: function ( row ) {
			var title = '';
			this.params.fields.some( function ( f ) {
				if ( ( f.type === 'text' || f.type === 'url' ) && row[ f.key ] ) {
					title = row[ f.key ];
					return true;
				}
				return false;
			} );
			return title || i18n.untitled;
		},

		render: function ( openIndex ) {
			var control = this;
			control.$rows.empty();

			control.rows.forEach( function ( row, index ) {
				var $li = $( '<li class="ctc-repeater__row"></li>' );
				var $head = $( '<div class="ctc-repeater__head"></div>' );
				var $toggle = $( '<button type="button" class="ctc-repeater__toggle" aria-expanded="false"></button>' ).text( control.rowTitle( row ) );
				var $body = $( '<div class="ctc-repeater__body" hidden></div>' );

				$head.append( $toggle );
				$li.append( $head, $body );

				$toggle.on( 'click', function () {
					var open = $body.prop( 'hidden' );
					$body.prop( 'hidden', ! open );
					$toggle.attr( 'aria-expanded', open ? 'true' : 'false' );
				} );

				control.params.fields.forEach( function ( field ) {
					$body.append( control.fieldUI( field, row, function () {
						$toggle.text( control.rowTitle( row ) );
						control.save();
					} ) );
				} );

				var $actions = $( '<div class="ctc-repeater__actions"></div>' );
				var $up = $( '<button type="button" class="button-link"></button>' ).text( i18n.moveUp );
				var $down = $( '<button type="button" class="button-link"></button>' ).text( i18n.moveDown );
				var $remove = $( '<button type="button" class="button-link button-link-delete"></button>' ).text( i18n.remove );

				$up.prop( 'disabled', index === 0 ).on( 'click', function () {
					control.rows.splice( index - 1, 0, control.rows.splice( index, 1 )[ 0 ] );
					control.render( index - 1 );
					control.save();
				} );
				$down.prop( 'disabled', index === control.rows.length - 1 ).on( 'click', function () {
					control.rows.splice( index + 1, 0, control.rows.splice( index, 1 )[ 0 ] );
					control.render( index + 1 );
					control.save();
				} );
				$remove.on( 'click', function () {
					control.rows.splice( index, 1 );
					control.render();
					control.save();
				} );

				$actions.append( $up, ' | ', $down, ' | ', $remove );
				$body.append( $actions );

				if ( index === openIndex ) {
					$body.prop( 'hidden', false );
					$toggle.attr( 'aria-expanded', 'true' );
				}

				control.$rows.append( $li );
			} );

			control.$add.prop( 'disabled', !! ( control.params.max && control.rows.length >= control.params.max ) );
		},

		fieldUI: function ( field, row, onChange ) {
			var id = 'ctc-' + this.id + '-' + field.key + '-' + Math.random().toString( 36 ).slice( 2, 8 );
			var $wrap = $( '<p class="ctc-repeater__field"></p>' );
			var $label = $( '<label></label>' ).attr( 'for', id ).text( field.label );
			var value = row[ field.key ];
			var $input;

			switch ( field.type ) {
				case 'textarea':
				case 'html':
					$input = $( '<textarea rows="3" class="widefat"></textarea>' ).val( value || '' );
					break;
				case 'select':
					$input = $( '<select class="widefat"></select>' );
					$.each( field.choices || {}, function ( key, label ) {
						$input.append( $( '<option></option>' ).attr( 'value', key ).text( label ) );
					} );
					if ( value ) {
						$input.val( value );
					} else {
						row[ field.key ] = $input.val();
					}
					break;
				case 'checkbox':
					$input = $( '<input type="checkbox" />' ).prop( 'checked', !! value );
					$wrap.addClass( 'ctc-repeater__field--checkbox' );
					$input.attr( 'id', id ).on( 'change', function () {
						row[ field.key ] = $input.is( ':checked' );
						onChange();
					} );
					return $wrap.append( $input, ' ', $label );
				case 'image':
					return this.imageUI( field, row, onChange, $wrap, $label );
				default:
					$input = $( '<input type="text" class="widefat" />' ).val( value || '' );
					if ( field.type === 'url' ) {
						$input.attr( 'placeholder', 'https://' );
					}
			}

			$input.attr( 'id', id ).on( 'input change', function () {
				row[ field.key ] = $input.val();
				onChange();
			} );

			return $wrap.append( $label, $input );
		},

		imageUI: function ( field, row, onChange, $wrap, $label ) {
			var $preview = $( '<span class="ctc-repeater__thumb"></span>' );
			var $select = $( '<button type="button" class="button"></button>' );
			var $remove = $( '<button type="button" class="button-link button-link-delete"></button>' ).text( i18n.remove );
			var frame;

			function refresh() {
				var id = parseInt( row[ field.key ], 10 );
				$preview.empty();
				$select.text( id ? i18n.changeImage : i18n.selectImage );
				$remove.toggle( !! id );
				if ( id ) {
					var att = wp.media.attachment( id );
					att.fetch().then( function () {
						var sizes = att.get( 'sizes' ) || {};
						var url = ( sizes.thumbnail || sizes.medium || {} ).url || att.get( 'url' );
						$preview.html( $( '<img alt="" />' ).attr( 'src', url ) );
					} );
				}
			}

			$select.on( 'click', function () {
				if ( ! frame ) {
					frame = wp.media( {
						title: field.label,
						button: { text: i18n.useImage },
						library: { type: 'image' },
						multiple: false
					} );
					frame.on( 'select', function () {
						row[ field.key ] = frame.state().get( 'selection' ).first().get( 'id' );
						refresh();
						onChange();
					} );
				}
				frame.open();
			} );

			$remove.on( 'click', function () {
				row[ field.key ] = 0;
				refresh();
				onChange();
			} );

			refresh();
			$wrap.addClass( 'ctc-repeater__field--image' );
			return $wrap.append( $label, $( '<span class="ctc-repeater__image"></span>' ).append( $preview, $select, ' ', $remove ) );
		}
	} );

	/**
	 * Sortable section order.
	 */
	api.controlConstructor.ctc_sortable = api.Control.extend( {
		ready: function () {
			var control = this;
			var $list = control.container.find( '.ctc-sortable' );
			var $input = control.container.find( '.ctc-sortable__value' );

			$list.sortable( {
				axis: 'y',
				handle: '.dashicons-menu',
				update: function () {
					var keys = $list.children( 'li' ).map( function () {
						return $( this ).data( 'key' );
					} ).get();
					$input.val( keys.join( ',' ) );
					control.setting.set( keys.join( ',' ) );
				}
			} );

			$list.on( 'click', '.ctc-sortable__edit', function () {
				var section = api.section( $( this ).data( 'section' ) );
				if ( section ) {
					section.focus();
				}
			} );
		}
	} );
}( wp.customize, jQuery ) );
