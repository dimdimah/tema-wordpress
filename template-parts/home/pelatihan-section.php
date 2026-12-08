<?php
/**
 * Homepage pelatihan section (Sertifikasi / Non Sertifikasi).
 *
 * @package FreshConsultant
 *
 * @var array $args {
 *     @type string $title     Section heading.
 *     @type string $term_slug Sertifikasi taxonomy slug to filter by.
 *     @type string $page_var  Query var for section pagination.
 *     @type string $tone      "plain" or "band".
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_title  = isset( $args['title'] ) ? $args['title'] : '';
$fc_term   = isset( $args['term_slug'] ) ? $args['term_slug'] : '';
$fc_pvar   = isset( $args['page_var'] ) ? $args['page_var'] : '';
$fc_tone   = isset( $args['tone'] ) ? $args['tone'] : 'plain';
$fc_query  = fc_pelatihan_section_query( $fc_term, fc_section_page( $fc_pvar ) );
$fc_bg     = 'band' === $fc_tone ? 'bg-band' : 'bg-white';
$fc_empty  = fc_get_option( 'empty_pelatihan_text', __( 'Belum ada pelatihan pada bagian ini.', 'fresh-consultant' ) );
?>
<section class="<?php echo esc_attr( $fc_bg ); ?> py-10 lg:py-14" aria-labelledby="<?php echo esc_attr( 'fc-section-' . sanitize_title( $fc_term ? $fc_term : 'pelatihan' ) ); ?>">
	<div class="container-page">
		<?php if ( $fc_title ) : ?>
			<h2 id="<?php echo esc_attr( 'fc-section-' . sanitize_title( $fc_term ? $fc_term : 'pelatihan' ) ); ?>" class="text-2xl font-bold text-ink lg:text-3xl">
				<?php echo esc_html( $fc_title ); ?>
			</h2>
		<?php endif; ?>

		<?php if ( $fc_query->have_posts() ) : ?>
			<div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
				<?php
				while ( $fc_query->have_posts() ) :
					$fc_query->the_post();
					get_template_part( 'template-parts/pelatihan/card' );
				endwhile;
				?>
			</div>

			<?php
			fc_section_pagination( $fc_query, $fc_pvar );
			wp_reset_postdata();
			?>
		<?php else : ?>
			<p class="mt-6 rounded-2xl border border-dashed border-line bg-white px-6 py-10 text-center text-sm text-muted">
				<?php echo esc_html( $fc_empty ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>
