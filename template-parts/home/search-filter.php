<?php
/**
 * Homepage search and filter form.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_action     = fc_pelatihan_archive_url() ? fc_pelatihan_archive_url() : home_url( '/' );
$fc_search     = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only search filter.
$fc_filters    = array(
	'kategori'    => __( 'Kategori', 'fresh-consultant' ),
	'metode'      => __( 'Metode', 'fresh-consultant' ),
	'sertifikasi' => __( 'Sertifikasi', 'fresh-consultant' ),
	'lokasi'      => __( 'Lokasi', 'fresh-consultant' ),
);
$fc_selected   = array();

foreach ( array_keys( $fc_filters ) as $fc_taxonomy ) {
	$fc_selected[ $fc_taxonomy ] = isset( $_GET[ $fc_taxonomy ] ) ? sanitize_title( wp_unslash( $_GET[ $fc_taxonomy ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only filter.
}
?>
<section class="bg-white pb-4 pt-8 lg:pb-6 lg:pt-10" aria-label="<?php esc_attr_e( 'Pencarian pelatihan', 'fresh-consultant' ); ?>">
	<div class="container-page">
		<form role="search" method="get" action="<?php echo esc_url( $fc_action ); ?>" class="flex flex-col gap-3 sm:flex-row">
			<div class="relative flex-1">
				<span class="pointer-events-none absolute left-5 top-1/2 -translate-y-1/2 text-muted" aria-hidden="true">
					<?php echo fc_icon( 'search', 'h-4 w-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?>
				</span>
				<label class="screen-reader-text" for="fc-home-search"><?php esc_html_e( 'Cari pelatihan', 'fresh-consultant' ); ?></label>
				<input
					type="search"
					id="fc-home-search"
					name="s"
					class="h-12 w-full rounded-full border border-line bg-white pl-12 pr-5 text-sm text-ink outline-none placeholder:text-muted focus:border-primary"
					placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>"
					value="<?php echo esc_attr( $fc_search ); ?>"
				/>
				<input type="hidden" name="post_type" value="pelatihan" />
			</div>
			<button type="submit" class="fc-btn h-12 shrink-0 px-7">
				<?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?>
			</button>
		</form>

		<div class="mt-3 flex flex-wrap gap-2">
			<?php foreach ( $fc_filters as $fc_taxonomy => $fc_label ) : ?>
				<?php fc_terms_dropdown( $fc_taxonomy, $fc_taxonomy, $fc_label, $fc_selected[ $fc_taxonomy ], $fc_label ); ?>
			<?php endforeach; ?>

			<div class="relative">
				<label class="sr-only" for="fc-filter-urutan"><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></label>
				<select id="fc-filter-urutan" name="urutan" class="fc-select fc-select--chip">
					<option value=""><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></option>
					<option value="terbaru" <?php selected( isset( $_GET['urutan'] ) ? sanitize_key( wp_unslash( $_GET['urutan'] ) ) : '', 'terbaru' ); ?>><?php esc_html_e( 'Terbaru', 'fresh-consultant' ); ?></option>
					<option value="judul" <?php selected( isset( $_GET['urutan'] ) ? sanitize_key( wp_unslash( $_GET['urutan'] ) ) : '', 'judul' ); ?>><?php esc_html_e( 'Judul A–Z', 'fresh-consultant' ); ?></option>
				</select>
			</div>
		</div>
	</div>
</section>
