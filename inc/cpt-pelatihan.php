<?php
/**
 * Pelatihan post type and taxonomies.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the pelatihan post type and its taxonomies.
 */
function fc_register_pelatihan() {
	register_post_type(
		'pelatihan',
		array(
			'labels'        => array(
				'name'               => __( 'Pelatihan', 'fresh-consultant' ),
				'singular_name'      => __( 'Pelatihan', 'fresh-consultant' ),
				'add_new'            => __( 'Tambah Pelatihan', 'fresh-consultant' ),
				'add_new_item'       => __( 'Tambah Pelatihan Baru', 'fresh-consultant' ),
				'edit_item'          => __( 'Edit Pelatihan', 'fresh-consultant' ),
				'new_item'           => __( 'Pelatihan Baru', 'fresh-consultant' ),
				'view_item'          => __( 'Lihat Pelatihan', 'fresh-consultant' ),
				'search_items'       => __( 'Cari Pelatihan', 'fresh-consultant' ),
				'not_found'          => __( 'Belum ada pelatihan.', 'fresh-consultant' ),
				'not_found_in_trash' => __( 'Tidak ada pelatihan di trash.', 'fresh-consultant' ),
				'all_items'          => __( 'Semua Pelatihan', 'fresh-consultant' ),
				'menu_name'          => __( 'Pelatihan', 'fresh-consultant' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'menu_position' => 20,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'rewrite'       => array(
				'slug'       => 'pelatihan',
				'with_front' => false,
			),
			'show_in_rest'  => true,
		)
	);

	$taxonomies = array(
		'kategori'    => array(
			'label' => __( 'Kategori', 'fresh-consultant' ),
			'slug'  => 'kategori-pelatihan',
		),
		'metode'      => array(
			'label' => __( 'Metode', 'fresh-consultant' ),
			'slug'  => 'metode',
		),
		'sertifikasi' => array(
			'label' => __( 'Sertifikasi', 'fresh-consultant' ),
			'slug'  => 'sertifikasi',
		),
		'lokasi'      => array(
			'label' => __( 'Lokasi', 'fresh-consultant' ),
			'slug'  => 'lokasi',
		),
	);

	foreach ( $taxonomies as $name => $taxonomy ) {
		register_taxonomy(
			$name,
			'pelatihan',
			array(
				'labels'            => array(
					'name'          => $taxonomy['label'],
					'singular_name' => $taxonomy['label'],
				),
				'public'            => true,
				'hierarchical'      => 'kategori' === $name,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => $taxonomy['slug'],
					'with_front' => false,
				),
			)
		);
	}
}
add_action( 'init', 'fc_register_pelatihan' );

/**
 * Create the two section terms the homepage relies on.
 *
 * Runs once when the theme is activated so the homepage sections work without
 * manual setup. Existing terms are left untouched.
 */
function fc_seed_pelatihan_terms() {
	if ( ! taxonomy_exists( 'sertifikasi' ) ) {
		return;
	}

	$terms = array(
		'sertifikasi'     => __( 'Sertifikasi', 'fresh-consultant' ),
		'non-sertifikasi' => __( 'Non Sertifikasi', 'fresh-consultant' ),
	);

	foreach ( $terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'sertifikasi' ) ) {
			wp_insert_term( $name, 'sertifikasi', array( 'slug' => $slug ) );
		}
	}
}
