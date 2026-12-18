( function( window, document, undefined ) {

	'use strict';

	/**
	 * Has initRecaptcha() run on this page? It must run once only: the held path sets it on
	 * both script.onload and script.onreadystatechange, and the never-held path below can
	 * race the held one. A second run would add a second set of listeners and a second
	 * wpcf7.submit wrapper.
	 *
	 * @type {boolean}
	 */
	var started = false;

	/**
	 * How long the never-held path waits for Google before it gives up, and how often it looks.
	 */
	var POLL_INTERVAL = 200;
	var POLL_TIMEOUT  = 20000;

	/**
	 * Initialize recaptcha.
	 *
	 * @return {void}
	 */
	function initRecaptcha() {
		if ( started ) {
			return;
		}

		started = true;

		wpcf7_recaptcha = {
			...( wpcf7_recaptcha ?? {} )
		};

		const siteKey = wpcf7_recaptcha.sitekey;
		const { homepage, contactform } = wpcf7_recaptcha.actions;

		const execute = options => {
			const { action, func, params } = options;

			grecaptcha.execute( siteKey, {
				action,
			} ).then( token => {
				const event = new CustomEvent( 'wpcf7grecaptchaexecuted', {
					detail: {
						action,
						token
					}
				} );

				document.dispatchEvent( event );
			} ).then( () => {
				if ( typeof func === 'function' ) {
					func( ...params );
				}
			} ).catch( error => console.error( error ) );
		};

		grecaptcha.ready( () => {
			execute( {
				action: homepage
			} );
		} );

		document.addEventListener( 'change', event => {
			execute( {
				action: contactform
			} );
		} );

		if ( typeof wpcf7 !== 'undefined' && typeof wpcf7.submit === 'function' ) {
			const submit = wpcf7.submit;

			wpcf7.submit = ( form, options = {} ) => {
				execute( {
					action: contactform,
					func: submit,
					params: [ form, options ]
				} );
			};
		}

		document.addEventListener( 'wpcf7grecaptchaexecuted', event => {
			const fields = document.querySelectorAll( 'form.wpcf7-form input[name="_wpcf7_recaptcha_response"]' );

			for ( let i = 0; i < fields.length; i++ ) {
				let field = fields[ i ];

				field.setAttribute( 'value', event.detail.token );
			}
		} );
	}

	/**
	 * Is the widget holding reCAPTCHA? The widget's own public markers for a held script:
	 * the {prefix}-blocked class (prefix from the widget's documented global, as the Gravity
	 * Forms shim reads it) or the javascript/blocked type — on CF7's tag, or on any api.js
	 * tag (the BestWebSoft shim's test, which also covers recaptcha.net).
	 *
	 * @param {HTMLScriptElement} script
	 * @return {boolean}
	 */
	function isHeld( script ) {
		var hu     = window.__hu || window.hu;
		var prefix = ( hu && hu.prefix ) || 'hu';

		return script.classList.contains( prefix + '-blocked' ) || script.type === 'javascript/blocked' ||
			!! document.querySelector( 'script.' + prefix + '-blocked[data-src*="recaptcha/api.js"]' );
	}

	/**
	 * Is Google's reCAPTCHA ready to call?
	 *
	 * @return {boolean}
	 */
	function recaptchaReady() {
		return !! ( window.grecaptcha && typeof window.grecaptcha.ready === 'function' && typeof window.grecaptcha.execute === 'function' );
	}

	/**
	 * Start when reCAPTCHA was never held on this page — the visitor already agreed, the
	 * site holds nothing before a choice, or the Free visit limit paused holding. Then the
	 * widget releases nothing and fires no cookies-unblocked.hu, so without this the form
	 * would wait for ever.
	 *
	 * Only for CF7's own api.js tag: if it is missing or held, this does nothing (a
	 * grecaptcha from another plugin is not a reason to start). It never loads api.js; it
	 * only waits for the copy the page already loads.
	 *
	 * @return {void}
	 */
	function startIfNeverHeld() {
		var script = document.getElementById( 'google-recaptcha-js' );

		if ( started || ! script || isHeld( script ) ) {
			return;
		}

		if ( recaptchaReady() ) {
			initRecaptcha();

			return;
		}

		var waited = 0;
		var timer  = window.setInterval( function() {
			waited += POLL_INTERVAL;

			if ( started ) {
				window.clearInterval( timer );
			} else if ( recaptchaReady() ) {
				window.clearInterval( timer );
				initRecaptcha();
			} else if ( waited >= POLL_TIMEOUT ) {
				window.clearInterval( timer );
			}
		}, POLL_INTERVAL );
	}

	/**
	 * Handle cookies-unblocked event.
	 *
	 * @return {void}
	 */
	document.addEventListener( 'cookies-unblocked.hu', function( e ) {
		e.detail.data.scripts.forEach( function( script ) {
			// find google recaptcha in valid category
			if ( script.id === 'google-recaptcha-js' && e.detail.categories[script.dataset.huCategory] === true ) {
				script.onload = initRecaptcha;
				script.onreadystatechange = initRecaptcha;
			}
		} );
	}, false );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', startIfNeverHeld, false );
	} else {
		startIfNeverHeld();
	}

} )( window, document );
