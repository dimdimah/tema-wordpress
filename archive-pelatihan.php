<?php
/**
 * Pelatihan archive, also serves filtered and search results.
 *
 * @package FreshConsultant
 */

get_header();

$fc_title = __( 'Pelatihan', 'fresh-consultant' );
?>

<div class="bg-navy">
	<div class="container-page py-10 lg:py-14">
		<nav class="text-xs text-slate-400" aria-label="<?php esc_attr_e( 'Breadcrumb', 'fresh-consultant' ); ?>">
			<a class="transition hover:text-white" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?></a>
			<span aria-hidden="true">/</span>
			<span class="text-white"><?php echo esc_html( $fc_title ); ?></span>
		</nav>
		<h1 class="mt-3 text-3xl font-bold text-white lg:text-4xl">
			<?php
			if ( get_search_query() ) {
				/* translators: %s: search query. */
				printf( esc_html__( 'Hasil pencarian: %s', 'fresh-consultant' ), esc_html( get_search_query() ) );
			} else {
				echo esc_html( $fc_title );
			}
			?>
		</h1>
	</div>
</div>

<div class="container-page py-10 lg:py-14">
	<?php if ( have_posts() ) : ?>
		<p class="text-sm text-muted">
			<?php
			/* translators: %d: number of results. */
			printf( esc_html__( '%d pelatihan ditemukan.', 'fresh-consultant' ), (int) $GLOBALS['wp_query']->found_posts );
			?>
		</p>

		<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/pelatihan/card' );
			endwhile;
			?>
		</div>

		<div class="mt-10">
			<?php fc_pagination(); ?>
		</div>
	<?php else : ?>
		<div class="mx-auto max-w-xl rounded-2xl border border-dashed border-line px-6 py-14 text-center">
			<h2 class="text-lg font-semibold text-ink"><?php esc_html_e( 'Tidak ada pelatihan yang cocok', 'fresh-consultant' ); ?></h2>
			<p class="mt-2 text-sm leading-6 text-slate-600">
				<?php esc_html_e( 'Coba kata kunci lain atau hapus beberapa filter.', 'fresh-consultant' ); ?>
			</p>
			<a class="fc-btn mt-6" href="<?php echo esc_url( fc_pelatihan_archive_url() ); ?>">
				<?php esc_html_e( 'Lihat semua pelatihan', 'fresh-consultant' ); ?>
			</a>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
