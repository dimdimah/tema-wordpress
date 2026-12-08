/**
 * Registration form: client-side validation and AJAX submit.
 */
( function () {
	'use strict';

	var config = window.fcTheme || {};

	var MESSAGES = {
		required: 'Wajib diisi.',
		email: 'Format email tidak valid.',
		number: 'Masukkan angka antara 1 sampai 500.',
		phone: 'Nomor HP tidak valid (6-20 digit).',
		generic: 'Terjadi kesalahan. Silakan coba lagi.'
	};

	/**
	 * Field-level validators keyed by input name.
	 */
	var RULES = {
		judul_pelatihan: function ( value ) {
			if ( ! value ) return MESSAGES.required;
			if ( value.length > 150 ) return 'Maksimal 150 karakter.';
			return '';
		},
		nama_perusahaan: function ( value ) {
			return value ? '' : MESSAGES.required;
		},
		nama_lengkap: function ( value ) {
			if ( ! value ) return MESSAGES.required;
			if ( value.length > 100 ) return 'Maksimal 100 karakter.';
			return '';
		},
		email: function ( value ) {
			if ( ! value ) return MESSAGES.required;
			if ( ! /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test( value ) ) return MESSAGES.email;
			return '';
		},
		jumlah_peserta: function ( value ) {
			if ( ! value ) return '';
			if ( ! /^\d+$/.test( value ) ) return MESSAGES.number;
			var n = parseInt( value, 10 );
			return n >= 1 && n <= 500 ? '' : MESSAGES.number;
		},
		no_hp: function ( value ) {
			if ( ! value ) return '';
			return /^[0-9+\-() ]{6,20}$/.test( value ) ? '' : MESSAGES.phone;
		},
		pesan: function ( value ) {
			return value.length > 2000 ? 'Maksimal 2000 karakter.' : '';
		}
	};

	/**
	 * Show or clear the inline error for a field.
	 *
	 * @param {HTMLElement} input Text input.
	 * @param {string}      text  Error text; empty clears it.
	 */
	function setFieldError( input, text ) {
		var holder = input.closest( 'div' );
		var existing = holder ? holder.querySelector( '.fc-error' ) : null;

		if ( ! text ) {
			input.removeAttribute( 'aria-invalid' );
			input.removeAttribute( 'aria-describedby' );
			if ( existing ) existing.remove();
			return;
		}

		input.setAttribute( 'aria-invalid', 'true' );

		if ( ! existing ) {
			existing = document.createElement( 'span' );
			existing.className = 'fc-error';
			existing.id = input.id + '-error';
			holder.appendChild( existing );
		}

		existing.textContent = text;
		input.setAttribute( 'aria-describedby', existing.id );
	}

	/**
	 * Validate one form and return whether it is valid.
	 *
	 * @param {HTMLFormElement} form Form element.
	 * @return {boolean}
	 */
	function validateForm( form ) {
		var valid = true;
		var inputs = form.querySelectorAll( 'input[name], textarea[name], select[name]' );

		Array.prototype.forEach.call( inputs, function ( input ) {
			if ( input.name === 'fc_website' || input.type === 'hidden' ) return;

			var rule = RULES[ input.name ];
			if ( ! rule ) return;

			var error = rule( input.value.trim() );
			setFieldError( input, error );

			if ( error ) {
				valid = false;
				if ( ! form.dataset.firstInvalid ) {
					input.focus();
					form.dataset.firstInvalid = '1';
				}
			}
		} );

		delete form.dataset.firstInvalid;
		return valid;
	}

	/**
	 * Wire one registration form.
	 *
	 * @param {HTMLFormElement} form Form element.
	 */
	function bindForm( form ) {
		var message = form.querySelector( '[data-fc-form-message]' );
		var submit = form.querySelector( '[data-fc-submit]' );
		var originalLabel = submit ? submit.textContent : '';

		form.addEventListener( 'input', function ( event ) {
			var input = event.target;
			if ( ! input.name || ! RULES[ input.name ] ) return;
			if ( input.getAttribute( 'aria-invalid' ) !== 'true' ) return;

			setFieldError( input, RULES[ input.name ]( input.value.trim() ) );
		} );

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			if ( message ) {
				message.classList.add( 'hidden' );
				message.textContent = '';
			}

			if ( ! validateForm( form ) ) {
				return;
			}

			if ( submit ) {
				submit.disabled = true;
				submit.textContent = 'Mengirim...';
			}

			var body = new FormData( form );
			body.append( 'action', config.formAction || 'fc_register' );

			fetch( config.ajaxUrl || form.action, {
				method: 'POST',
				body: body,
				credentials: 'same-origin',
				headers: { 'X-Requested-With': 'XMLHttpRequest' }
			} )
				.then( function ( response ) {
					return response.json().then( function ( data ) {
						return { ok: response.ok, data: data };
					} );
				} )
				.then( function ( result ) {
					var data = result.data || {};

					if ( result.ok && data.type === 'success' ) {
						form.reset();
						showSuccess( form, data.message );
						return;
					}

					showFailure( form, message, data );
				} )
				.catch( function () {
					showFailure( form, message, { message: MESSAGES.generic } );
				} )
				.then( function () {
					if ( submit ) {
						submit.disabled = false;
						submit.textContent = originalLabel;
					}
				} );
		} );

		/**
		 * Replace the form with a success notice.
		 *
		 * @param {HTMLFormElement} targetForm Form element.
		 * @param {string}          text       Message.
		 */
		function showSuccess( targetForm, text ) {
			var notice = document.createElement( 'div' );
			notice.className = 'fc-notice fc-notice--success';
			notice.setAttribute( 'role', 'status' );
			notice.textContent = text || 'Pendaftaran terkirim.';

			targetForm.insertBefore( notice, targetForm.firstChild );
			targetForm.classList.add( 'opacity-60' );
			targetForm.querySelectorAll( 'input, textarea, button' ).forEach( function ( el ) {
				el.disabled = true;
			} );
		}

		/**
		 * Show field errors returned by the server.
		 *
		 * @param {HTMLFormElement} targetForm Form element.
		 * @param {HTMLElement}     holder     Message holder.
		 * @param {Object}          data       Server response.
		 */
		function showFailure( targetForm, holder, data ) {
			var errors = ( data && data.errors ) || {};

			Object.keys( errors ).forEach( function ( name ) {
				var input = targetForm.querySelector( '[name="' + name + '"]' );
				if ( input ) setFieldError( input, errors[ name ] );
			} );

			targetForm.dispatchEvent(
				new CustomEvent( 'fc:form-errors', { detail: { errors: errors } } )
			);

			if ( ! holder ) return;

			holder.textContent = ( data && data.message ) || MESSAGES.generic;
			holder.classList.remove( 'hidden' );
		}
	}

	function init() {
		var forms = document.querySelectorAll( '[data-fc-registration]' );
		Array.prototype.forEach.call( forms, bindForm );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
