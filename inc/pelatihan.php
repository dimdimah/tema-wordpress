<?php
/**
 * Pelatihan data helpers used by cards, filters and templates.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a pelatihan meta value.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key without the fc_ prefix.
 * @param mixed  $default Fallback value.
 * @return mixed
 */
function fc_pelatihan_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( $post_id, 'fc_' . $key, true );

	return ( '' === $value || null === $value ) ? $default : $value;
}

/**
 * First term name of a taxonomy for a pelatihan post.
 *
 * @param int    $post_id  Post ID.
 * @param string $taxonomy Taxonomy name.
 * @return string
 */
function fc_pelatihan_term_name( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '';
	}

	return $terms[0]->name;
}

/**
 * Training date formatted for display, falling back to the publish date.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function fc_pelatihan_date( $post_id ) {
	$raw = fc_pelatihan_meta( $post_id, 'tanggal_mulai' );

	if ( $raw ) {
		$timestamp = strtotime( $raw );

		if ( $timestamp ) {
			return date_i18n( 'j F Y', $timestamp );
		}
	}

	return get_the_date( 'j F Y', $post_id );
}

/**
 * Location label for a card: taxonomy term, then free text meta.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function fc_pelatihan_location( $post_id ) {
	$term = fc_pelatihan_term_name( $post_id, 'lokasi' );

	return $term ? $term : fc_pelatihan_meta( $post_id, 'lokasi_teks' );
}

/**
 * Badge label shown on the card (e.g. "Online").
 *
 * @param int $post_id Post ID.
 * @return string
 */
function fc_pelatihan_badge( $post_id ) {
	return fc_pelatihan_term_name( $post_id, 'metode' );
}

/**
 * "Kategori | Lokasi" meta line for a card.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function fc_pelatihan_meta_line( $post_id ) {
	$parts = array_filter(
		array(
			fc_pelatihan_term_name( $post_id, 'kategori' ),
			fc_pelatihan_location( $post_id ),
		)
	);

	return implode( ' | ', $parts );
}

/**
 * Render a taxonomy <select> for the filter form.
 *
 * @param string $taxonomy  Taxonomy name.
 * @param string $name      Field name.
 * @param string $label     Placeholder label.
 * @param string $selected  Currently selected slug.
 * @param string $all_label Label for the "all" option; empty hides it.
 */
function fc_terms_dropdown( $taxonomy, $name, $label, $selected = '', $all_label = '' ) {
	if ( ! taxonomy_exists( $taxonomy ) ) {
		return;
	}

	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
		)
	);

	echo '<div class="relative">';
	echo '<label class="sr-only" for="fc-filter-' . esc_attr( $name ) . '">' . esc_html( $label ) . '</label>';
	echo '<select id="fc-filter-' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '" class="fc-select fc-select--chip">';

	if ( $all_label ) {
		echo '<option value="">' . esc_html( $all_label ) . '</option>';
	} else {
		echo '<option value="">' . esc_html( $label ) . '</option>';
	}

	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			printf(
				'<option value="%1$s"%2$s>%3$s</option>',
				esc_attr( $term->slug ),
				selected( $selected, $term->slug, false ),
				esc_html( $term->name )
			);
		}
	}

	echo '</select>';
	echo '</div>';
}

/**
 * Query pelatihan posts for a homepage section.
 *
 * @param string $sertifikasi_slug Taxonomy term slug for the sertifikasi taxonomy.
 * @param int    $page            Page number.
 * @param int    $per_page        Posts per page.
 * @return WP_Query
 */
function fc_pelatihan_section_query( $sertifikasi_slug, $page = 1, $per_page = 12 ) {
	$args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => max( 1, (int) $page ),
	);

	if ( $sertifikasi_slug ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'sertifikasi',
				'field'    => 'slug',
				'terms'    => $sertifikasi_slug,
			),
		);
	}

	return new WP_Query( $args );
}

/**
 * Pagination for a section query.
 *
 * Section paging uses its own query var so the two homepage sections can page
 * independently, e.g. ?sertifikasi_page=2.
 *
 * @param WP_Query $query    Section query.
 * @param string   $page_var Query var that drives this section's page.
 */
function fc_section_pagination( $query, $page_var ) {
	$total = (int) $query->max_num_pages;

	if ( $total < 2 ) {
		return;
	}

	$current = min( (int) $query->max_num_pages, fc_section_page( $page_var ) );
	$first   = 1;
	$last    = $total;
	$pages   = range( max( $first, $current - 2 ), min( $last, $current + 2 ) );

	$url = static function ( $page ) use ( $page_var ) {
		if ( $page <= 1 ) {
			return remove_query_arg( $page_var );
		}

		return add_query_arg( $page_var, $page );
	};

	echo '<nav class="mt-10" aria-label="' . esc_attr__( 'Navigasi halaman pelatihan', 'fresh-consultant' ) . '">';
	echo '<div class="fc-pagination"><div class="nav-links">';

	if ( $current > $first ) {
		printf(
			'<a class="page-numbers prev" href="%1$s" rel="prev"><span aria-hidden="true">&lsaquo;</span><span class="sr-only">%2$s</span></a>',
			esc_url( $url( $current - 1 ) ),
			esc_html__( 'Sebelumnya', 'fresh-consultant' )
		);
	}

	foreach ( $pages as $page ) {
		if ( $page === $current ) {
			printf(
				'<span class="page-numbers current" aria-current="page">%s</span>',
				esc_html( number_format_i18n( $page ) )
			);
			continue;
		}

		printf(
			'<a class="page-numbers" href="%1$s">%2$s</a>',
			esc_url( $url( $page ) ),
			esc_html( number_format_i18n( $page ) )
		);
	}

	if ( $current < $last ) {
		printf(
			'<a class="page-numbers next" href="%1$s" rel="next"><span aria-hidden="true">&rsaquo;</span><span class="sr-only">%2$s</span></a>',
			esc_url( $url( $current + 1 ) ),
			esc_html__( 'Berikutnya', 'fresh-consultant' )
		);
	}

	echo '</div></div></nav>';
}

/**
 * Requested page for a section var.
 *
 * @param string $page_var Query var name.
 * @return int
 */
function fc_section_page( $page_var ) {
	return max( 1, (int) get_query_var( $page_var ) );
}

/**
 * Register the section pagination query vars.
 *
 * @param array $vars Public query vars.
 * @return array
 */
function fc_register_query_vars( $vars ) {
	$vars[] = 'sertifikasi_page';
	$vars[] = 'non_sertifikasi_page';

	return $vars;
}
add_filter( 'query_vars', 'fc_register_query_vars' );

/**
 * Apply homepage filters, sorting and result count to the pelatihan archive.
 *
 * Taxonomy filters and ?s are resolved by WordPress core; this adds the
 * "urutan" sort and the 12-per-page listing used by the design.
 *
 * @param WP_Query $query Main query.
 */
function fc_pelatihan_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( ! $query->is_post_type_archive( 'pelatihan' ) && ! $query->is_tax( array( 'kategori', 'metode', 'sertifikasi', 'lokasi' ) ) ) {
		return;
	}

	$query->set( 'posts_per_page', 12 );

	$order = isset( $_GET['urutan'] ) ? sanitize_key( wp_unslash( $_GET['urutan'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only sort.

	if ( 'judul' === $order ) {
		$query->set( 'orderby', 'title' );
		$query->set( 'order', 'ASC' );
	} elseif ( 'terbaru' === $order ) {
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'fc_pelatihan_archive_query' );
