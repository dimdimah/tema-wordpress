<?php
/**
 * Fallback template.
 *
 * @package FreshConsultant
 */

get_header();
?>

<div class="container-page py-16 lg:py-20">
	<?php if ( have_posts() ) : ?>
		<header class="max-w-2xl">
			<h1 class="text-3xl font-bold text-ink lg:text-4xl">
				<?php
				if ( is_search() ) {
					/* translators: %s: search query. */
					printf( esc_html__( 'Hasil pencarian: %s', 'fresh-consultant' ), esc_html( get_search_query() ) );
				} elseif ( is_archive() ) {
					the_archive_title();
				} else {
					esc_html_e( 'Artikel Terbaru', 'fresh-consultant' );
				}
				?>
			</h1>
		</header>

		<div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'overflow-hidden rounded-2xl border border-line bg-white shadow-sm transition hover:shadow-md' ); ?>>
					<a class="block aspect-[16/10] overflow-hidden bg-band" href="<?php the_permalink(); ?>">
						<?php fc_pelatihan_thumbnail( get_the_ID(), 'fc-card' ); ?>
					</a>
					<div class="p-5">
						<p class="text-xs font-medium text-muted"><?php echo esc_html( get_the_date() ); ?></p>
						<h2 class="mt-2 text-lg font-semibold leading-snug text-ink">
							<a class="transition hover:text-primary" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<div class="mt-12">
			<?php fc_pagination(); ?>
		</div>
	<?php else : ?>
		<div class="mx-auto max-w-xl text-center">
			<h1 class="text-2xl font-bold text-ink"><?php esc_html_e( 'Belum ada konten', 'fresh-consultant' ); ?></h1>
			<p class="mt-3 text-sm leading-6 text-slate-600">
				<?php esc_html_e( 'Konten yang Anda cari belum tersedia. Silakan kembali ke beranda atau gunakan pencarian.', 'fresh-consultant' ); ?>
			</p>
			<a class="mt-6 inline-flex rounded-full bg-primary px-6 py-3 text-sm font-semibold text-white transition hover:bg-primary-dark" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?>
			</a>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
