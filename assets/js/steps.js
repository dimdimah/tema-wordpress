/**
 * Multi-step registration stepper.
 *
 * Adds step navigation on top of the shared registration.js submit logic.
 */
( function () {
	'use strict';

	var TOTAL = 3;

	var TITLES = {
		1: 'Kebutuhan Pelatihan',
		2: 'Data Peserta',
		3: 'Pesan Tambahan'
	};

	/**
	 * Validate the fields inside the currently visible step.
	 *
	 * @param {HTMLElement} step    Fieldset for the current step.
	 * @param {HTMLElement} message Error message holder.
	 * @return {boolean}
	 */
	function validateStep( step, message ) {
		var invalid = null;

		step.querySelectorAll( 'input[required], textarea[required]' ).forEach( function ( input ) {
			var error = '';

			if ( ! input.value.trim() ) {
				error = 'Wajib diisi.';
			} else if ( input.type === 'email' && ! /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test( input.value.trim() ) ) {
				error = 'Format email tidak valid.';
			}

			var holder = input.closest( 'div' );
			var existing = holder ? holder.querySelector( '.fc-error' ) : null;

			if ( error ) {
				input.setAttribute( 'aria-invalid', 'true' );

				if ( ! existing && holder ) {
					existing = document.createElement( 'span' );
					existing.className = 'fc-error';
					existing.id = input.id + '-error';
					holder.appendChild( existing );
				}

				if ( existing ) existing.textContent = error;
				input.setAttribute( 'aria-describedby', input.id + '-error' );

				if ( ! invalid ) invalid = input;
			} else {
				input.removeAttribute( 'aria-invalid' );
				input.removeAttribute( 'aria-describedby' );
				if ( existing ) existing.remove();
			}
		} );

		if ( invalid ) {
			if ( message ) {
				message.textContent = 'Periksa kembali isian yang ditandai.';
				message.classList.remove( 'hidden' );
				message.classList.add( 'text-danger' );
			}
			invalid.focus();
			return false;
		}

		if ( message ) {
			message.classList.add( 'hidden' );
			message.textContent = '';
		}

		return true;
	}

	/**
	 * Wire the stepper UI to a form.
	 *
	 * @param {HTMLElement} root Stepper container.
	 */
	function bindStepper( root ) {
		var form = root.querySelector( '[data-fc-multistep]' );
		if ( ! form ) return;

		var steps = root.querySelectorAll( '[data-fc-step]' );
		var bars = root.querySelectorAll( '[data-fc-progress]' );
		var label = root.querySelector( '[data-fc-step-label]' );
		var title = root.querySelector( '[data-fc-step-title]' );
		var message = root.querySelector( '[data-fc-step-error]' );
		var back = root.querySelector( '[data-fc-step-back]' );
		var next = root.querySelector( '[data-fc-step-next]' );
		var submit = root.querySelector( '[data-fc-submit]' );
		var current = 1;

		/**
		 * Paint the UI for a step number.
		 *
		 * @param {number} step Step number.
		 */
		function render( step ) {
			current = step;

			steps.forEach( function ( fieldset ) {
				var isActive = parseInt( fieldset.getAttribute( 'data-fc-step' ), 10 ) === step;
				fieldset.classList.toggle( 'hidden', ! isActive );
			} );

			bars.forEach( function ( bar, index ) {
				var filled = index < step;
				bar.classList.toggle( 'bg-success', filled );
				bar.classList.toggle( 'bg-line', ! filled );
			} );

			if ( label ) label.textContent = 'Langkah ' + step + ' dari ' + TOTAL;
			if ( title ) title.textContent = TITLES[ step ] || '';

			if ( back ) back.classList.toggle( 'hidden', step === 1 );
			if ( next ) next.classList.toggle( 'hidden', step === TOTAL );
			if ( submit ) submit.classList.toggle( 'hidden', step !== TOTAL );
		}

		if ( next ) {
			next.addEventListener( 'click', function () {
				var active = root.querySelector( '[data-fc-step="' + current + '"]' );
				if ( ! validateStep( active, message ) ) return;
				render( Math.min( TOTAL, current + 1 ) );
			} );
		}

		if ( back ) {
			back.addEventListener( 'click', function () {
				render( Math.max( 1, current - 1 ) );
			} );
		}

		// Jump back to the step that owns the first server-side error.
		form.addEventListener( 'fc:form-errors', function ( event ) {
			var errors = ( event.detail && event.detail.errors ) || {};
			var stepOf = {
				judul_pelatihan: 1,
				jumlah_peserta: 1,
				nama_perusahaan: 1,
				nama_lengkap: 2,
				no_hp: 2,
				email: 2,
				pesan: 3
			};
			var target = 3;

			Object.keys( stepOf ).some( function ( name ) {
				if ( errors[ name ] ) {
					target = stepOf[ name ];
					return true;
				}
				return false;
			} );

			render( target );
		} );

		render( 1 );
	}

	function init() {
		document.querySelectorAll( '[data-fc-steps]' ).forEach( bindStepper );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
