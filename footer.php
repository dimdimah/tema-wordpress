<?php
/**
 * Site footer.
 *
 * @package FreshConsultant
 */

$fc_company = fc_get_option( 'fc_company_name', 'PT FRESH GALANG MANDIRI' );
$fc_address = fc_get_option( 'fc_address', 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162' );
$fc_phone   = fc_get_option( 'fc_phone', '(0274) 422-1986' );
$fc_email   = fc_get_option( 'fc_email', 'fresh_consultant@yahoo.com' );
$fc_socials = fc_get_social_links();
?>
</main>

<footer class="site-footer bg-navy text-slate-300" role="contentinfo">
	<div class="container-page py-12 lg:py-16">

		<div class="grid gap-10 lg:grid-cols-[1.4fr_0.8fr_1fr] lg:gap-12">

			<div>
				<?php if ( has_custom_logo() ) : ?>
					<div class="site-footer__logo [&_img]:h-12 [&_img]:w-auto">
						<?php the_custom_logo(); ?>
					</div>
				<?php else : ?>
					<a class="inline-flex flex-col leading-none" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<span class="text-lg font-extrabold uppercase tracking-[0.18em] text-white"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
						<?php if ( get_bloginfo( 'description', 'display' ) ) : ?>
							<span class="mt-1 text-[10px] font-semibold uppercase tracking-[0.28em] text-primary-light"><?php echo esc_html( get_bloginfo( 'description', 'display' ) ); ?></span>
						<?php endif; ?>
					</a>
				<?php endif; ?>

				<p class="mt-6 text-sm font-bold uppercase tracking-wide text-white"><?php echo esc_html( $fc_company ); ?></p>
				<p class="mt-3 max-w-md border-t border-white/15 pt-4 text-sm leading-6 text-slate-400"><?php echo esc_html( $fc_address ); ?></p>

				<div class="mt-5 flex flex-wrap gap-8">
					<div>
						<p class="text-xs font-semibold uppercase tracking-wide text-slate-400"><?php echo esc_html( fc_get_option( 'footer_badge_label', __( 'Terdaftar di', 'fresh-consultant' ) ) ); ?></p>
						<div class="mt-2 flex gap-2">
							<span class="flex h-10 items-center rounded-full bg-white px-3 text-[10px] font-bold leading-tight text-success">
								<?php echo esc_html( fc_get_option( 'footer_badge', __( 'ALPK3 INDONESIA', 'fresh-consultant' ) ) ); ?>
							</span>
						</div>
					</div>
					<div>
						<p class="text-xs font-semibold uppercase tracking-wide text-slate-400"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></p>
						<div class="mt-2 flex gap-2">
							<span class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-[10px] font-bold text-navy">ISO</span>
							<span class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-[10px] font-bold text-navy">ISO</span>
						</div>
					</div>
				</div>
			</div>

			<nav aria-label="<?php esc_attr_e( 'Navigasi footer', 'fresh-consultant' ); ?>">
				<h2 class="text-sm font-semibold text-white"><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'site-footer__nav mt-4 flex flex-col gap-3 text-sm',
						'depth'          => 1,
						'fallback_cb'    => 'fc_footer_menu_fallback',
					)
				);
				?>
			</nav>

			<div>
				<h2 class="text-sm font-semibold text-white"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h2>
				<ul class="mt-4 flex flex-col gap-4 text-sm">
					<li class="flex items-start gap-3">
						<span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-white" aria-hidden="true">
							<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<path d="M6.5 3.5h3l1.5 4-2 1.5a12 12 0 0 0 6 6l1.5-2 4 1.5v3A2 2 0 0 1 18.5 20 15 15 0 0 1 4.5 6 2 2 0 0 1 6.5 3.5Z" stroke-linejoin="round"></path>
							</svg>
						</span>
						<span>
							<span class="block text-white"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></span>
							<a class="block text-slate-400 transition hover:text-white" href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $fc_phone ) ); ?>">
								<?php echo esc_html( $fc_phone ); ?>
							</a>
						</span>
					</li>
					<li class="flex items-start gap-3">
						<span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-white" aria-hidden="true">
							<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<rect x="3" y="5" width="18" height="14" rx="2"></rect>
								<path d="m3 7 9 6 9-6" stroke-linejoin="round"></path>
							</svg>
						</span>
						<span>
							<span class="block text-white"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></span>
							<a class="block break-all text-slate-400 transition hover:text-white" href="<?php echo esc_url( 'mailto:' . $fc_email ); ?>">
								<?php echo esc_html( $fc_email ); ?>
							</a>
						</span>
					</li>
				</ul>
			</div>
		</div>

		<div class="mt-12 flex flex-col gap-4 border-t border-white/15 pt-6 sm:flex-row sm:items-center sm:justify-between">
			<p class="text-xs text-slate-400">
				<?php
				/* translators: %s: company name. */
				printf( esc_html__( 'Copyright %1$s. %2$s', 'fresh-consultant' ), esc_html( gmdate( 'Y' ) ), esc_html( $fc_company ) );
				?>
			</p>

			<?php if ( $fc_socials ) : ?>
				<ul class="flex items-center gap-2">
					<?php foreach ( $fc_socials as $fc_social ) : ?>
						<li>
							<a
								class="flex h-9 w-9 items-center justify-center rounded-full bg-primary text-white transition hover:bg-white hover:text-primary"
								href="<?php echo esc_url( $fc_social['url'] ); ?>"
								target="_blank"
								rel="noopener noreferrer"
							>
								<span class="screen-reader-text"><?php echo esc_html( $fc_social['label'] ); ?></span>
								<?php echo fc_icon( $fc_social['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static inline SVG. ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
