/**
 * Accessible primary navigation toggle for small screens.
 *
 * Progressive enhancement only: the menu is fully usable and all
 * links are reachable without JavaScript. This script just adds a
 * collapsible toggle button on narrow viewports.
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

	// Add sub-menu toggles for accessible keyboard access to nested menus.
	var subMenuParents = menu.querySelectorAll( '.menu-item-has-children > a' );

	subMenuParents.forEach( function ( link ) {
		link.addEventListener( 'focus', function () {
			var subMenu = link.parentNode.querySelector( '.sub-menu' );
			if ( subMenu ) {
				subMenu.style.display = 'block';
			}
		} );

		link.addEventListener( 'blur', function () {
			var subMenu = link.parentNode.querySelector( '.sub-menu' );
			if ( subMenu ) {
				subMenu.style.display = '';
			}
		} );
	} );
} )();
