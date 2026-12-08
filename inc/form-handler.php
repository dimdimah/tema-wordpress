<?php
/**
 * Registration form handler.
 *
 * Flow: wp_ajax + wp_ajax_nopriv (and a no-JS admin-post fallback) ->
 * nonce check -> honeypot -> rate limit -> sanitize -> validate ->
 * store entry -> notify -> redirect with a transient notice.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Transient key holding the notice for the current visitor.
 *
 * The WordPress test cookie is used as a per-visitor identifier so the key is
 * not guessable and does not rely on PHP sessions.
 *
 * @return string
 */
function fc_notice_key() {
	$token = isset( $_COOKIE[ 'wp_test_cookie_' . COOKIEHASH ] ) ? sanitize_key( wp_unslash( $_COOKIE[ 'wp_test_cookie_' . COOKIEHASH ] ) ) : '';
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

	return 'fc_notice_' . md5( $token . '|' . $ip );
}

/**
 * Store a notice for the next request.
 *
 * @param string $type    "success" or "error".
 * @param string $message Message text.
 * @param array  $errors  Field errors keyed by field name.
 */
function fc_set_notice( $type, $message, $errors = array() ) {
	set_transient(
		fc_notice_key(),
		array(
			'type'    => $type,
			'message' => $message,
			'errors'  => $errors,
		),
		MINUTE_IN_SECONDS * 5
	);
}

/**
 * Read and clear the pending notice.
 *
 * @return array{type: string, message: string, errors: array}|null
 */
function fc_get_notice() {
	$key    = fc_notice_key();
	$notice = get_transient( $key );

	if ( ! $notice ) {
		return null;
	}

	delete_transient( $key );

	return is_array( $notice ) ? $notice : null;
}

/**
 * Sanitize and validate submitted registration data.
 *
 * @param array $raw Raw $_POST values.
 * @return array{data: array<string, string>, errors: array<string, string>}
 */
function fc_validate_registration( $raw ) {
	$fields = fc_registration_fields();
	$data   = array();
	$errors = array();

	foreach ( $fields as $key => $field ) {
		$value = isset( $raw[ $key ] ) ? wp_unslash( $raw[ $key ] ) : '';

		if ( 'textarea' === $field['type'] ) {
			$value = sanitize_textarea_field( $value );
		} elseif ( 'email' === $field['type'] ) {
			$value = sanitize_email( $value );
		} else {
			$value = sanitize_text_field( $value );
		}

		$data[ $key ] = $value;
	}

	if ( '' === $data['judul_pelatihan'] ) {
		$errors['judul_pelatihan'] = __( 'Judul pelatihan wajib diisi.', 'fresh-consultant' );
	} elseif ( mb_strlen( $data['judul_pelatihan'] ) > 150 ) {
		$errors['judul_pelatihan'] = __( 'Judul pelatihan maksimal 150 karakter.', 'fresh-consultant' );
	}

	if ( '' === $data['nama_perusahaan'] ) {
		$errors['nama_perusahaan'] = __( 'Nama perusahaan wajib diisi.', 'fresh-consultant' );
	}

	if ( '' === $data['nama_lengkap'] ) {
		$errors['nama_lengkap'] = __( 'Nama lengkap wajib diisi.', 'fresh-consultant' );
	} elseif ( mb_strlen( $data['nama_lengkap'] ) > 100 ) {
		$errors['nama_lengkap'] = __( 'Nama lengkap maksimal 100 karakter.', 'fresh-consultant' );
	}

	if ( '' === $data['email'] ) {
		$errors['email'] = __( 'Email wajib diisi.', 'fresh-consultant' );
	} elseif ( ! is_email( $data['email'] ) ) {
		$errors['email'] = __( 'Format email tidak valid.', 'fresh-consultant' );
	}

	if ( '' !== $data['jumlah_peserta'] ) {
		if ( ! ctype_digit( $data['jumlah_peserta'] ) ) {
			$errors['jumlah_peserta'] = __( 'Jumlah peserta harus berupa angka.', 'fresh-consultant' );
		} else {
			$participants = (int) $data['jumlah_peserta'];

			if ( $participants < 1 || $participants > 500 ) {
				$errors['jumlah_peserta'] = __( 'Jumlah peserta antara 1 sampai 500.', 'fresh-consultant' );
			}
		}
	}

	if ( '' !== $data['no_hp'] && ! preg_match( '/^[0-9+\-() ]{6,20}$/', $data['no_hp'] ) ) {
		$errors['no_hp'] = __( 'Nomor HP tidak valid.', 'fresh-consultant' );
	}

	if ( mb_strlen( $data['pesan'] ) > 2000 ) {
		$errors['pesan'] = __( 'Pesan maksimal 2000 karakter.', 'fresh-consultant' );
	}

	return array(
		'data'   => $data,
		'errors' => $errors,
	);
}

/**
 * Store a validated registration and notify the site.
 *
 * @param array  $data      Sanitized fields.
 * @param string $source    Source page URL.
 * @param string $form_name Form identifier.
 * @return int|WP_Error Post ID on success.
 */
