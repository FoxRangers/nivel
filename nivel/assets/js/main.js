/* Nivel · Menú móvil */
( function () {
	'use strict';
	var btn = document.querySelector( '.menu-toggle' );
	var nav = document.getElementById( 'menu-principal' );
	if ( ! btn || ! nav ) {
		return;
	}
	btn.addEventListener( 'click', function () {
		var open = nav.classList.toggle( 'is-open' );
		btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' && nav.classList.contains( 'is-open' ) ) {
			nav.classList.remove( 'is-open' );
			btn.setAttribute( 'aria-expanded', 'false' );
			btn.focus();
		}
	} );
} )();
