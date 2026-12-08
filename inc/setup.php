<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and navigation menus.
 */
function fc_theme_setup() {
	load_theme_textdomain( 'fresh-consultant', FC_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'custom-header',
		array(
			'width'       => 1920,
			'height'      => 900,
			'flex-width'  => true,
			'flex-height' => true,
			'header-text' => false,
			'uploads'     => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama', 'fresh-consultant' ),
			'footer'  => __( 'Menu Footer', 'fresh-consultant' ),
		)
	);

	// Rasio kartu pelatihan mengikuti desain (thumbnail mendatar).
	add_image_size( 'fc-card', 400, 280, true );
	add_image_size( 'fc-hero', 1600, 900, true );
}
add_action( 'after_setup_theme', 'fc_theme_setup' );

/**
 * Content width for oEmbeds and wide blocks.
 */
function fc_content_width() {
	$GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'fc_content_width', 0 );

/**
 * Pages the theme needs in order to work right after activation.
 *
 * Existing pages with the same slug are reused, never overwritten.
 *
 * @return array<string, int> Map of slug to page ID.
 */
function fc_activation_pages() {
	$definitions = array(
		'beranda'      => __( 'Beranda', 'fresh-consultant' ),
		'tentang-kami' => __( 'Tentang Kami', 'fresh-consultant' ),
		'kontak'       => __( 'Kontak', 'fresh-consultant' ),
		'artikel'      => __( 'Artikel', 'fresh-consultant' ),
		'aktivitas'    => __( 'Aktivitas', 'fresh-consultant' ),
		'pendaftaran'  => __( 'Pendaftaran Pelatihan', 'fresh-consultant' ),
	);

	$ids = array();

	foreach ( $definitions as $slug => $title ) {
		$page = get_page_by_path( $slug );

		if ( $page instanceof WP_Post ) {
			$ids[ $slug ] = (int) $page->ID;
		} else {
			$id = wp_insert_post(
				array(
					'post_type'      => 'page',
					'post_status'    => 'publish',
					'post_title'     => $title,
					'post_name'      => $slug,
					'post_content'   => '',
					'comment_status' => 'closed',
					'ping_status'    => 'closed',
				),
				true
			);

			if ( is_wp_error( $id ) ) {
				continue;
			}

			$ids[ $slug ] = (int) $id;
		}

		if ( 'pendaftaran' === $slug && isset( $ids[ $slug ] ) ) {
			update_post_meta( $ids[ $slug ], '_wp_page_template', 'page-pendaftaran.php' );
		}
	}

	return $ids;
}

/**
 * Create a usable primary/footer menu when the site has none assigned yet.
 *
 * @param array<string, int> $ids Page IDs from fc_activation_pages().
 */
function fc_activation_menus( $ids ) {
	$locations = get_theme_mod( 'nav_menu_locations' );

	if ( is_array( $locations ) && ! empty( $locations['primary'] ) ) {
		return;
	}

	$menu_id = wp_create_nav_menu( __( 'Menu Utama', 'fresh-consultant' ) );

	if ( is_wp_error( $menu_id ) || ! $menu_id ) {
		return;
	}

	$items = array(
		array( 'slug' => 'beranda', 'position' => 1 ),
		array( 'slug' => 'tentang-kami', 'position' => 2 ),
		array( 'type' => 'archive', 'position' => 3 ),
		array( 'slug' => 'artikel', 'position' => 4 ),
		array( 'slug' => 'aktivitas', 'position' => 5 ),
		array( 'slug' => 'kontak', 'position' => 6 ),
	);

	foreach ( $items as $item ) {
		if ( isset( $item['type'] ) && 'archive' === $item['type'] ) {
			$url = get_post_type_archive_link( 'pelatihan' );

			if ( ! $url ) {
				continue;
			}

			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => __( 'Pelatihan', 'fresh-consultant' ),
					'menu-item-type'      => 'custom',
					'menu-item-url'       => $url,
					'menu-item-position'  => $item['position'],
					'menu-item-status'    => 'publish',
				)
			);

			continue;
		}

		if ( ! isset( $ids[ $item['slug'] ] ) ) {
			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => get_the_title( $ids[ $item['slug'] ] ),
				'menu-item-type'      => 'post_type',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $ids[ $item['slug'] ],
				'menu-item-position'  => $item['position'],
				'menu-item-status'    => 'publish',
			)
		);
	}

	set_theme_mod(
		'nav_menu_locations',
		array(
			'primary' => (int) $menu_id,
			'footer'  => (int) $menu_id,
		)
	);
}

/**
 * One-time setup when the theme is activated on a fresh WordPress install.
 *
 * Creates the pages and menu the templates expect, enables pretty permalinks,
 * seeds homepage terms and flushes rewrite rules so /pelatihan/ works immediately.
 *
 * @param WP_Theme|null $old_theme Previously active theme.
 */
function fc_theme_activation( $old_theme = null ) {
	fc_register_pelatihan();

	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	$ids = fc_activation_pages();

	fc_seed_pelatihan_terms();
	fc_activation_menus( $ids );

	if ( 'posts' === get_option( 'show_on_front' ) && isset( $ids['beranda'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['beranda'] );
	}

	// after_switch_theme can run before init, when $wp_rewrite is not ready yet.
	// Flush on the next init instead, once all post types are registered.
	set_transient( 'fc_flush_rewrite_rules', 1, MINUTE_IN_SECONDS );
}
add_action( 'after_switch_theme', 'fc_theme_activation' );

/**
 * Flush rewrite rules once after activation, on the first request that has
 * already registered the theme post types.
 */
function fc_flush_rewrite_rules_after_activation() {
	if ( ! get_transient( 'fc_flush_rewrite_rules' ) ) {
		return;
	}

	delete_transient( 'fc_flush_rewrite_rules' );
	flush_rewrite_rules( false );
}
add_action( 'init', 'fc_flush_rewrite_rules_after_activation', 20 );
