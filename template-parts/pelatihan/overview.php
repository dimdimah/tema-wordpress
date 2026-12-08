<?php
/**
 * Single pelatihan content: overview, curriculum, requirements, facilities,
 * training method and schedule.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_post_id   = get_the_ID();
$fc_modul     = fc_parse_lines( fc_pelatihan_meta( $fc_post_id, 'modul' ) );
$fc_syarat    = fc_parse_lines( fc_pelatihan_meta( $fc_post_id, 'persyaratan' ) );
$fc_fasilitas = fc_parse_lines( fc_pelatihan_meta( $fc_post_id, 'fasilitas' ) );
$fc_method    = fc_parse_lines( fc_pelatihan_meta( $fc_post_id, 'training_method' ) );
$fc_jadwal    = fc_parse_lines( fc_pelatihan_meta( $fc_post_id, 'jadwal' ) );
$fc_sections  = array(
	'kurikulum'   => __( 'Modul yang Dipelajari', 'fresh-consultant' ),
	'persyaratan' => __( 'Persyaratan Peserta', 'fresh-consultant' ),
	'fasilitas'   => __( 'Fasilitas', 'fresh-consultant' ),
	'method'      => __( 'Training Method', 'fresh-consultant' ),
	'jadwal'      => __( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ),
);
?>
<section id="overview" class="mt-10 scroll-mt-32">
	<h2 class="text-xl font-bold text-ink lg:text-2xl"><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
	<div class="entry-content mt-3">
		<?php the_content(); ?>
	</div>
</section>

<section id="kurikulum" class="mt-10 scroll-mt-32">
	<h2 class="text-xl font-bold text-ink lg:text-2xl"><?php echo esc_html( $fc_sections['kurikulum'] ); ?></h2>

	<?php if ( $fc_modul ) : ?>
		<div class="mt-4 flex flex-col gap-3" data-fc-accordion>
			<?php
			foreach ( $fc_modul as $fc_index => $fc_line ) :
				$fc_group    = fc_parse_module_line( $fc_line );
				$fc_is_open  = 0 === $fc_index;
				$fc_panel_id = 'fc-modul-' . $fc_index;
				?>
				<div class="overflow-hidden rounded-xl border border-line bg-white">
					<h3>
						<button
							type="button"
							class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-ink"
							aria-expanded="<?php echo $fc_is_open ? 'true' : 'false'; ?>"
							aria-controls="<?php echo esc_attr( $fc_panel_id ); ?>"
							data-fc-accordion-trigger
						>
							<span><?php echo esc_html( $fc_group['title'] ); ?></span>
							<span class="fc-accordion-icon text-muted transition" aria-hidden="true">
								<?php echo fc_icon( 'chevron', 'h-4 w-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?>
							</span>
						</button>
					</h3>

					<div id="<?php echo esc_attr( $fc_panel_id ); ?>" class="grid gap-2 border-t border-line px-5 py-4" <?php echo $fc_is_open ? '' : 'hidden'; ?>>
						<?php if ( $fc_group['items'] ) : ?>
							<?php foreach ( $fc_group['items'] as $fc_item ) : ?>
								<p class="flex items-start gap-2 text-sm leading-6 text-slate-600">
									<?php echo fc_icon( 'check', 'mt-1 h-4 w-4 shrink-0 text-success' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?>
									<span><?php echo esc_html( $fc_item ); ?></span>
								</p>
							<?php endforeach; ?>
						<?php else : ?>
							<p class="text-sm text-muted"><?php esc_html_e( 'Detail modul belum diisi.', 'fresh-consultant' ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<p class="mt-4 rounded-xl border border-dashed border-line px-5 py-8 text-center text-sm text-muted">
			<?php esc_html_e( 'Modul pelatihan belum diisi.', 'fresh-consultant' ); ?>
		</p>
	<?php endif; ?>
</section>

<?php
$fc_checklists = array(
	'persyaratan' => $fc_syarat,
	'fasilitas'   => $fc_fasilitas,
	'method'      => $fc_method,
);

foreach ( $fc_checklists as $fc_key => $fc_items ) :
	?>
	<section id="<?php echo esc_attr( $fc_key ); ?>" class="mt-10 scroll-mt-32">
		<h2 class="text-xl font-bold text-ink lg:text-2xl"><?php echo esc_html( $fc_sections[ $fc_key ] ); ?></h2>

		<?php if ( $fc_items ) : ?>
			<ul class="mt-4 divide-y divide-line overflow-hidden rounded-xl border border-line bg-white">
				<?php foreach ( $fc_items as $fc_item ) : ?>
					<li class="flex items-start gap-2 px-5 py-2.5 text-sm leading-6 text-slate-600">
						<?php echo fc_icon( 'check', 'mt-1 h-4 w-4 shrink-0 text-success' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?>
						<span><?php echo esc_html( $fc_item ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="mt-4 rounded-xl border border-dashed border-line px-5 py-8 text-center text-sm text-muted">
				<?php esc_html_e( 'Belum ada data.', 'fresh-consultant' ); ?>
			</p>
		<?php endif; ?>
	</section>
	<?php
endforeach;
?>

<section id="jadwal" class="mt-10 scroll-mt-32">
	<h2 class="text-xl font-bold text-ink lg:text-2xl"><?php echo esc_html( $fc_sections['jadwal'] ); ?></h2>

	<?php if ( $fc_jadwal ) : ?>
		<div class="mt-4 overflow-x-auto rounded-xl border border-line">
			<table class="w-full min-w-md border-collapse text-left text-sm">
				<thead>
					<tr class="bg-navy text-white">
						<th scope="col" class="px-5 py-3 font-semibold"><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
						<th scope="col" class="px-5 py-3 font-semibold"><?php esc_html_e( 'Tempat', 'fresh-consultant' ); ?></th>
						<th scope="col" class="px-5 py-3 font-semibold"><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?></th>
					</tr>
				</thead>
				<tbody class="divide-y divide-line bg-white">
					<?php foreach ( $fc_jadwal as $fc_row ) : ?>
						<?php $fc_cells = fc_parse_schedule_line( $fc_row ); ?>
						<tr>
							<td class="px-5 py-3 font-medium text-ink"><?php echo esc_html( $fc_cells[0] ); ?></td>
							<td class="px-5 py-3 text-slate-600"><?php echo esc_html( $fc_cells[1] ); ?></td>
							<td class="px-5 py-3 text-slate-600"><?php echo esc_html( $fc_cells[2] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php else : ?>
		<p class="mt-4 rounded-xl border border-dashed border-line px-5 py-8 text-center text-sm text-muted">
			<?php esc_html_e( 'Jadwal belum tersedia. Hubungi kami untuk jadwal terdekat.', 'fresh-consultant' ); ?>
		</p>
	<?php endif; ?>
</section>
