<?php
/**
 * Front page template.
 *
 * @package FreshConsultant
 */

$GLOBALS['fc_header_overlay'] = true;

get_header();
?>

<?php get_template_part( 'template-parts/home/hero' ); ?>

<?php get_template_part( 'template-parts/home/search-filter' ); ?>

<?php
get_template_part(
	'template-parts/home/pelatihan-section',
	null,
	array(
		'title'     => fc_get_option( 'home_sertifikasi_title', __( 'Sertifikasi', 'fresh-consultant' ) ),
		'term_slug' => 'sertifikasi',
		'page_var'  => 'sertifikasi_page',
		'tone'      => 'plain',
	)
);

get_template_part(
	'template-parts/home/pelatihan-section',
	null,
	array(
		'title'     => fc_get_option( 'home_non_sertifikasi_title', __( 'Non Sertifikasi', 'fresh-consultant' ) ),
		'term_slug' => 'non-sertifikasi',
		'page_var'  => 'non_sertifikasi_page',
		'tone'      => 'band',
	)
);
?>

<?php
get_footer();
