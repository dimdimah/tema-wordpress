<?php
/**
 * Front-end assets.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue compiled Tailwind CSS and theme JavaScript.
 */
function fc_enqueue_assets() {
	$css_path = FC_THEME_DIR . '/assets/css/main.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : FC_THEME_VERSION;

	wp_enqueue_style(
		'fc-main',
		FC_THEME_URI . '/assets/css/main.css',
		array(),
		$css_ver
	);

	wp_add_inline_style( 'fc-main', fc_navbar_inline_css() );

	$js_path = FC_THEME_DIR . '/assets/js/main.js';
	$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : FC_THEME_VERSION;

	wp_enqueue_script(
		'fc-main',
		FC_THEME_URI . '/assets/js/main.js',
		array(),
		$js_ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$data = apply_filters(
		'fc_theme_script_data',
		array(
			'homeUrl' => esc_url( home_url( '/' ) ),
		)
	);

	wp_localize_script( 'fc-main', 'fcTheme', $data );

	$form_path = FC_THEME_DIR . '/assets/js/registration.js';

	if ( file_exists( $form_path ) ) {
		wp_enqueue_script(
			'fc-registration',
			FC_THEME_URI . '/assets/js/registration.js',
			array( 'fc-main' ),
			(string) filemtime( $form_path ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	$steps_path = FC_THEME_DIR . '/assets/js/steps.js';

	if ( file_exists( $steps_path ) ) {
		wp_enqueue_script(
			'fc-steps',
			FC_THEME_URI . '/assets/js/steps.js',
			array( 'fc-registration' ),
			(string) filemtime( $steps_path ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );
