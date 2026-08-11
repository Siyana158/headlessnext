/**
 * Accessible primary navigation toggle for small screens.
 *
 * Progressive enhancement only: the menu is fully usable and all
 * links are reachable without JavaScript. Submenu visibility for
 * keyboard users is handled in CSS via :focus-within on the parent
 * menu item — do not toggle display from focus/blur here or tabbing
 * into child links will collapse the submenu before they receive focus.
 *
 * @package HeadlessNext
 */
( function () {
	'use strict';

	var siteNavigation = document.getElementById( 'site-navigation' );

	if ( ! siteNavigation ) {
		return;
	}

	var button = siteNavigation.querySelector( '.menu-toggle' );
	var menu = siteNavigation.querySelector( '#primary-menu' );

	if ( ! button || ! menu ) {
		return;
	}

	button.addEventListener( 'click', function () {
		var expanded = button.getAttribute( 'aria-expanded' ) === 'true';
		button.setAttribute( 'aria-expanded', expanded ? 'false' : 'true' );
		siteNavigation.classList.toggle( 'is-menu-open' );
	} );
} )();
