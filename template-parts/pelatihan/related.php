<?php
/**
 * Related pelatihan, excluding the current entry.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_post_id = get_the_ID();
$fc_terms   = wp_get_post_terms( $fc_post_id, 'kategori', array( 'fields' => 'ids' ) );
$fc_args    = array(
	'post_type'           => 'pelatihan',
	'posts_per_page'      => 3,
	'post__not_in'        => array( $fc_post_id ),
	'ignore_sticky_posts' => true,
);

if ( ! is_wp_error( $fc_terms ) && $fc_terms ) {
	$fc_args['tax_query'] = array(
		array(
			'taxonomy' => 'kategori',
			'field'    => 'term_id',
			'terms'    => $fc_terms,
		),
	);
}

$fc_related = new WP_Query( $fc_args );

if ( ! $fc_related->have_posts() ) {
	wp_reset_postdata();
	return;
}
?>
<section class="bg-band py-14" aria-labelledby="fc-related-heading">
	<div class="container-page">
		<h2 id="fc-related-heading" class="text-2xl font-bold text-ink"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>

		<div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
			<?php
			while ( $fc_related->have_posts() ) :
				$fc_related->the_post();
				get_template_part( 'template-parts/pelatihan/card' );
			endwhile;
			?>
		</div>
	</div>
</section>
<?php
wp_reset_postdata();
