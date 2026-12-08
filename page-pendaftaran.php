<?php
/**
 * Template Name: Pendaftaran Pelatihan
 *
 * Multi-step registration page (Design 1.3).
 *
 * @package FreshConsultant
 */

get_header();

get_template_part( 'template-parts/global/form-notice' );
?>

<div class="bg-band py-10 lg:py-16">
	<div class="container-page">
		<div class="overflow-hidden rounded-3xl border border-line bg-white shadow-sm lg:grid lg:grid-cols-[22rem_minmax(0,1fr)]">

			<div class="relative isolate overflow-hidden bg-navy p-8 text-white lg:p-10">
				<div class="absolute -right-16 -top-16 -z-10 h-56 w-56 rounded-full border-[18px] border-white/5" aria-hidden="true"></div>
				<div class="absolute -bottom-24 -left-10 -z-10 h-64 w-64 rounded-full border-[18px] border-white/5" aria-hidden="true"></div>

				<h1 class="text-2xl font-bold leading-snug lg:text-3xl">
					<?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?>
				</h1>
				<p class="mt-3 text-sm text-slate-300"><?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant' ); ?></p>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="mt-8 overflow-hidden rounded-2xl">
						<?php the_post_thumbnail( 'large', array( 'class' => 'h-48 w-full object-cover' ) ); ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="p-6 sm:p-8 lg:p-10">
				<h2 class="text-xl font-bold text-ink lg:text-2xl"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h2>

				<div class="mt-5" data-fc-steps>
					<div class="flex gap-2" aria-hidden="true">
						<span class="h-1.5 flex-1 rounded-full bg-success" data-fc-progress="1"></span>
						<span class="h-1.5 flex-1 rounded-full bg-line" data-fc-progress="2"></span>
						<span class="h-1.5 flex-1 rounded-full bg-line" data-fc-progress="3"></span>
					</div>

					<div class="mt-3 flex items-center justify-between text-xs">
						<p class="font-medium text-muted" data-fc-step-label><?php esc_html_e( 'Langkah 1 dari 3', 'fresh-consultant' ); ?></p>
						<p class="font-medium text-primary" data-fc-step-title><?php esc_html_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?></p>
					</div>

					<p class="mt-6 hidden text-sm" role="alert" data-fc-step-error></p>

					<form
						class="mt-4 flex flex-col gap-4"
						data-fc-registration
						data-fc-multistep
						action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
						method="post"
						novalidate
					>
						<input type="hidden" name="action" value="fc_register" />
						<input type="hidden" name="fc_source" value="<?php echo esc_url( get_permalink() ); ?>" />
						<?php wp_nonce_field( 'fc_register_training', 'fc_registration_nonce' ); ?>

						<div class="hidden" aria-hidden="true">
							<label for="fc-website-page"><?php esc_html_e( 'Jangan diisi', 'fresh-consultant' ); ?></label>
							<input type="text" id="fc-website-page" name="fc_website" tabindex="-1" autocomplete="off" />
						</div>

						<fieldset class="contents" data-fc-step="1">
							<legend class="sr-only"><?php esc_html_e( 'Kebutuhan pelatihan', 'fresh-consultant' ); ?></legend>

							<p class="border-b border-line pb-2 text-sm font-semibold text-primary"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></p>

							<div class="grid gap-4 sm:grid-cols-2">
								<div>
									<label class="fc-label" for="fc-judul-pelatihan"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?></label>
									<input type="text" class="fc-input" id="fc-judul-pelatihan" name="judul_pelatihan" placeholder="<?php esc_attr_e( 'Masukan judul pelatihan', 'fresh-consultant' ); ?>" required />
								</div>
								<div>
									<label class="fc-label" for="fc-jumlah-peserta"><?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?></label>
									<input type="number" class="fc-input" id="fc-jumlah-peserta" name="jumlah_peserta" min="1" max="500" inputmode="numeric" placeholder="<?php esc_attr_e( 'Contoh : 10 Peserta', 'fresh-consultant' ); ?>" />
								</div>
							</div>

							<div>
								<label class="fc-label" for="fc-nama-perusahaan">
									<?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?>
									<span class="fc-required" aria-hidden="true">*</span>
								</label>
								<input type="text" class="fc-input" id="fc-nama-perusahaan" name="nama_perusahaan" placeholder="<?php esc_attr_e( 'Masukan nama perusahaan', 'fresh-consultant' ); ?>" required />
							</div>
						</fieldset>

						<fieldset class="hidden contents" data-fc-step="2">
							<legend class="sr-only"><?php esc_html_e( 'Data peserta', 'fresh-consultant' ); ?></legend>

							<p class="border-b border-line pb-2 text-sm font-semibold text-primary"><?php esc_html_e( 'Data Peserta', 'fresh-consultant' ); ?></p>

							<div class="grid gap-4 sm:grid-cols-2">
								<div>
									<label class="fc-label" for="fc-nama-lengkap">
										<?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?>
										<span class="fc-required" aria-hidden="true">*</span>
									</label>
									<input type="text" class="fc-input" id="fc-nama-lengkap" name="nama_lengkap" placeholder="<?php esc_attr_e( 'Masukan nama lengkap Anda', 'fresh-consultant' ); ?>" required />
								</div>
								<div>
									<label class="fc-label" for="fc-no-hp"><?php esc_html_e( 'No HP', 'fresh-consultant' ); ?></label>
									<input type="tel" class="fc-input" id="fc-no-hp" name="no_hp" placeholder="<?php esc_attr_e( 'Masukan nomor HP Anda', 'fresh-consultant' ); ?>" />
								</div>
							</div>

							<div>
								<label class="fc-label" for="fc-email">
									<?php esc_html_e( 'Email', 'fresh-consultant' ); ?>
									<span class="fc-required" aria-hidden="true">*</span>
								</label>
								<input type="email" class="fc-input" id="fc-email" name="email" placeholder="<?php esc_attr_e( 'Masukan email Anda', 'fresh-consultant' ); ?>" required />
							</div>
						</fieldset>

						<fieldset class="hidden contents" data-fc-step="3">
							<legend class="sr-only"><?php esc_html_e( 'Pesan tambahan', 'fresh-consultant' ); ?></legend>

							<p class="border-b border-line pb-2 text-sm font-semibold text-primary"><?php esc_html_e( 'Pesan Tambahan', 'fresh-consultant' ); ?></p>

							<div>
								<label class="fc-label" for="fc-pesan"><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?></label>
								<textarea class="fc-textarea" id="fc-pesan" name="pesan" rows="4" placeholder="<?php esc_attr_e( 'Tulis pesan Anda', 'fresh-consultant' ); ?>"></textarea>
							</div>
						</fieldset>

						<p class="hidden text-sm text-danger" data-fc-form-message role="alert"></p>

						<div class="mt-2 flex items-center justify-end gap-3">
							<button type="button" class="fc-btn fc-btn--ghost hidden" data-fc-step-back>
								<?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?>
							</button>
							<button type="button" class="fc-btn" data-fc-step-next>
								<?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?>
							</button>
							<button type="submit" class="fc-btn hidden" data-fc-submit>
								<?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?>
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
