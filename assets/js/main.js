/**
 * Northbridge — site behaviour. Vanilla, ~2 KB, no dependencies.
 *  1. Mobile navigation drawer (aria-expanded, Escape, focus return).
 *  2. Condensed sticky header after scroll.
 *  3. Reveal-on-scroll via IntersectionObserver (skipped for reduced motion).
 */
( () => {
	'use strict';

	const root = document.documentElement;
	root.classList.add( 'nb-js' );

	/* 1. Drawer */
	const toggle = document.querySelector( '[data-nb-nav-toggle]' );
	const drawer = document.querySelector( '[data-nb-drawer]' );

	if ( toggle && drawer ) {
		const setOpen = ( open ) => {
			toggle.setAttribute( 'aria-expanded', String( open ) );
			drawer.hidden = ! open;
			root.classList.toggle( 'nb-drawer-open', open );
			if ( open ) {
				drawer.querySelector( 'a' )?.focus();
			}
		};

		toggle.addEventListener( 'click', () => setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' ) );

		drawer.addEventListener( 'click', ( event ) => {
			if ( event.target.closest( 'a' ) ) {
				setOpen( false );
			}
		} );

		document.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Escape' && toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
				setOpen( false );
				toggle.focus();
			}
		} );

		window.matchMedia( '(min-width: 961px)' ).addEventListener( 'change', ( mq ) => mq.matches && setOpen( false ) );
	}

	/* 2. Condensed header */
	const header = document.querySelector( '[data-nb-header]' );
	if ( header ) {
		let ticking = false;
		const update = () => {
			header.classList.toggle( 'is-condensed', window.scrollY > 120 );
			ticking = false;
		};
		window.addEventListener( 'scroll', () => {
			if ( ! ticking ) {
				window.requestAnimationFrame( update );
				ticking = true;
			}
		}, { passive: true } );
		update();
	}

	/* 3. Reveal */
	const items = document.querySelectorAll( '[data-nb-reveal]' );
	const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	if ( ! ( 'IntersectionObserver' in window ) || reduce ) {
		items.forEach( ( el ) => el.classList.add( 'is-revealed' ) );
		return;
	}

	const observer = new IntersectionObserver( ( entries ) => {
		entries.forEach( ( entry ) => {
			if ( entry.isIntersecting ) {
				entry.target.classList.add( 'is-revealed' );
				observer.unobserve( entry.target );
			}
		} );
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 } );

	items.forEach( ( el, i ) => {
		el.style.transitionDelay = `${ ( i % 4 ) * 70 }ms`;
		observer.observe( el );
	} );
} )();
