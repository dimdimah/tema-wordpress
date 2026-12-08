<?php
/**
 * 404 template.
 *
 * @package FreshConsultant
 */

get_header();
?>

<div class="container-page flex min-h-[50vh] flex-col items-center justify-center py-20 text-center">
	<p class="text-sm font-semibold uppercase tracking-[0.28em] text-primary">404</p>
	<h1 class="mt-3 text-3xl font-bold text-ink lg:text-4xl"><?php esc_html_e( 'Halaman tidak ditemukan', 'fresh-consultant' ); ?></h1>
	<p class="mt-4 max-w-md text-sm leading-6 text-slate-600">
		<?php esc_html_e( 'Halaman yang Anda cari mungkin sudah dipindahkan atau tidak pernah ada.', 'fresh-consultant' ); ?>
	</p>
	<a class="mt-8 inline-flex rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white transition hover:bg-primary-dark" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?>
	</a>
</div>

<?php
get_footer();
