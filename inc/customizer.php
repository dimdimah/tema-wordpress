<?php
/**
 * Customizer settings for site-wide content used by header/footer.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a theme option with a default.
 *
 * @param string $key     Option key without the fc_ prefix.
 * @param string $default Default value.
 * @return string
 */
function fc_get_option( $key, $default = '' ) {
	$value = get_theme_mod( 'fc_' . $key, $default );

	return is_string( $value ) ? $value : $default;
}

/**
 * Normalize a customizer color to a 6-digit hex value.
 *
 * @param string $color Possible hex color.
 * @return string Valid hex color, or an empty string when invalid.
 */
function fc_normalize_hex_color( $color ) {
	$color = is_string( $color ) ? ltrim( $color, '#' ) : '';

	if ( preg_match( '/^[0-9a-f]{3}$/i', $color ) ) {
		$color = implode( '', array_map( static function ( $digit ) {
			return $digit . $digit;
		}, str_split( $color ) ) );
	}

	if ( ! preg_match( '/^[0-9a-f]{6}$/i', $color ) ) {
		return '';
	}

	return '#' . strtolower( $color );
}

/**
 * Blend a hex color toward another one.
 *
 * @param string $color   Base color.
 * @param string $target  Color to blend toward.
 * @param int    $percent Amount of target color, 0–100.
 * @return string Blended hex color, or an empty string for invalid input.
 */
function fc_mix_hex_color( $color, $target, $percent ) {
	$color  = fc_normalize_hex_color( $color );
	$target = fc_normalize_hex_color( $target );

	if ( ! $color || ! $target ) {
		return '';
	}

	$percent = max( 0, min( 100, (int) $percent ) );
	$out     = '#';

	foreach ( array( 1, 3, 5 ) as $offset ) {
		$from = hexdec( substr( $color, $offset, 2 ) );
		$to   = hexdec( substr( $target, $offset, 2 ) );
		$out .= sprintf( '%02x', (int) round( $from * ( 100 - $percent ) / 100 + $to * $percent / 100 ) );
	}

	return $out;
}

/**
 * Accent palette derived from the customizer accent color.
 *
 * @return array{primary: string, dark: string, light: string}
 */
function fc_accent_colors() {
	$accent = fc_normalize_hex_color( fc_get_option( 'accent', '#1d4ed8' ) );

	if ( ! $accent ) {
		$accent = '#1d4ed8';
	}

	return array(
		'primary' => $accent,
		'dark'    => fc_mix_hex_color( $accent, '#000000', 20 ),
		'light'   => fc_mix_hex_color( $accent, '#ffffff', 85 ),
	);
}

/**
 * Navbar colors. Foreground is picked from the background luminance so text
 * stays readable when a dark background is chosen in the customizer.
 *
 * @return array{bg: string, text: string, accent: string, logo_filter: string}
 */
function fc_navbar_colors() {
	$accent = fc_accent_colors();
	$bg     = fc_normalize_hex_color( fc_get_option( 'navbar_bg', '#ffffff' ) );

	if ( ! $bg ) {
		$bg = '#ffffff';
	}

	$r = hexdec( substr( $bg, 1, 2 ) );
	$g = hexdec( substr( $bg, 3, 2 ) );
	$b = hexdec( substr( $bg, 5, 2 ) );

	$dark = ( ( $r * 299 + $g * 587 + $b * 114 ) / 1000 ) < 150;

	return array(
		'bg'          => $bg,
		'text'        => $dark ? '#ffffff' : '#0b1b33',
		'accent'      => $dark ? $accent['light'] : $accent['primary'],
		'logo_filter' => $dark ? 'brightness(0) invert(1)' : 'none',
	);
}

/**
 * Inline CSS for the customizer navbar colors.
 *
 * Left unlayered so it wins over Tailwind utilities in the compiled main.css.
 *
 * @return string
 */
