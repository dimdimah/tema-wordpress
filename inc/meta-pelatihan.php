<?php
/**
 * Pelatihan meta boxes.
 *
 * Lists are stored as plain text so the content stays editable without a page
 * builder:
 *   - one item per line for simple lists (persyaratan, fasilitas, method);
 *   - "Kelompok :: Item 1; Item 2" per line for curriculum groups;
 *   - "Tanggal | Tempat | Kota" per line for schedule rows.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Textarea fields shown on the pelatihan editor.
 *
 * @return array<string, array{label: string, help: string}>
 */
function fc_pelatihan_textarea_fields() {
	return array(
		'modul'           => array(
			'label' => __( 'Modul yang Dipelajari', 'fresh-consultant' ),
			'help'  => __( 'Satu kelompok per baris: Nama Kelompok :: Item 1; Item 2; Item 3', 'fresh-consultant' ),
		),
		'persyaratan'     => array(
			'label' => __( 'Persyaratan Peserta', 'fresh-consultant' ),
			'help'  => __( 'Satu persyaratan per baris.', 'fresh-consultant' ),
		),
		'fasilitas'       => array(
			'label' => __( 'Fasilitas', 'fresh-consultant' ),
			'help'  => __( 'Satu fasilitas per baris.', 'fresh-consultant' ),
		),
		'training_method' => array(
			'label' => __( 'Training Method', 'fresh-consultant' ),
			'help'  => __( 'Satu metode per baris.', 'fresh-consultant' ),
		),
		'jadwal'          => array(
			'label' => __( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ),
			'help'  => __( 'Satu jadwal per baris: Tanggal | Tempat | Kota', 'fresh-consultant' ),
		),
	);
}

/**
 * Register the pelatihan detail meta box.
 */
