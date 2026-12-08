<?php
/**
 * Pendaftaran post type used to store submitted registration forms.
 *
 * Entries are private: they never get a front-end URL, only an admin list.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the pendaftaran post type.
 */
function fc_register_pendaftaran() {
	register_post_type(
		'pendaftaran',
		array(
			'labels'          => array(
				'name'          => __( 'Pendaftaran', 'fresh-consultant' ),
				'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ),
				'edit_item'     => __( 'Lihat Pendaftaran', 'fresh-consultant' ),
				'all_items'     => __( 'Semua Pendaftaran', 'fresh-consultant' ),
				'menu_name'     => __( 'Pendaftaran', 'fresh-consultant' ),
				'not_found'     => __( 'Belum ada pendaftaran.', 'fresh-consultant' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-clipboard',
			'menu_position'   => 21,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'show_in_rest'    => false,
		)
	);
}
add_action( 'init', 'fc_register_pendaftaran' );

/**
 * Registration fields shown in the sidebar and the multi-step form.
 *
 * @return array<string, array{label: string, type: string, required: bool}>
 */
function fc_registration_fields() {
	return array(
		'judul_pelatihan' => array(
			'label'    => __( 'Judul Pelatihan', 'fresh-consultant' ),
			'type'     => 'text',
			'required' => true,
		),
		'jumlah_peserta'  => array(
			'label'    => __( 'Jumlah Peserta', 'fresh-consultant' ),
			'type'     => 'number',
			'required' => false,
		),
		'nama_perusahaan' => array(
			'label'    => __( 'Nama Perusahaan', 'fresh-consultant' ),
			'type'     => 'text',
			'required' => true,
		),
		'nama_lengkap'    => array(
			'label'    => __( 'Nama Lengkap', 'fresh-consultant' ),
			'type'     => 'text',
			'required' => true,
		),
		'email'           => array(
			'label'    => __( 'Email', 'fresh-consultant' ),
			'type'     => 'email',
			'required' => true,
		),
		'no_hp'           => array(
			'label'    => __( 'No HP', 'fresh-consultant' ),
			'type'     => 'tel',
			'required' => false,
		),
		'pesan'           => array(
			'label'    => __( 'Pesan', 'fresh-consultant' ),
			'type'     => 'textarea',
			'required' => false,
		),
	);
}

/**
 * Admin list columns for a stored registration.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function fc_pendaftaran_columns( $columns ) {
	return array(
		'cb'              => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'           => __( 'Nama', 'fresh-consultant' ),
		'fc_judul'        => __( 'Pelatihan', 'fresh-consultant' ),
		'fc_perusahaan'   => __( 'Perusahaan', 'fresh-consultant' ),
		'fc_email'        => __( 'Email', 'fresh-consultant' ),
		'fc_hp'           => __( 'No HP', 'fresh-consultant' ),
		'fc_peserta'      => __( 'Peserta', 'fresh-consultant' ),
		'date'            => __( 'Tanggal Masuk', 'fresh-consultant' ),
	);
}
add_filter( 'manage_pendaftaran_posts_columns', 'fc_pendaftaran_columns' );

/**
 * Print admin column values.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function fc_pendaftaran_column_content( $column, $post_id ) {
	$map = array(
		'fc_judul'      => 'judul_pelatihan',
		'fc_perusahaan' => 'nama_perusahaan',
		'fc_email'      => 'email',
		'fc_hp'         => 'no_hp',
		'fc_peserta'    => 'jumlah_peserta',
	);

	if ( ! isset( $map[ $column ] ) ) {
		return;
	}

	$value = fc_pendaftaran_meta( $post_id, $map[ $column ] );

	if ( 'fc_email' === $column && $value ) {
		printf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $value ), esc_html( $value ) );
		return;
	}

	echo esc_html( $value ? $value : '—' );
}
add_action( 'manage_pendaftaran_posts_custom_column', 'fc_pendaftaran_column_content', 10, 2 );

/**
 * Read a stored registration value.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Field key without prefix.
 * @return string
 */
function fc_pendaftaran_meta( $post_id, $key ) {
	$value = get_post_meta( $post_id, 'fc_' . $key, true );

	return is_string( $value ) ? $value : '';
}

/**
 * Read-only detail box on the registration editor.
 */
function fc_add_pendaftaran_meta_box() {
	add_meta_box(
		'fc_pendaftaran_detail',
		__( 'Detail Pendaftaran', 'fresh-consultant' ),
		'fc_render_pendaftaran_meta_box',
		'pendaftaran',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_add_pendaftaran_meta_box' );

/**
 * Render the registration detail box.
 *
 * @param WP_Post $post Current post.
 */
function fc_render_pendaftaran_meta_box( $post ) {
	echo '<table class="widefat striped">';

	foreach ( fc_registration_fields() as $key => $field ) {
		printf(
			'<tr><th scope="row" style="width:180px">%1$s</th><td>%2$s</td></tr>',
			esc_html( $field['label'] ),
			nl2br( esc_html( fc_pendaftaran_meta( $post->ID, $key ) ) )
		);
	}

	printf(
		'<tr><th scope="row">%1$s</th><td>%2$s</td></tr>',
		esc_html__( 'Halaman asal', 'fresh-consultant' ),
		esc_html( fc_pendaftaran_meta( $post->ID, 'sumber_url' ) )
	);

	echo '</table>';
}
