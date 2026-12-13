/**
 * Techrato Next — front-end behaviour.
 *
 * Two rules hold for everything added to this file:
 *
 *   1. Nothing here may be required to read the site. Every control is a real
 *      link, form or button first; script only makes it nicer.
 *   2. Nothing here may assume where the file was loaded from. A caching or
 *      optimising plugin can move it into the head, where the markup does not
 *      exist yet, so work starts when the document is ready — never sooner.
 */
( function () {
	'use strict';

	var data = window.techratoNext || {};

	/**
	 * Runs one feature and keeps going if it throws, so a single mistake can
	 * never take the rest of the page's behaviour down with it.
	 *
	 * @param {string}   name What this piece is, for the console.
	 * @param {Function} fn   The piece.
	 */
	function feature( name, fn ) {
		try {
			fn();
		} catch ( err ) {
			if ( window.console && window.console.error ) {
				window.console.error( 'techrato-next/' + name, err );
			}
		}
	}

	/**
	 * Where to send requests. Printed into the markup by the components that
	 * need it, localized into this object, and finally worked out from the
	 * page itself — because a plugin can take either of the first two away.
	 *
	 * @param {Element} [scope] Element that may carry a data-ajax attribute.
	 * @return {string} An absolute address.
	 */
	function endpoint( scope ) {
		if ( scope && scope.dataset && scope.dataset.ajax ) {
			return scope.dataset.ajax;
		}

		if ( data.ajaxUrl ) {
			return data.ajaxUrl;
		}

		var link = document.querySelector( 'link[rel="https://api.w.org/"]' );

		if ( link && link.href ) {
			return link.href.replace( /wp-json\/?.*$/, '' ) + 'wp-admin/admin-ajax.php';
		}

		return window.location.origin + '/wp-admin/admin-ajax.php';
	}

	/**
	 * Everything the theme does, once the markup is there to do it to.
	 */
	function start() {
		feature( 'theme-switch', function () {
			var buttons = document.querySelectorAll( '[data-tk-theme]' );

			if ( ! buttons.length ) {
				return;
			}

			buttons.forEach( function ( button ) {
				button.addEventListener( 'click', function () {
					var next = button.dataset.tkTheme;

					document.documentElement.setAttribute( 'data-theme', next );

					try {
						window.localStorage.setItem( 'tk-theme', next );
					} catch ( e ) {
						// A private window refuses storage; the choice simply
						// lasts for this page instead of being remembered.
					}
				} );
			} );
		} );
	}

	// Exposed so later modules in this file, and nothing outside it, can share
	// the same address resolution.
	start.endpoint = endpoint;

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			feature( 'start', start );
		} );
	} else {
		feature( 'start', start );
	}
} )();
