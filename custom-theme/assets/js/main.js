/**
 * Custom Theme - Main JavaScript
 */

( function( $ ) {
	'use strict';

	// Wait for the DOM to be fully loaded.
	$( document ).ready( function() {

		// Mobile menu toggle.
		var $menuToggle = $( '.menu-toggle' );
		var $primaryMenu = $( '.primary-menu__wrapper' );

		if ( $menuToggle.length && $primaryMenu.length ) {
			$menuToggle.on( 'click', function() {
				$primaryMenu.toggleClass( 'show-menu' );

				var isExpanded = $primaryMenu.hasClass( 'show-menu' );
				$menuToggle.attr( 'aria-expanded', isExpanded );
			} );
		}

		// Smooth scroll for anchor links.
		$( 'a[href^="#"]' ).on( 'click', function( event ) {
			var target = $( this.getAttribute( 'href' ) );

			if ( target.length ) {
				event.preventDefault();
				$( 'html, body' ).stop().animate(
					{
						scrollTop: target.offset().top - 80,
					},
					400
				);
			}
		} );

	} );
} )( jQuery );