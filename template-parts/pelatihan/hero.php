<?php
/**
 * Single pelatihan hero: title, certification badge, CTA and image.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_post_id = get_the_ID();
$fc_badge   = fc_pelatihan_meta( $fc_post_id, 'badge_sertifikasi' );
$fc_intro   = get_the_excerpt();
?>
<header class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-center">
	<div>
		<nav class="text-xs text-muted" aria-label="<?php esc_attr_e( 'Breadcrumb', 'fresh-consultant' ); ?>">
			<a class="transition hover:text-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?></a>
			<span aria-hidden="true"> / </span>
			<a class="transition hover:text-primary" href="<?php echo esc_url( fc_pelatihan_archive_url() ); ?>"><?php esc_html_e( 'Pelatihan', 'fresh-consultant' ); ?></a>
		</nav>

		<h1 class="mt-3 text-2xl font-bold leading-tight text-ink lg:text-3xl"><?php the_title(); ?></h1>

		<?php if ( $fc_badge ) : ?>
			<p class="mt-4 flex items-start gap-2 rounded-xl bg-primary-light/60 px-4 py-3 text-sm font-medium text-primary-dark">
				<?php echo fc_icon( 'check', 'mt-0.5 h-4 w-4 shrink-0' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?>
				<span><?php echo esc_html( $fc_badge ); ?></span>
			</p>
		<?php endif; ?>

		<?php if ( $fc_intro ) : ?>
			<p class="mt-4 text-sm leading-6 text-slate-600"><?php echo esc_html( wp_trim_words( $fc_intro, 40 ) ); ?></p>
		<?php endif; ?>

		<a class="fc-btn mt-6" href="#fc-daftar">
			<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
		</a>
	</div>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="overflow-hidden rounded-2xl">
			<?php the_post_thumbnail( 'large', array( 'class' => 'h-full w-full object-cover' ) ); ?>
		</div>
	<?php endif; ?>
</header>
