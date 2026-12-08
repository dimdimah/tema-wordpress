<?php
/**
 * Pelatihan card.
 *
 * Expects to run inside the loop.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_post_id = get_the_ID();
$fc_badge   = fc_pelatihan_badge( $fc_post_id );
$fc_meta    = fc_pelatihan_meta_line( $fc_post_id );
$fc_date    = fc_pelatihan_date( $fc_post_id );
?>
<article <?php post_class( 'group flex gap-3 rounded-2xl border border-line bg-white p-3 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md' ); ?>>
	<div class="relative h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-band">
		<a class="block h-full w-full" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php fc_pelatihan_thumbnail( $fc_post_id, 'fc-card' ); ?>
		</a>

		<?php if ( $fc_badge ) : ?>
			<span class="absolute left-2 top-2 rounded-full bg-primary px-2.5 py-1 text-[10px] font-semibold leading-none text-white">
				<?php echo esc_html( $fc_badge ); ?>
			</span>
		<?php endif; ?>
	</div>

	<div class="flex min-w-0 flex-col justify-center">
		<h3 class="line-clamp-2 text-sm font-semibold leading-snug text-ink">
			<a class="transition group-hover:text-primary" href="<?php the_permalink(); ?>">
				<?php the_title(); ?>
			</a>
		</h3>

		<?php if ( $fc_meta ) : ?>
			<p class="mt-1 truncate text-xs leading-4 text-muted"><?php echo esc_html( $fc_meta ); ?></p>
		<?php endif; ?>

		<?php if ( $fc_date ) : ?>
			<p class="mt-1.5 flex items-center gap-1.5 text-xs leading-4 text-muted">
				<?php echo fc_icon( 'calendar', 'h-3.5 w-3.5 shrink-0' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?>
				<span><?php echo esc_html( $fc_date ); ?></span>
			</p>
		<?php endif; ?>
	</div>
</article>