function fc_navbar_inline_css() {
	$colors = fc_navbar_colors();
	$accent = fc_accent_colors();

	return sprintf(
		':root{--color-primary:%1$s;--color-primary-dark:%2$s;--color-primary-light:%3$s;--fc-navbar-bg:%4$s;--fc-navbar-text:%5$s;--fc-navbar-accent:%6$s;--fc-logo-filter:%7$s}'
		. '.site-header--solid{background-color:var(--fc-navbar-bg)}'
		. '.site-header--solid .custom-logo{filter:var(--fc-logo-filter)}'
		. '.site-header--solid .site-nav__list a,.site-header--solid .fc-menu-link,.site-header--solid .site-title{color:var(--fc-navbar-text)}'
		. '.site-header--solid .site-nav__list a:hover,.site-header--solid .fc-menu-link:hover,.site-header--solid .site-nav__list .current-menu-item>a,.site-header--solid .site-nav__list .current_page_item>a,.site-header--solid .site-nav__list .current-menu-ancestor>a{color:var(--fc-navbar-accent)}'
		. '.site-header--solid .site-title span+span{color:var(--fc-navbar-accent)}'
		. '.site-header--solid .site-nav__search,.site-header--solid .site-nav__toggle{color:var(--fc-navbar-text);border-color:currentColor;opacity:.65}'
		. '.site-header--solid .site-nav__search:hover,.site-header--solid .site-nav__toggle:hover{color:var(--fc-navbar-accent);border-color:var(--fc-navbar-accent);opacity:1}',
		esc_attr( $accent['primary'] ),
		esc_attr( $accent['dark'] ),
		esc_attr( $accent['light'] ),
		esc_attr( $colors['bg'] ),
		esc_attr( $colors['text'] ),
		esc_attr( $colors['accent'] ),
		esc_attr( $colors['logo_filter'] )
	);
}

/**
 * URL for the "Hubungi Kami" call to action.
 *
 * Prefers a published page with the "kontak" slug, then the customizer.
 *
 * @return string
 */
function fc_contact_url() {
	static $url = null;

	if ( null !== $url ) {
		return $url;
	}

	$page = get_page_by_path( 'kontak' );

	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		$url = get_permalink( $page );
		return $url;
	}

	$fallback = fc_get_option( 'contact_url', '' );
	$url      = $fallback ? $fallback : home_url( '/' );

	return $url;
}

/**
 * Social links configured in the customizer.
 *
 * @return array<int, array{label: string, url: string, icon: string}>
 */
function fc_get_social_links() {
	$networks = array(
		'linkedin'  => __( 'LinkedIn', 'fresh-consultant' ),
		'instagram' => __( 'Instagram', 'fresh-consultant' ),
		'facebook'  => __( 'Facebook', 'fresh-consultant' ),
		'youtube'   => __( 'YouTube', 'fresh-consultant' ),
		'tiktok'    => __( 'TikTok', 'fresh-consultant' ),
	);

	$links = array();

	foreach ( $networks as $key => $label ) {
		$url = fc_get_option( 'social_' . $key, '' );

		if ( ! $url ) {
			continue;
		}

		$links[] = array(
			'label' => $label,
			'url'   => $url,
			'icon'  => $key,
		);
	}

	return $links;
}