function fc_add_pelatihan_meta_box() {
	add_meta_box(
		'fc_pelatihan_detail',
		__( 'Detail Pelatihan', 'fresh-consultant' ),
		'fc_render_pelatihan_meta_box',
		'pelatihan',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_add_pelatihan_meta_box' );

/**
 * Render the meta box.
 *
 * @param WP_Post $post Current post.
 */
function fc_render_pelatihan_meta_box( $post ) {
	wp_nonce_field( 'fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce' );

	$dates = array(
		'tanggal_mulai'   => __( 'Tanggal mulai', 'fresh-consultant' ),
		'tanggal_selesai' => __( 'Tanggal selesai', 'fresh-consultant' ),
	);
	?>
	<div class="fc-meta">
		<p>
			<label for="fc_tanggal_mulai"><strong><?php echo esc_html( $dates['tanggal_mulai'] ); ?></strong></label><br />
			<input type="date" id="fc_tanggal_mulai" name="fc_tanggal_mulai" value="<?php echo esc_attr( fc_pelatihan_meta( $post->ID, 'tanggal_mulai' ) ); ?>" />
			<label for="fc_tanggal_selesai"><strong><?php echo esc_html( $dates['tanggal_selesai'] ); ?></strong></label>
			<input type="date" id="fc_tanggal_selesai" name="fc_tanggal_selesai" value="<?php echo esc_attr( fc_pelatihan_meta( $post->ID, 'tanggal_selesai' ) ); ?>" />
		</p>

		<p>
			<label for="fc_badge_sertifikasi"><strong><?php esc_html_e( 'Badge sertifikasi', 'fresh-consultant' ); ?></strong></label><br />
			<input type="text" class="widefat" id="fc_badge_sertifikasi" name="fc_badge_sertifikasi" value="<?php echo esc_attr( fc_pelatihan_meta( $post->ID, 'badge_sertifikasi' ) ); ?>" placeholder="<?php esc_attr_e( 'Tersertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)', 'fresh-consultant' ); ?>" />
		</p>

		<p>
			<label for="fc_lokasi_teks"><strong><?php esc_html_e( 'Lokasi (teks bebas)', 'fresh-consultant' ); ?></strong></label><br />
			<input type="text" class="widefat" id="fc_lokasi_teks" name="fc_lokasi_teks" value="<?php echo esc_attr( fc_pelatihan_meta( $post->ID, 'lokasi_teks' ) ); ?>" placeholder="<?php esc_attr_e( 'Dipakai bila taxonomy Lokasi kosong', 'fresh-consultant' ); ?>" />
		</p>

		<?php foreach ( fc_pelatihan_textarea_fields() as $key => $field ) : ?>
			<p>
				<label for="fc_<?php echo esc_attr( $key ); ?>"><strong><?php echo esc_html( $field['label'] ); ?></strong></label><br />
				<textarea class="widefat" rows="5" id="fc_<?php echo esc_attr( $key ); ?>" name="fc_<?php echo esc_attr( $key ); ?>"><?php echo esc_textarea( fc_pelatihan_meta( $post->ID, $key ) ); ?></textarea><br />
				<span class="description"><?php echo esc_html( $field['help'] ); ?></span>
			</p>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Persist the pelatihan meta.
 *
 * @param int $post_id Post ID.
 */
function fc_save_pelatihan_meta( $post_id ) {
	if ( ! isset( $_POST['fc_pelatihan_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_meta_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'fc_save_pelatihan_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array( 'tanggal_mulai', 'tanggal_selesai', 'badge_sertifikasi', 'lokasi_teks' );

	foreach ( $text_fields as $key ) {
		if ( ! isset( $_POST[ 'fc_' . $key ] ) ) {
			continue;
		}

		$value = sanitize_text_field( wp_unslash( $_POST[ 'fc_' . $key ] ) );

		if ( in_array( $key, array( 'tanggal_mulai', 'tanggal_selesai' ), true ) ) {
			$value = fc_sanitize_date( $value );
		}

		if ( '' === $value ) {
			delete_post_meta( $post_id, 'fc_' . $key );
			continue;
		}

		update_post_meta( $post_id, 'fc_' . $key, $value );
	}

	foreach ( array_keys( fc_pelatihan_textarea_fields() ) as $key ) {
		if ( ! isset( $_POST[ 'fc_' . $key ] ) ) {
			continue;
		}

		$value = sanitize_textarea_field( wp_unslash( $_POST[ 'fc_' . $key ] ) );

		if ( '' === trim( $value ) ) {
			delete_post_meta( $post_id, 'fc_' . $key );
			continue;
		}

		update_post_meta( $post_id, 'fc_' . $key, $value );
	}
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan_meta' );

/**
 * Keep only valid Y-m-d dates.
 *
 * @param string $value Raw value.
 * @return string
 */
function fc_sanitize_date( $value ) {
	$value = substr( trim( $value ), 0, 10 );

	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
		return '';
	}

	$date = DateTime::createFromFormat( 'Y-m-d', $value );

	return ( $date && $date->format( 'Y-m-d' ) === $value ) ? $value : '';
}

/**
 * Split a textarea into trimmed, non-empty lines.
 *
 * @param string $text Raw textarea value.
 * @return string[]
 */
function fc_parse_lines( $text ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );
	$lines = array_map( 'trim', (array) $lines );

	return array_values( array_filter( $lines, 'strlen' ) );
}

/**
 * Split a module line into a group title and its items.
 *
 * @param string $line Raw line, e.g. "K3 Dasar :: Item 1; Item 2".
 * @return array{title: string, items: string[]}
 */
function fc_parse_module_line( $line ) {
	$parts = explode( '::', $line, 2 );
	$title = trim( $parts[0] );
	$items = isset( $parts[1] ) ? explode( ';', $parts[1] ) : array();
	$items = array_values( array_filter( array_map( 'trim', $items ), 'strlen' ) );

	return array(
		'title' => $title,
		'items' => $items,
	);
}

/**
 * Split a schedule line into columns.
 *
 * @param string $line Raw line, e.g. "12-16 Agustus 2026 | Tempat | Yogyakarta".
 * @return string[]
 */
function fc_parse_schedule_line( $line ) {
	$cells = explode( '|', $line );

	return array_map( 'trim', array_pad( $cells, 3, '' ) );
}
