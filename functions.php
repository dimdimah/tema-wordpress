<?php
/**
 * Fresh Consultant theme bootstrap.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_THEME_VERSION', '1.0.0' );
define( 'FC_THEME_DIR', get_template_directory() );
define( 'FC_THEME_URI', get_template_directory_uri() );

require FC_THEME_DIR . '/inc/setup.php';
require FC_THEME_DIR . '/inc/enqueue.php';
require FC_THEME_DIR . '/inc/icons.php';
require FC_THEME_DIR . '/inc/customizer.php';
require FC_THEME_DIR . '/inc/menu-fallback.php';
require FC_THEME_DIR . '/inc/template-tags.php';
require FC_THEME_DIR . '/inc/cpt-pelatihan.php';
require FC_THEME_DIR . '/inc/pelatihan.php';
require FC_THEME_DIR . '/inc/pelatihan-dates.php';
require FC_THEME_DIR . '/inc/meta-pelatihan.php';
require FC_THEME_DIR . '/inc/cpt-pendaftaran.php';
require FC_THEME_DIR . '/inc/form-handler.php';
