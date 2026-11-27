/**
 * Northbridge — sector filter for the project grid block and the work index.
 * Works on server-rendered markup (progressive enhancement), keeps the
 * choice in ?sector= so filtered views are shareable, and announces the
 * result count to screen readers.
 */
( () => {
	'use strict';

	document.querySelectorAll( '[data-nb-filter-root]' ).forEach( ( root ) => {
		const buttons = Array.from( root.querySelectorAll( '[data-nb-filter]' ) );
		const items = Array.from( root.querySelectorAll( '[data-sectors]' ) );
		const status = root.querySelector( '[data-nb-filter-status]' );
		const list = root.querySelector( '.nb-project-grid__list' );

		if ( ! buttons.length ) {
			return;
		}

		list?.setAttribute( 'data-layout', 'stagger' );

		const apply = ( slug, updateUrl ) => {
			let shown = 0;

			items.forEach( ( item ) => {
				const match = slug === 'all' || item.dataset.sectors.split( ' ' ).includes( slug );
				item.hidden = ! match;
				if ( match ) {
					shown++;
					item.classList.add( 'is-revealed' );
				}
			} );

			buttons.forEach( ( btn ) => btn.setAttribute( 'aria-pressed', String( btn.dataset.nbFilter === slug ) ) );

			if ( status ) {
				const label = buttons.find( ( btn ) => btn.dataset.nbFilter === slug )?.firstChild?.textContent.trim() ?? '';
				status.textContent = `${ shown } ${ shown === 1 ? 'project' : 'projects' }${ slug === 'all' ? '' : ` in ${ label }` }`;
			}

			if ( updateUrl ) {
				const url = new URL( window.location.href );
				if ( slug === 'all' ) {
					url.searchParams.delete( 'sector' );
				} else {
					url.searchParams.set( 'sector', slug );
				}
				window.history.replaceState( null, '', url );
			}
		};

		buttons.forEach( ( btn ) => btn.addEventListener( 'click', () => apply( btn.dataset.nbFilter, true ) ) );

		const initial = new URLSearchParams( window.location.search ).get( 'sector' );
		if ( initial && buttons.some( ( btn ) => btn.dataset.nbFilter === initial ) ) {
			apply( initial, false );
		}
	} );
} )();
