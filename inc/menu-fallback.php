<?php
/**
 * Graceful menu fallbacks used when no menu is assigned yet.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default primary navigation (Beranda, Tentang Kami, Pelatihan, Artikel, Aktivitas, Kontak).
 *
 * Tokens start with "fc-" so the theme styles them statically.
 *
 * @param array $args WP nav menu args.
 */
function fc_menu_fallback( $args = array() ) {
	$items = fc_default_menu_items();

	if ( ! $items ) {
		return;
	}

	echo '<ul class="' . esc_attr( isset( $args['menu_class'] ) ? $args['menu_class'] : 'site-nav__list' ) . '">';

	foreach ( $items as $item ) {
		echo '<li class="fc-menu-item">';
		echo '<a class="fc-menu-link" href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['title'] ) . '</a>';
		echo '</li>';
	}

	echo '</ul>';
}

/**
 * Footer navigation fallback.
 *
 * @param array $args WP nav menu args.
 */
function fc_footer_menu_fallback( $args = array() ) {
	$items = fc_default_menu_items();

	if ( ! $items ) {
		return;
	}

	echo '<ul class="' . esc_attr( isset( $args['menu_class'] ) ? $args['menu_class'] : 'site-footer__nav' ) . '">';

	foreach ( $items as $item ) {
		if ( 'Pelatihan' === $item['title'] && ! fc_pelatihan_archive_url() ) {
			continue;
		}

		echo '<li>';
		echo '<a class="text-slate-400 transition hover:text-white" href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['title'] ) . '</a>';
		echo '</li>';
	}

	echo '</ul>';
}

/**
 * Build default menu entries from existing pages when available.
 *
 * @return array<int, array{title: string, url: string}>
 */
function fc_default_menu_items() {
	$candidates = array(
		'Beranda'      => home_url( '/' ),
		'Tentang Kami' => fc_page_url( 'tentang-kami' ),
		'Pelatihan'    => fc_pelatihan_archive_url(),
		'Artikel'      => fc_page_url( 'artikel' ),
		'Aktivitas'    => fc_page_url( 'aktivitas' ),
		'Kontak'       => fc_page_url( 'kontak' ),
	);

	$items = array();

	foreach ( $candidates as $title => $url ) {
		if ( ! $url ) {
			continue;
		}

		$items[] = array(
			'title' => $title,
			'url'   => $url,
		);
	}

	return $items;
}

/**
 * Permalink of a published page by slug, or an empty string.
 *
 * @param string $slug Page slug.
 * @return string
 */
function fc_page_url( $slug ) {
	$page = get_page_by_path( $slug );

	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}

	return '';
}
