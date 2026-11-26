/**
 * Cornerstone front-end behaviour: mobile menu, sticky header state,
 * dismissible announcement. No dependencies.
 */
( function () {
	'use strict';

	var header = document.getElementById( 'site-header' );
	var toggle = header ? header.querySelector( '.menu-toggle' ) : null;

	// Mobile menu.
	if ( toggle ) {
		var label = toggle.querySelector( '.menu-toggle__label' );
		var setOpen = function ( open ) {
			header.classList.toggle( 'is-open', open );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			if ( label ) {
				label.textContent = open ? label.getAttribute( 'data-close' ) : label.getAttribute( 'data-open' );
			}
		};
		toggle.addEventListener( 'click', function () {
			setOpen( ! header.classList.contains( 'is-open' ) );
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && header.classList.contains( 'is-open' ) ) {
				setOpen( false );
				toggle.focus();
			}
		} );
		header.querySelectorAll( '.site-nav a[href*="#"]' ).forEach( function ( link ) {
			link.addEventListener( 'click', function () {
				setOpen( false );
			} );
		} );
	}

	var bar = document.querySelector( '.ctc-announcement' );
	var setAnnounceHeight = function () {
		var h = bar && ! bar.hidden ? bar.offsetHeight : 0;
		document.documentElement.style.setProperty( '--ctc-announce-h', h + 'px' );
	};

	// Header shadow / solid background after scrolling.
	if ( header ) {
		var threshold = function () {
			return ( bar && ! bar.hidden ? bar.offsetHeight : 0 ) + 24;
		};
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > threshold() );
		};
		window.addEventListener( 'resize', setAnnounceHeight );
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	// Announcement dismissal (remembered per message).
	if ( bar ) {
		var key = 'ctcAnnouncement:' + bar.getAttribute( 'data-id' );
		try {
			if ( window.localStorage.getItem( key ) ) {
				bar.hidden = true;
			}
		} catch ( e ) {}
		setAnnounceHeight();
		var close = bar.querySelector( '.ctc-announcement__close' );
		if ( close ) {
			close.addEventListener( 'click', function () {
				bar.hidden = true;
				setAnnounceHeight();
				try {
					window.localStorage.setItem( key, '1' );
				} catch ( e ) {}
			} );
		}
	}
}() );
