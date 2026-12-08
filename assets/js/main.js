/**
 * Fresh Consultant theme scripts.
 */
( function () {
	'use strict';

	/**
	 * Toggle a panel and keep aria-expanded in sync.
	 *
	 * @param {HTMLElement} button Trigger element.
	 * @param {HTMLElement} panel  Target panel.
	 */
	function bindToggle( button, panel ) {
		if ( ! button || ! panel ) {
			return;
		}

		button.addEventListener( 'click', function () {
			var expanded = button.getAttribute( 'aria-expanded' ) === 'true';
			button.setAttribute( 'aria-expanded', expanded ? 'false' : 'true' );
			panel.classList.toggle( 'hidden', expanded );
		} );
	}

	/**
	 * Accordion for curriculum groups.
	 */
	function initAccordion() {
		document.querySelectorAll( '[data-fc-accordion-trigger]' ).forEach( function ( trigger ) {
			trigger.addEventListener( 'click', function () {
				var expanded = trigger.getAttribute( 'aria-expanded' ) === 'true';
				var panel = document.getElementById( trigger.getAttribute( 'aria-controls' ) );
				var icon = trigger.querySelector( '.fc-accordion-icon' );

				trigger.setAttribute( 'aria-expanded', expanded ? 'false' : 'true' );

				if ( panel ) panel.hidden = expanded;
				if ( icon ) icon.classList.toggle( 'rotate-180', ! expanded );
			} );

			var initialPanel = document.getElementById( trigger.getAttribute( 'aria-controls' ) );
			var initialIcon = trigger.querySelector( '.fc-accordion-icon' );

			if ( initialPanel && ! initialPanel.hidden && initialIcon ) {
				initialIcon.classList.add( 'rotate-180' );
			}
		} );
	}

	/**
	 * Highlight the section tab that matches the visible section.
	 */
	function initTabs() {
		var tabs = Array.prototype.slice.call( document.querySelectorAll( '[data-fc-tab]' ) );

		if ( ! tabs.length || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}

		var ACTIVE = [ 'border-primary', 'text-primary' ];
		var IDLE = [ 'border-transparent', 'text-muted' ];

		/**
		 * Mark one tab as active.
		 *
		 * @param {HTMLElement} active Tab link.
		 */
		function activate( active ) {
			tabs.forEach( function ( tab ) {
				var isActive = tab === active;

				( isActive ? ACTIVE : IDLE ).forEach( function ( cls ) {
					tab.classList.add( cls );
				} );
				( isActive ? IDLE : ACTIVE ).forEach( function ( cls ) {
					tab.classList.remove( cls );
				} );
			} );
		}

		activate( tabs[ 0 ] );

		var observer = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( ! entry.isIntersecting ) return;

					var match = tabs.filter( function ( tab ) {
						return tab.getAttribute( 'data-fc-tab' ) === entry.target.id;
					} );

					if ( match.length ) activate( match[ 0 ] );
				} );
			},
			{ rootMargin: '-30% 0px -60% 0px', threshold: 0 }
		);

		tabs.forEach( function ( tab ) {
			var section = document.getElementById( tab.getAttribute( 'data-fc-tab' ) );
			if ( section ) observer.observe( section );
		} );
	}

	function init() {
		bindToggle(
			document.querySelector( '[data-fc-nav-toggle]' ),
			document.querySelector( '[data-fc-mobile-nav]' )
		);

		bindToggle(
			document.querySelector( '[data-fc-search-toggle]' ),
			document.querySelector( '[data-fc-search-panel]' )
		);

		// Move focus into the search field when the panel opens.
		var searchToggle = document.querySelector( '[data-fc-search-toggle]' );
		var searchPanel = document.querySelector( '[data-fc-search-panel]' );
		if ( searchToggle && searchPanel ) {
			var searchInput = searchPanel.querySelector( 'input[type="search"]' );
			searchToggle.addEventListener( 'click', function () {
				if ( searchInput && ! searchPanel.classList.contains( 'hidden' ) ) {
					searchInput.focus();
				}
			} );
		}

		initAccordion();
		initTabs();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