function fc_store_registration( $data, $source = '', $form_name = 'pendaftaran' ) {
	$title = sprintf( '%1$s — %2$s', $data['nama_lengkap'], $data['judul_pelatihan'] );

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'pendaftaran',
			'post_status' => 'private',
			'post_title'  => wp_strip_all_tags( $title ),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	foreach ( $data as $key => $value ) {
		update_post_meta( $post_id, 'fc_' . $key, $value );
	}

	update_post_meta( $post_id, 'fc_sumber_url', esc_url_raw( $source ) );
	update_post_meta( $post_id, 'fc_form', sanitize_key( $form_name ) );

	fc_send_registration_email( $data, $post_id );

	return $post_id;
}

/**
 * Email the site admin about a new registration.
 *
 * @param array $data    Sanitized fields.
 * @param int   $post_id Stored entry ID.
 */
function fc_send_registration_email( $data, $post_id ) {
	$to      = get_option( 'admin_email' );
	$subject = sprintf(
		/* translators: %s: training title. */
		__( '[Pendaftaran] %s', 'fresh-consultant' ),
		$data['judul_pelatihan']
	);

	$lines = array();
	foreach ( fc_registration_fields() as $key => $field ) {
		$lines[] = $field['label'] . ': ' . $data[ $key ];
	}
	$lines[] = admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' );

	$sent = wp_mail( $to, $subject, implode( "\n", $lines ) );

	if ( ! $sent ) {
		update_post_meta( $post_id, 'fc_email_sent', '0' );
		return;
	}

	update_post_meta( $post_id, 'fc_email_sent', '1' );
}

/**
 * Rate limit: allow 5 submissions per IP per hour.
 *
 * @return bool True when the visitor is over the limit.
 */
function fc_is_rate_limited() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

	if ( '' === $ip ) {
		return false;
	}

	$key   = 'fc_rate_' . md5( $ip );
	$count = (int) get_transient( $key );

	if ( $count >= 5 ) {
		return true;
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	return false;
}

/**
 * Shared submission handler for AJAX and the no-JS fallback.
 *
 * @param bool $is_ajax Whether the request came from fetch().
 */
function fc_handle_registration_submission( $is_ajax ) {
	$redirect = isset( $_POST['fc_source'] ) ? esc_url_raw( wp_unslash( $_POST['fc_source'] ) ) : '';

	if ( ! $redirect ) {
		$redirect = wp_get_referer();
	}

	if ( ! $redirect ) {
		$redirect = home_url( '/' );
	}

	$respond = static function ( $type, $message, $errors, $status ) use ( $is_ajax, $redirect ) {
		if ( $is_ajax ) {
			wp_send_json(
				array(
					'type'    => $type,
					'message' => $message,
					'errors'  => $errors,
				),
				$status
			);
		}

		fc_set_notice( $type, $message, $errors );
		wp_safe_redirect(
			add_query_arg(
				array(
					'fc_form'  => $type,
					'fc_field' => $errors ? implode( ',', array_keys( $errors ) ) : '',
				),
				$redirect
			)
		);
		exit;
	};

	$nonce = isset( $_POST['fc_registration_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_registration_nonce'] ) ) : '';

	if ( ! wp_verify_nonce( $nonce, 'fc_register_training' ) ) {
		$respond( 'error', __( 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.', 'fresh-consultant' ), array(), 403 );
		return;
	}

	if ( ! empty( $_POST['fc_website'] ) ) {
		$respond( 'error', __( 'Pengiriman formulir ditolak.', 'fresh-consultant' ), array(), 400 );
		return;
	}

	if ( fc_is_rate_limited() ) {
		$respond( 'error', __( 'Terlalu banyak pengiriman. Coba lagi nanti.', 'fresh-consultant' ), array(), 429 );
		return;
	}

	$validated = fc_validate_registration( $_POST );

	if ( $validated['errors'] ) {
		$respond(
			'error',
			__( 'Periksa kembali isian yang ditandai.', 'fresh-consultant' ),
			$validated['errors'],
			422
		);
		return;
	}

	$source = isset( $_POST['fc_source'] ) ? esc_url_raw( wp_unslash( $_POST['fc_source'] ) ) : '';
	$stored = fc_store_registration( $validated['data'], $source );

	if ( is_wp_error( $stored ) ) {
		$respond( 'error', __( 'Pendaftaran gagal disimpan. Silakan coba lagi.', 'fresh-consultant' ), array(), 500 );
		return;
	}

	$respond(
		'success',
		__( 'Pendaftaran terkirim. Tim kami akan menghubungi Anda.', 'fresh-consultant' ),
		array(),
		200
	);
}
add_action(
	'wp_ajax_fc_register',
	static function () {
		fc_handle_registration_submission( true );
	}
);
add_action(
	'wp_ajax_nopriv_fc_register',
	static function () {
		fc_handle_registration_submission( true );
	}
);
add_action(
	'admin_post_nopriv_fc_register',
	static function () {
		fc_handle_registration_submission( false );
	}
);
add_action(
	'admin_post_fc_register',
	static function () {
		fc_handle_registration_submission( false );
	}
);

/**
 * Expose the AJAX endpoint and nonce to the theme script.
 *
 * @param array $data Localized data.
 * @return array
 */
function fc_localize_form_data( $data ) {
	$data['ajaxUrl']   = admin_url( 'admin-ajax.php' );
	$data['formNonce'] = wp_create_nonce( 'fc_register_training' );
	$data['formAction'] = 'fc_register';

	return $data;
}
add_filter( 'fc_theme_script_data', 'fc_localize_form_data' );