/**
 * Register customizer sections.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function fc_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'fc_navbar',
		array(
			'title'       => __( 'Fresh Consultant — Warna', 'fresh-consultant' ),
			'description' => __( 'Warna latar navbar (halaman dalam) dan warna aksen seluruh tema. Header transparan di beranda tetap mengikuti gambar hero.', 'fresh-consultant' ),
			'priority'    => 28,
		)
	);

	$wp_customize->add_setting(
		'fc_navbar_bg',
		array(
			'default'           => '#ffffff',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'fc_navbar_bg',
			array(
				'label'   => __( 'Warna latar navbar', 'fresh-consultant' ),
				'section' => 'fc_navbar',
			)
		)
	);

	$wp_customize->add_setting(
		'fc_accent',
		array(
			'default'           => '#1d4ed8',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'fc_accent',
			array(
				'label'   => __( 'Warna aksen', 'fresh-consultant' ),
				'section' => 'fc_navbar',
			)
		)
	);

	$wp_customize->add_section(
		'fc_hero',
		array(
			'title'       => __( 'Fresh Consultant — Hero Beranda', 'fresh-consultant' ),
			'description' => __( 'Gambar latar diambil dari Appearance → Header. Isi teks di bawah untuk mengganti tulisan hero.', 'fresh-consultant' ),
			'priority'    => 29,
		)
	);

	$hero_fields = array(
		'hero_eyebrow' => array(
			'label'   => __( 'Teks kecil di atas judul', 'fresh-consultant' ),
			'default' => 'Program Pelatihan',
			'type'    => 'text',
		),
		'hero_heading' => array(
			'label'   => __( 'Judul hero', 'fresh-consultant' ),
			'default' => 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional',
			'type'    => 'textarea',
		),
	);

	foreach ( $hero_fields as $key => $field ) {
		$wp_customize->add_setting(
			'fc_' . $key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'fc_' . $key,
			array(
				'label'   => $field['label'],
				'section' => 'fc_hero',
				'type'    => $field['type'],
			)
		);
	}

	$wp_customize->add_section(
		'fc_company',
		array(
			'title'    => __( 'Fresh Consultant — Informasi Perusahaan', 'fresh-consultant' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'company_name' => __( 'Nama perusahaan', 'fresh-consultant' ),
		'address'      => __( 'Alamat', 'fresh-consultant' ),
		'phone'        => __( 'Nomor telepon', 'fresh-consultant' ),
		'email'        => __( 'Email', 'fresh-consultant' ),
		'contact_url'  => __( 'URL tombol "Hubungi Kami"', 'fresh-consultant' ),
	);

	$sanitizers = array(
		'contact_url' => 'esc_url_raw',
		'email'       => 'sanitize_email',
	);

	foreach ( $fields as $key => $label ) {
		$wp_customize->add_setting(
			'fc_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => isset( $sanitizers[ $key ] ) ? $sanitizers[ $key ] : 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'fc_' . $key,
			array(
				'label'   => $label,
				'section' => 'fc_company',
				'type'    => 'contact_url' === $key ? 'url' : 'text',
			)
		);
	}

	$wp_customize->add_section(
		'fc_social',
		array(
			'title'    => __( 'Fresh Consultant — Media Sosial', 'fresh-consultant' ),
			'priority' => 31,
		)
	);

	$socials = array(
		'linkedin'  => 'LinkedIn',
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
	);

	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting(
			'fc_social_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'fc_social_' . $key,
			array(
				'label'   => $label,
				'section' => 'fc_social',
				'type'    => 'url',
			)
		);
	}

	$wp_customize->add_section(
		'fc_copy',
		array(
			'title'       => __( 'Fresh Consultant — Teks & Badge', 'fresh-consultant' ),
			'description' => __( 'Label tombol, judul section beranda, dan badge sertifikasi di footer.', 'fresh-consultant' ),
			'priority'    => 32,
		)
	);

	$copy_fields = array(
		'cta_label'                  => array(
			'label'   => __( 'Label tombol "Hubungi Kami"', 'fresh-consultant' ),
			'default' => 'Hubungi Kami',
		),
		'home_sertifikasi_title'     => array(
			'label'   => __( 'Judul section Sertifikasi', 'fresh-consultant' ),
			'default' => 'Sertifikasi',
		),
		'home_non_sertifikasi_title' => array(
			'label'   => __( 'Judul section Non Sertifikasi', 'fresh-consultant' ),
			'default' => 'Non Sertifikasi',
		),
		'footer_badge_label'         => array(
			'label'   => __( 'Label badge footer', 'fresh-consultant' ),
			'default' => 'Terdaftar di',
		),
		'footer_badge'               => array(
			'label'   => __( 'Teks badge footer', 'fresh-consultant' ),
			'default' => 'ALPK3 INDONESIA',
		),
	);

	foreach ( $copy_fields as $key => $field ) {
		$wp_customize->add_setting(
			'fc_' . $key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'fc_' . $key,
			array(
				'label'   => $field['label'],
				'section' => 'fc_copy',
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'fc_customize_register' );
