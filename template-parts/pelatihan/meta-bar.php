<?php
/**
 * Single pelatihan meta bar: date, method/place, location.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_post_id   = get_the_ID();
$fc_date      = fc_pelatihan_date_range( $fc_post_id );
$fc_sertifikasi = fc_pelatihan_term_name( $fc_post_id, 'sertifikasi' );
$fc_method    = fc_pelatihan_badge( $fc_post_id );
$fc_location  = fc_pelatihan_location( $fc_post_id );

$items = array(
	array(
		'icon'  => 'calendar',
		'label' => __( 'Tanggal', 'fresh-consultant' ),
		'value' => $fc_date,
	),
	array(
		'icon'  => 'clock',
		'label' => __( 'Metode', 'fresh-consultant' ),
		'value' => $fc_method ? $fc_method : $fc_sertifikasi,
	),
	array(
		'icon'  => 'pin',
		'label' => __( 'Lokasi', 'fresh-consultant' ),
		'value' => $fc_location,
	),
);
?>
<div class="mt-8 grid divide-y divide-line rounded-2xl border border-line bg-white sm:grid-cols-3 sm:divide-x sm:divide-y-0">
	<?php foreach ( $items as $fc_item ) : ?>
		<div class="flex items-center gap-3 px-5 py-4">
			<span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-band text-primary" aria-hidden="true">
				<?php echo fc_icon( $fc_item['icon'], 'h-4 w-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?>
			</span>
			<span class="min-w-0">
				<span class="block text-[11px] font-semibold uppercase tracking-wide text-muted"><?php echo esc_html( $fc_item['label'] ); ?></span>
				<span class="block truncate text-sm font-medium text-ink"><?php echo esc_html( $fc_item['value'] ? $fc_item['value'] : '—' ); ?></span>
			</span>
		</div>
	<?php endforeach; ?>
</div>
