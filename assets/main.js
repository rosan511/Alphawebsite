/**
 * Alpha Theme: front-end behaviour.
 * No dependencies. Loaded with "defer".
 *
 * 1. JS flag      2. Sticky header shadow
 * 3. Mobile menu  4. Dropdowns (touch + keyboard)
 * 5. Reveal-on-scroll animations
 */
( function () {
	'use strict';

	var body = document.body;
	body.classList.remove( 'no-js' );
	body.classList.add( 'js' );

	// 2. Header shadow once the page scrolls.
	var header = document.getElementById( 'site-header' );
	if ( header ) {
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	// 3. Mobile menu.
	var toggle = document.querySelector( '.nav-toggle' );
	var nav = document.getElementById( 'primary-nav' );
	if ( toggle && nav ) {
		var setOpen = function ( open ) {
			body.classList.toggle( 'nav-open', open );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		};
		toggle.addEventListener( 'click', function () {
			setOpen( ! body.classList.contains( 'nav-open' ) );
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && body.classList.contains( 'nav-open' ) ) {
				setOpen( false );
				toggle.focus();
			}
		} );
		nav.addEventListener( 'click', function ( e ) {
			var link = e.target.closest( 'a' );
			if ( link && link.getAttribute( 'href' ).indexOf( '#' ) !== -1 && ! link.hasAttribute( 'aria-haspopup' ) ) {
				setOpen( false );
			}
		} );
	}

	// 4. Dropdowns: first tap/Enter on a parent opens its submenu on touch and small screens.
	var parents = document.querySelectorAll( '.primary-nav .menu-item-has-children > a' );
	var isSmall = function () { return window.matchMedia( '(max-width: 1180px)' ).matches; };
	var isTouch = window.matchMedia( '(hover: none)' ).matches;
	Array.prototype.forEach.call( parents, function ( link ) {
		var item = link.parentNode;
		link.addEventListener( 'click', function ( e ) {
			if ( ( isSmall() || isTouch ) && ! item.classList.contains( 'is-open' ) ) {
				e.preventDefault();
				item.classList.add( 'is-open' );
				link.setAttribute( 'aria-expanded', 'true' );
			}
		} );
		item.addEventListener( 'focusout', function ( e ) {
			if ( ! item.contains( e.relatedTarget ) ) {
				item.classList.remove( 'is-open' );
				link.setAttribute( 'aria-expanded', 'false' );
			}
		} );
		item.addEventListener( 'mouseenter', function () { link.setAttribute( 'aria-expanded', 'true' ); } );
		item.addEventListener( 'mouseleave', function () { link.setAttribute( 'aria-expanded', 'false' ); } );
	} );

	// 6. Service pages: highlight the current section in "On this page".
	var tocLinks = document.querySelectorAll( '.doc__toc a[href^="#"]' );
	if ( tocLinks.length && 'IntersectionObserver' in window ) {
		var byId = {};
		Array.prototype.forEach.call( tocLinks, function ( a ) { byId[ a.getAttribute( 'href' ).slice( 1 ) ] = a; } );
		var tocObserver = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting && byId[ entry.target.id ] ) {
					Array.prototype.forEach.call( tocLinks, function ( a ) { a.classList.remove( 'is-active' ); } );
					byId[ entry.target.id ].classList.add( 'is-active' );
				}
			} );
		}, { rootMargin: '-30% 0px -60% 0px' } );
		Object.keys( byId ).forEach( function ( id ) {
			var el = document.getElementById( id );
			if ( el ) { tocObserver.observe( el ); }
		} );
	}

	// 4b. Floating WhatsApp / Viber button: opens a small menu with both apps.
	// Popup notice: once per visit (or every load), closes with X, Skip, Esc or a click outside.
	var popup = document.querySelector( '[data-popup]' );
	if ( popup ) {
		var pKey = popup.getAttribute( 'data-key' );
		var every = popup.getAttribute( 'data-every' ) === '1';
		var d = new Date();
		var today = d.getFullYear() + '-' + ( '0' + ( d.getMonth() + 1 ) ).slice( -2 ) + '-' + ( '0' + d.getDate() ).slice( -2 );
		var pStart = popup.getAttribute( 'data-start' );
		var pEnd = popup.getAttribute( 'data-end' );
		var seen = false;
		try { seen = ! every && window.sessionStorage.getItem( pKey ) === '1'; } catch ( e ) {}
		var inDates = ( ! pStart || today >= pStart ) && ( ! pEnd || today <= pEnd );
		var goLink = popup.querySelector( '[data-popup-go]' );
		if ( goLink && goLink.pathname === window.location.pathname ) { inDates = false; } // Already on the page it points to.
		var lastFocus = null;
		var closePopup = function () {
			popup.classList.remove( 'is-open' );
			document.body.classList.remove( 'has-popup' );
			try { window.sessionStorage.setItem( pKey, '1' ); } catch ( e ) {}
			window.setTimeout( function () { popup.hidden = true; }, 250 );
			if ( lastFocus && lastFocus.focus ) { lastFocus.focus(); }
		};
		if ( ! seen && inDates ) {
			( function () {
				lastFocus = document.activeElement;
				popup.hidden = false;
				document.body.classList.add( 'has-popup' );
				window.requestAnimationFrame( function () {
					popup.classList.add( 'is-open' );
					popup.querySelector( '.popup__panel' ).focus();
				} );
			}() );
		}
		popup.querySelectorAll( '[data-popup-close]' ).forEach( function ( el ) { el.addEventListener( 'click', closePopup ); } );
		var go = popup.querySelector( '[data-popup-go]' );
		if ( go ) { go.addEventListener( 'click', function () { try { window.sessionStorage.setItem( pKey, '1' ); } catch ( e ) {} } ); }
		document.addEventListener( 'keydown', function ( e ) {
			if ( popup.hidden ) { return; }
			if ( e.key === 'Escape' ) { closePopup(); return; }
			if ( e.key === 'Tab' ) {
				var f = popup.querySelectorAll( 'a[href], button' );
				if ( ! f.length ) { return; }
				if ( e.shiftKey && document.activeElement === f[0] ) { e.preventDefault(); f[ f.length - 1 ].focus(); }
				else if ( ! e.shiftKey && document.activeElement === f[ f.length - 1 ] ) { e.preventDefault(); f[0].focus(); }
			}
		} );
	}

	var chat = document.querySelector( '[data-chat-float]' );
	if ( chat ) {
		var chatBtn = chat.querySelector( '.chat-float__toggle' );
		var chatMenu = chat.querySelector( '.chat-float__menu' );
		var setChat = function ( open ) {
			chatMenu.hidden = ! open;
			chatBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			chat.classList.toggle( 'is-open', open );
		};
		chatBtn.addEventListener( 'click', function () { setChat( chatMenu.hidden ); } );
		document.addEventListener( 'keydown', function ( e ) { if ( 'Escape' === e.key ) { setChat( false ); } } );
		document.addEventListener( 'click', function ( e ) { if ( ! chat.contains( e.target ) ) { setChat( false ); } } );
	}

	// 5. Reveal sections as they enter the viewport.
	var reveals = document.querySelectorAll( '.reveal' );
	if ( ! ( 'IntersectionObserver' in window ) || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		Array.prototype.forEach.call( reveals, function ( el ) { el.classList.add( 'is-visible' ); } );
		return;
	}
	var revealObserver = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			if ( entry.isIntersecting ) {
				entry.target.classList.add( 'is-visible' );
				revealObserver.unobserve( entry.target );
			}
		} );
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 } );
	Array.prototype.forEach.call( reveals, function ( el ) { revealObserver.observe( el ); } );
} )();
